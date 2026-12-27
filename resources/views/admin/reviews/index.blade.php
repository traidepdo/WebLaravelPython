<x-admin.admin-layout>
    <div class="max-w-6xl mx-auto">

        {{-- 1. HEADER TRANG --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-zinc-900 tracking-tight">Quản lý đánh giá</h2>
                <p class="text-sm text-zinc-500 mt-1">Kiểm duyệt, ẩn/hiện hoặc xoá đánh giá sản phẩm từ khách hàng.</p>
            </div>
            <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-amber-50 border border-amber-200/80">
                <i class="fa-solid fa-star text-amber-500 text-lg"></i>
                <div>
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-amber-700">Điểm trung bình</p>
                    <p class="text-lg font-bold text-zinc-900 leading-tight">{{ number_format($avgRating ?? 0, 1) }} / 5.0</p>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- 2. TABS LỌC TRẠNG THÁI --}}
        @php
            $statusTabs = [
                'all'      => ['label' => 'Tất cả',           'count' => $counts['all'] ?? 0],
                'approved' => ['label' => 'Đang hiển thị',    'count' => $counts['approved'] ?? 0],
                'pending'  => ['label' => 'Đã ẩn / Chờ duyệt','count' => $counts['pending'] ?? 0],
            ];
        @endphp

        <div class="flex items-center gap-2 overflow-x-auto pb-2 mb-4">
            @foreach ($statusTabs as $key => $tabInfo)
                @php
                    $isActive = ($status ?? 'all') === $key;
                @endphp
                <a href="{{ route('admin.reviews.index', array_filter(['status' => $key, 'search' => $search ?: null, 'rating' => $rating !== 'all' ? $rating : null])) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-xs font-medium whitespace-nowrap border transition-all
                          {{ $isActive
                              ? 'bg-[#18181B] text-white border-[#18181B] shadow-sm'
                              : 'bg-white text-zinc-600 border-zinc-200 hover:bg-zinc-50 hover:text-zinc-900' }}">
                    <span>{{ $tabInfo['label'] }}</span>
                    <span class="px-1.5 py-0.5 rounded-md text-[11px] {{ $isActive ? 'bg-white/20 text-white' : 'bg-zinc-100 text-zinc-500' }}">
                        {{ $tabInfo['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        {{-- 3. THANH TÌM KIẾM & LỌC SỐ SAO --}}
        <div class="bg-white p-4 rounded-xl border border-zinc-200/80 shadow-sm mb-5">
            <form method="GET" action="{{ route('admin.reviews.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <input type="hidden" name="status" value="{{ $status ?? 'all' }}">

                <div class="sm:col-span-6 min-w-0">
                    <label for="search" class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                        Tìm kiếm
                    </label>
                    <input type="text" id="search" name="search" value="{{ $search ?? '' }}"
                           placeholder="Tên sản phẩm, tên khách hàng, email hoặc nội dung..."
                           class="w-full text-sm text-zinc-800 bg-zinc-50/70 placeholder-zinc-400 border border-zinc-200 rounded-lg px-3.5 py-2 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                </div>

                <div class="sm:col-span-3 min-w-0">
                    <label for="rating" class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                        Số sao
                    </label>
                    <select id="rating" name="rating"
                            class="w-full text-sm text-zinc-800 bg-zinc-50/70 border border-zinc-200 rounded-lg px-3.5 py-2 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none cursor-pointer">
                        <option value="all" {{ ($rating ?? 'all') === 'all' ? 'selected' : '' }}>Tất cả sao</option>
                        @for ($star = 5; $star >= 1; $star--)
                            <option value="{{ $star }}" {{ (string) ($rating ?? '') === (string) $star ? 'selected' : '' }}>
                                {{ $star }} sao
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="sm:col-span-3 flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-2 bg-[#18181B] hover:bg-zinc-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        <span>Lọc</span>
                    </button>
                    <a href="{{ route('admin.reviews.index') }}"
                       class="inline-flex items-center justify-center px-3.5 py-2 text-sm font-medium text-zinc-600 bg-white border border-zinc-200 hover:bg-zinc-100 rounded-lg transition-colors">
                        Đặt lại
                    </a>
                </div>
            </form>
        </div>

        {{-- 4. BẢNG DANH SÁCH ĐÁNH GIÁ --}}
        <div class="bg-white rounded-xl border border-zinc-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-zinc-50/80 border-b border-zinc-200/80 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                            <th class="px-5 py-3.5">Sản phẩm</th>
                            <th class="px-5 py-3.5">Khách hàng</th>
                            <th class="px-5 py-3.5">Đánh giá &amp; Nhận xét</th>
                            <th class="px-5 py-3.5">Trạng thái</th>
                            <th class="px-5 py-3.5">Ngày gửi</th>
                            <th class="px-5 py-3.5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 text-sm">
                        @forelse ($reviews as $review)
                            @php
                                $thumb = $review->product?->primaryImage?->image_path ?? null;
                                $thumbUrl = $thumb ? (str_starts_with($thumb, 'http') ? $thumb : asset('storage/' . $thumb)) : null;
                            @endphp
                            <tr class="hover:bg-zinc-50/60 transition-colors">
                                <td class="px-5 py-4 min-w-[200px]">
                                    <div class="flex items-center gap-3">
                                        @if ($thumbUrl)
                                            <img src="{{ $thumbUrl }}" alt="{{ $review->product?->name }}"
                                                 class="w-10 h-12 rounded-md object-cover border border-zinc-200 shrink-0">
                                        @else
                                            <div class="w-10 h-12 rounded-md bg-zinc-100 border border-zinc-200 flex items-center justify-center text-zinc-400 shrink-0">
                                                <i class="fa-regular fa-image"></i>
                                            </div>
                                        @endif
                                        <span class="font-medium text-zinc-900 line-clamp-2">
                                            {{ $review->product?->name ?? 'Sản phẩm đã xoá' }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-zinc-900">{{ $review->user?->name ?? 'Ẩn danh' }}</p>
                                    <p class="text-xs text-zinc-500">{{ $review->user?->email }}</p>
                                </td>

                                <td class="px-5 py-4 max-w-sm">
                                    <div class="flex items-center gap-0.5 mb-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fa-solid fa-star text-xs {{ $i <= $review->rating ? 'text-amber-400' : 'text-zinc-200' }}"></i>
                                        @endfor
                                        <span class="ml-1.5 text-xs font-semibold text-zinc-700">{{ $review->rating }}/5</span>
                                    </div>
                                    <p class="text-xs text-zinc-600 leading-relaxed">
                                        {{ $review->comment ?: 'Không có nhận xét.' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if ($review->is_approved)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Đang hiển thị
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-zinc-100 text-zinc-600 border border-zinc-200">
                                            Đã ẩn
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-xs text-zinc-500 whitespace-nowrap">
                                    {{ $review->created_at?->format('d/m/Y H:i') }}
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg text-xs font-medium border transition-colors
                                                           {{ $review->is_approved
                                                               ? 'border-zinc-200 text-zinc-700 hover:bg-zinc-100'
                                                               : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                                {{ $review->is_approved ? 'Ẩn' : 'Duyệt' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}"
                                              onsubmit="return confirm('Bạn có chắc muốn xoá đánh giá này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg text-xs font-medium border border-red-200 text-red-600 hover:bg-red-50 transition-colors">
                                                Xoá
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-zinc-400">
                                    <i class="fa-regular fa-star text-3xl mb-2 block"></i>
                                    <p class="text-sm">Chưa có đánh giá nào phù hợp.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($reviews->hasPages())
                <div class="px-5 py-4 border-t border-zinc-100">
                    {{ $reviews->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin.admin-layout>
