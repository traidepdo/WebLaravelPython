<x-admin.admin-layout>
    <div class="max-w-6xl mx-auto">

        {{-- 1. HEADER TRANG --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-zinc-900 tracking-tight">Quản lý người dùng</h2>
                <p class="text-sm text-zinc-500 mt-1">Xem danh sách tài khoản, phân quyền vai trò và quản lý người dùng.</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="px-4 py-2 rounded-xl bg-zinc-100 border border-zinc-200/80">
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-zinc-500">Tổng User</p>
                    <p class="text-lg font-bold text-zinc-900 leading-tight">{{ $totalUsers ?? 0 }}</p>
                </div>
                <div class="px-4 py-2 rounded-xl bg-emerald-50 border border-emerald-200/80">
                    <p class="text-[11px] uppercase tracking-wider font-semibold text-emerald-700">Admin</p>
                    <p class="text-lg font-bold text-emerald-800 leading-tight">{{ $totalAdmins ?? 0 }}</p>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-red-600"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- 2. THANH TÌM KIẾM & LỌC VAI TRÒ --}}
        <div class="bg-white p-4 rounded-xl border border-zinc-200/80 shadow-sm mb-5">
            <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-6 min-w-0">
                    <label for="search" class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                        Tìm kiếm
                    </label>
                    <input type="text" id="search" name="search" value="{{ $search ?? '' }}"
                           placeholder="Tên, email hoặc số điện thoại..."
                           class="w-full text-sm text-zinc-800 bg-zinc-50/70 placeholder-zinc-400 border border-zinc-200 rounded-lg px-3.5 py-2 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                </div>

                <div class="sm:col-span-3 min-w-0">
                    <label for="role" class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                        Vai trò
                    </label>
                    <select id="role" name="role"
                            class="w-full text-sm text-zinc-800 bg-zinc-50/70 border border-zinc-200 rounded-lg px-3.5 py-2 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none cursor-pointer">
                        <option value="all" {{ ($roleFilter ?? 'all') === 'all' ? 'selected' : '' }}>Tất cả vai trò</option>
                        @foreach ($roles as $r)
                            <option value="{{ $r->name }}" {{ ($roleFilter ?? '') === $r->name ? 'selected' : '' }}>
                                {{ ucfirst($r->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-3 flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-2 bg-[#18181B] hover:bg-zinc-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        <span>Lọc</span>
                    </button>
                    <a href="{{ route('admin.users.index') }}"
                       class="inline-flex items-center justify-center px-3.5 py-2 text-sm font-medium text-zinc-600 bg-white border border-zinc-200 hover:bg-zinc-100 rounded-lg transition-colors">
                        Đặt lại
                    </a>
                </div>
            </form>
        </div>

        {{-- 3. BẢNG DANH SÁCH NGƯỜI DÙNG --}}
        <div class="bg-white rounded-xl border border-zinc-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-zinc-50/80 border-b border-zinc-200/80 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                            <th class="px-5 py-3.5">Người dùng</th>
                            <th class="px-5 py-3.5">Liên hệ</th>
                            <th class="px-5 py-3.5">Đơn hàng</th>
                            <th class="px-5 py-3.5">Phân quyền</th>
                            <th class="px-5 py-3.5">Ngày tạo</th>
                            <th class="px-5 py-3.5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 text-sm">
                        @forelse ($users as $u)
                            @php
                                $userRoleIds = $u->roles->pluck('id')->all();
                                $avatarUrl = $u->avatar
                                    ? asset('storage/' . $u->avatar)
                                    : 'https://ui-avatars.com/api/?name=' . urlencode($u->name) . '&background=18181B&color=ffffff';
                            @endphp
                            <tr class="hover:bg-zinc-50/60 transition-colors">
                                <td class="px-5 py-4 min-w-[200px]">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $avatarUrl }}" alt="{{ $u->name }}"
                                             class="w-9 h-9 rounded-full object-cover border border-zinc-200 shrink-0">
                                        <div class="min-w-0">
                                            <p class="font-medium text-zinc-900 truncate">
                                                {{ $u->name }}
                                                @if ($u->id === auth()->id())
                                                    <span class="ml-1 text-[10px] font-semibold uppercase px-1.5 py-0.5 rounded bg-zinc-200 text-zinc-700">Bạn</span>
                                                @endif
                                            </p>
                                            <p class="text-xs text-zinc-500">ID: #{{ $u->id }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="text-xs text-zinc-800">{{ $u->email }}</p>
                                    <p class="text-xs text-zinc-500 mt-0.5">{{ $u->phone ?: 'Chưa cập nhật SĐT' }}</p>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-zinc-100 text-zinc-700">
                                        {{ $u->orders_count }} đơn
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <form method="POST" action="{{ route('admin.users.update-roles', $u) }}" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        @foreach ($roles as $role)
                                            <label class="inline-flex items-center gap-1.5 px-2 py-1 rounded border border-zinc-200 bg-zinc-50 text-xs text-zinc-700 cursor-pointer hover:border-zinc-400">
                                                <input type="checkbox"
                                                       name="roles[]"
                                                       value="{{ $role->id }}"
                                                       {{ in_array($role->id, $userRoleIds, true) ? 'checked' : '' }}
                                                       class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                                                <span>{{ ucfirst($role->name) }}</span>
                                            </label>
                                        @endforeach
                                        <button type="submit"
                                                class="px-2.5 py-1 rounded bg-[#18181B] hover:bg-zinc-800 text-white text-xs font-medium transition-colors">
                                            Lưu
                                        </button>
                                    </form>
                                </td>

                                <td class="px-5 py-4 text-xs text-zinc-500 whitespace-nowrap">
                                    {{ $u->created_at?->format('d/m/Y H:i') }}
                                </td>

                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    @if ($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                                              onsubmit="return confirm('Bạn có chắc muốn xoá người dùng này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg text-xs font-medium border border-red-200 text-red-600 hover:bg-red-50 transition-colors">
                                                Xoá
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-zinc-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-zinc-400">
                                    <i class="fa-solid fa-user-group text-3xl mb-2 block"></i>
                                    <p class="text-sm">Chưa có người dùng nào phù hợp.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="px-5 py-4 border-t border-zinc-100">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin.admin-layout>
