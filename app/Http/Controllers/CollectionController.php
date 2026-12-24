<?php

namespace App\Http\Controllers;
use App\Models\Collection;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CollectionController extends Controller
{
    public function index()
    {
        $collections = Collection::withCount('products')
            ->latest()
            ->paginate(10);

        return view('admin.collections.index', compact('collections'));
    }

    public function create()
    {
        $templates = Collection::TEMPLATES;
        $products = Product::orderBy('name')->get(['id', 'name', 'slug']);

        return view('admin.collections.create', compact('templates', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'slug'         => ['nullable', 'string', 'max:255', 'unique:collections,slug'],
            'description'  => ['nullable', 'string'],
            'banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'template'     => ['required', 'string', Rule::in(array_keys(Collection::TEMPLATES))],
            'is_active'    => ['nullable', 'boolean'],
            'show_on_home' => ['nullable', 'boolean'],
            'product_ids'  => ['nullable', 'array'],
            'product_ids.*' => ['exists:products,id'],
            'featured_ids' => ['nullable', 'array', 'max:2'],
            'featured_ids.*' => ['exists:products,id'],
        ]);

        $slug = $validated['slug'] ?: Str::slug($validated['name']);
        if (Collection::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $bannerPath = null;
        if ($request->hasFile('banner_image')) {
            $bannerPath = $request->file('banner_image')->store('collections', 'public');
        }

        $collection = Collection::create([
            'name'         => $validated['name'],
            'slug'         => $slug,
            'description'  => $validated['description'] ?? null,
            'banner_image' => $bannerPath,
            'template'     => $validated['template'],
            'is_active'    => $request->boolean('is_active'),
            'show_on_home' => $request->boolean('show_on_home'),
        ]);

        $this->syncProducts(
            $collection,
            $validated['product_ids'] ?? [],
            $validated['featured_ids'] ?? []
        );

        return redirect()
            ->route('admin.collections.index')
            ->with('success', 'Đã tạo bộ sưu tập thành công.');
    }

    public function edit(Collection $collection)
    {
        $collection->load('products');
        $templates = Collection::TEMPLATES;
        $products = Product::orderBy('name')->get(['id', 'name', 'slug']);

        $selectedProductIds = $collection->products->pluck('id')->toArray();
        $featuredProductIds = $collection->products
            ->where('pivot.is_featured', true)
            ->pluck('id')
            ->toArray();

        return view('admin.collections.edit', compact(
            'collection',
            'templates',
            'products',
            'selectedProductIds',
            'featuredProductIds'
        ));
    }

    public function update(Request $request, Collection $collection)
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'slug'         => ['nullable', 'string', 'max:255', Rule::unique('collections', 'slug')->ignore($collection->id)],
            'description'  => ['nullable', 'string'],
            'banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'template'     => ['required', 'string', Rule::in(array_keys(Collection::TEMPLATES))],
            'is_active'    => ['nullable', 'boolean'],
            'show_on_home' => ['nullable', 'boolean'],
            'product_ids'  => ['nullable', 'array'],
            'product_ids.*' => ['exists:products,id'],
            'featured_ids' => ['nullable', 'array', 'max:2'],
            'featured_ids.*' => ['exists:products,id'],
        ]);

        $slug = $validated['slug'] ?: Str::slug($validated['name']);
        if (Collection::where('slug', $slug)->where('id', '!=', $collection->id)->exists()) {
            $slug .= '-' . time();
        }

        $bannerPath = $collection->banner_image;
        if ($request->hasFile('banner_image')) {
            if ($bannerPath && Storage::disk('public')->exists($bannerPath)) {
                Storage::disk('public')->delete($bannerPath);
            }
            $bannerPath = $request->file('banner_image')->store('collections', 'public');
        }

        $collection->update([
            'name'         => $validated['name'],
            'slug'         => $slug,
            'description'  => $validated['description'] ?? null,
            'banner_image' => $bannerPath,
            'template'     => $validated['template'],
            'is_active'    => $request->boolean('is_active'),
            'show_on_home' => $request->boolean('show_on_home'),
        ]);

        $this->syncProducts(
            $collection,
            $validated['product_ids'] ?? [],
            $validated['featured_ids'] ?? []
        );

        return redirect()
            ->route('admin.collections.index')
            ->with('success', 'Đã cập nhật bộ sưu tập.');
    }

    public function destroy(Collection $collection)
    {
        if ($collection->banner_image && Storage::disk('public')->exists($collection->banner_image)) {
            Storage::disk('public')->delete($collection->banner_image);
        }

        $collection->delete();

        return redirect()
            ->route('admin.collections.index')
            ->with('success', 'Đã xóa bộ sưu tập.');
    }

    // Xem trước giao diện thật trước khi bật show_on_home
    public function preview(Collection $collection)
    {
        $collection->load(['featuredProducts', 'products']);

        return view('admin.collections.preview', compact('collection'));
    }

    // Đồng bộ danh sách sản phẩm và đánh dấu tối đa 2 sản phẩm nổi bật
    private function syncProducts(Collection $collection, array $productIds, array $featuredIds): void
    {
        $syncData = [];
        $allIds = array_unique(array_merge($productIds, $featuredIds));

        foreach ($allIds as $id) {
            $syncData[$id] = [
                'is_featured' => in_array($id, $featuredIds),
            ];
        }

        $collection->products()->sync($syncData);
    }
}
