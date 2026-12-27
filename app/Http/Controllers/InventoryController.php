<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
public function index(Request $request): JsonResponse|View
    {
        $filter = $request->query('filter', 'all');
        if (!in_array($filter, ['all', 'low_stock', 'out_of_stock'], true)) {
            $filter = 'all';
        }

        $search = trim((string) $request->query('search', ''));

        $productsQuery = Product::query()
            ->with([
                'primaryImage',
                'variants' => fn ($q) => $q->orderBy('color')->orderBy('size'),
            ]);

        if ($filter === 'low_stock') {
            $productsQuery->whereHas('variants', fn ($q) => $q->where('stock', '>', 0)->where('stock', '<=', 5));
        } elseif ($filter === 'out_of_stock') {
            $productsQuery->whereHas('variants', fn ($q) => $q->where('stock', 0));
        }

        if ($search !== '') {
            $productsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $productsQuery
            ->latest()
            ->paginate(12)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'success'  => true,
                'products' => $products,
            ]);
        }

        return view('admin.inventory.index', compact('products', 'filter', 'search'));
    }

    public function show(Request $request, Product $product): View
    {
        $product->load([
            'primaryImage',
            'variants.imagevaraiant',
        ]);

        // Lấy danh sách màu & size hiện có của sản phẩm để làm dropdown lọc
        $colors = $product->variants->pluck('color')->filter()->unique()->sort()->values();
        $sizes  = $product->variants->pluck('size')->filter()->unique()->sort()->values();

        $color  = trim((string) $request->query('color', ''));
        $size   = trim((string) $request->query('size', ''));
        $stock  = $request->query('stock', 'all');
        $search = trim((string) $request->query('search', ''));

        $variantsQuery = $product->variants()->with('imagevaraiant');

        if ($color !== '') {
            $variantsQuery->where('color', $color);
        }
        if ($size !== '') {
            $variantsQuery->where('size', $size);
        }
        if ($stock === 'low') {
            $variantsQuery->where('stock', '>', 0)->where('stock', '<=', 5);
        } elseif ($stock === 'out') {
            $variantsQuery->where('stock', 0);
        } elseif ($stock === 'in') {
            $variantsQuery->where('stock', '>', 0);
        }
        if ($search !== '') {
            $variantsQuery->where(function ($q) use ($search) {
                $q->where('color', 'like', "%{$search}%")
                  ->orWhere('size', 'like', "%{$search}%");
            });
        }

        $variants = $variantsQuery
            ->orderBy('color')
            ->orderBy('size')
            ->get();

        return view('admin.inventory.show', compact(
            'product', 'variants', 'colors', 'sizes', 'color', 'size', 'stock', 'search'
        ));
    }

    public function storeVariant(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'color' => ['nullable', 'string', 'max:100'],
            'size'  => ['nullable', 'string', 'max:50'],
            'stock' => ['required', 'integer', 'min:0'],
            'price' => ['nullable', 'numeric', 'min:0'],
        ], [
            'stock.required' => 'Vui lòng nhập số lượng tồn kho.',
            'stock.integer'  => 'Số lượng phải là số nguyên.',
            'stock.min'      => 'Số lượng không được nhỏ hơn 0.',
        ]);

        // Chặn tạo trùng cặp màu + size trong cùng 1 sản phẩm
        $exists = $product->variants()
            ->where('color', $validated['color'] ?? null)
            ->where('size', $validated['size'] ?? null)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Biến thể màu và size này đã tồn tại.',
            ], 422);
        }

        $variant = $product->variants()->create([
            'color' => $validated['color'] ?? null,
            'size'  => $validated['size'] ?? null,
            'stock' => $validated['stock'],
            'price' => $validated['price'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thêm biến thể thành công.',
            'variant' => $variant,
        ], 201);
    }

    public function updateVariantStock(Request $request, ProductVariant $variant): JsonResponse
    {
        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
        ], [
            'stock.required' => 'Vui lòng nhập số lượng tồn kho.',
            'stock.integer'  => 'Số lượng tồn kho phải là số nguyên.',
            'stock.min'      => 'Số lượng tồn kho không được nhỏ hơn 0.',
        ]);

        $variant->update([
            'stock' => $validated['stock'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật tồn kho thành công.',
            'variant' => $variant->fresh(),
        ]);
    }
}
