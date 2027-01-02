<x-admin.admin-layout>
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-zinc-900">Quản lý Bộ sưu tập (BST)</h1>
                <p class="text-sm text-zinc-500 mt-1">Chọn template hiển thị, sản phẩm nổi bật và bật treo lên trang chủ.</p>
            </div>
            <a href="{{ route('admin.collections.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#18181B] text-white text-sm font-medium rounded-lg hover:bg-zinc-800 transition-colors">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Thêm BST mới</span>
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-lg flex items-center gap-2">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white border border-zinc-200 rounded-xl overflow-hidden shadow-sm">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-50 text-zinc-500 uppercase text-xs font-semibold border-b border-zinc-200">
                    <tr>
                        <th class="px-5 py-3.5">Bộ sưu tập</th>
                        <th class="px-5 py-3.5">Template</th>
                        <th class="px-5 py-3.5 text-center">Số SP</th>
                        <th class="px-5 py-3.5 text-center">Trạng thái</th>
                        <th class="px-5 py-3.5 text-center">Treo trang chủ</th>
                        <th class="px-5 py-3.5 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($collections as $collection)
                        <tr class="hover:bg-zinc-50/80 transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if ($collection->banner_image)
                                        <img src="{{ asset('storage/' . $collection->banner_image) }}"
                                             alt="{{ $collection->name }}"
                                             class="w-14 h-10 object-cover rounded-lg border border-zinc-200 shrink-0">
                                    @else
                                        <div class="w-14 h-10 bg-zinc-100 rounded-lg border border-zinc-200 flex items-center justify-center text-[10px] text-zinc-400 shrink-0">
                                            No img
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-zinc-900">{{ $collection->name }}</p>
                                        <p class="text-xs text-zinc-400">{{ $collection->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 text-xs font-medium bg-zinc-100 text-zinc-700 rounded-md">
                                    {{ \App\Models\Collection::TEMPLATES[$collection->template] ?? $collection->template }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center font-semibold text-zinc-800">
                                {{ $collection->products_count }}
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                @if ($collection->is_active)
                                    <span class="px-2.5 py-1 text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200/60 rounded-full">Đang bật</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-medium bg-zinc-100 text-zinc-600 rounded-full">Đang ẩn</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                @if ($collection->show_on_home)
                                    <span class="px-2.5 py-1 text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200/60 rounded-full">Đang treo</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200/60 rounded-full">Nháp</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                <a href="{{ route('admin.collections.builder', $collection) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium border border-purple-200 bg-purple-50 text-purple-700 rounded-lg hover:bg-purple-100 transition-colors">
                                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                                    <span>Thiết kế trang</span>
                                </a>
                                <a href="{{ route('admin.collections.preview', $collection) }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium border border-zinc-200 rounded-lg text-zinc-700 hover:bg-zinc-100 transition-colors">
                                    <i class="fa-regular fa-eye"></i>
                                    <span>Xem trước</span>
                                </a>
                                <a href="{{ route('admin.collections.edit', $collection) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium border border-blue-200 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                    <span>Sửa</span>
                                </a>
                                <form action="{{ route('admin.collections.destroy', $collection) }}"
                                      method="POST"
                                      class="inline-block"
                                      onsubmit="return confirm('Xóa bộ sưu tập này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium border border-red-200 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors">
                                        <i class="fa-regular fa-trash-can"></i>
                                        <span>Xóa</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-zinc-500 h-[500px]">
                                Chưa có bộ sưu tập nào. Hãy bấm <strong class="text-zinc-800">+ Thêm BST mới</strong>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $collections->links() }}
        </div>
    </div>
</x-admin.admin-layout>
