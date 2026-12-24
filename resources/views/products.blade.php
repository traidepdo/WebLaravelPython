<x-app-layout>
    <x-slot:head>
        <link
            href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&amp;family=Inter:wght@300;400;500;600&amp;display=swap"
            rel="stylesheet" />
        <link
            href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
            rel="stylesheet" />
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <script id="tailwind-config">
            tailwind.config = {
                darkMode: "class",
                theme: {
                    extend: {
                        "colors": {
                            "surface-container-low": "#f6f3f2",
                            "background": "#fcf9f8",
                            "surface-container-high": "#eae7e7",
                            "on-tertiary": "#ffffff",
                            "primary-fixed": "#e5e2e1",
                            "on-primary-fixed": "#1c1b1b",
                            "secondary-container": "#e0e5cc",
                            "primary": "#000000",
                            "on-tertiary-container": "#848482",
                            "inverse-on-surface": "#f3f0f0",
                            "on-secondary-fixed-variant": "#444937",
                            "on-error": "#ffffff",
                            "surface-variant": "#e4e2e1",
                            "on-primary-container": "#858383",
                            "secondary": "#5c614d",
                            "on-error-container": "#93000a",
                            "tertiary": "#000000",
                            "inverse-surface": "#303030",
                            "tertiary-fixed-dim": "#c7c6c4",
                            "on-surface-variant": "#444748",
                            "outline-variant": "#c4c7c7",
                            "on-primary-fixed-variant": "#474746",
                            "error": "#ba1a1a",
                            "error-container": "#ffdad6",
                            "inverse-primary": "#c8c6c5",
                            "primary-fixed-dim": "#c8c6c5",
                            "secondary-fixed": "#e0e5cc",
                            "surface": "#fcf9f8",
                            "on-tertiary-fixed": "#1b1c1a",
                            "tertiary-container": "#1b1c1a",
                            "surface-dim": "#dcd9d9",
                            "on-surface": "#1b1c1c",
                            "on-background": "#1b1c1c",
                            "surface-tint": "#5f5e5e",
                            "surface-container": "#f0eded",
                            "outline": "#747878",
                            "on-secondary-container": "#626753",
                            "surface-container-lowest": "#ffffff",
                            "primary-container": "#1c1b1b",
                            "secondary-fixed-dim": "#c4c9b1",
                            "tertiary-fixed": "#e3e2df",
                            "on-tertiary-fixed-variant": "#464745",
                            "surface-bright": "#fcf9f8",
                            "on-secondary": "#ffffff",
                            "on-secondary-fixed": "#191d0e",
                            "surface-container-highest": "#e4e2e1",
                            "on-primary": "#ffffff"
                        },
                        "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
                        "spacing": {
                            "gutter": "2rem", "space-lg": "4rem", "space-xs": "0.5rem", "space-xl": "8rem",
                            "space-sm": "1rem", "margin": "3rem", "space-md": "2rem"
                        },
                        "fontFamily": {
                            "headline-xl": ["Bodoni Moda"], "headline-md": ["Bodoni Moda"],
                            "headline-lg-mobile": ["Bodoni Moda"], "label-sm": ["Inter"], "label-md": ["Inter"],
                            "body-lg": ["Inter"], "headline-sm": ["Bodoni Moda"], "headline-lg": ["Bodoni Moda"],
                            "body-sm": ["Inter"], "body-md": ["Inter"]
                        },
                        "fontSize": {
                            "headline-xl": ["56px", { "lineHeight": "64px", "letterSpacing": "-0.02em", "fontWeight": "400" }],
                            "headline-md": ["28px", { "lineHeight": "36px", "fontWeight": "400" }],
                            "headline-lg-mobile": ["32px", { "lineHeight": "40px", "fontWeight": "400" }],
                            "label-sm": ["10px", { "lineHeight": "14px", "letterSpacing": "0.08em", "fontWeight": "500" }],
                            "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500" }],
                            "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                            "headline-sm": ["20px", { "lineHeight": "28px", "fontWeight": "400" }],
                            "headline-lg": ["40px", { "lineHeight": "48px", "letterSpacing": "-0.01em", "fontWeight": "400" }],
                            "body-sm": ["12px", { "lineHeight": "18px", "fontWeight": "400" }],
                            "body-md": ["14px", { "lineHeight": "22px", "fontWeight": "400" }]
                        }
                    }
                }
            }
        </script>
    </x-slot:head>

    <x-slot:header>
        @include('components.user.components.header-user')
    </x-slot:header>

    <main class="max-w-7xl mx-auto px-gutter py-space-lg">
        <!-- Breadcrumb & Title -->
        <div class="mb-space-md">
            <div class="flex items-center gap-space-xs text-body-sm text-on-surface-variant mb-space-xs font-label-md">
                <a class="hover:text-primary" href="/">Home</a>
                <span>/</span>
                <span class="text-on-surface">Ready-to-Wear</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-primary">Ready-to-Wear</h1>
            <p class="font-body-md text-on-surface-variant mt-2 max-w-xl">Curated silhouettes defined by architectural precision, uncompromising craftsmanship, and timeless minimalist elegance.</p>
        </div>

        <!-- Toolbar -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center py-space-sm border-t border-b border-outline-variant/20 mb-space-lg gap-space-sm">
            <div class="flex items-center gap-space-md">
                <button type="button" class="flex items-center gap-space-xs font-label-md text-label-md text-primary uppercase tracking-wider hover:opacity-75 transition-opacity" id="filter-toggle">
                    <span class="material-symbols-outlined text-base">tune</span>
                    <span>Filter (<span id="active-count">0</span> Active)</span>
                </button>
                <span class="text-outline-variant">|</span>
                <span class="font-body-sm text-on-surface-variant" id="product-count">Loading...</span>
            </div>
            <div class="flex items-center gap-space-sm w-full md:w-auto justify-between md:justify-end">
                <div id="active-chips" class="flex items-center gap-space-xs overflow-x-auto py-1"></div>
                <div class="relative">
                    <select id="sort-select" class="appearance-none bg-transparent font-label-md text-label-md uppercase tracking-wider py-2 pl-3 pr-8 border border-outline-variant/40 focus:border-primary focus:outline-none cursor-pointer">
                        <option value="newest">Sort by: Newest</option>
                        <option value="price_asc">Price: Low to High</option>
                        <option value="price_desc">Price: High to Low</option>
                        <option value="popular">Most Popular</option>
                    </select>
                    <span class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none text-sm">expand_more</span>
                </div>
            </div>
        </div>

        <!-- Sidebar + Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-space-lg items-start">
            <aside class="hidden lg:block space-y-space-md lg:sticky lg:top-28" id="sidebar-filters">
                <div class="flex justify-between items-center pb-space-xs border-b border-outline-variant/20 lg:hidden">
                    <h3 class="font-headline-sm text-headline-sm">Filters</h3>
                    <button type="button" class="p-1" id="close-filters"><span class="material-symbols-outlined">close</span></button>
                </div>

                <!-- Category -->
                <div class="space-y-space-xs pb-space-md border-b border-outline-variant/20">
                    <h4 class="font-label-md text-label-md uppercase tracking-wider text-primary mb-space-xs">Category</h4>
                    <ul class="space-y-2 font-body-md text-on-surface-variant" id="category-list">
                        <li><a data-category="" class="block hover:text-primary transition-colors" href="#">All Ready-to-Wear</a></li>
                        <li><a data-category="Outerwear" class="block hover:text-primary transition-colors" href="#">Outerwear</a></li>
                        <li><a data-category="Tailoring" class="block hover:text-primary transition-colors" href="#">Tailoring</a></li>
                        <li><a data-category="Knitwear" class="block hover:text-primary transition-colors" href="#">Knitwear</a></li>
                        <li><a data-category="Dresses" class="block hover:text-primary transition-colors" href="#">Dresses</a></li>
                    </ul>
                </div>

                <!-- Size -->
                <div class="space-y-space-xs pb-space-md border-b border-outline-variant/20">
                    <h4 class="font-label-md text-label-md uppercase tracking-wider text-primary mb-space-xs">Size (IT)</h4>
                    <div class="grid grid-cols-4 gap-2" id="size-list">
                        @foreach ([36, 38, 40, 42, 44, 46] as $s)
                            <button type="button" data-size="{{ $s }}" class="border border-outline-variant/40 py-2 text-center font-label-md hover:border-primary transition-colors">{{ $s }}</button>
                        @endforeach
                    </div>
                </div>

                <!-- Color -->
                <div class="space-y-space-xs pb-space-md border-b border-outline-variant/20">
                    <h4 class="font-label-md text-label-md uppercase tracking-wider text-primary mb-space-xs">Color</h4>
                    <div class="flex flex-wrap gap-3" id="color-list">
                        <button type="button" data-color="Black" class="w-6 h-6 rounded-full bg-black" title="Black"></button>
                        <button type="button" data-color="Ecru" class="w-6 h-6 rounded-full bg-[#f6f3f2] border border-outline-variant" title="Ecru"></button>
                        <button type="button" data-color="Olive" class="w-6 h-6 rounded-full bg-[#5c614d]" title="Olive"></button>
                        <button type="button" data-color="Charcoal" class="w-6 h-6 rounded-full bg-[#303030]" title="Charcoal"></button>
                        <button type="button" data-color="Stone" class="w-6 h-6 rounded-full bg-[#e3e2df]" title="Stone"></button>
                    </div>
                </div>

                <!-- Price -->
                <div class="space-y-space-xs">
                    <h4 class="font-label-md text-label-md uppercase tracking-wider text-primary mb-space-xs">Price Range</h4>
                    <div class="flex items-center gap-space-xs">
                        <input id="min-price" class="w-full bg-surface-container-low border border-outline-variant/40 p-2 font-body-sm focus:border-primary focus:outline-none" placeholder="$0" type="number" min="0" />
                        <span class="text-outline-variant">-</span>
                        <input id="max-price" class="w-full bg-surface-container-low border border-outline-variant/40 p-2 font-body-sm focus:border-primary focus:outline-none" placeholder="$5000" type="number" min="0" />
                    </div>
                </div>
            </aside>

            <!-- Product Grid (rendered by JS) -->
            <div id="product-grid" class="lg:col-span-3 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-space-md gap-y-space-lg"></div>
        </div>

        <!-- Pagination (rendered by JS) -->
        <div id="pagination" class="flex justify-center items-center mt-space-xl gap-2 font-label-md"></div>
    </main>

    <script src="{{ asset('js/api.js') }}"></script>
    <script>
    // =====================================================================
    // 1. CẤU HÌNH
    // =====================================================================
    const PRODUCTS_API_URL = "{{ route('products.index') }}";
    const STORAGE_BASE_URL = "{{ asset('storage') }}";
    const PLACEHOLDER_IMAGE = 'https://placehold.co/600x800/f6f3f2/858383?text=No+Image';


    // =====================================================================
    // 2. LẤY CÁC PHẦN TỬ TRÊN TRANG
    // =====================================================================
    const productGridElement    = document.getElementById('product-grid');
    const productCountElement   = document.getElementById('product-count');
    const paginationElement     = document.getElementById('pagination');
    const activeCountElement    = document.getElementById('active-count');
    const activeChipsElement    = document.getElementById('active-chips');
    const sortSelectElement     = document.getElementById('sort-select');
    const categoryListElement   = document.getElementById('category-list');
    const sizeListElement       = document.getElementById('size-list');
    const colorListElement      = document.getElementById('color-list');
    const minPriceInputElement  = document.getElementById('min-price');
    const maxPriceInputElement  = document.getElementById('max-price');
    const filterToggleButton    = document.getElementById('filter-toggle');
    const closeFiltersButton    = document.getElementById('close-filters');
    const sidebarElement        = document.getElementById('sidebar-filters');

    // Form tìm kiếm nằm trong header-user, có thể không tồn tại
    const searchFormElement     = document.getElementById('search-form');
    const searchInputElement    = document.getElementById('search-input');


    // =====================================================================
    // 3. TRẠNG THÁI BỘ LỌC
    // =====================================================================
    const filterState = {
        name: '',
        category: '',
        size: '',
        color: '',
        min_price: '',
        max_price: '',
        sort: 'newest'
    };

    let priceDebounceTimer = null;


    // =====================================================================
    // 4. HÀM TIỆN ÍCH
    // =====================================================================

    // Chống XSS khi chèn text vào HTML
    function escapeHtml(value) {
        let text = '';
        if (value !== null && value !== undefined) {
            text = String(value);
        }

        text = text.replace(/&/g, '&amp;');
        text = text.replace(/</g, '&lt;');
        text = text.replace(/>/g, '&gt;');
        text = text.replace(/"/g, '&quot;');
        text = text.replace(/'/g, '&#039;');
        return text;
    }

    // Nhận vào 1 ảnh (object có image_path, hoặc string) -> trả về URL đầy đủ
    function buildImageUrl(image) {
        if (!image) {
            return PLACEHOLDER_IMAGE;
        }

        let path = '';
        if (typeof image === 'string') {
            path = image;
        } else if (image.image_path) {
            path = image.image_path;
        }

        if (path === '') {
            return PLACEHOLDER_IMAGE;
        }

        const isAbsoluteUrl = /^https?:\/\//i.test(path);
        if (isAbsoluteUrl) {
            return path;
        }

        return STORAGE_BASE_URL + '/' + path;
    }

    // Lấy giá từ sản phẩm (thử lần lượt các trường có thể có)
    function getProductPrice(product) {
        if (product.price !== undefined && product.price !== null) {
            return product.price;
        }
        if (product.min_price !== undefined && product.min_price !== null) {
            return product.min_price;
        }
        if (product.variants && product.variants.length > 0) {
            return product.variants[0].price;
        }
        return null;
    }

    // 1850 -> "$1,850". Không có giá -> chuỗi rỗng
    function formatPrice(price) {
        if (price === null || price === undefined || price === '') {
            return '';
        }

        const numberValue = Number(price);
        if (Number.isNaN(numberValue)) {
            return '';
        }

        return '$' + numberValue.toLocaleString('en-US');
    }

    // Ghép các thông tin phụ thành 1 dòng: "Black / Wool / Outerwear"
    function buildProductSubtitle(product) {
        const parts = [];

        if (product.color) {
            parts.push(product.color);
        }
        if (product.material) {
            parts.push(product.material);
        }
        if (product.category && product.category.name) {
            parts.push(product.category.name);
        }
        if (product.brand && product.brand.name) {
            parts.push(product.brand.name);
        }

        if (parts.length === 0) {
            return 'Collection';
        }
        return parts.join(' / ');
    }

    // Lấy object phân trang từ response (hỗ trợ nhiều dạng trả về)
    function extractPaginator(response) {
        if (!response) {
            return null;
        }
        if (response.product) {
            return response.product;
        }
        if (response.products) {
            return response.products;
        }
        if (response.data && response.data.products) {
            return response.data.products;
        }
        if (response.data && response.data.product) {
            return response.data.product;
        }
        return null;
    }

    // Tạo query string từ trang hiện tại + bộ lọc
    function buildQueryString(page) {
        const params = new URLSearchParams();
        params.append('page', page);

        if (filterState.name.trim() !== '') {
            params.append('name', filterState.name.trim());
        }
        if (filterState.category !== '') {
            params.append('category', filterState.category);
        }
        if (filterState.size !== '') {
            params.append('size', filterState.size);
        }
        if (filterState.color !== '') {
            params.append('color', filterState.color);
        }
        if (String(filterState.min_price).trim() !== '') {
            params.append('min_price', String(filterState.min_price).trim());
        }
        if (String(filterState.max_price).trim() !== '') {
            params.append('max_price', String(filterState.max_price).trim());
        }
        if (filterState.sort !== 'newest') {
            params.append('sort', filterState.sort);
        }

        return params.toString();
    }


    // =====================================================================
    // 5. HIỂN THỊ CÁC TRẠNG THÁI (loading / rỗng / lỗi)
    // =====================================================================

    function showLoadingSkeleton() {
        let html = '';

        for (let i = 0; i < 6; i++) {
            html += `
                <div class="animate-pulse">
                    <div class="aspect-[3/4] bg-surface-container-low mb-space-xs"></div>
                    <div class="h-4 w-3/4 bg-surface-container-high mb-2"></div>
                    <div class="h-3 w-1/2 bg-surface-container-high"></div>
                </div>
            `;
        }

        productGridElement.innerHTML = html;
    }

    function showEmptyState() {
        productGridElement.innerHTML = `
            <div class="col-span-full py-20 text-center bg-surface-container-low">
                <p class="font-headline-sm text-headline-sm text-primary mb-2">Không tìm thấy sản phẩm</p>
                <p class="text-body-sm font-body-sm text-on-surface-variant">Vui lòng thử từ khóa hoặc bộ lọc khác.</p>
            </div>
        `;
        paginationElement.innerHTML = '';
        productCountElement.textContent = '0 pieces';
    }

    function showErrorState() {
        productGridElement.innerHTML = `
            <div class="col-span-full py-20 text-center bg-surface-container-low">
                <p class="text-body-md font-body-md text-error">Không thể tải danh sách sản phẩm. Vui lòng thử lại.</p>
            </div>
        `;
        paginationElement.innerHTML = '';
        productCountElement.textContent = '';
    }


    // =====================================================================
    // 6. RENDER SẢN PHẨM
    // =====================================================================

    // Tạo HTML cho 1 thẻ sản phẩm
    function buildProductCardHtml(product) {
        const images = product.images ? product.images : [];

        // Ảnh chính: ưu tiên primary_image, không có thì lấy ảnh đầu tiên
        let mainImageSource = product.primary_image;
        if (!mainImageSource && images.length > 0) {
            mainImageSource = images[0];
        }
        const mainImageUrl = buildImageUrl(mainImageSource);

        // Ảnh hover: ảnh đầu tiên khác ảnh chính
        let hoverImageUrl = null;
        for (let i = 0; i < images.length; i++) {
            const candidateUrl = buildImageUrl(images[i]);
            if (candidateUrl !== mainImageUrl) {
                hoverImageUrl = candidateUrl;
                break;
            }
        }

        const productUrl = '/products/' + product.id;
        const productName = escapeHtml(product.name);
        const subtitle = escapeHtml(buildProductSubtitle(product));
        const priceText = formatPrice(getProductPrice(product));

        let hoverImageHtml = '';
        if (hoverImageUrl) {
            hoverImageHtml = `
                <div class="absolute inset-0 bg-cover bg-center opacity-0 transition-opacity duration-500 group-hover:opacity-100"
                     style="background-image: url('${hoverImageUrl}')"></div>
            `;
        }

        let priceHtml = '';
        if (priceText !== '') {
            priceHtml = `<span class="font-body-md font-medium text-primary shrink-0">${priceText}</span>`;
        }

        return `
            <div class="group flex flex-col">
                <div class="relative w-full aspect-[3/4] bg-surface-container overflow-hidden mb-space-xs">
                    <a href="${productUrl}" class="absolute inset-0 block">
                        <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                             style="background-image: url('${mainImageUrl}')"></div>
                        ${hoverImageHtml}
                    </a>

                    <button type="button" data-fav
                            class="absolute top-3 right-3 p-2 bg-surface/80 backdrop-blur-sm opacity-0 group-hover:opacity-100 transition-opacity text-primary hover:bg-surface">
                        <span class="material-symbols-outlined text-sm">favorite</span>
                    </button>

                    <div class="absolute bottom-3 inset-x-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <a href="${productUrl}"
                           class="block w-full bg-primary text-on-primary py-2.5 font-label-md uppercase tracking-wider text-center hover:bg-surface hover:text-primary transition-colors border border-primary">
                            Quick Add
                        </a>
                    </div>
                </div>

                <div class="flex justify-between items-start gap-2">
                    <div class="min-w-0">
                        <a href="${productUrl}">
                            <h3 class="font-headline-sm text-headline-sm text-primary truncate hover:underline underline-offset-4">${productName}</h3>
                        </a>
                        <p class="font-body-sm text-on-surface-variant truncate">${subtitle}</p>
                    </div>
                    ${priceHtml}
                </div>
            </div>
        `;
    }

    function renderProducts(products) {
        let html = '';

        for (let i = 0; i < products.length; i++) {
            html += buildProductCardHtml(products[i]);
        }

        productGridElement.innerHTML = html;
    }

    // Cập nhật dòng "Showing 1–24 of 142 pieces"
    function renderProductCount(paginator, products) {
        const from = paginator.from ? paginator.from : 1;
        const to = paginator.to ? paginator.to : products.length;
        const total = paginator.total ? paginator.total : products.length;

        productCountElement.textContent = 'Showing ' + from + '–' + to + ' of ' + total + ' pieces';
    }


    // =====================================================================
    // 7. PHÂN TRANG
    // =====================================================================

    function buildPageButtonHtml(pageNumber, currentPage) {
        const baseClass = 'w-10 h-10 flex items-center justify-center border border-outline-variant/40 hover:border-primary';

        if (pageNumber === currentPage) {
            return `<button type="button" class="w-10 h-10 flex items-center justify-center bg-primary text-on-primary">${pageNumber}</button>`;
        }

        return `<button type="button" data-page="${pageNumber}" class="${baseClass}">${pageNumber}</button>`;
    }

    function renderPagination(paginator) {
        const currentPage = paginator.current_page ? paginator.current_page : 1;
        const lastPage = paginator.last_page ? paginator.last_page : 1;

        // Chỉ có 1 trang thì không cần phân trang
        if (lastPage <= 1) {
            paginationElement.innerHTML = '';
            return;
        }

        const arrowClass = 'w-10 h-10 flex items-center justify-center border border-outline-variant/40 hover:border-primary disabled:opacity-30 disabled:cursor-not-allowed';

        // Các trang cần hiển thị: đầu, cuối, trang hiện tại và 2 trang bên cạnh
        const pageNumbers = [];
        const candidates = [1, currentPage - 1, currentPage, currentPage + 1, lastPage];

        for (let i = 0; i < candidates.length; i++) {
            const page = candidates[i];
            const isValid = page >= 1 && page <= lastPage;
            const isNew = pageNumbers.indexOf(page) === -1;

            if (isValid && isNew) {
                pageNumbers.push(page);
            }
        }
        pageNumbers.sort(function (a, b) { return a - b; });

        // Nút "trang trước"
        let html = '';
        const prevDisabled = currentPage <= 1 ? 'disabled' : '';
        html += `
            <button type="button" data-page="${currentPage - 1}" ${prevDisabled} class="${arrowClass}">
                <span class="material-symbols-outlined text-sm">chevron_left</span>
            </button>
        `;

        // Các số trang, chèn "..." khi có khoảng trống
        let previousPage = 0;
        for (let i = 0; i < pageNumbers.length; i++) {
            const page = pageNumbers[i];

            if (page - previousPage > 1) {
                html += '<span class="px-2 text-outline">...</span>';
            }

            html += buildPageButtonHtml(page, currentPage);
            previousPage = page;
        }

        // Nút "trang sau"
        const nextDisabled = currentPage >= lastPage ? 'disabled' : '';
        html += `
            <button type="button" data-page="${currentPage + 1}" ${nextDisabled} class="${arrowClass}">
                <span class="material-symbols-outlined text-sm">chevron_right</span>
            </button>
        `;

        paginationElement.innerHTML = html;
    }


    // =====================================================================
    // 8. GỌI API
    // =====================================================================

    async function loadProducts(page) {
        showLoadingSkeleton();

        const url = PRODUCTS_API_URL + '?' + buildQueryString(page);

        try {
            const response = await api(url, 'GET');
            const paginator = extractPaginator(response);

            if (!paginator) {
                console.error('Response không đúng định dạng:', response);
                showErrorState();
                return;
            }

            const products = paginator.data ? paginator.data : [];

            if (products.length === 0) {
                showEmptyState();
                return;
            }

            renderProducts(products);
            renderProductCount(paginator, products);
            renderPagination(paginator);
        } catch (error) {
            console.error('Lỗi khi tải sản phẩm:', error);
            showErrorState();
        }
    }


    // =====================================================================
    // 9. CẬP NHẬT GIAO DIỆN BỘ LỌC (highlight + chip)
    // =====================================================================

    function highlightCategory() {
        const links = categoryListElement.querySelectorAll('a');

        links.forEach(function (link) {
            const isActive = link.dataset.category === filterState.category;
            link.classList.toggle('text-primary', isActive);
            link.classList.toggle('font-medium', isActive);
        });
    }

    function highlightSize() {
        const buttons = sizeListElement.querySelectorAll('button');

        buttons.forEach(function (button) {
            const isActive = button.dataset.size === filterState.size;
            button.classList.toggle('bg-primary', isActive);
            button.classList.toggle('text-on-primary', isActive);
            button.classList.toggle('border-primary', isActive);
        });
    }

    function highlightColor() {
        const buttons = colorListElement.querySelectorAll('button');

        buttons.forEach(function (button) {
            const isActive = button.dataset.color === filterState.color;
            button.classList.toggle('ring-2', isActive);
            button.classList.toggle('ring-offset-2', isActive);
            button.classList.toggle('ring-primary', isActive);
        });
    }

    // Tạo danh sách chip đang bật: mỗi phần tử { key, label }
    function buildActiveChips() {
        const chips = [];

        if (filterState.name !== '') {
            chips.push({ key: 'name', label: '“' + filterState.name + '”' });
        }
        if (filterState.category !== '') {
            chips.push({ key: 'category', label: filterState.category });
        }
        if (filterState.size !== '') {
            chips.push({ key: 'size', label: 'IT ' + filterState.size });
        }
        if (filterState.color !== '') {
            chips.push({ key: 'color', label: filterState.color });
        }

        const hasMinPrice = String(filterState.min_price).trim() !== '';
        const hasMaxPrice = String(filterState.max_price).trim() !== '';
        if (hasMinPrice || hasMaxPrice) {
            const minText = hasMinPrice ? '$' + filterState.min_price : '$0';
            const maxText = hasMaxPrice ? '$' + filterState.max_price : '∞';
            chips.push({ key: 'price', label: minText + ' – ' + maxText });
        }

        return chips;
    }

    function renderActiveChips() {
        const chips = buildActiveChips();
        let html = '';

        for (let i = 0; i < chips.length; i++) {
            html += `
                <span class="inline-flex items-center gap-1 bg-surface-container-high px-3 py-1 font-label-md text-label-md whitespace-nowrap">
                    ${escapeHtml(chips[i].label)}
                    <button type="button" data-clear="${chips[i].key}" class="hover:text-error">
                        <span class="material-symbols-outlined text-xs">close</span>
                    </button>
                </span>
            `;
        }

        activeChipsElement.innerHTML = html;
        activeCountElement.textContent = chips.length;
    }

    function syncFilterUI() {
        highlightCategory();
        highlightSize();
        highlightColor();
        renderActiveChips();
    }

    // Gọi mỗi khi bộ lọc thay đổi: cập nhật UI rồi tải lại từ trang 1
    function applyFilters() {
        syncFilterUI();
        loadProducts(1);
    }


    // =====================================================================
    // 10. XỬ LÝ SỰ KIỆN
    // =====================================================================

    function handlePaginationClick(event) {
        const button = event.target.closest('[data-page]');
        if (!button || button.disabled) {
            return;
        }

        const page = Number(button.dataset.page);
        loadProducts(page);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Nút trái tim: bật/tắt icon đầy
    function handleProductGridClick(event) {
        const favoriteButton = event.target.closest('[data-fav]');
        if (!favoriteButton) {
            return;
        }

        event.preventDefault();

        const icon = favoriteButton.querySelector('.material-symbols-outlined');
        const isFilled = icon.style.fontVariationSettings === "'FILL' 1";

        if (isFilled) {
            icon.style.fontVariationSettings = "'FILL' 0";
        } else {
            icon.style.fontVariationSettings = "'FILL' 1";
        }
    }

    function handleCategoryClick(event) {
        const link = event.target.closest('a[data-category]');
        if (!link) {
            return;
        }

        event.preventDefault();
        filterState.category = link.dataset.category;
        console.log('Đã click category:', link.dataset.category);
        applyFilters();
    }

    function handleSizeClick(event) {
        const button = event.target.closest('button[data-size]');
        if (!button) {
            return;
        }

        // Bấm lại size đang chọn -> bỏ chọn
        if (filterState.size === button.dataset.size) {
            filterState.size = '';
        } else {
            filterState.size = button.dataset.size;
        }
        applyFilters();
    }

    function handleColorClick(event) {
        const button = event.target.closest('button[data-color]');
        if (!button) {
            return;
        }

        // Bấm lại màu đang chọn -> bỏ chọn
        if (filterState.color === button.dataset.color) {
            filterState.color = '';
        } else {
            filterState.color = button.dataset.color;
        }
        applyFilters();
    }

    // Đợi người dùng ngừng gõ 500ms mới gọi API
    function handlePriceInput() {
        clearTimeout(priceDebounceTimer);

        priceDebounceTimer = setTimeout(function () {
            filterState.min_price = minPriceInputElement.value;
            filterState.max_price = maxPriceInputElement.value;
            applyFilters();
        }, 500);
    }

    function handleSortChange(event) {
        filterState.sort = event.target.value;
        loadProducts(1);
    }

    // Bấm dấu X trên chip -> xóa bộ lọc tương ứng
    function handleChipClick(event) {
        const button = event.target.closest('[data-clear]');
        if (!button) {
            return;
        }

        const key = button.dataset.clear;

        if (key === 'price') {
            filterState.min_price = '';
            filterState.max_price = '';
            minPriceInputElement.value = '';
            maxPriceInputElement.value = '';
        } else if (key === 'name') {
            filterState.name = '';
            if (searchInputElement) {
                searchInputElement.value = '';
            }
        } else {
            filterState[key] = '';
        }

        applyFilters();
    }

    function handleFilterToggle() {
        sidebarElement.classList.toggle('hidden');
    }

    function handleCloseFilters() {
        sidebarElement.classList.add('hidden');
    }

    function handleSearchSubmit(event) {
        event.preventDefault();
        filterState.name = searchInputElement.value;
        applyFilters();
    }


    // =====================================================================
    // 11. GẮN SỰ KIỆN & KHỞI CHẠY
    // =====================================================================

    function bindEvents() {
        paginationElement.addEventListener('click', handlePaginationClick);
        productGridElement.addEventListener('click', handleProductGridClick);
        categoryListElement.addEventListener('click', handleCategoryClick);
        sizeListElement.addEventListener('click', handleSizeClick);
        colorListElement.addEventListener('click', handleColorClick);
        minPriceInputElement.addEventListener('input', handlePriceInput);
        maxPriceInputElement.addEventListener('input', handlePriceInput);
        sortSelectElement.addEventListener('change', handleSortChange);
        activeChipsElement.addEventListener('click', handleChipClick);
        filterToggleButton.addEventListener('click', handleFilterToggle);
        closeFiltersButton.addEventListener('click', handleCloseFilters);

        if (searchFormElement && searchInputElement) {
            searchFormElement.addEventListener('submit', handleSearchSubmit);
        }
    }
    function printCategory(data, categoryListElement) {
        // Xóa danh sách cũ (nếu có) trước khi render mới
        categoryListElement.innerHTML = '';

        data.forEach(item => {
            const a = document.createElement('a');
            a.href = '#';
            a.dataset.category = item.slug; // sẽ tự tạo thuộc tính data-category="..."
            a.className = 'block text-sm text-gray-700 hover:text-black transition'; // thay class Tailwind của bạn vào đây
            a.textContent = item.name;

            categoryListElement.appendChild(a);
        });
    }

    async function getCategory(){
        const re = await api('/categories', 'GET');
        if(re.success || re.ok){
            const data = re.data?.categories;
            return data;
        }
        else{
            return [];
        }
    }

    async function init() {


        const data = await getCategory();
        console.log(data);
        printCategory(data, categoryListElement);
        bindEvents();
        syncFilterUI();
        loadProducts(1);
    }

    document.addEventListener('DOMContentLoaded', init);
</script>
</x-app-layout>