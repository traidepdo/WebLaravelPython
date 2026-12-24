<x-app-layout>
    <x-slot name="header">
        <div x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 gap-6">
                    {{-- Logo --}}
                    <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-gray-900 shrink-0">
                        ShopThoiTrang
                    </a>

                    {{-- Menu chính (Desktop & Tablet) --}}
                    <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-600">
                        <a href="{{ route('home') }}" class="hover:text-gray-900 transition">Trang chủ</a>
                        <a href="{{ route('home') }}" class="hover:text-gray-900 transition">Sản phẩm mới</a>
                        <a href="{{ route('home') }}" class="hover:text-gray-900 transition">Về chúng tôi</a>
                    </nav>

                    {{-- Tìm kiếm + Giỏ hàng + Tài khoản --}}
                    <div class="flex items-center gap-4">
                        <form action="/tim-kiem" method="GET"
                            class="hidden lg:flex items-center bg-gray-100 rounded-full px-3.5 py-1.5 w-64 focus-within:ring-2 focus-within:ring-gray-900/15">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm sản phẩm..."
                                class="bg-transparent border-none text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-0 w-full p-0">
                            <button type="submit" class="text-gray-500 hover:text-gray-900 ml-2">
                                <i class="fa-solid fa-magnifying-glass text-sm"></i>
                            </button>
                        </form>

                        {{-- Giỏ hàng --}}
                        <a href="{{ route('user.view.cart') }}"
                            class="relative p-2 text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-full transition"
                            title="Giỏ hàng">
                            <i class="fa-solid fa-cart-shopping text-lg"></i>
                            <span id="cart-count"
                                  class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 flex items-center justify-center rounded-full bg-gray-900 text-white text-[10px] font-semibold leading-none">
                                {{ $cartCount ?? 0 }}
                            </span>
                        </a>

                        @auth
                            {{-- Dropdown Tài khoản (Desktop) --}}
                            <div class="hidden sm:block relative pl-3 border-l border-gray-200 text-sm" id="user-dropdown-wrapper">
                                <button type="button"
                                        id="user-dropdown-btn"
                                        class="flex items-center gap-2 font-medium text-gray-800 hover:text-gray-900 focus:outline-none">
                                    <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=000000&color=ffffff' }}"
                                         alt="{{ Auth::user()->name }}"
                                         class="w-7 h-7 rounded-full object-cover border border-gray-200">
                                    <span>{{ Auth::user()->name }}</span>
                                    <i class="fa-solid fa-chevron-down text-[10px] text-gray-500 transition-transform" id="user-dropdown-arrow"></i>
                                </button>

                                <div id="user-dropdown-menu"
                                     class="hidden absolute right-0 mt-3 w-56 bg-white border border-gray-200 rounded-lg shadow-lg py-1.5 z-50">
                                    <div class="px-4 py-2 border-b border-gray-100">
                                        <p class="text-xs font-semibold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                        <p class="text-[11px] text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                    </div>

                                    <a href="{{ route('user.profile.get') }}"
                                       class="flex items-center gap-2.5 px-4 py-2 text-xs text-gray-700 hover:bg-gray-50 hover:text-black transition-colors">
                                        <i class="fa-regular fa-user w-4 text-center"></i>
                                        <span>Thông tin tài khoản</span>
                                    </a>

                                    <a href="{{ route('user.addresses.index') }}"
                                       class="flex items-center gap-2.5 px-4 py-2 text-xs text-gray-700 hover:bg-gray-50 hover:text-black transition-colors">
                                        <i class="fa-solid fa-location-dot w-4 text-center"></i>
                                        <span>Sổ địa chỉ giao hàng</span>
                                    </a>

                                    <a href="{{ route('user.view.cart') }}"
                                       class="flex items-center gap-2.5 px-4 py-2 text-xs text-gray-700 hover:bg-gray-50 hover:text-black transition-colors">
                                        <i class="fa-solid fa-cart-shopping w-4 text-center"></i>
                                        <span>Giỏ hàng</span>
                                    </a>

                                    {{-- Khi nào có route đơn hàng & đánh giá thì đổi href --}}
                                    <a href="#"
                                       class="flex items-center gap-2.5 px-4 py-2 text-xs text-gray-700 hover:bg-gray-50 hover:text-black transition-colors">
                                        <i class="fa-solid fa-receipt w-4 text-center"></i>
                                        <span>Đơn hàng của tôi</span>
                                    </a>

                                    <a href="#"
                                       class="flex items-center gap-2.5 px-4 py-2 text-xs text-gray-700 hover:bg-gray-50 hover:text-black transition-colors">
                                        <i class="fa-regular fa-star w-4 text-center"></i>
                                        <span>Đánh giá của tôi</span>
                                    </a>

                                    <div class="border-t border-gray-100 mt-1 pt-1">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit"
                                                    class="w-full flex items-center gap-2.5 px-4 py-2 text-xs text-red-600 hover:bg-red-50 transition-colors">
                                                <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                                                <span>Đăng xuất</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="hidden sm:flex items-center gap-2 pl-3 border-l border-gray-200 text-sm">
                                <a href="{{ route('login') }}"
                                    class="px-3 py-1.5 text-gray-700 hover:text-gray-900 font-medium">
                                    Đăng nhập
                                </a>
                                <a href="{{ route('register') }}"
                                    class="px-4 py-1.5 bg-gray-900 text-white rounded-full hover:bg-gray-800 font-medium transition">
                                    Đăng ký
                                </a>
                            </div>
                        @endauth

                        {{-- Nút menu Mobile --}}
                        <button @click="open = !open" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100">
                            <i class="fa-solid fa-bars text-lg"></i>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Menu Mobile --}}
            <div x-show="open" x-transition
                class="md:hidden border-t border-gray-100 bg-white px-4 py-4 space-y-3 text-sm">
                <form action="/tim-kiem" method="GET" class="flex items-center bg-gray-100 rounded-full px-3.5 py-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm sản phẩm..."
                        class="bg-transparent border-none text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-0 w-full p-0">
                    <button type="submit" class="text-gray-500 hover:text-gray-900 ml-2">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </button>
                </form>

                <a href="{{ route('home') }}" class="block py-1.5 text-gray-700 font-medium">Trang chủ</a>
                <a href="{{ route('home') }}" class="block py-1.5 text-gray-700 font-medium">Sản phẩm mới</a>
                <a href="{{ route('home') }}" class="block py-1.5 text-gray-700 font-medium">Về chúng tôi</a>

                @auth
                    <div class="pt-3 border-t border-gray-100 space-y-2">
                        <a href="{{ route('user.profile.get') }}" class="flex items-center gap-2 py-1 font-medium text-gray-800">
                            <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=000000&color=ffffff' }}"
                                 alt="{{ Auth::user()->name }}"
                                 class="w-6 h-6 rounded-full object-cover border border-gray-200">
                            <span>{{ Auth::user()->name }}</span>
                        </a>
                        <a href="{{ route('user.addresses.index') }}" class="block py-1 text-gray-600">Sổ địa chỉ giao hàng</a>
                        <a href="{{ route('user.view.cart') }}" class="block py-1 text-gray-600">Giỏ hàng ({{ $cartCount ?? 0 }})</a>
                        <form method="POST" action="{{ route('logout') }}" class="pt-1">
                            @csrf
                            <button type="submit" class="text-red-600 font-medium">Đăng xuất</button>
                        </form>
                    </div>
                @else
                    <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                        <a href="{{ route('login') }}" class="text-gray-700 font-medium">Đăng nhập</a>
                        <a href="{{ route('register') }}"
                            class="px-4 py-1.5 bg-gray-900 text-white rounded-full font-medium">Đăng ký</a>
                    </div>
                @endauth
            </div>
        </div>

        @auth
            <script>
                (() => {
                    const wrapper = document.getElementById('user-dropdown-wrapper');
                    const btn = document.getElementById('user-dropdown-btn');
                    const menu = document.getElementById('user-dropdown-menu');
                    const arrow = document.getElementById('user-dropdown-arrow');

                    if (!btn || !menu) return;

                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        menu.classList.toggle('hidden');
                        arrow?.classList.toggle('rotate-180');
                    });

                    document.addEventListener('click', (e) => {
                        if (!wrapper?.contains(e.target)) {
                            menu.classList.add('hidden');
                            arrow?.classList.remove('rotate-180');
                        }
                    });
                })();
            </script>
        @endauth
    </x-slot>
</x-app-layout>
