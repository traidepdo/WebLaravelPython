<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'The Blue Sky') }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8F9FA] text-zinc-800 antialiased">
    <div class="flex min-h-screen w-full">
        
        {{-- 1. SIDEBAR (Thêm id="sidebar" và transition-all duration-300) --}}
        <aside id="sidebar" class="w-[260px] shrink-0 bg-[#18181B] text-zinc-400 flex flex-col justify-between select-none transition-all duration-300 overflow-hidden">
            
            <div>
                {{-- Header Logo + Nút Toggle --}}
                <div id="sidebar-header" class="flex items-center justify-between px-6 h-[72px] transition-all">
                    <div id="sidebar-brand" class="flex items-center gap-3 overflow-hidden whitespace-nowrap">
                        <div class="w-8 h-8 shrink-0 rounded-lg bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center overflow-hidden">
                            <img src="https://static.vecteezy.com/system/resources/thumbnails/019/194/935/small/global-admin-icon-color-outline-vector.jpg" 
                                 alt="logo" 
                                 class="w-full h-full object-cover">
                        </div>
                        <span class="sidebar-text font-bold text-[19px] text-white tracking-tight">The Blue Sky</span>
                    </div>

                    {{-- Nút bấm đẩy vô / đẩy ra --}}
                    <button id="toggleSidebarBtn" type="button" title="Thu gọn / Mở rộng"
                            class="text-zinc-400 hover:text-white p-1.5 rounded-lg hover:bg-zinc-800 transition-colors shrink-0">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                </div>

                {{-- Danh sách Menu --}}
                <nav class="px-3.5 pt-4 space-y-6">
                    
                    {{-- Nhóm 1: GENERAL --}}
                    <div>
                        <p class="sidebar-text px-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-2.5 whitespace-nowrap">
                            General
                        </p>
                        <div class="space-y-1">
                            {{-- Dashboard --}}
                            <a href="{{ route('admin.index') }}" title="Dashboard"
                               class="nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[14px] font-medium transition-all {{ request()->routeIs('admin.index') ? 'bg-[#27272A] text-white border border-zinc-700/80 shadow-sm' : 'hover:text-white hover:bg-zinc-800/60' }}">
                                <i class="fa-solid fa-table-cells-large w-5 text-center shrink-0 {{ request()->routeIs('admin.index') ? 'text-white' : '' }}"></i>
                                <span class="sidebar-text whitespace-nowrap">Dashboard</span>
                            </a>

                            {{-- Danh mục --}}
                            @php $isCategoryActive = request()->routeIs('admin.view-category', 'admin.category*'); @endphp
                            <a href="{{ route('admin.view-category') }}" title="Danh mục"
                               class="nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[14px] font-medium transition-all {{ $isCategoryActive ? 'bg-[#27272A] text-white border border-zinc-700/80 shadow-sm' : 'hover:text-white hover:bg-zinc-800/60' }}">
                                <i class="fa-solid fa-layer-group w-5 text-center shrink-0 {{ $isCategoryActive ? 'text-white' : '' }}"></i>
                                <span class="sidebar-text whitespace-nowrap">Danh mục</span>
                            </a>

                            {{-- Sản phẩm --}}
                            @php $isProductActive = request()->routeIs('admin.product*', 'admin.create-product'); @endphp
                            <a href="{{ route('admin.product') }}" title="Sản phẩm"
                               class="nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[14px] font-medium transition-all {{ $isProductActive ? 'bg-[#27272A] text-white border border-zinc-700/80 shadow-sm' : 'hover:text-white hover:bg-zinc-800/60' }}">
                                <i class="fa-solid fa-bag-shopping w-5 text-center shrink-0 {{ $isProductActive ? 'text-white' : '' }}"></i>
                                <span class="sidebar-text whitespace-nowrap">Sản phẩm</span>
                            </a>
                            {{-- Bộ sưu tập --}}
                            <a href="{{ route('admin.collections.index') }}" title="Bộ sưu tập"
                            class="nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[14px] font-medium transition-all {{ request()->routeIs('admin.collections*') ? 'bg-[#27272A] text-white border border-zinc-700/80 shadow-sm' : 'hover:text-white hover:bg-zinc-800/60' }}">
                                <i class="fa-solid fa-images w-5 text-center shrink-0 {{ request()->routeIs('admin.collections*') ? 'text-white' : '' }}"></i>
                                <span class="sidebar-text whitespace-nowrap">Bộ sưu tập</span>
                            </a>

                            {{-- Đơn hàng --}}
                            <a href="{{ route('admin.orders.index') }}" title="Đơn hàng"
                               class="nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[14px] font-medium transition-all {{ request()->routeIs('admin.orders*') ? 'bg-[#27272A] text-white border border-zinc-700/80 shadow-sm' : 'hover:text-white hover:bg-zinc-800/60' }}">
                                <i class="fa-solid fa-shopping-cart w-5 text-center shrink-0 {{ request()->routeIs('admin.orders*') ? 'text-white' : '' }}"></i>
                                <span class="sidebar-text whitespace-nowrap">Đơn hàng</span>
                            </a>
                            {{-- Kho hàng --}}
                            <a href="{{ route('admin.inventory.index') }}" title="Kho hàng"
                               class="nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[14px] font-medium transition-all {{ request()->routeIs('admin.inventory*') ? 'bg-[#27272A] text-white border border-zinc-700/80 shadow-sm' : 'hover:text-white hover:bg-zinc-800/60' }}">
                                <i class="fa-solid fa-boxes-stacked w-5 text-center shrink-0 {{ request()->routeIs('admin.inventory*') ? 'text-white' : '' }}"></i>
                                <span class="sidebar-text whitespace-nowrap">Kho hàng</span>
                            </a>

                            {{-- Khách hàng --}}
                            @php $isCustomerActive = request()->routeIs('admin.users*') && request('role') === 'user'; @endphp
                            <a href="{{ route('admin.users.index', ['role' => 'user']) }}" title="Khách hàng"
                               class="nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[14px] font-medium transition-all {{ $isCustomerActive ? 'bg-[#27272A] text-white border border-zinc-700/80 shadow-sm' : 'hover:text-white hover:bg-zinc-800/60' }}">
                                <i class="fa-solid fa-user-group w-5 text-center shrink-0 {{ $isCustomerActive ? 'text-white' : '' }}"></i>
                                <span class="sidebar-text whitespace-nowrap">Khách hàng</span>
                            </a>

                            {{-- Đánh giá --}}
                            <a href="{{ route('admin.reviews.index') }}" title="Đánh giá"
                               class="nav-item flex items-center justify-between px-3.5 py-2.5 rounded-lg text-[14px] font-medium transition-all {{ request()->routeIs('admin.reviews*') ? 'bg-[#27272A] text-white border border-zinc-700/80 shadow-sm' : 'hover:text-white hover:bg-zinc-800/60' }}">
                                <div class="flex items-center gap-3.5">
                                    <i class="fa-regular fa-star w-5 text-center shrink-0 {{ request()->routeIs('admin.reviews*') ? 'text-white' : '' }}"></i>
                                    <span class="sidebar-text whitespace-nowrap">Đánh giá</span>
                                </div>
                            </a>

                            {{-- Thanh toán --}}
                            <a href="#" title="Thanh toán"
                               class="nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[14px] font-medium transition-all hover:text-white hover:bg-zinc-800/60">
                                <i class="fa-regular fa-credit-card w-5 text-center shrink-0"></i>
                                <span class="sidebar-text whitespace-nowrap">Thanh toán</span>
                            </a>
                        </div>
                    </div>

                    {{-- Nhóm 2: ACCOUNT --}}
                    <div>
                        <p class="sidebar-text px-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-2.5 whitespace-nowrap">
                            Account
                        </p>
                        <div class="space-y-1">
                            <a href="#" title="Cài đặt"
                               class="nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[14px] font-medium transition-all hover:text-white hover:bg-zinc-800/60">
                                <i class="fa-solid fa-gear w-5 text-center shrink-0"></i>
                                <span class="sidebar-text whitespace-nowrap">Cài đặt</span>
                            </a>

                            <a href="#" title="Trợ giúp"
                               class="nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[14px] font-medium transition-all hover:text-white hover:bg-zinc-800/60">
                                <i class="fa-regular fa-circle-question w-5 text-center shrink-0"></i>
                                <span class="sidebar-text whitespace-nowrap">Trợ giúp</span>
                            </a>

                            @php $isManageUsersActive = request()->routeIs('admin.users*') && request('role') !== 'user'; @endphp
                            <a href="{{ route('admin.users.index') }}" title="Quản lý User"
                               class="nav-item flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[14px] font-medium transition-all {{ $isManageUsersActive ? 'bg-[#27272A] text-white border border-zinc-700/80 shadow-sm' : 'hover:text-white hover:bg-zinc-800/60' }}">
                                <i class="fa-solid fa-users-gear w-5 text-center shrink-0 {{ $isManageUsersActive ? 'text-white' : '' }}"></i>
                                <span class="sidebar-text whitespace-nowrap">Quản lý User</span>
                            </a>
                        </div>
                    </div>

                </nav>
            </div>

            {{-- Nút Logout --}}
            <div class="p-3.5">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" title="Logout"
                            class="nav-item w-full flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[14px] font-medium text-zinc-400 hover:text-white hover:bg-zinc-800/60 transition-all">
                        <i class="fa-solid fa-arrow-right-from-bracket w-5 text-center shrink-0"></i>
                        <span class="sidebar-text whitespace-nowrap">Logout</span>
                    </button>
                </form>
            </div>

        </aside>

        {{-- 2. KHUNG PHẢI: TOPBAR + NỘI DUNG CHÍNH --}}
        <div class="flex-1 flex flex-col min-w-0 bg-white">
            
            <header class="h-[72px] px-8 border-b border-zinc-100 flex items-center justify-between gap-4 sticky top-0 bg-white/95 backdrop-blur z-10">
                <div class="relative w-full max-w-[320px]">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-zinc-400 text-sm"></i>
                    <input type="text" 
                           placeholder="Search..." 
                           class="w-full bg-[#F4F4F5] text-sm text-zinc-700 placeholder-zinc-400 pl-10 pr-4 py-2 rounded-lg border-transparent focus:border-zinc-300 focus:bg-white focus:ring-0 transition-all">
                </div>

                <div class="flex items-center gap-5 text-zinc-500">
                    <button type="button" class="hover:text-zinc-800 transition-colors" title="Ngôn ngữ">
                        <i class="fa-solid fa-language text-base"></i>
                    </button>
                    <button type="button" class="hover:text-zinc-800 transition-colors" title="Giao diện tối">
                        <i class="fa-regular fa-moon text-base"></i>
                    </button>
                    <button type="button" class="relative hover:text-zinc-800 transition-colors" title="Thông báo">
                        <i class="fa-regular fa-bell text-base"></i>
                        <span class="absolute -top-0.5 -right-0.5 w-2 h-2 bg-emerald-500 rounded-full"></span>
                    </button>

                    <div class="h-5 w-[1px] bg-zinc-200"></div>

                    <div class="flex items-center gap-2.5 cursor-pointer group">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-semibold text-zinc-800 leading-none group-hover:text-black">
                                {{ Auth::user()->name ?? 'Admin User' }}
                            </p>
                            <p class="text-[11px] text-zinc-400 mt-1">Administrator</p>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-zinc-800 text-white font-semibold text-sm flex items-center justify-center ring-2 ring-zinc-100">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-8 bg-[#FAFAFA] w-full">
                {{ $slot }}
            </main>

        </div>
    </div>

    {{-- SCRIPT XỬ LÝ ĐẨY VÔ / ĐẨY RA --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('sidebar');
            const sidebarHeader = document.getElementById('sidebar-header');
            const sidebarBrand = document.getElementById('sidebar-brand');
            const toggleBtn = document.getElementById('toggleSidebarBtn');
            const texts = document.querySelectorAll('.sidebar-text');
            const navItems = document.querySelectorAll('.nav-item');

            // Hàm cập nhật trạng thái đóng/mở
            function applySidebarState(isCollapsed) {
                if (isCollapsed) {
                    sidebar.classList.replace('w-[260px]', 'w-[76px]');
                    sidebarHeader.classList.replace('justify-between', 'justify-center');
                    sidebarHeader.classList.replace('px-6', 'px-2');
                    sidebarBrand.classList.add('hidden'); // Ẩn logo khi thu nhỏ để nút toggle nằm giữa
                    texts.forEach(el => el.classList.add('hidden'));
                    navItems.forEach(el => el.classList.add('justify-center'));
                } else {
                    sidebar.classList.replace('w-[76px]', 'w-[260px]');
                    sidebarHeader.classList.replace('justify-center', 'justify-between');
                    sidebarHeader.classList.replace('px-2', 'px-6');
                    sidebarBrand.classList.remove('hidden');
                    texts.forEach(el => el.classList.remove('hidden'));
                    navItems.forEach(el => el.classList.remove('justify-center'));
                }
            }

            // 1. Khôi phục trạng thái đã lưu từ lần bấm trước
            let isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            applySidebarState(isCollapsed);

            // 2. Bắt sự kiện click vào nút 3 gạch
            toggleBtn.addEventListener('click', () => {
                isCollapsed = !isCollapsed;
                localStorage.setItem('sidebarCollapsed', isCollapsed);
                applySidebarState(isCollapsed);
            });
        });
    </script>
</body>
</html>