<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\ProductVariant;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public const ACTIVE_STATUSES = ['pending', 'confirmed', 'processing', 'shipping'];

    public const CANCEL_REASONS = [
        'Đổi ý, không muốn mua nữa',
        'Tìm được giá tốt hơn ở nơi khác',
        'Muốn thay đổi địa chỉ / số điện thoại nhận hàng',
        'Muốn thay đổi màu sắc / kích thước / sản phẩm',
        'Thời gian giao hàng dự kiến quá lâu',
        'Lý do khác',
    ];

    public function index(Request $request): JsonResponse|View
    {
        $user = $request->user();
        $tab = $request->query('tab', 'all');
        if (!in_array($tab, ['all', 'active', 'completed', 'cancelled'], true)) {
            $tab = 'all';
        }

        $baseQuery = Order::query()->where('user_id', $user->id);

        $counts = [
            'all' => (clone $baseQuery)->count(),
            'active' => (clone $baseQuery)->whereIn('status', self::ACTIVE_STATUSES)->count(),
            'completed' => (clone $baseQuery)->where('status', 'delivered')->count(),
            'cancelled' => (clone $baseQuery)->where('status', 'cancelled')->count(),
        ];

        $ordersQuery = Order::query()
            ->where('user_id', $user->id)
            ->with([
                'items.productVariant.imagevaraiant',
                'items.productVariant.product.primaryImage',
            ]);

        if ($tab === 'active') {
            $ordersQuery->whereIn('status', self::ACTIVE_STATUSES);
        } elseif ($tab === 'completed') {
            $ordersQuery->where('status', 'delivered');
        } elseif ($tab === 'cancelled') {
            $ordersQuery->where('status', 'cancelled');
        }

        $orders = $ordersQuery
            ->orderByRaw("CASE WHEN status IN ('pending', 'confirmed', 'processing', 'shipping') THEN 0 WHEN status = 'delivered' THEN 1 ELSE 2 END ASC")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'orders' => $orders,
                'counts' => $counts,
            ]);
        }

        $reviewsByProduct = Review::query()
            ->where('user_id', $user->id)
            ->get()
            ->keyBy('product_id');

        $cancelReasons = self::CANCEL_REASONS;

        return view('orders', compact('orders', 'tab', 'counts', 'reviewsByProduct', 'cancelReasons'));
    }

    public function show(Request $request, Order $order): JsonResponse|View
    {
        if ($order->user_id !== $request->user()->id) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Bạn không có quyền xem đơn hàng này.',
                ], 403);
            }
            abort(403, 'Bạn không có quyền xem đơn hàng này.');
        }

        $order->load([
            'items.productVariant.imagevaraiant',
            'items.productVariant.product.primaryImage',
            'coupon',
            'statusHistories' => fn ($q) => $q->latest(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'order' => $order,
            ]);
        }

        $reviewsByProduct = Review::query()
            ->where('user_id', $request->user()->id)
            ->get()
            ->keyBy('product_id');

        $cancelReasons = self::CANCEL_REASONS;

        return view('order-detail', compact('order', 'reviewsByProduct', 'cancelReasons'));
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return response()->json([
                'message' => 'Giỏ hàng đang trống.',
            ], 422);
        }

        $validated = $request->validate([
            'address_id' => [
                'required',
                'integer',
                Rule::exists('user_addresses', 'id')->where('user_id', $user->id),
            ],
            'payment_method' => ['nullable', Rule::in(['cod', 'vnpay', 'momo', 'bank_transfer'])],
            'customer_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $address = $user->addresses()->findOrFail($validated['address_id']);
        $paymentMethod = $validated['payment_method'] ?? 'cod';

        try {
            $order = DB::transaction(function () use ($user, $cart, $address, $paymentMethod, $validated) {
                $variantIds = array_values(array_unique(array_filter(array_map('intval', array_keys($cart)))));
                $variants = ProductVariant::query()
                    ->with('product')
                    ->whereIn('id', $variantIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $subtotal = 0;
                $itemsData = [];

                foreach ($cart as $variantId => $cartItem) {
                    $id = (int) $variantId;
                    $quantity = (int) ($cartItem['quantity'] ?? 0);

                    if ($quantity < 1) {
                        throw new \RuntimeException('Số lượng sản phẩm không hợp lệ.');
                    }

                    $variant = $variants->get($id);
                    if (!$variant || !$variant->product) {
                        throw new \RuntimeException('Có sản phẩm không còn tồn tại trong hệ thống.');
                    }

                    if (!$variant->is_active || !$variant->product->is_active) {
                        throw new \RuntimeException("Sản phẩm \"{$variant->product->name}\" hiện đã ngừng kinh doanh.");
                    }

                    if ($quantity > $variant->stock) {
                        throw new \RuntimeException("Sản phẩm \"{$variant->product->name}\" chỉ còn {$variant->stock} trong kho.");
                    }

                    $unitPrice = (float) ($variant->price ?? $variant->product->sale_price ?? $variant->product->base_price);
                    $lineTotal = $unitPrice * $quantity;
                    $subtotal += $lineTotal;

                    $variantParts = array_filter([
                        $variant->color ? "Màu: {$variant->color}" : null,
                        $variant->size ? "Size: {$variant->size}" : null,
                    ]);

                    $itemsData[] = [
                        'product_variant_id' => $variant->id,
                        'sku' => $variant->product->sku,
                        'product_name' => $variant->product->name,
                        'variant_info' => $variantParts ? implode(' | ', $variantParts) : null,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total_price' => $lineTotal,
                    ];

                    $variant->decrement('stock', $quantity);
                }

                $shippingFee = 0;
                $discountAmount = 0;
                $totalAmount = $subtotal + $shippingFee - $discountAmount;

                $order = Order::create([
                    'user_id' => $user->id,
                    'coupon_id' => null,
                    'order_number' => $this->generateOrderNumber(),
                    'customer_name' => $address->recipient_name,
                    'customer_email' => $user->email,
                    'customer_phone' => $address->recipient_phone,
                    'shipping_address' => $address->full_address,
                    'subtotal' => $subtotal,
                    'shipping_fee' => $shippingFee,
                    'discount_amount' => $discountAmount,
                    'total_amount' => $totalAmount,
                    'status' => 'pending',
                    'payment_method' => $paymentMethod,
                    'payment_status' => 'unpaid',
                    'customer_note' => $validated['customer_note'] ?? null,
                ]);

                foreach ($itemsData as $itemData) {
                    $itemData['order_id'] = $order->id;
                    OrderItem::create($itemData);
                }

                return $order->load('items');
            });
        } catch (\RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }

        $request->session()->forget('cart');

        return response()->json([
            'message' => 'Đặt hàng thành công.',
            'order' => $order,
        ], 201);
    }

    public function cancel(Request $request, Order $order): JsonResponse
    {
        if ($order->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Bạn không có quyền hủy đơn hàng này.',
            ], 403);
        }

        $validated = $request->validate([
            'cancel_reason' => ['required', 'string', 'max:255'],
            'cancel_note' => ['nullable', 'string', 'max:1000'],
        ], [
            'cancel_reason.required' => 'Vui lòng chọn lý do hủy đơn hàng.',
        ]);

        try {
            $cancelledOrder = DB::transaction(function () use ($request, $order, $validated) {
                $lockedOrder = Order::query()
                    ->whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedOrder->status !== 'pending') {
                    throw new \RuntimeException('Chỉ có thể hủy đơn hàng đang chờ xác nhận.');
                }

                $lockedOrder->load('items');

                foreach ($lockedOrder->items as $item) {
                    if ($item->product_variant_id) {
                        ProductVariant::whereKey($item->product_variant_id)
                            ->increment('stock', $item->quantity);
                    }
                }

                $lockedOrder->update([
                    'status' => 'cancelled',
                    'cancel_reason' => $validated['cancel_reason'],
                    'cancel_note' => $validated['cancel_note'] ?? null,
                    'cancelled_at' => now(),
                ]);

                $historyNote = $validated['cancel_reason'];
                if (!empty($validated['cancel_note'])) {
                    $historyNote .= ' — ' . $validated['cancel_note'];
                }

                OrderStatusHistory::create([
                    'order_id' => $lockedOrder->id,
                    'changed_by' => $request->user()->id,
                    'status' => 'cancelled',
                    'note' => $historyNote,
                ]);

                return $lockedOrder->fresh('items');
            });
        } catch (\RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'message' => 'Đã hủy đơn hàng.',
            'order' => $cancelledOrder,
        ]);
    }

    public function review(Request $request, Order $order): JsonResponse
    {
        $user = $request->user();

        if ($order->user_id !== $user->id) {
            return response()->json([
                'message' => 'Bạn không có quyền đánh giá đơn hàng này.',
            ], 403);
        }

        if ($order->status !== 'delivered') {
            return response()->json([
                'message' => 'Chỉ có thể đánh giá đơn hàng đã hoàn thành.',
            ], 422);
        }

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Vui lòng chọn số sao đánh giá.',
        ]);

        $orderProductIds = $order->items()
            ->with('productVariant:id,product_id')
            ->get()
            ->pluck('productVariant.product_id')
            ->filter()
            ->unique()
            ->all();

        if (!in_array((int) $validated['product_id'], $orderProductIds, true)) {
            return response()->json([
                'message' => 'Sản phẩm không thuộc đơn hàng này.',
            ], 422);
        }

        $review = Review::updateOrCreate(
            [
                'user_id' => $user->id,
                'product_id' => (int) $validated['product_id'],
            ],
            [
                'rating' => (int) $validated['rating'],
                'comment' => $validated['comment'] ?? null,
                'is_approved' => true,
            ]
        );

        return response()->json([
            'message' => 'Cảm ơn bạn đã gửi đánh giá!',
            'review' => $review,
        ]);
    }

    private function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
        } while (Order::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }
}
