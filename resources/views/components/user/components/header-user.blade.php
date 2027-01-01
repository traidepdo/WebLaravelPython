<header
    class="bg-surface dark:bg-inverse-surface sticky top-0 w-full z-50 border-b border-outline-variant/20 dark:border-outline-variant/10 transition-all duration-300">
    <div class="flex justify-between items-center w-full px-gutter py-space-sm max-w-7xl mx-auto">
        <div class="flex items-center gap-space-md">
            <a class="font-headline-md text-headline-md tracking-widest text-primary dark:text-inverse-primary"
                href="{{ route('home') }}">LUXE</a>
            <nav class="hidden md:flex items-center gap-space-md">
                <a class="text-on-surface-variant dark:text-surface-variant hover:text-primary transition-colors text-label-md font-label-md"
                href="{{ url('/') }}">Trang chủ</a>
                <!-- Dropdown Danh mục -->
                <div class="relative group py-2">
                    <button type="button"
                            class="flex items-center gap-1 text-on-surface-variant dark:text-surface-variant hover:text-primary transition-colors text-label-md font-label-md">
                        <span>Danh mục</span>
                        <span class="material-symbols-outlined text-sm transition-transform group-hover:rotate-180">expand_more</span>
                    </button>

                    <div class="absolute left-0 top-full pt-2 w-56 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded shadow-lg py-2">
                            @forelse ($navCategories ?? [] as $category)
                                <a href="{{ route('view-products', ['category' => $category->slug]) }}"
                                class="block px-4 py-2 text-body-sm text-on-surface hover:bg-surface-container-low hover:text-primary transition-colors">
                                    {{ $category->name }}
                                </a>
                                @if ($category->children?->isNotEmpty())
                                    @foreach ($category->children as $child)
                                        <a href="{{ route('view-products', ['category' => $child->slug]) }}"
                                        class="block pl-7 pr-4 py-1.5 text-body-sm text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors">
                                            — {{ $child->name }}
                                        </a>
                                    @endforeach
                                @endif
                            @empty
                                <a href="{{ route('view-products') }}"
                                class="block px-4 py-2 text-body-sm text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors">
                                    Tất cả sản phẩm
                                </a>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Bộ sưu tập -->
                <div class="relative group py-2">
                    <button type="button"
                            class="flex items-center gap-1 text-on-surface-variant dark:text-surface-variant hover:text-primary transition-colors text-label-md font-label-md">
                        <span>Bộ sưu tập</span>
                        <span class="material-symbols-outlined text-sm transition-transform group-hover:rotate-180">expand_more</span>
                    </button>

                    <div class="absolute left-0 top-full pt-2 w-56 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded shadow-lg py-2">
                            @forelse ($navCollections ?? [] as $collection)
                                <a href="{{ route('view-products', ['collection' => $collection->slug]) }}"
                                class="block px-4 py-2 text-body-sm text-on-surface hover:bg-surface-container-low hover:text-primary transition-colors">
                                    {{ $collection->name }}
                                </a>
                            @empty
                                <span class="block px-4 py-2 text-body-sm text-on-surface-variant">
                                    Chưa có bộ sưu tập
                                </span>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Sản phẩm -->
                <a class="text-on-surface-variant dark:text-surface-variant hover:text-primary transition-colors text-label-md font-label-md"
                href="{{ route('view-products') }}">Sản phẩm</a>

                <!-- About -->
                <a class="text-on-surface-variant dark:text-surface-variant hover:text-primary transition-colors text-label-md font-label-md"
                href="{{ url('/about') }}">About</a>
            </nav>

        </div>

        <div class="flex items-center gap-space-sm">
            <button id="open-search" type="button"
                class="hidden md:flex items-center gap-1 text-on-surface-variant hover:text-primary transition-colors text-label-md font-label-md">
                <span id="search-btn-icon" class="material-symbols-outlined text-base">search</span>
                <span id="search-btn-text">Search</span>
            </button>

            <a href="{{ route('user.wishlist.index') }}"
                class="hidden md:flex items-center gap-1 text-on-surface-variant hover:text-primary transition-colors text-label-md font-label-md">
                <span class="material-symbols-outlined text-base">favorite</span>
                <span>Wishlist</span>
            </a>

            <a href="{{ route('user.view.cart') }}"
                class="flex items-center gap-1 text-primary dark:text-inverse-primary text-label-md font-label-md hover:opacity-75 transition-opacity">
                <span class="material-symbols-outlined text-base">shopping_bag</span>
                <span>Cart (<span id="cart-count">{{ $cartCount ?? 0 }}</span>)</span>
            </a>

            @auth
                <div class="hidden sm:block relative pl-3 border-l border-outline-variant/40 text-sm" id="user-dropdown-wrapper">
                    <!-- Nút bấm Avatar + Tên -->
                    <button type="button"
                            id="user-dropdown-btn"
                            class="flex items-center gap-2 font-medium text-primary dark:text-inverse-primary hover:opacity-80 focus:outline-none">
                        <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=000000&color=ffffff' }}"
                            alt="{{ Auth::user()->name }}"
                            class="w-7 h-7 rounded-full object-cover border border-outline-variant/40">
                        <span>{{ Auth::user()->name }}</span>
                        <span class="material-symbols-outlined text-base text-on-surface-variant transition-transform" id="user-dropdown-arrow">
                            expand_more
                        </span>
                    </button>

                    <!-- Menu thả xuống -->
                    <div id="user-dropdown-menu"
                        class="hidden absolute right-0 mt-3 w-56 bg-surface-container-lowest border border-outline-variant/30 rounded shadow-lg py-1.5 z-50">
                        <div class="px-4 py-2 border-b border-outline-variant/20">
                            <p class="text-xs font-medium text-primary truncate">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-on-surface-variant truncate">{{ Auth::user()->email }}</p>
                        </div>

                        <a href="{{ route('user.profile.get') }}"
                        class="flex items-center gap-2.5 px-4 py-2 text-xs text-on-surface hover:bg-surface-container-low hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-base">person</span>
                            <span>Thông tin tài khoản</span>
                        </a>

                        <a href="{{ route('user.addresses.index') }}"
                        class="flex items-center gap-2.5 px-4 py-2 text-xs text-on-surface hover:bg-surface-container-low hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-base">location_on</span>
                            <span>Sổ địa chỉ giao hàng</span>
                        </a>

                        <a href="{{ route('user.view.cart') }}"
                        class="flex items-center gap-2.5 px-4 py-2 text-xs text-on-surface hover:bg-surface-container-low hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-base">shopping_bag</span>
                            <span>Giỏ hàng</span>
                        </a>

                        <a href="{{ route('user.orders.index') }}"
                        class="flex items-center gap-2.5 px-4 py-2 text-xs text-on-surface hover:bg-surface-container-low hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-base">receipt_long</span>
                            <span>Đơn hàng của tôi</span>
                        </a>

                        <a href="#"
                        class="flex items-center gap-2.5 px-4 py-2 text-xs text-on-surface hover:bg-surface-container-low hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-base">rate_review</span>
                            <span>Đánh giá của tôi</span>
                        </a>

                        <div class="border-t border-outline-variant/20 mt-1 pt-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-2.5 px-4 py-2 text-xs text-error hover:bg-error-container/40 transition-colors">
                                    <span class="material-symbols-outlined text-base">logout</span>
                                    <span>Đăng xuất</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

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
            @else
                <div class="hidden sm:flex items-center gap-3 pl-3 border-l border-outline-variant/40 text-label-md font-label-md">
                    <a href="{{ route('login') }}" class="text-on-surface-variant hover:text-primary transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="px-3 py-1.5 bg-primary text-on-primary hover:bg-surface-tint transition-colors rounded">Đăng ký</a>
                </div>
            @endauth

            <button type="button" class="md:hidden text-primary dark:text-inverse-primary p-1">
                <span class="material-symbols-outlined text-2xl">menu</span>
            </button>
        </div>
    </div>

    <div id="search-dropdown"
        class="absolute top-full left-0 w-full bg-surface dark:bg-inverse-surface border-b border-outline-variant/20 dark:border-outline-variant/10 shadow-2xl
               origin-top scale-y-0 opacity-0 pointer-events-none transition-all duration-300 ease-out">
        <div class="max-w-4xl mx-auto px-gutter py-space-lg">
            <form id="search-form" action="{{ route('view-products') }}" method="GET"
                class="relative flex items-center border-b border-outline pb-space-xs">
                <span class="material-symbols-outlined text-on-surface-variant mr-3">search</span>
                <input id="search-input" type="text" name="name" value="{{ request('name', request('q')) }}"
                    placeholder="Search collections, editorial, pieces..." autocomplete="off"
                    class="w-full bg-transparent border-0 focus:ring-0 font-headline-md text-headline-md text-primary dark:text-inverse-primary placeholder:text-on-surface-variant/40 px-0" />
                <button id="close-search" type="button"
                    class="ml-3 text-on-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
                <div id="search-suggestions"
                     class="hidden absolute left-0 right-0 top-full mt-2 bg-surface-container-lowest border border-outline-variant/30 rounded shadow-lg py-1 z-50"></div>
            </form>

            <!-- Gợi ý tìm kiếm nhanh chuẩn phong cách LUXE -->
            <div class="mt-space-md flex flex-wrap items-center gap-space-xs">
                <span class="text-label-sm font-label-sm uppercase text-on-surface-variant mr-2">Trending:</span>
                <a href="{{ route('view-products', ['name' => 'Autumn']) }}"
                    class="px-3 py-1 rounded-full bg-surface-container hover:bg-surface-container-high text-body-sm font-body-sm text-on-surface transition-colors">
                    Autumn / Winter 26
                </a>
                <a href="{{ route('view-products', ['name' => 'Cashmere']) }}"
                    class="px-3 py-1 rounded-full bg-surface-container hover:bg-surface-container-high text-body-sm font-body-sm text-on-surface transition-colors">
                    Cashmere Coats
                </a>
                <a href="{{ route('view-products', ['name' => 'Silk']) }}"
                    class="px-3 py-1 rounded-full bg-surface-container hover:bg-surface-container-high text-body-sm font-body-sm text-on-surface transition-colors">
                    Silk Tailoring
                </a>
            </div>
        </div>
    </div>
</header>
<div id="search-backdrop"
    class="fixed inset-0 z-40 bg-black/30 backdrop-blur-[1px] opacity-0 pointer-events-none transition-opacity duration-300">
</div>

<script>
    (() => {
        const openBtn = document.getElementById('open-search');
        const closeBtn = document.getElementById('close-search');
        const dropdown = document.getElementById('search-dropdown');
        const backdrop = document.getElementById('search-backdrop');
        const input = document.getElementById('search-input');
        const searchForm = document.getElementById('search-form');
        const suggestionsEl = document.getElementById('search-suggestions');

        if (!openBtn || !dropdown || !backdrop) return;

        // Client-side search index cache (sessionStorage)
        const SEARCH_CACHE_KEY = 'luxe_search_index';
        let searchIndex = null;
        let isFetchingIndex = false;

        async function loadSearchIndexOnce() {
            if (searchIndex !== null || isFetchingIndex) return;

            try {
                const cached = sessionStorage.getItem(SEARCH_CACHE_KEY);
                if (cached) {
                    const parsed = JSON.parse(cached);
                    if (Array.isArray(parsed)) {
                        searchIndex = parsed;
                        return;
                    }
                }
            } catch (e) {}

            isFetchingIndex = true;
            try {
                const res = await fetch("{{ route('search.index') }}", {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const data = await res.json();
                    if (Array.isArray(data)) {
                        searchIndex = data;
                        try {
                            sessionStorage.setItem(SEARCH_CACHE_KEY, JSON.stringify(data));
                        } catch (e) {}
                    }
                }
            } finally {
                isFetchingIndex = false;
            }
        }

        function normalizeText(str) {
            return String(str || '')
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd')
                .replace(/Đ/g, 'D')
                .toLowerCase()
                .trim();
        }

        function hideSuggestions() {
            suggestionsEl?.classList.add('hidden');
        }

        function renderSuggestions(keyword) {
            if (!suggestionsEl || !searchIndex) return;
            const q = normalizeText(keyword);
            if (!q) {
                suggestionsEl.innerHTML = '';
                hideSuggestions();
                return;
            }

            const matches = searchIndex
                .filter((item) => normalizeText(item.name).includes(q))
                .slice(0, 6);

            suggestionsEl.innerHTML = '';
            if (matches.length === 0) {
                hideSuggestions();
                return;
            }

            matches.forEach((item) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'w-full text-left px-4 py-2.5 text-body-sm text-on-surface hover:bg-surface-container-low hover:text-primary transition-colors';
                btn.textContent = item.name;
                btn.addEventListener('click', () => {
                    input.value = item.name;
                    hideSuggestions();
                    searchForm?.submit();
                });
                suggestionsEl.appendChild(btn);
            });

            suggestionsEl.classList.remove('hidden');
        }

        input?.addEventListener('focus', async () => {
            await loadSearchIndexOnce();
            if (input.value.trim()) {
                renderSuggestions(input.value);
            }
        });

        input?.addEventListener('input', () => {
            if (searchIndex === null) {
                loadSearchIndexOnce().then(() => renderSuggestions(input.value));
            } else {
                renderSuggestions(input.value);
            }
        });

        document.addEventListener('click', (e) => {
            if (suggestionsEl && !searchForm?.contains(e.target)) {
                hideSuggestions();
            }
        });

        function openSearch() {
            dropdown.classList.remove('scale-y-0', 'opacity-0', 'pointer-events-none');
            dropdown.classList.add('scale-y-100', 'opacity-100');
            backdrop.classList.remove('opacity-0', 'pointer-events-none');
            backdrop.classList.add('opacity-100');
            setTimeout(() => input?.focus(), 100);
        }

        function closeSearch() {
            dropdown.classList.add('scale-y-0', 'opacity-0', 'pointer-events-none');
            dropdown.classList.remove('scale-y-100', 'opacity-100');
            backdrop.classList.add('opacity-0', 'pointer-events-none');
            backdrop.classList.remove('opacity-100');
        }

        openBtn.addEventListener('click', () => {
            const isClosed = dropdown.classList.contains('pointer-events-none');
            if (isClosed) {
                openSearch();
            } else {
                closeSearch();
            }
        });

        closeBtn?.addEventListener('click', closeSearch);
        backdrop.addEventListener('click', closeSearch);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeSearch();
        });
    })();
</script>
