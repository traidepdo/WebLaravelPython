<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\Product;
use Illuminate\Http\Request;

class CollectionBuilderController extends Controller
{
    public function edit(Collection $collection)
    {
        $formatProduct = function ($p) {
            $price = $p->sale_price ?: $p->base_price ?? 0;

            return [
                'id' => (string) $p->id,
                'name' => $p->name,
                'price' => number_format((float) $price, 0, ',', '.') . ' VND',
                'image' => asset('storage/' . ($p->primaryImage?->image_path ?? 'default.png')),
            ];
        };

        $products = $collection->products()
            ->with('primaryImage')
            ->select('products.id', 'products.name', 'products.base_price', 'products.sale_price')
            ->orderBy('products.name')
            ->get()
            ->map($formatProduct);

        $allProducts = Product::with('primaryImage')
            ->where('is_active', true)
            ->select('id', 'name', 'base_price', 'sale_price')
            ->orderBy('name')
            ->get()
            ->map($formatProduct);

        return view('admin.collections.builder', compact('collection', 'products', 'allProducts'));
    }

    public function attachProduct(Request $request, Collection $collection)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $collection->products()->syncWithoutDetaching([(int) $validated['product_id']]);

        $p = Product::with('primaryImage')
            ->select('id', 'name', 'base_price', 'sale_price')
            ->findOrFail($validated['product_id']);

        $price = $p->sale_price ?: $p->base_price ?? 0;

        return response()->json([
            'status' => 'ok',
            'product' => [
                'id' => (string) $p->id,
                'name' => $p->name,
                'price' => number_format((float) $price, 0, ',', '.') . ' VND',
                'image' => asset('storage/' . ($p->primaryImage?->image_path ?? 'default.png')),
            ],
        ]);
    }

    public function save(Request $request, Collection $collection)
    {
        $data = $request->validate([
            'html' => 'nullable|string',
            'css' => 'nullable|string',
            'project' => 'nullable|string',
        ]);

        $collection->update([
            'builder_html' => $data['html'] ?? '',
            'builder_css' => $data['css'] ?? '',
            'builder_project' => $data['project'] ?? null,
        ]);

        return response()->json(['status' => 'ok', 'message' => 'Đã lưu giao diện bộ sưu tập!']);
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'files.*' => 'required|image|max:4096', // tối đa 4MB/ảnh
        ]);

        $urls = [];
        foreach ($request->file('files', []) as $file) {
            $path = $file->store('collections/builder', 'public');
            $urls[] = asset('storage/' . $path);
        }

        // GrapesJS yêu cầu trả về dạng { data: [...] }
        return response()->json(['data' => $urls]);
    }
}
