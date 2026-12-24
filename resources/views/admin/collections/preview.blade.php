<x-admin.admin-layout>
    <div class="bg-[#18181B] text-white text-xs py-3 px-4 rounded-xl mb-6 flex flex-wrap items-center justify-between gap-2">
        <span>
            <i class="fa-regular fa-eye mr-1.5 text-emerald-400"></i>
            Đang xem trước BST: <strong>{{ $collection->name }}</strong>
            — Template: <code class="bg-zinc-800 px-1.5 py-0.5 rounded">{{ $collection->template }}</code>
            — Trạng thái Home: <strong>{{ $collection->show_on_home ? 'Đang treo' : 'Nháp (chưa treo)' }}</strong>
        </span>
        <a href="{{ route('admin.collections.edit', $collection) }}" class="underline text-zinc-300 hover:text-white">
            Quay lại chỉnh sửa
        </a>
    </div>

    <div class="bg-white border border-zinc-200 rounded-xl overflow-hidden">
        @includeIf('components.user.collections.' . $collection->template, [
            'collection' => $collection,
        ])
    </div>
</x-admin.admin-layout>
