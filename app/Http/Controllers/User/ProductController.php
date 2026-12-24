<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'nullable|string|max:255',
            'category'  => 'nullable|string|max:255',   // slug của category
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'sort'      => 'nullable|in:newest,price_asc,price_desc,popular',
        ]);

        $name     = $validated['name'] ?? '';
        $category = $validated['category'] ?? '';
        $minPrice = $validated['min_price'] ?? null;
        $maxPrice = $validated['max_price'] ?? null;
        $sort     = $validated['sort'] ?? 'newest';

        $query = Product::query()
            ->with([
                'category:id,name',
                'brand:id,name',
                'primaryImage',
            ]);

        // Lọc theo tên
        if ($name !== '') {
            $query->where('name', 'ilike', '%' . $name . '%');
        }

        // Lọc theo category (so khớp slug của bảng categories)
        if ($category !== '') {
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('slug', $category);
            });
        }

        // Lọc theo khoảng giá (đổi 'price' nếu cột của bạn tên khác)
        if ($minPrice !== null && $minPrice !== '') {
            $query->where('price', '>=', $minPrice);
        }
        if ($maxPrice !== null && $maxPrice !== '') {
            $query->where('price', '<=', $maxPrice);
        }

        // Sắp xếp
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                // Chưa có cột phổ biến, tạm dùng mới nhất
                $query->orderBy('id', 'desc');
                break;
            default: // newest
                $query->orderBy('id', 'desc');
                break;
        }

        // withQueryString() giữ lại category/price/sort trong link phân trang
        $products = $query->paginate(10)->withQueryString();

        return response()->json([
            'product' => $products,
            'success' => true,
            'message' => 'Lấy thành công',
        ]);
    }



    public function getProductSlug(Request $request, $slug = null)
    {
        // Lấy slug từ route param hoặc query/body (?slug=...)
        $slug = $slug ?? $request->input('slug');

        $product = Product::query()
            ->with(['variants', 'primaryImage', 'multiImages', 'category'])
            ->where('slug', $slug)
            ->first();

        // Nếu gọi từ JS (Fetch / Axios / AJAX)
        if ($request->expectsJson() || $request->ajax()) {
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy sản phẩm',
                ], 404);
            }

            return response()->json([
                'product' => $product,
                'success' => true,
                'message' => 'Lấy data thành công',
            ]);
        }

        // Nếu mở trực tiếp trên trình duyệt
        if (!$product) {
            abort(404);
        }

        return view('product-detail', compact('product'));
    }
    public function addCart(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
        ]);

        $variant = ProductVariant::with(['imagevaraiant'])
            ->findOrFail($validated['variant_id']);

        if ($variant->stock <= 0) {
            return response()->json([
                'message' => 'Phân loại sản phẩm này đã hết hàng.',
            ], 422);
        }

        $cart = $request->session()->get('cart', []);
        $key  = (string) $variant->id;

        $newQuantity = isset($cart[$key])
            ? $cart[$key]['quantity'] + $validated['quantity']
            : $validated['quantity'];

        if ($newQuantity > $variant->stock) {
            return response()->json([
                'message' => "Số lượng vượt quá tồn kho (còn {$variant->stock} sản phẩm).",
            ], 422);
        }
        



        $cart[$key] = [
            'variant_id' => $variant->id,
            'product_id' => $variant->product_id,
            'name'       => $variant->product->name,
            'color'      => $variant->color,
            'size'       => $variant->size,
            'price'      => $variant->price ?? $variant->product->base_price,
            'image'      => $variant->imagevaraiant?->image_path,
            'quantity'   => $newQuantity,
        ];

        $request->session()->put('cart', $cart);

        $totalItems = array_sum(array_column($cart, 'quantity'));

        return response()->json([
            'message'     => 'Đã thêm sản phẩm vào giỏ hàng.',
            'cart'        => $cart,
            'total_items' => $totalItems,
        ]);
    }

}