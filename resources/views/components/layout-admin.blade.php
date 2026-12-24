<x-app-layout>
    <x-slot name="header">
        <div class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="px-2 py-1 text-xs font-semibold bg-indigo-600 text-white rounded">ADMIN</span>
                <h1 class="text-lg font-semibold text-gray-800">{{ $title ?? 'Bảng điều khiển' }}</h1>
            </div>

            @auth
                <div class="flex items-center gap-4 text-sm">
                    <span class="text-gray-600">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800">
                            Đăng xuất
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </x-slot>

    <div class="flex min-h-[calc(100vh-8rem)] bg-gray-100">
        {{-- Sidebar Admin --}}
        <aside class="w-64 bg-gray-900 text-gray-200 p-4 space-y-2">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-800">
                Dashboard
            </a>
            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded hover:bg-gray-800">
                Hồ sơ cá nhân
            </a>
        </aside>

        {{-- Nội dung trang con --}}
        <div class="flex-1 p-6">
            {{ $slot }}
        </div>
    </div>
</x-app-layout>
