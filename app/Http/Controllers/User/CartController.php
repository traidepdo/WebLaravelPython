<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductVariant;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        if (!empty($cart)) {
            $stocks = ProductVariant::whereIn('id', array_keys($cart))
                ->pluck('stock', 'id');

            foreach ($cart as $key => &$item) {
                $item['stock'] = (int) ($stocks[$key] ?? 0);
            }
            unset($item);
        }

        $subtotal = 0;
        $totalItems = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $totalItems += $item['quantity'];
        }

        $addresses = $request->user()
            ? $request->user()->addresses()->get()
            : collect();

        return view('cart', compact('cart', 'subtotal', 'totalItems', 'addresses'));
    }


    public function updateCart(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => ['required', 'integer'],
            'quantity'   => ['required', 'integer', 'min:1'],
        ]);

        $cart = $request->session()->get('cart', []);
        $key  = (string) $validated['variant_id'];

        if (!isset($cart[$key])) {
            return response()->json([
                'message' => 'Sản phẩm không có trong giỏ hàng.',
            ], 404);
        }

        $variant = ProductVariant::find($validated['variant_id']);
        if (!$variant || $validated['quantity'] > $variant->stock) {
            $stock = $variant ? $variant->stock : 0;
            return response()->json([
                'message' => "Số lượng vượt quá tồn kho (chỉ còn {$stock} sản phẩm).",
                'stock'   => $stock,
            ], 422);
        }

        $cart[$key]['quantity'] = $validated['quantity'];
        $request->session()->put('cart', $cart);

        $subtotal = 0;
        $totalItems = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $totalItems += $item['quantity'];
        }

        return response()->json([
            'message'     => 'Đã cập nhật số lượng.',
            'quantity'    => $cart[$key]['quantity'],
            'item_total'  => $cart[$key]['price'] * $cart[$key]['quantity'],
            'stock'       => $variant->stock,
            'subtotal'    => $subtotal,
            'total_items' => $totalItems,
        ]);
    }

    public function removeCart(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => ['required', 'integer'],
        ]);

        $cart = $request->session()->get('cart', []);
        $key  = (string) $validated['variant_id'];

        unset($cart[$key]);
        $request->session()->put('cart', $cart);

        $subtotal = 0;
        $totalItems = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $totalItems += $item['quantity'];
        }

        return response()->json([
            'message'     => 'Đã xóa sản phẩm khỏi giỏ hàng.',
            'subtotal'    => $subtotal,
            'total_items' => $totalItems,
        ]);
    }
}
