<x-admin.admin-layout>
    <div class="max-w-7xl w-full mx-auto space-y-6">

        {{-- Header --}}
        <div>
            <h1 class="text-2xl font-semibold text-zinc-900">Kho hàng</h1>
        </div>

        {{-- Lọc & tìm kiếm --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex items-center gap-2 overflow-x-auto">
                <a href="{{ route('admin.inventory.index', array_filter(['search' => $search])) }}"
                   class="px-3.5 py-1.5 rounded-lg text-sm font-medium whitespace-nowrap transition-colors
                          {{ ($filter ?? 'all') === 'all' ? 'bg-zinc-900 text-white' : 'bg-white/80 backdrop-blur-sm border border-zinc-200 text-zinc-600 hover:text-zinc-900' }}">
                    Tất cả
                </a>
                <a href="{{ route('admin.inventory.index', array_filter(['filter' => 'low_stock', 'search' => $search])) }}"
                   class="px-3.5 py-1.5 rounded-lg text-sm font-medium whitespace-nowrap transition-colors
                          {{ ($filter ?? '') === 'low_stock' ? 'bg-zinc-900 text-white' : 'bg-white/80 backdrop-blur-sm border border-zinc-200 text-zinc-600 hover:text-zinc-900' }}">
                    Sắp hết
                </a>
                <a href="{{ route('admin.inventory.index', array_filter(['filter' => 'out_of_stock', 'search' => $search])) }}"
                   class="px-3.5 py-1.5 rounded-lg text-sm font-medium whitespace-nowrap transition-colors
                          {{ ($filter ?? '') === 'out_of_stock' ? 'bg-zinc-900 text-white' : 'bg-white/80 backdrop-blur-sm border border-zinc-200 text-zinc-600 hover:text-zinc-900' }}">
                    Hết hàng
                </a>
            </div>

            <form method="GET" action="{{ route('admin.inventory.index') }}" class="flex items-center gap-2 w-full md:w-auto">
                <input type="hidden" name="filter" value="{{ $filter ?? 'all' }}">
                <input type="text" name="search" value="{{ $search ?? '' }}"
                       placeholder="Tìm sản phẩm, SKU..."
                       class="w-full md:w-64 px-3 py-1.5 bg-white border border-zinc-200 rounded-lg text-sm text-zinc-900 placeholder:text-zinc-400 focus:outline-none focus:border-zinc-900">
                <button type="submit"
                        class="px-4 py-1.5 bg-zinc-900 text-white rounded-lg text-sm font-medium hover:bg-zinc-800 transition-colors shrink-0">
                    Tìm
                </button>
            </form>
        </div>

        {{-- Lưới card sản phẩm (mặc định hiện 4 cái) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" id="inventory-grid">
            @forelse ($products as $product)
                @php
                    $thumb = $product->primaryImage?->image_path;
                    $thumbUrl = $thumb
                        ? (str_starts_with($thumb, 'http') ? $thumb : asset('storage/' . $thumb))
                        : null;

                    $totalStock = $product->variants->sum('stock');
                    $outCount   = $product->variants->where('stock', 0)->count();
                    $lowCount   = $product->variants->where('stock', '>', 0)->where('stock', '<=', 5)->count();
                @endphp

                <a href="{{ route('admin.inventory.show', $product) }}"
                    class="inventory-card {{ $loop->index >= 4 ? 'hidden' : '' }} rounded-xl overflow-hidden flex flex-col hover:shadow-md transition-all"
                    style="background: rgba(255, 255, 255, 0.55); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);">

                    {{-- Khóa cứng chiều cao 190px để mọi card luôn bằng nhau --}}
                    <div class="relative bg-zinc-100 overflow-hidden shrink-0" style="height: 190px;">
                        @if ($thumbUrl)
                            <img src="{{ $thumbUrl }}" alt="{{ $product->name }}"
                                 onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                            <div class="hidden w-full h-full flex items-center justify-center text-zinc-400 text-xs">
                                Không có ảnh
                            </div>
                        @else
                            <div class="w-full h-full flex items-center justify-center text-zinc-400 text-xs">
                                Không có ảnh
                            </div>
                        @endif

                        {{-- Badge kính mờ không viền --}}
                        @if ($totalStock === 0)
                            <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/75 backdrop-blur-md text-white">
                                Hết hàng
                            </span>
                        @elseif ($outCount > 0)
                            <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-500/75 backdrop-blur-md text-white">
                                {{ $outCount }} hết
                            </span>
                        @elseif ($lowCount > 0)
                            <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-500/75 backdrop-blur-md text-white">
                                {{ $lowCount }} sắp hết
                            </span>
                        @else
                            <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-500/75 backdrop-blur-md text-white">
                                Còn hàng
                            </span>
                        @endif
                    </div>

                    <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-semibold text-zinc-900 line-clamp-1">{{ $product->name }}</h3>
                            <p class="text-xs text-zinc-500 mt-0.5 truncate">{{ $product->sku ?: '-' }}</p>
                        </div>

                        <div class="flex items-center justify-between pt-3 border-t border-zinc-100 text-xs text-zinc-600">
                            <span>{{ $product->variants->count() }} biến thể</span>
                            <span class="font-semibold {{ $totalStock === 0 ? 'text-red-600' : 'text-emerald-700' }}">
                                {{ $totalStock }} sp
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full bg-white border border-zinc-200 rounded-xl py-12 text-center text-sm text-zinc-500">
                    Không có sản phẩm nào.
                </div>
            @endforelse
        </div>

        {{-- Nút Xem thêm --}}
        @if ($products->count() > 4)
            <div class="flex justify-center">
                <button type="button" id="load-more-btn"
                        class="px-5 py-2 rounded-lg bg-zinc-100/80 backdrop-blur-sm text-sm font-medium text-zinc-800 hover:bg-zinc-200/80 transition-colors">
                    Xem thêm
                </button>
            </div>
        @endif

        {{-- Bảng danh sách chi tiết --}}
        <div class="bg-white border border-zinc-200 rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-200 flex items-center justify-between">
                <h2 class="text-base font-semibold text-zinc-900">Danh sách chi tiết tồn kho</h2>
                <span class="text-xs text-zinc-500">Tổng cộng {{ $products->total() }} sản phẩm</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-zinc-50 border-b border-zinc-200 text-xs font-medium text-zinc-600">
                            <th class="py-3.5 px-6">Sản phẩm</th>
                            <th class="py-3.5 px-6">SKU</th>
                            <th class="py-3.5 px-6 text-right">Số biến thể</th>
                            <th class="py-3.5 px-6 text-right">Tổng tồn</th>
                            <th class="py-3.5 px-6">Trạng thái</th>
                            <th class="py-3.5 px-6 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 text-sm">
                        @forelse ($products as $product)
                            @php
                                $totalStock = $product->variants->sum('stock');
                                $outCount   = $product->variants->where('stock', 0)->count();
                                $lowCount   = $product->variants->where('stock', '>', 0)->where('stock', '<=', 5)->count();
                            @endphp
                            <tr class="hover:bg-zinc-50 transition-colors">
                                <td class="py-3.5 px-6 font-semibold text-zinc-900">{{ $product->name }}</td>
                                <td class="py-3.5 px-6 text-zinc-500 font-mono text-xs">{{ $product->sku ?: '-' }}</td>
                                <td class="py-3.5 px-6 text-right text-zinc-800">{{ $product->variants->count() }}</td>
                                <td class="py-3.5 px-6 text-right font-semibold {{ $totalStock === 0 ? 'text-red-600' : 'text-emerald-700' }}">{{ $totalStock }}</td>
                                <td class="py-3.5 px-6">
                                    @if ($totalStock === 0)
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100/80 text-red-700">Hết hàng</span>
                                    @elseif ($outCount > 0)
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100/80 text-red-700">{{ $outCount }} hết</span>
                                    @elseif ($lowCount > 0)
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100/80 text-amber-800">{{ $lowCount }} sắp hết</span>
                                    @else
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100/80 backdrop-blur-sm text-emerald-700">Còn hàng</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-6 text-right">
                                    <a href="{{ route('admin.inventory.show', $product) }}" class="text-xs font-medium text-zinc-900 hover:underline">
                                        Chi tiết
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 px-6 text-center text-zinc-400">Chưa có dữ liệu tồn kho.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="px-6 py-3.5 border-t border-zinc-200 bg-zinc-50/50">
                    {{ $products->links() }}
                </div>
            @endif
        </div>

    </div>

    <script>
        const loadMoreBtn = document.getElementById('load-more-btn');
        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', () => {
                const hiddenCards = Array.from(document.querySelectorAll('.inventory-card.hidden'));
                hiddenCards.slice(0, 4).forEach(card => card.classList.remove('hidden'));

                if (document.querySelectorAll('.inventory-card.hidden').length === 0) {
                    loadMoreBtn.classList.add('hidden');
                }
            });
        }
    </script>
</x-admin.admin-layout>
