<?php

namespace App\Http\Controllers;
use App\Models\Brand;
use App\Models\Categories;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Services\RagService;
use Illuminate\Http\Request;
use Illuminate\Session\Store;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'name'  => 'nullable|string|max:255',
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
        ]);

        // 1. Dùng toán tử ?? (không dùng || như JavaScript)
        $name  = $filter['name'] ?? null;
        $price = $filter['price'] ?? null;

        $products = Product::with([
                'category:id,name',
                'brand:id,name',
                'primaryImage',
                'variants.imagevaraiant',
            ])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->withSum('variants', 'stock')
            // 2. Dùng when(): chỉ chạy where khi $name có dữ liệu (!empty)
            // Lưu ý: dùng 'ilike' nếu chạy PostgreSQL để tìm không phân biệt hoa/thường
            ->when(!empty($name), function ($query) use ($name) {
                $query->where('name', 'ilike', '%' . $name . '%');
            })
            // 3. Dùng isset() cho $price vì giá = 0 vẫn hợp lệ
            ->when(isset($price), function ($query) use ($price) {
                $query->where('base_price', '<=', $price); // Hoặc '=' tùy ý bạn muốn lọc bằng hay nhỏ hơn/bằng
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        if($request->expectsJson()) {
            return response()->json([
                'success'  => true,
                'message'  => 'Lấy danh sách sản phẩm thành công!',
                'products' => $products,
            ]);
        }

        $soldByProduct = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('product_variants', 'product_variants.id', '=', 'order_items.product_variant_id')
            ->whereNotIn('orders.status', ['cancelled', 'refunded'])
            ->selectRaw('product_variants.product_id, SUM(order_items.quantity) as total_sold')
            ->groupBy('product_variants.product_id')
            ->pluck('total_sold', 'product_variants.product_id');

        $products->getCollection()->transform(function ($product) use ($soldByProduct) {
            $product->real_sold_count = (int) ($soldByProduct[$product->id] ?? $product->sold_count ?? 0);
            return $product;
        });

        $totalSoldFromOrders = (int) $soldByProduct->sum();

        $stats = [
            'total_products'  => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'total_sold'      => $totalSoldFromOrders > 0 ? $totalSoldFromOrders : (int) Product::sum('sold_count'),
            'total_stock'     => (int) ProductVariant::sum('stock'),
            'low_stock'       => ProductVariant::where('stock', '<=', 5)->count(),
            'total_reviews'   => Review::where('is_approved', true)->count(),
            'avg_rating'      => round((float) (Review::where('is_approved', true)->avg('rating') ?? 0), 1),
        ];

        $topSoldProducts = Product::query()
            ->select('id', 'name', 'sold_count', 'base_price')
            ->get()
            ->map(function ($product) use ($soldByProduct) {
                $product->sold_count = (int) ($soldByProduct[$product->id] ?? $product->sold_count ?? 0);
                return $product;
            })
            ->sortByDesc('sold_count')
            ->values()
            ->take(8);

        $ratingCountsRaw = Review::query()
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        $ratingBreakdown = [];
        for ($star = 5; $star >= 1; $star--) {
            $ratingBreakdown[$star] = (int) ($ratingCountsRaw[$star] ?? 0);
        }

        $categories = Categories::orderBy('name')->get(['id', 'name']);
        $brands = Brand::orderBy('name')->get(['id', 'name']);

        return view('admin.product', compact(
            'products',
            'stats',
            'topSoldProducts',
            'ratingBreakdown',
            'categories',
            'brands'
        ));
    }
    public function get($id)
    {
        $product = Product::with([
            'category:id,name',
            'brand:id,name',
            'primaryImage',
            'images',
            'variants.imagevaraiant',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Lấy thành công',
            'product' => $product, // nên đổi 'products' -> 'product' vì chỉ trả về 1 sản phẩm
        ]);
    }

    public function store(Request $request)
        {
        // 2. Validate dữ liệu sản phẩm, ảnh chung và mảng biến thể
        $validated = $request->validate([
            'category_id'                 => ['required', 'integer', 'exists:categories,id'],
            'brand_id'                    => ['nullable', 'integer', 'exists:brands,id'],
            'name'                        => ['required', 'string', 'max:255'],
            'sku'                         => ['required', 'string', 'max:255'],
            'short_description'           => ['nullable', 'string'],
            'description'                 => ['nullable', 'string'],
            'material'                    => ['nullable', 'string', 'max:255'],
            'care_instructions'           => ['nullable', 'string'],
            'style'                       => ['nullable', 'string', 'max:255'],
            'fit'                         => ['nullable', 'string', 'max:100'],
            'base_price'                  => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'sale_price'                  => ['nullable', 'numeric', 'min:0', 'lt:base_price'],
            'is_featured'                 => ['sometimes', 'boolean'],
            'is_active'                   => ['sometimes', 'boolean'],
            'meta_title'                  => ['nullable', 'string', 'max:255'],
            'meta_description'            => ['nullable', 'string', 'max:500'],

            // Ảnh chung của sản phẩm
            'images'                      => ['nullable', 'array'],
            'images.*'                    => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // Mảng biến thể (màu, size, giá, kho, ảnh riêng)
            'variants'                    => ['nullable', 'array'],
            'variants.*.sku'              => ['required', 'string', 'max:100', 'distinct', 'unique:product_variants,sku'],
            'variants.*.color'            => ['nullable', 'string', 'max:50'],
            'variants.*.size'             => ['nullable', 'string', 'max:50'],
            'variants.*.attributes'       => ['nullable', 'array'],
            'variants.*.price'            => ['required', 'numeric', 'min:0'],
            'variants.*.compare_at_price' => ['nullable', 'numeric', 'min:0', 'gt:variants.*.price'],
            'variants.*.stock'            => ['required', 'integer', 'min:0'],
            'variants.*.weight'           => ['nullable', 'numeric', 'min:0'],
            'variants.*.is_active'        => ['sometimes', 'boolean'],
            'variants.*.image'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'sku.required'                => 'vui lòng nhập mã sản phẩm',
            'category_id.required'        => 'Vui lòng chọn danh mục sản phẩm.',
            'category_id.exists'          => 'Danh mục đã chọn không tồn tại.',
            'brand_id.exists'             => 'Thương hiệu đã chọn không tồn tại.',
            'name.required'               => 'Tên sản phẩm không được để trống.',
            'base_price.required'         => 'Vui lòng nhập giá gốc sản phẩm.',
            'base_price.min'              => 'Giá gốc không được nhỏ hơn 0.',
            'sale_price.lt'               => 'Giá khuyến mãi phải nhỏ hơn giá gốc.',
            'variants.*.sku.required'     => 'Mã SKU biến thể không được để trống.',
            'variants.*.sku.distinct'     => 'Các mã SKU trong cùng sản phẩm không được trùng nhau.',
            'variants.*.sku.unique'       => 'Mã SKU đã tồn tại trong hệ thống.',
            'variants.*.price.required'   => 'Vui lòng nhập giá bán cho biến thể.',
            'variants.*.stock.required'   => 'Vui lòng nhập số lượng tồn kho.',
        ]);

        // 3. Gán giá trị boolean chuẩn
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active']   = $request->boolean('is_active', true);
        $validated['slug'] = Str::slug($request->name) . '-' . Str::random(5);

        $imagePath = [];
        try {

            $product = DB::transaction(function () use ($request, $validated, &$imagePath) {

            // Tạo sản phẩm gốc (Laravel tự bỏ qua các key không nằm trong $fillable như images, variants)
            $product = Product::create($validated);

            // Lưu ảnh chung của sản phẩm (nếu có upload)
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $file) {
                    $path = $file->store('products', 'public');
                    $imagePath[]= $path;
                    $product->images()->create([
                        'product_variant_id' => null,
                        'image_path'         => $path,
                        'is_primary'         => $index === 0, // Ảnh đầu tiên làm ảnh đại diện
                        'sort_order'         => $index,
                    ]);
                }
            }

            // Lưu danh sách biến thể và ảnh riêng từng biến thể (nếu có)
            if (!empty($validated['variants'])) {
                foreach ($validated['variants'] as $index => $variantData) {
                    $variantData['is_active'] = isset($variantData['is_active'])
                        ? (bool) $variantData['is_active']
                        : false;

                    // Loại bỏ key 'image' khỏi mảng trước khi create vào bảng product_variants
                    unset($variantData['image']);

                    $variant = $product->variants()->create($variantData);

                    // Nếu biến thể này có upload ảnh màu riêng
                    if ($request->hasFile("variants.{$index}.image")) {
                        $variantPath = $request->file("variants.{$index}.image")->store('products/variants', 'public');
                        $imagePath[]= $variantPath;
                        $product->images()->create([
                            'product_variant_id' => $variant->id,
                            'image_path'         => $variantPath,
                            'is_primary'         => false,
                            'sort_order'         => 0,
                        ]);
                    }
                }
            }

            return $product;
        });
        } catch (\Throwable $e) {
            if (!empty($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            throw $e;
        }
        // 4. Lưu vào Database (dùng transaction để lỗi bước nào thì rollback toàn bộ)
        

        // 5. Trả về JSON đồng bộ với api.js ở Frontend
        try {
            app(RagService::class)->indexProduct($product);
        } catch (\Throwable $e) {
            logger()->warning('Auto index product failed on store', [
                'product_id' => $product->id,
                'message' => $e->getMessage(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Thêm sản phẩm thành công!',
            'data'    => $product->load(['images', 'variants'])
        ], 201);
    }

    public function destroy(string $id){
        $imagePath = [];
        $product = Product::findOrFail($id);
        $imagePath[] = $product->images->pluck('image_path');
        $product->delete();
        app(RagService::class)->removeProductIndex((int) $product->id);
        if(!empty($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
        return response()->json([
            'success'=> true,
            'message'=> 'Xoá xong'
        ]);
    }


public function update(Request $request, string $id)
{
        $rules = [
        'category_id'                 => ['required', 'integer', 'exists:categories,id'],
        'brand_id'                    => ['nullable', 'integer', 'exists:brands,id'],
        'name'                        => ['required', 'string', 'max:255'],
        'sku'                         => ['nullable', 'string', 'max:255', Rule::unique('products', 'sku')->ignore($id)],
        'short_description'           => ['nullable', 'string'],
        'description'                 => ['nullable', 'string'],
        'material'                    => ['nullable', 'string', 'max:255'],
        'care_instructions'           => ['nullable', 'string'],
        'style'                       => ['nullable', 'string', 'max:255'],
        'fit'                         => ['nullable', 'string', 'max:100'],
        'base_price'                  => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
        'sale_price'                  => ['nullable', 'numeric', 'min:0', 'lt:base_price'],
        'status'                      => ['nullable', Rule::in(['active', 'draft', 'inactive'])],
        'is_featured'                 => ['sometimes', 'boolean'],
        'is_active'                   => ['sometimes', 'boolean'],
        'meta_title'                  => ['nullable', 'string', 'max:255'],
        'meta_description'            => ['nullable', 'string', 'max:500'],

        // Ảnh cũ còn giữ lại
        'old_images'                  => ['nullable', 'array'],
        'old_images.*.id'             => ['required', 'integer', Rule::exists('product_images', 'id')->where('product_id', $id)],
        'old_images.*.is_primary'     => ['required', 'boolean'],

        // Ảnh mới upload thêm
        'new_images'                  => ['nullable', 'array'],
        'new_images.*.file'           => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        'new_images.*.is_primary'     => ['required', 'boolean'],

        // Danh sách ID ảnh cũ muốn xóa (khớp với delete_image_ids[] bên JS)
        'delete_image_ids'            => ['nullable', 'array'],
        'delete_image_ids.*'          => ['integer', Rule::exists('product_images', 'id')->where('product_id', $id)],

        // Mảng biến thể (đã bỏ sku)
        'variants'                    => ['nullable', 'array'],
        'variants.*.id'               => ['nullable', 'integer', Rule::exists('product_variants', 'id')->where('product_id', $id)],
        'variants.*.color'            => ['nullable', 'string', 'max:50'],
        'variants.*.size'             => ['nullable', 'string', 'max:50'],
        'variants.*.attributes'       => ['nullable', 'array'],
        'variants.*.price'            => ['nullable', 'numeric', 'min:0'],
        'variants.*.compare_at_price' => ['nullable', 'numeric', 'min:0', 'gt:variants.*.price'],
        'variants.*.stock'            => ['required', 'integer', 'min:0'],
        'variants.*.weight'           => ['nullable', 'numeric', 'min:0'],
        'variants.*.is_active'        => ['sometimes', 'boolean'],
        'variants.*.image'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        $validated = $request->validate($rules, [
            'sku.required'                => 'Vui lòng nhập mã sản phẩm.',
            'sku.unique'                  => 'Mã SKU sản phẩm đã tồn tại.',
            'category_id.required'        => 'Vui lòng chọn danh mục sản phẩm.',
            'category_id.exists'          => 'Danh mục đã chọn không tồn tại.',
            'brand_id.exists'             => 'Thương hiệu đã chọn không tồn tại.',
            'name.required'               => 'Tên sản phẩm không được để trống.',
            'base_price.required'         => 'Vui lòng nhập giá gốc sản phẩm.',
            'base_price.min'              => 'Giá gốc không được nhỏ hơn 0.',
            'sale_price.lt'               => 'Giá khuyến mãi phải nhỏ hơn giá gốc.',
            'variants.*.stock.required'   => 'Vui lòng nhập số lượng tồn kho.',
        ]);

    $validated['is_featured'] = $request->boolean('is_featured');
    $validated['is_active']   = $request->boolean('is_active', true);

    $productUpadate = Product::findOrFail($id);


    $imageAdd = [];
    $imageDelete = [];

    try {
        $productUpadate = DB::transaction(function () use ($request, $productUpadate, $validated, &$imageAdd, &$imageDelete) {
            $productUpadate->update($validated);
            if(!empty($validated['deleted_image_ids'])) {
                $imagedelete = $productUpadate->images()->whereIn('id', $validated['deleted_image_ids'])->get();
                foreach ($imagedelete as $image) {
                    if($image->image_path) {
                        $imageDelete[] = $image->image_path;
                    }   
                $image->delete();
                }
            }
            $newImageData = $request->input('new_images',[]);
            $newImagefiles = $request->file('new_images',[]);
            $hasPrimaryNewImage = null;

            foreach($newImageData as $index => $image) {
                if(($image['is_primary']?? 0 )== 1){
                    $hasPrimaryNewImage = $index;
                    break;
                }}
            $OldImage = $request->input('old_images', []);
            $hasPrimaryOldImage = null;
            if(!empty($OldImage)) {
                foreach($OldImage as $index => $image) {
                    if(($image['is_primary']??0) == 1){
                        $hasPrimaryOldImage = $image['id'];
                        break;
                    }

                }
            }
            if($hasPrimaryNewImage !== null) {
                $productUpadate->images()->whereNull('product_variant_id')->update(
                    ['is_primary' => false]
                );
            }
            elseif($hasPrimaryOldImage !== null){
                $productUpadate->images()->whereNull('product_variant_id')->update([
                    'is_primary' => false
                ]);
                $productUpadate->images()->where('id', $hasPrimaryOldImage)->update([
                    'is_primary' => true
                ]);
            }
            elseif (!empty($oldImages[0]['id'])) {
                // TH3: Không chọn gì cả -> lấy ảnh cũ đầu tiên làm ảnh chính
                $productUpadate->images()
                    ->whereNull('product_variant_id')
                    ->update(['is_primary' => false]);

                $productUpadate->images()
                    ->where('id', $OldImage[0]['id'])
                    ->update(['is_primary' => true]);
            }
            foreach($newImagefiles as $index => $image) {
                $file = $image['file']?? null;
                if(!$file) continue;
                $path = $file->store('products', 'public');
                $imageAdd[] = $path;
                $productUpadate->images()->create([
                   'product_variant_id' => null,
                   'image_path' => $path,
                   'is_primary' => ($index === $hasPrimaryNewImage),
                   'sort_order' => $index,
                ]);

            }
            // 1. Lấy danh sách ID variant cần giữ lại (bỏ null/rỗng và chuyển thành mảng số) ->lấy mấy cái id đã được add vào mấy cái chưa add hồi tính sao
            $keepVariantIds = collect($validated['variants'] ?? [])
                ->pluck('id')
                ->filter()
                ->values()
                ->toArray();

            // 2. Xóa các variant không còn nằm trong form + gom ảnh của chúng để xóa file sau
            $variantsToDelete = $productUpadate->variants()
                ->whereNotIn('id', $keepVariantIds)
                ->with('imagevaraiant') // Khớp với tên relation bạn đang dùng ở index() và get()
                ->get();

            foreach ($variantsToDelete as $oldVariant) {
                if ($oldVariant->imagevaraiant) {
                    $imageDelete[] = $oldVariant->imagevaraiant->image_path;
                    $oldVariant->imagevaraiant->delete();
                }
                $oldVariant->delete();
            }

            // 3. Thêm mới hoặc cập nhật từng variant gửi lên
            if (!empty($validated['variants'])) {
                foreach ($validated['variants'] as $index => $variantData) {
                    $variantId = $variantData['id'] ?? null;

                    $variantData['is_active'] = isset($variantData['is_active'])
                        ? (bool) $variantData['is_active']
                        : true;

                    unset($variantData['id'], $variantData['image']);

                    if ($variantId) {
                        // Tìm đúng 1 variant thuộc sản phẩm này rồi update
                        $variant = $productUpadate->variants()->where('id', $variantId)->first();
                        if (!$variant) {
                            continue;
                        }
                        $variant->update($variantData);
                    } else {
                        $variant = $productUpadate->variants()->create($variantData);
                    }

                    // Nếu có upload ảnh mới cho variant này
                    if ($request->hasFile("variants.{$index}.image")) {
                        // Xóa ảnh cũ của variant (nếu có) trước khi lưu ảnh mới
                        $oldVariantImage = $variant->imagevaraiant;
                        if ($oldVariantImage) {
                            if ($oldVariantImage->image_path) {
                                $imageDelete[] = $oldVariantImage->image_path;
                            }
                            $oldVariantImage->delete();
                        }

                        $variantPath = $request->file("variants.{$index}.image")
                            ->store('products/variants', 'public');
                        $imageAdd[] = $variantPath;

                        $productUpadate->images()->create([
                            'product_variant_id' => $variant->id,
                            'image_path'         => $variantPath,
                            'is_primary'         => false,
                            'sort_order'         => 0,
                        ]);
                    }
                }
            }

        
            
            
        });
        if(!empty($imageDelete)){
            Storage::disk('public')->delete($imageDelete);
        }
        try {
            $updatedProduct = Product::with('category:id,name')->find($id);
            if ($updatedProduct) {
                app(RagService::class)->indexProduct($updatedProduct);
            }
        } catch (\Throwable $e) {
            logger()->warning('Auto index product failed on update', [
                'product_id' => $id,
                'message' => $e->getMessage(),
            ]);
        }
        return Response([
            'success' => true,
            'message'=> 'Thành công',
        ]);
        } catch (\Throwable $e) {
            if (!empty($imageAdd)) {
                Storage::disk('public')->delete($imageAdd);
            }
            throw $e;
        }
    }
}
