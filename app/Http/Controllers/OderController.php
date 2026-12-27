<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OderController extends Controller
{
    public const ALL_STATUSES = [
        'pending',
        'confirmed',
        'processing',
        'shipping',
        'delivered',
        'cancelled',
    ];

    // Luồng chuyển trạng thái hợp lệ để tránh nhảy cóc hoặc khôi phục nhầm đơn đã hủy
    public const ALLOWED_TRANSITIONS = [
        'pending'    => ['confirmed', 'processing', 'cancelled'],
        'confirmed'  => ['processing', 'shipping', 'cancelled'],
        'processing' => ['shipping', 'delivered', 'cancelled'],
        'shipping'   => ['delivered', 'cancelled'],
        'delivered'  => [],
        'cancelled'  => [],
    ];

    public const PAYMENT_STATUSES = ['unpaid', 'paid', 'refunded'];

    public function index(Request $request): JsonResponse|View
    {
        $status = $request->query('status', 'all');
        if ($status !== 'all' && !in_array($status, self::ALL_STATUSES, true)) {
            $status = 'all';
        }

        $search = trim((string) $request->query('search', ''));
        $paymentStatus = $request->query('payment_status', 'all');

        // Đếm số lượng theo từng trạng thái cho các tab lọc
        $baseQuery = Order::query();
        $counts = [
            'all'        => (clone $baseQuery)->count(),
            'pending'    => (clone $baseQuery)->where('status', 'pending')->count(),
            'confirmed'  => (clone $baseQuery)->where('status', 'confirmed')->count(),
            'processing' => (clone $baseQuery)->where('status', 'processing')->count(),
            'shipping'   => (clone $baseQuery)->where('status', 'shipping')->count(),
            'delivered'  => (clone $baseQuery)->where('status', 'delivered')->count(),
            'cancelled'  => (clone $baseQuery)->where('status', 'cancelled')->count(),
        ];

        $ordersQuery = Order::query()
            ->with([
                'user:id,name,email',
                'items.productVariant.imagevaraiant',
                'items.productVariant.product.primaryImage',
            ]);

        if ($status !== 'all') {
            $ordersQuery->where('status', $status);
        }

        if ($paymentStatus !== 'all' && in_array($paymentStatus, self::PAYMENT_STATUSES, true)) {
            $ordersQuery->where('payment_status', $paymentStatus);
        }

        if ($search !== '') {
            $ordersQuery->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        $orders = $ordersQuery
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 WHEN status IN ('confirmed', 'processing', 'shipping') THEN 1 WHEN status = 'delivered' THEN 2 ELSE 3 END ASC")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'orders'  => $orders,
                'counts'  => $counts,
            ]);
        }

        return view('admin.orders.index', compact('orders', 'counts', 'status', 'paymentStatus', 'search'));
    }

    public function show(Request $request, Order $order): JsonResponse|View
    {
        $order->load([
            'user:id,name,email',
            'items.productVariant.imagevaraiant',
            'items.productVariant.product.primaryImage',
            'coupon',
            'statusHistories' => fn ($q) => $q->latest(),
        ]);

        $allowedNextStatuses = self::ALLOWED_TRANSITIONS[$order->status] ?? [];

        if ($request->expectsJson()) {
            return response()->json([
                'success'               => true,
                'order'                 => $order,
                'allowed_next_statuses' => $allowedNextStatuses,
            ]);
        }

        return view('admin.orders.show', compact('order', 'allowedNextStatuses'));
    }

    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(self::ALL_STATUSES)],
            'note'   => ['nullable', 'string', 'max:1000'],
        ]);

        $newStatus = $validated['status'];

        try {
            $updatedOrder = DB::transaction(function () use ($request, $order, $validated, $newStatus) {
                $lockedOrder = Order::query()
                    ->whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $currentStatus = $lockedOrder->status;

                if ($newStatus === $currentStatus) {
                    throw new \RuntimeException('Đơn hàng đã ở trạng thái này.');
                }

                $allowed = self::ALLOWED_TRANSITIONS[$currentStatus] ?? [];
                if (!in_array($newStatus, $allowed, true)) {
                    throw new \RuntimeException("Không thể chuyển trạng thái từ \"{$currentStatus}\" sang \"{$newStatus}\".");
                }

                $updateData = ['status' => $newStatus];

                // Nếu admin hủy đơn -> hoàn lại tồn kho và lưu lý do hủy
                if ($newStatus === 'cancelled') {
                    $lockedOrder->load('items');
                    foreach ($lockedOrder->items as $item) {
                        if ($item->product_variant_id) {
                            ProductVariant::whereKey($item->product_variant_id)
                                ->increment('stock', $item->quantity);
                        }
                    }

                    $updateData['cancel_reason'] = $validated['note'] ?? 'Admin hủy đơn hàng';
                    $updateData['cancelled_at'] = now();
                }

                // Nếu giao thành công đơn COD thì thường đánh dấu đã thanh toán luôn
                if ($newStatus === 'delivered' && $lockedOrder->payment_method === 'cod' && $lockedOrder->payment_status === 'unpaid') {
                    $updateData['payment_status'] = 'paid';
                }

                $lockedOrder->update($updateData);

                OrderStatusHistory::create([
                    'order_id'   => $lockedOrder->id,
                    'changed_by' => $request->user()->id,
                    'status'     => $newStatus,
                    'note'       => $validated['note'] ?? "Admin cập nhật trạng thái sang {$newStatus}",
                ]);

                return $lockedOrder->fresh(['items', 'statusHistories']);
            });
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật trạng thái đơn hàng thành công.',
            'order'   => $updatedOrder,
        ]);
    }

    public function updatePaymentStatus(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'payment_status' => ['required', 'string', Rule::in(self::PAYMENT_STATUSES)],
        ]);

        $paymentLabels = [
            'unpaid'   => 'Chưa thanh toán',
            'paid'     => 'Đã thanh toán',
            'refunded' => 'Đã hoàn tiền',
        ];

        $newPaymentStatus = $validated['payment_status'];

        $order->update([
            'payment_status' => $newPaymentStatus,
        ]);

        // Ghi thêm vào lịch sử trạng thái đơn hàng
        OrderStatusHistory::create([
            'order_id'   => $order->id,
            'changed_by' => $request->user()->id,
            'status'     => 'payment_' . $newPaymentStatus,
            'note'       => 'Admin cập nhật trạng thái thanh toán sang: ' . ($paymentLabels[$newPaymentStatus] ?? $newPaymentStatus),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật trạng thái thanh toán thành công.',
            'order'   => $order->fresh(['statusHistories']),
        ]);
    }

}


