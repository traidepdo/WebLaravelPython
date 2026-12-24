<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->with('items')
            ->latest()
            ->paginate(10);

        return response()->json([
            'orders' => $orders,
        ]);
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        if ($order->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Bạn không có quyền xem đơn hàng này.',
            ], 403);
        }

        $order->load(['items', 'coupon']);

        return response()->json([
            'order' => $order,
        ]);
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
                $variantIds = array_map('intval', array_keys($cart));
                $variants = ProductVariant::query()
                    ->with('product')
                    ->whereIn('id', $variantIds)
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

                    if ($quantity > $variant->stock) {
                        throw new \RuntimeException("Sản phẩm \"{$variant->product->name}\" chỉ còn {$variant->stock} trong kho.");
                    }

                    $unitPrice = (float) ($variant->price ?? $cartItem['price'] ?? $variant->product->sale_price ?? $variant->product->base_price);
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

        if ($order->status !== 'pending') {
            return response()->json([
                'message' => 'Chỉ có thể hủy đơn hàng đang chờ xác nhận.',
            ], 422);
        }

        DB::transaction(function () use ($order) {
            $order->load('items');

            foreach ($order->items as $item) {
                if ($item->product_variant_id) {
                    ProductVariant::whereKey($item->product_variant_id)
                        ->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => 'cancelled']);
        });

        return response()->json([
            'message' => 'Đã hủy đơn hàng.',
            'order' => $order->fresh('items'),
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
