<x-admin.admin-layout>
    <div class="max-w-7xl mx-auto space-y-6">

        {{-- 1. HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-zinc-900 tracking-tight">Quản lý sản phẩm</h2>
                <p class="text-sm text-zinc-500 mt-1">Thống kê bán hàng, đánh giá và xem/chỉnh sửa toàn bộ thông tin sản phẩm &amp; biến thể.</p>
            </div>
            <a href="{{ route('admin.create-product') }}"
               class="inline-flex items-center justify-center gap-2 bg-[#18181B] hover:bg-zinc-800 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors shrink-0">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Thêm sản phẩm</span>
            </a>
        </div>

        {{-- 2. KPI SUMMARY CARDS --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl border border-zinc-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500">Tổng sản phẩm</span>
                    <span class="w-8 h-8 rounded-lg bg-zinc-100 text-zinc-600 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </span>
                </div>
                <p class="text-2xl font-bold text-zinc-900">{{ number_format($stats['total_products'] ?? 0) }}</p>
                <p class="text-xs text-zinc-500 mt-1">{{ $stats['active_products'] ?? 0 }} đang hiển thị</p>
            </div>

            <div class="bg-white p-4 rounded-xl border border-zinc-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500">Tổng đã bán</span>
                    <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-chart-column"></i>
                    </span>
                </div>
                <p class="text-2xl font-bold text-zinc-900">{{ number_format($stats['total_sold'] ?? 0) }}</p>
                <p class="text-xs text-emerald-600 mt-1">Từ toàn bộ sản phẩm</p>
            </div>

            <div class="bg-white p-4 rounded-xl border border-zinc-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500">Tồn kho biến thể</span>
                    <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </span>
                </div>
                <p class="text-2xl font-bold text-zinc-900">{{ number_format($stats['total_stock'] ?? 0) }}</p>
                <p class="text-xs {{ ($stats['low_stock'] ?? 0) > 0 ? 'text-amber-600' : 'text-zinc-500' }} mt-1">
                    {{ $stats['low_stock'] ?? 0 }} biến thể sắp hết (&le; 5)
                </p>
            </div>

            <div class="bg-white p-4 rounded-xl border border-zinc-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500">Đánh giá TB</span>
                    <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-star"></i>
                    </span>
                </div>
                <p class="text-2xl font-bold text-zinc-900">{{ number_format($stats['avg_rating'] ?? 0, 1) }} <span class="text-sm font-medium text-zinc-400">/ 5.0</span></p>
                <p class="text-xs text-zinc-500 mt-1">{{ number_format($stats['total_reviews'] ?? 0) }} lượt đánh giá</p>
            </div>
        </div>

        {{-- 3. HISTOGRAM SẢN PHẨM BÁN CHẠY & PHÂN BỔ ĐÁNH GIÁ --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            {{-- Histogram sản phẩm mua nhiều nhất --}}
            <div class="lg:col-span-8 bg-white p-5 rounded-xl border border-zinc-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-zinc-900">Biểu đồ sản phẩm được mua nhiều nhất</h3>
                        <p class="text-xs text-zinc-500 mt-0.5">Top 8 sản phẩm theo số lượng đã bán (sold_count)</p>
                    </div>
                    <span class="text-[11px] font-medium px-2.5 py-1 rounded-md bg-zinc-100 text-zinc-600">Histogram</span>
                </div>

                @php
                    $maxSold = max(1, (int) $topSoldProducts->max('sold_count'));
                @endphp

                @if ($topSoldProducts->isNotEmpty())
                    <div class="h-52 flex items-end gap-3 pt-4 pb-2 border-b border-zinc-100 overflow-x-auto">
                        @foreach ($topSoldProducts as $item)
                            @php
                                $sold = (int) $item->sold_count;
                                $heightPercent = $sold > 0 ? max(8, round(($sold / $maxSold) * 100)) : 3;
                            @endphp
                            <div class="flex-1 min-w-[60px] flex flex-col items-center justify-end h-full group" title="{{ $item->name }}: {{ $sold }} lượt bán">
                                <span class="text-[11px] font-semibold text-zinc-700 mb-1.5">{{ $sold }}</span>
                                <div class="w-full max-w-[44px] rounded-t-md transition-all duration-300 {{ $sold > 0 ? 'bg-[#18181B] group-hover:bg-emerald-600' : 'bg-zinc-200' }}"
                                     style="height: {{ $heightPercent }}%;"></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex gap-3 mt-2 overflow-x-auto">
                        @foreach ($topSoldProducts as $item)
                            <div class="flex-1 min-w-[60px] text-center">
                                <p class="text-[11px] text-zinc-500 truncate" title="{{ $item->name }}">{{ $item->name }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="h-44 flex items-center justify-center text-sm text-zinc-400">
                        Chưa có dữ liệu bán hàng.
                    </div>
                @endif
            </div>

            {{-- Phân bổ đánh giá sao --}}
            <div class="lg:col-span-4 bg-white p-5 rounded-xl border border-zinc-200/80 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-zinc-900">Phân bổ đánh giá</h3>
                            <p class="text-xs text-zinc-500 mt-0.5">Tổng {{ number_format($stats['total_reviews'] ?? 0) }} đánh giá</p>
                        </div>
                        <a href="{{ route('admin.reviews.index') }}" class="text-xs font-medium text-zinc-600 hover:text-zinc-900 underline">
                            Xem tất cả
                        </a>
                    </div>

                    @php
                        $totalRev = max(1, (int) ($stats['total_reviews'] ?? 0));
                    @endphp
                    <div class="space-y-3">
                        @foreach ($ratingBreakdown as $star => $count)
                            @php
                                $pct = ($stats['total_reviews'] ?? 0) > 0 ? round(($count / $totalRev) * 100) : 0;
                            @endphp
                            <div class="flex items-center gap-3 text-xs">
                                <span class="w-10 font-medium text-zinc-700 flex items-center gap-1 shrink-0">
                                    {{ $star }} <i class="fa-solid fa-star text-amber-400 text-[10px]"></i>
                                </span>
                                <div class="flex-1 h-2.5 bg-zinc-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-amber-400 rounded-full transition-all duration-300" style="width: {{ $pct }}%;"></div>
                                </div>
                                <span class="w-12 text-right text-zinc-500 shrink-0">{{ $count }} ({{ $pct }}%)</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-5 pt-4 border-t border-zinc-100 flex items-center justify-between text-xs text-zinc-500">
                    <span>Điểm trung bình hệ thống</span>
                    <span class="font-bold text-zinc-900">{{ number_format($stats['avg_rating'] ?? 0, 1) }} / 5.0 ★</span>
                </div>
            </div>
        </div>

        {{-- 4. BỘ LỌC TÌM KIẾM --}}
        <div class="bg-white p-4 rounded-xl border border-zinc-200/80 shadow-sm">
            <form method="GET" action="{{ route('admin.product') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-6">
                    <label for="search-name" class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">Tên sản phẩm</label>
                    <input type="text" id="search-name" name="name" value="{{ request('name') }}"
                           placeholder="Nhập tên sản phẩm..."
                           class="w-full text-sm text-zinc-800 bg-zinc-50/70 placeholder-zinc-400 border border-zinc-200 rounded-lg px-3.5 py-2 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                </div>
                <div class="sm:col-span-3">
                    <label for="search-price" class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">Giá tối đa</label>
                    <input type="number" id="search-price" name="price" value="{{ request('price') }}" min="0"
                           placeholder="VD: 500000"
                           class="w-full text-sm text-zinc-800 bg-zinc-50/70 placeholder-zinc-400 border border-zinc-200 rounded-lg px-3.5 py-2 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                </div>
                <div class="sm:col-span-3 flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-2 bg-[#18181B] hover:bg-zinc-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        <span>Lọc</span>
                    </button>
                    <a href="{{ route('admin.product') }}"
                       class="inline-flex items-center justify-center px-3.5 py-2 text-sm font-medium text-zinc-600 bg-white border border-zinc-200 hover:bg-zinc-100 rounded-lg transition-colors">
                        Đặt lại
                    </a>
                </div>
            </form>
        </div>

        {{-- 5. BẢNG DANH SÁCH SẢN PHẨM (CLICK ĐỂ MỞ RỘNG CHI TIẾT + BIẾN THỂ) --}}
        <div class="bg-white rounded-xl border border-zinc-200/80 shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-zinc-100 flex items-center justify-between">
                <p class="text-xs text-zinc-500">
                    <i class="fa-regular fa-hand-pointer mr-1"></i>
                    Nhấn vào bất kỳ dòng sản phẩm nào để xem toàn bộ thông tin &amp; danh sách biến thể.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-zinc-50/80 border-b border-zinc-200/80 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                            <th class="px-4 py-3.5 w-10"></th>
                            <th class="px-4 py-3.5">Sản phẩm</th>
                            <th class="px-4 py-3.5">Danh mục</th>
                            <th class="px-4 py-3.5">Giá gốc / KM</th>
                            <th class="px-4 py-3.5 text-center">Đã bán</th>
                            <th class="px-4 py-3.5 text-center">Tồn kho</th>
                            <th class="px-4 py-3.5 text-center">Đánh giá</th>
                            <th class="px-4 py-3.5">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 text-sm">
                        @forelse ($products as $product)
                            @php
                                $imagePath = $product->primaryImage?->image_path;
                                $imageUrl = $imagePath
                                    ? (str_starts_with($imagePath, 'http') ? $imagePath : asset('storage/' . $imagePath))
                                    : null;
                                $avgStar = $product->reviews_avg_rating ? round((float) $product->reviews_avg_rating, 1) : 0;
                                $totalStock = (int) ($product->variants_sum_stock ?? 0);
                            @endphp

                            {{-- Dòng tóm tắt (Click để xổ chi tiết) --}}
                            <tr id="product-row-{{ $product->id }}"
                                class="product-toggle-row cursor-pointer hover:bg-zinc-50/80 transition-colors"
                                data-target="product-detail-{{ $product->id }}">
                                <td class="px-4 py-4 text-center text-zinc-400">
                                    <i class="fa-solid fa-chevron-right text-xs transition-transform duration-200 row-arrow"></i>
                                </td>
                                <td class="px-4 py-4 min-w-[240px]">
                                    <div class="flex items-center gap-3">
                                        @if ($imageUrl)
                                            <img src="{{ $imageUrl }}" alt="{{ $product->name }}"
                                                 class="w-12 h-14 rounded-lg object-cover border border-zinc-200 shrink-0">
                                        @else
                                            <div class="w-12 h-14 rounded-lg bg-zinc-100 border border-zinc-200 flex items-center justify-center text-zinc-400 shrink-0">
                                                <i class="fa-regular fa-image"></i>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-semibold text-zinc-900 truncate">{{ $product->name }}</p>
                                            <p class="text-xs text-zinc-500 mt-0.5">SKU: {{ $product->sku ?? '-' }} · {{ $product->variants->count() }} biến thể</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-xs text-zinc-600">
                                    {{ $product->category?->name ?? 'Chưa phân loại' }}
                                    @if ($product->brand?->name)
                                        <p class="text-zinc-400 mt-0.5">{{ $product->brand->name }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-xs">
                                    <p class="font-semibold text-zinc-900">{{ $product->base_price !== null ? number_format($product->base_price, 0, ',', '.') . ' đ' : '-' }}</p>
                                    @if ($product->sale_price !== null)
                                        <p class="text-emerald-600 font-medium mt-0.5">KM: {{ number_format($product->sale_price, 0, ',', '.') . ' đ' }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-center whitespace-nowrap">
                                    <span class="font-semibold text-zinc-800">{{ number_format($product->real_sold_count ?? $product->sold_count ?? 0) }}</span>
                                </td>
                                <td class="px-4 py-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium {{ $totalStock <= 5 ? 'bg-amber-50 text-amber-700' : 'bg-zinc-100 text-zinc-700' }}">
                                        {{ number_format($totalStock) }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-center whitespace-nowrap text-xs">
                                    @if ($product->reviews_count > 0)
                                        <span class="inline-flex items-center gap-1 font-semibold text-zinc-800">
                                            <i class="fa-solid fa-star text-amber-400 text-[11px]"></i>
                                            {{ $avgStar }}
                                        </span>
                                        <span class="text-zinc-400 block">({{ $product->reviews_count }})</span>
                                    @else
                                        <span class="text-zinc-400">Chưa có</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @if ($product->is_active)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Đang bán
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-zinc-100 text-zinc-600 border border-zinc-200">
                                            Đã ẩn
                                        </span>
                                    @endif
                                </td>
                            </tr>

                            {{-- Dòng chi tiết mở rộng (Thông tin đầy đủ + Biến thể + Edit / Delete) --}}
                            <tr id="product-detail-{{ $product->id }}" class="hidden bg-zinc-50/70">
                                <td colspan="8" class="px-6 py-5 border-t border-zinc-200/70">
                                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                                        {{-- Thông tin sản phẩm --}}
                                        <div class="lg:col-span-5 bg-white p-4 rounded-xl border border-zinc-200/80 space-y-3">
                                            <div class="flex items-start justify-between gap-2 pb-2 border-b border-zinc-100">
                                                <div>
                                                    <h4 class="text-sm font-bold text-zinc-900">Thông tin sản phẩm</h4>
                                                    <p class="text-[11px] text-zinc-500">Slug: {{ $product->slug }}</p>
                                                </div>
                                                @if ($product->is_featured)
                                                    <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-semibold uppercase">Nổi bật</span>
                                                @endif
                                            </div>

                                            <dl class="grid grid-cols-2 gap-x-4 gap-y-2 text-xs">
                                                <div>
                                                    <dt class="text-zinc-400">Mã SKU</dt>
                                                    <dd class="font-medium text-zinc-800">{{ $product->sku ?? '-' }}</dd>
                                                </div>
                                                <div>
                                                    <dt class="text-zinc-400">Lượt xem</dt>
                                                    <dd class="font-medium text-zinc-800">{{ number_format($product->views_count ?? 0) }}</dd>
                                                </div>
                                                <div>
                                                    <dt class="text-zinc-400">Danh mục</dt>
                                                    <dd class="font-medium text-zinc-800">{{ $product->category?->name ?? 'Chưa phân loại' }}</dd>
                                                </div>
                                                <div>
                                                    <dt class="text-zinc-400">Thương hiệu</dt>
                                                    <dd class="font-medium text-zinc-800">{{ $product->brand?->name ?? 'Không có' }}</dd>
                                                </div>
                                                <div>
                                                    <dt class="text-zinc-400">Chất liệu</dt>
                                                    <dd class="font-medium text-zinc-800">{{ $product->material ?: '-' }}</dd>
                                                </div>
                                                <div>
                                                    <dt class="text-zinc-400">Phom dáng</dt>
                                                    <dd class="font-medium text-zinc-800">{{ $product->fit ?: '-' }}</dd>
                                                </div>
                                                <div class="col-span-2">
                                                    <dt class="text-zinc-400">Phong cách / Dịp mặc</dt>
                                                    <dd class="font-medium text-zinc-800">{{ $product->style ?: '-' }}</dd>
                                                </div>
                                            </dl>

                                            @if ($product->care_instructions)
                                                <div class="pt-2 border-t border-zinc-100">
                                                    <p class="text-[11px] font-semibold uppercase text-zinc-400 mb-1">Hướng dẫn bảo quản</p>
                                                    <p class="text-xs text-zinc-600 leading-relaxed">{{ $product->care_instructions }}</p>
                                                </div>
                                            @endif

                                            @if ($product->short_description)
                                                <div class="pt-2 border-t border-zinc-100">
                                                    <p class="text-[11px] font-semibold uppercase text-zinc-400 mb-1">Mô tả ngắn</p>
                                                    <p class="text-xs text-zinc-600 leading-relaxed">{{ $product->short_description }}</p>
                                                </div>
                                            @endif

                                            {{-- Action Buttons --}}
                                            @php
                                                $editData = $product->only([
                                                    'id',
                                                    'name',
                                                    'sku',
                                                    'category_id',
                                                    'brand_id',
                                                    'base_price',
                                                    'sale_price',
                                                    'short_description',
                                                    'description',
                                                    'material',
                                                    'care_instructions',
                                                    'style',
                                                    'fit',
                                                    'meta_title',
                                                    'meta_description',
                                                    'is_active',
                                                    'is_featured',
                                                ]);
                                            @endphp
                                            <div class="pt-3 border-t border-zinc-100 flex items-center gap-2">
                                                <button type="button"
                                                        data-product="{{ json_encode($editData) }}"
                                                        onclick="openEditModal(JSON.parse(this.dataset.product))"
                                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#18181B] hover:bg-zinc-800 text-white text-xs font-medium transition-colors">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                    <span>Chỉnh sửa</span>
                                                </button>
                                                <button type="button"
                                                        onclick="deleteProduct({{ $product->id }})"
                                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 text-xs font-medium transition-colors">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                    <span>Xoá sản phẩm</span>
                                                </button>
                                            </div>
                                        </div>

                                        {{-- Danh sách biến thể --}}
                                        <div class="lg:col-span-7 bg-white p-4 rounded-xl border border-zinc-200/80">
                                            <div class="flex items-center justify-between mb-3 pb-2 border-b border-zinc-100">
                                                <h4 class="text-sm font-bold text-zinc-900">Biến thể ({{ $product->variants->count() }})</h4>
                                                <a href="{{ route('admin.inventory.show', $product) }}" class="text-xs text-zinc-600 hover:text-zinc-900 underline">
                                                    Quản lý kho
                                                </a>
                                            </div>

                                            @if ($product->variants->isNotEmpty())
                                                <div class="overflow-x-auto">
                                                    <table class="w-full text-left border-collapse text-xs">
                                                        <thead>
                                                            <tr class="text-[11px] uppercase tracking-wider text-zinc-400 border-b border-zinc-100">
                                                                <th class="pb-2 pr-3">Ảnh</th>
                                                                <th class="pb-2 pr-3">Màu</th>
                                                                <th class="pb-2 pr-3">Size</th>
                                                                <th class="pb-2 pr-3">Giá bán</th>
                                                                <th class="pb-2 pr-3 text-center">Tồn kho</th>
                                                                <th class="pb-2 text-right">Trạng thái</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="divide-y divide-zinc-100">
                                                            @foreach ($product->variants as $variant)
                                                                @php
                                                                    $vImg = $variant->imagevaraiant?->image_path;
                                                                    $vImgUrl = $vImg ? (str_starts_with($vImg, 'http') ? $vImg : asset('storage/' . $vImg)) : null;
                                                                @endphp
                                                                <tr>
                                                                    <td class="py-2 pr-3">
                                                                        @if ($vImgUrl)
                                                                            <img src="{{ $vImgUrl }}" alt="" class="w-8 h-10 rounded object-cover border border-zinc-200">
                                                                        @else
                                                                            <div class="w-8 h-10 rounded bg-zinc-100 border border-zinc-200 flex items-center justify-center text-zinc-300">
                                                                                <i class="fa-regular fa-image text-[10px]"></i>
                                                                            </div>
                                                                        @endif
                                                                    </td>
                                                                    <td class="py-2 pr-3">
                                                                        <span class="inline-flex items-center gap-1.5">
                                                                            @if ($variant->color)
                                                                                <span class="w-3.5 h-3.5 rounded-full border border-zinc-300 inline-block" style="background-color: {{ $variant->color }};"></span>
                                                                            @endif
                                                                            <span class="text-zinc-700">{{ $variant->color ?: '-' }}</span>
                                                                        </span>
                                                                    </td>
                                                                    <td class="py-2 pr-3 font-medium text-zinc-800">{{ $variant->size ?: '-' }}</td>
                                                                    <td class="py-2 pr-3 font-medium text-zinc-900">
                                                                        {{ number_format($variant->price ?? $product->base_price, 0, ',', '.') }} đ
                                                                    </td>
                                                                    <td class="py-2 pr-3 text-center">
                                                                        <span class="px-2 py-0.5 rounded font-semibold {{ $variant->stock <= 5 ? 'bg-amber-50 text-amber-700' : 'bg-zinc-100 text-zinc-700' }}">
                                                                            {{ $variant->stock }}
                                                                        </span>
                                                                    </td>
                                                                    <td class="py-2 text-right">
                                                                        <span class="text-[11px] font-medium {{ $variant->is_active ? 'text-emerald-600' : 'text-zinc-400' }}">
                                                                            {{ $variant->is_active ? 'Đang bán' : 'Ẩn' }}
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <p class="text-xs text-zinc-400 py-4 text-center">Sản phẩm này chưa có biến thể nào.</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-sm text-zinc-400">
                                    Chưa có sản phẩm nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($products, 'links') && $products->hasPages())
                <div class="px-5 py-4 border-t border-zinc-100">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- MODAL CHỈNH SỬA SẢN PHẨM TRỰC TIẾP (THAY CHO TRANG EDIT RIÊNG) --}}
    <div id="editProductModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="bg-white w-full max-w-2xl rounded-xl shadow-2xl border border-zinc-200 overflow-hidden max-h-[90vh] flex flex-col">
            <div class="px-6 py-4 border-b border-zinc-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-zinc-900">Chỉnh sửa sản phẩm</h3>
                    <p class="text-xs text-zinc-500">Cập nhật trực tiếp không cần rời khỏi trang danh sách.</p>
                </div>
                <button type="button" onclick="closeEditModal()" class="text-zinc-400 hover:text-zinc-800 p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form id="editProductForm" class="p-6 space-y-4 overflow-y-auto">
                <input type="hidden" id="edit-id">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 mb-1">Tên sản phẩm</label>
                        <input type="text" id="edit-name" required
                               class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 mb-1">Mã SKU</label>
                        <input type="text" id="edit-sku"
                               class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 mb-1">Danh mục</label>
                        <select id="edit-category" required
                                class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 mb-1">Thương hiệu</label>
                        <select id="edit-brand"
                                class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                            <option value="">-- Không có --</option>
                            @foreach ($brands as $b)
                                <option value="{{ $b->id }}">{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 mb-1">Giá gốc (VNĐ)</label>
                        <input type="number" id="edit-base-price" min="0" step="0.01" required
                               class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 mb-1">Giá khuyến mãi (VNĐ)</label>
                        <input type="number" id="edit-sale-price" min="0" step="0.01"
                               class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-600 mb-1">Mô tả ngắn</label>
                    <textarea id="edit-short-desc" rows="2"
                              class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-600 mb-1">Mô tả chi tiết</label>
                    <textarea id="edit-desc" rows="4"
                              class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none"></textarea>
                </div>

                <div class="pt-3 border-t border-zinc-100 space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-zinc-500">Chất liệu, Bảo quản &amp; Gợi ý ngữ nghĩa (RAG)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-600 mb-1">Chất liệu (Material)</label>
                            <input type="text" id="edit-material" maxlength="255"
                                   placeholder="VD: Lụa tơ tằm 100%, Len cấu trúc..."
                                   class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-600 mb-1">Phom dáng (Fit)</label>
                            <input type="text" id="edit-fit" maxlength="100"
                                   placeholder="VD: slim-fit, oversized, suông nhẹ"
                                   class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 mb-1">Phong cách / Dịp mặc (Style / Occasion)</label>
                        <input type="text" id="edit-style" maxlength="255"
                               placeholder="VD: tối giản, đi tiệc, công sở, mặc Tết"
                               class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 mb-1">Hướng dẫn bảo quản (Care Instructions)</label>
                        <textarea id="edit-care-instructions" rows="2"
                                  placeholder="VD: Giặt tay nhẹ, không tẩy, ủi ở nhiệt độ thấp..."
                                  class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none"></textarea>
                    </div>
                </div>

                <div class="pt-3 border-t border-zinc-100 space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-zinc-500">Thông tin SEO</p>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 mb-1">Meta Title</label>
                        <input type="text" id="edit-meta-title" maxlength="255"
                               placeholder="Tiêu đề hiển thị trên Google..."
                               class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 mb-1">Meta Description</label>
                        <textarea id="edit-meta-desc" rows="2" maxlength="500"
                                  placeholder="Mô tả ngắn gọn chuẩn SEO (tối đa 500 ký tự)..."
                                  class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none"></textarea>
                    </div>
                </div>

                <div class="flex items-center gap-6 pt-1">
                    <label class="inline-flex items-center gap-2 text-sm text-zinc-700 cursor-pointer">
                        <input type="checkbox" id="edit-is-active" class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                        <span>Đang hiển thị</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm text-zinc-700 cursor-pointer">
                        <input type="checkbox" id="edit-is-featured" class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                        <span>Sản phẩm nổi bật</span>
                    </label>
                </div>

                <div class="pt-4 border-t border-zinc-100 flex justify-end gap-2">
                    <button type="button" onclick="closeEditModal()"
                            class="px-4 py-2 text-sm font-medium text-zinc-600 border border-zinc-200 rounded-lg hover:bg-zinc-50">
                        Hủy
                    </button>
                    <button type="submit" id="btn-save-edit"
                            class="px-5 py-2 text-sm font-medium text-white bg-[#18181B] hover:bg-zinc-800 rounded-lg transition-colors">
                        Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/api.js') }}"></script>
    <script>
        // Toggle accordion chi tiết sản phẩm khi nhấn vào dòng
        document.querySelectorAll('.product-toggle-row').forEach((row) => {
            row.addEventListener('click', () => {
                const targetId = row.dataset.target;
                const detailRow = document.getElementById(targetId);
                const arrow = row.querySelector('.row-arrow');
                if (!detailRow) return;

                const isHidden = detailRow.classList.contains('hidden');
                detailRow.classList.toggle('hidden', !isHidden);
                arrow?.classList.toggle('rotate-90', isHidden);
                row.classList.toggle('bg-zinc-50', isHidden);
            });
        });

        async function deleteProduct(id) {
            if (!confirm('Bạn có chắc muốn xóa sản phẩm này?')) return;
            const res = await api(`/admin/product/${id}`, 'DELETE');

            if (res.success || res.ok) {
                document.getElementById(`product-row-${id}`)?.remove();
                document.getElementById(`product-detail-${id}`)?.remove();
            } else {
                alert(`Không thể xoá được lỗi: ${res.message}`);
            }
        }

        const editModal = document.getElementById('editProductModal');
        const editForm = document.getElementById('editProductForm');
        const saveEditBtn = document.getElementById('btn-save-edit');

        function openEditModal(product) {
            document.getElementById('edit-id').value = product.id;
            document.getElementById('edit-name').value = product.name ?? '';
            document.getElementById('edit-sku').value = product.sku ?? '';
            document.getElementById('edit-category').value = product.category_id ?? '';
            document.getElementById('edit-brand').value = product.brand_id ?? '';
            document.getElementById('edit-base-price').value = product.base_price ?? '';
            document.getElementById('edit-sale-price').value = product.sale_price ?? '';
            document.getElementById('edit-short-desc').value = product.short_description ?? '';
            document.getElementById('edit-desc').value = product.description ?? '';
            document.getElementById('edit-material').value = product.material ?? '';
            document.getElementById('edit-fit').value = product.fit ?? '';
            document.getElementById('edit-style').value = product.style ?? '';
            document.getElementById('edit-care-instructions').value = product.care_instructions ?? '';
            document.getElementById('edit-meta-title').value = product.meta_title ?? '';
            document.getElementById('edit-meta-desc').value = product.meta_description ?? '';
            document.getElementById('edit-is-active').checked = Boolean(product.is_active);
            document.getElementById('edit-is-featured').checked = Boolean(product.is_featured);

            editModal.classList.remove('hidden');
            editModal.classList.add('flex');
        }

        function closeEditModal() {
            editModal.classList.add('hidden');
            editModal.classList.remove('flex');
        }

        editModal?.addEventListener('click', (e) => {
            if (e.target === editModal) closeEditModal();
        });

        editForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('edit-id').value;
            const salePriceVal = document.getElementById('edit-sale-price').value;

            const payload = {
                name: document.getElementById('edit-name').value.trim(),
                sku: document.getElementById('edit-sku').value.trim(),
                category_id: Number(document.getElementById('edit-category').value),
                brand_id: document.getElementById('edit-brand').value ? Number(document.getElementById('edit-brand').value) : null,
                base_price: Number(document.getElementById('edit-base-price').value),
                sale_price: salePriceVal !== '' ? Number(salePriceVal) : null,
                short_description: document.getElementById('edit-short-desc').value.trim() || null,
                description: document.getElementById('edit-desc').value.trim() || null,
                material: document.getElementById('edit-material').value.trim() || null,
                fit: document.getElementById('edit-fit').value.trim() || null,
                style: document.getElementById('edit-style').value.trim() || null,
                care_instructions: document.getElementById('edit-care-instructions').value.trim() || null,
                meta_title: document.getElementById('edit-meta-title').value.trim() || null,
                meta_description: document.getElementById('edit-meta-desc').value.trim() || null,
                is_active: document.getElementById('edit-is-active').checked ? 1 : 0,
                is_featured: document.getElementById('edit-is-featured').checked ? 1 : 0,
            };

            saveEditBtn.disabled = true;
            saveEditBtn.textContent = 'Đang lưu...';

            const res = await api(`/admin/product/${id}`, 'PUT', payload);

            saveEditBtn.disabled = false;
            saveEditBtn.textContent = 'Lưu thay đổi';

            if (!res.success) {
                alert(res.message || 'Không thể cập nhật sản phẩm.');
                return;
            }

            window.location.reload();
        });
    </script>
</x-admin.admin-layout>
