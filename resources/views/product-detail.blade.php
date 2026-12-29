<x-app-layout>
    @php
        $pageSiteName = config('app.name', 'LUXE');
        $hasProduct = isset($product) && $product;
        $seoTitle = $hasProduct
            ? ($product->meta_title ?: $product->name . ' | ' . $pageSiteName)
            : 'Chi tiết sản phẩm | ' . $pageSiteName;
        $seoDescription = $hasProduct
            ? ($product->meta_description ?: \Illuminate\Support\Str::limit(strip_tags($product->short_description ?: $product->description ?: $product->name), 160))
            : 'Xem chi tiết sản phẩm thời trang tối giản cao cấp tại ' . $pageSiteName . '.';
        $seoImage = $hasProduct && $product->primaryImage?->image_path
            ? (str_starts_with($product->primaryImage->image_path, 'http') ? $product->primaryImage->image_path : asset('storage/' . $product->primaryImage->image_path))
            : 'https://dolong.com.vn/wp-content/uploads/2024/11/HDD_8323-scaled.jpg';
        $seoCanonical = $hasProduct ? route('get-product-by-slug', ['slug' => $product->slug]) : url()->current();
        $seoPrice = $hasProduct ? (float) ($product->sale_price ?: $product->base_price) : 0;
        $inStock = $hasProduct && $product->variants ? $product->variants->sum('stock') > 0 : true;
    @endphp
    <x-slot:title>{{ $seoTitle }}</x-slot:title>
    <x-slot:description>{{ $seoDescription }}</x-slot:description>
    <x-slot:keywords>{{ $hasProduct ? $product->name . ', ' . ($product->category?->name ?? 'thời trang') . ', ' . $pageSiteName : $pageSiteName }}</x-slot:keywords>
    <x-slot:canonical>{{ $seoCanonical }}</x-slot:canonical>
    <x-slot:ogType>product</x-slot:ogType>
    <x-slot:ogImage>{{ $seoImage }}</x-slot:ogImage>
    @if ($hasProduct)
        <x-slot:seo>
            <script type="application/ld+json">
                {
                    "@@context": "https://schema.org",
                    "@type": "Product",
                    "name": @json($product->name),
                    "description": @json($seoDescription),
                    "image": [@json($seoImage)],
                    "sku": @json($product->sku ?? (string) $product->id),
                    "offers": {
                        "@type": "Offer",
                        "url": @json($seoCanonical),
                        "priceCurrency": "VND",
                        "price": @json($seoPrice),
                        "availability": @json($inStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock')
                    }
                }
            </script>
        </x-slot:seo>
    @endif
    <x-slot:head>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

        <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&amp;family=Inter:wght@300;400;500;600&amp;display=swap" rel="stylesheet"/>

        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    </x-slot:head>
    <x-slot:header>
        @include('components.user.components.header-user')
    </x-slot:header>

    <main class="max-w-7xl mx-auto px-gutter py-space-lg">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-label-md text-on-surface-variant mb-space-md">
            <a class="hover:text-primary transition-colors" href="#">Home</a>
            <span>/</span>
            <a class="hover:text-primary transition-colors" href="#">{{  $product->category->name  }}</a>
            <span>/</span>
            <span class="text-primary font-medium">{{ $product->sku }}</span>
        </nav>

        {{-- Product Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
            {{-- Gallery ảnh (Trái: 7 cột) --}}
            <div class="lg:col-span-7 flex flex-col gap-space-sm">
                {{-- Ảnh chính --}}
                <div class="w-full aspect-[4/5] bg-surface-container overflow-hidden">
                    <div class="w-full h-full bg-cover bg-center"
                         style="background-image: url({{ asset('storage/'. $product->primaryImage->image_path) }})">
                    </div>
                </div>

                {{-- Ảnh phụ --}}
                <div class="grid grid-cols-2 gap-space-sm">
                    @if ($product->multiImages)
                        @foreach ( $product->multiImages as $index => $image )
                                <div class="w-full aspect-[4/5] bg-surface-container overflow-hidden">
                                    <div class="w-full h-full bg-cover bg-center"
                                        style="background-image: url('{{  asset('storage/'. $image->image_path)  }}')">
                                    </div>
                                </div>
                        @endforeach
                    @endif
                </div>
            </div>

            {{-- Thông tin sản phẩm (Phải: 5 cột) --}}
            <div class="lg:col-span-5 flex flex-col justify-start lg:sticky lg:top-28 h-fit">
                <span class="text-label-md text-on-surface-variant uppercase tracking-widest mb-2">
                    Autumn / Winter Flagship
                </span>
                <h1 class="font-headline-lg text-headline-lg text-primary mb-space-xs">
                    {{ $product->name }}
                </h1>
                <div class="flex items-baseline gap-3 mb-space-md">
                    @if ($product->sale_price && $product->sale_price < $product->base_price)
                        {{-- Giá khuyến mãi --}}
                        <p class="font-body-lg text-2xl font-medium text-red-600">
                            {{ number_format($product->sale_price, 0, ',', '.') }} VND
                        </p>

                        {{-- Giá gốc gạch ngang --}}
                        <p class="font-body-md text-base font-light text-zinc-400 line-through">
                            {{ number_format($product->base_price, 0, ',', '.') }} VND
                        </p>

                        {{-- Nhãn % giảm giá (bỏ nếu không cần) --}}
                        @php
                            $discountPercent = round((($product->base_price - $product->sale_price) / $product->base_price) * 100);
                        @endphp
                        <span class="px-2 py-0.5 text-xs font-medium bg-black text-white rounded-sm">
                            -{{ $discountPercent }}%
                        </span>
                    @else
                        {{-- Không có giá sale --}}
                        <p class="font-body-lg text-primary text-2xl font-light">
                            {{ number_format($product->base_price, 0, ',', '.') }} VND
                        </p>
                    @endif
                </div>

                @if ($product->short_description)
                    <p class="font-body-md text-on-surface-variant mb-space-md leading-relaxed">
                        {{ $product->short_description }}
                    </p>
                @endif

                {{-- Chọn Màu --}}
                <div class="mb-space-md">
                    <div class="flex justify-between items-center mb-space-xs">
                        <span class="text-label-md font-label-md uppercase tracking-wider text-on-surface">Color</span>
                        <span class="text-label-md text-on-surface-variant">Ivory Ecru</span>
                    </div>
                    <div id="color_section" class="flex items-center gap-space-xs">
                        @foreach ($product->variants as $index => $variant)
                            <button id="color_id"
                                    type="button"
                                    data-color="{{ $variant->color }}"
                                    title="{{ $variant->color }}"
                                    style="background-color: {{ $variant->color }};"
                                    class="w-8 h-8 rounded-full border-2 border-gray-400">
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Chọn Size --}}
                <div class="mb-space-md">
                    <div class="flex justify-between items-center mb-space-xs">
                        <span class="text-label-md font-label-md uppercase tracking-wider text-on-surface">Size</span>
                        <button type="button" class="text-label-md text-on-surface-variant underline underline-offset-4 hover:text-primary transition-colors">
                            Size Guide
                        </button>
                    </div>
                    <div id="size-selector" class=" grid grid-cols-5 gap-space-xs">
                        @if ($product->variants)

                            @foreach ( $product->variants as $indev => $variant )
                                <button type="button" class="size-btn py-3 border border-outline-variant text-center text-label-md hover:border-primary transition-all " data-size="{{  $variant->size  }}">{{  $variant->size  }}</button>  
                            @endforeach
                            
                        @endif
                    </div>
                </div>
                <div class="mb-space-md">
                    <p id="stock-id" class="text-start text-label-md">Tồn kho : </p>
                </div>

                

                {{-- Nút hành động --}}
                <div class="flex flex-col gap-space-xs mb-space-lg">
                    <button id="btn-addcard" type="button" class="w-full bg-primary text-on-primary py-4 text-label-md uppercase tracking-widest font-label-md hover:bg-surface-tint transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined" style="font-size: 18px;">shopping_bag</span>
                        <span>Add to Bag</span>
                    </button>
                    <button id="btn-likeProduct" type="button" class="w-full border border-outline py-4 text-label-md uppercase tracking-widest font-label-md hover:border-primary transition-colors flex items-center justify-center gap-2 text-primary">
                        <span class="material-symbols-outlined" style="font-size: 18px;">favorite</span>
                        <span>Wishlist</span>
                    </button>
                </div>

                {{-- Accordions --}}
                <div class="border-t border-outline-variant/30 divide-y divide-outline-variant/30">
                    @if ($product->description)
                        <details class="py-space-sm group" open>
                            <summary class="flex justify-between items-center w-full cursor-pointer list-none font-label-md text-label-md uppercase tracking-wider text-primary">
                                <span>Mô tả chi tiết</span>
                                <span class="material-symbols-outlined transition-transform duration-300 group-open:rotate-180">expand_more</span>
                            </summary>
                            <div class="mt-space-xs text-body-sm text-on-surface-variant leading-relaxed whitespace-pre-line">
                                {{ $product->description }}
                            </div>
                        </details>
                    @endif

                    <details class="py-space-sm group" open>
                        <summary class="flex justify-between items-center w-full cursor-pointer list-none font-label-md text-label-md uppercase tracking-wider text-primary">
                            <span>Chất liệu &amp; Hướng dẫn bảo quản</span>
                            <span class="material-symbols-outlined transition-transform duration-300 group-open:rotate-180">expand_more</span>
                        </summary>
                        <div class="mt-space-xs space-y-2 text-body-sm text-on-surface-variant leading-relaxed">
                            @if ($product->material)
                                <p><strong class="text-primary">Chất liệu:</strong> {{ $product->material }}</p>
                            @endif
                            @if ($product->fit)
                                <p><strong class="text-primary">Phom dáng:</strong> {{ $product->fit }}</p>
                            @endif
                            @if ($product->style)
                                <p><strong class="text-primary">Phong cách / Dịp mặc:</strong> {{ $product->style }}</p>
                            @endif
                            @if ($product->care_instructions)
                                <p><strong class="text-primary">Bảo quản:</strong> {{ $product->care_instructions }}</p>
                            @endif
                            @if (!$product->material && !$product->fit && !$product->style && !$product->care_instructions)
                                <p>Đang cập nhật thông tin chất liệu và hướng dẫn bảo quản.</p>
                            @endif
                        </div>
                    </details>

                    <details class="py-space-sm group">
                        <summary class="flex justify-between items-center w-full cursor-pointer list-none font-label-md text-label-md uppercase tracking-wider text-primary">
                            <span>Shipping &amp; Complimentary Returns</span>
                            <span class="material-symbols-outlined transition-transform duration-300 group-open:rotate-180">expand_more</span>
                        </summary>
                        <p class="mt-space-xs text-body-sm text-on-surface-variant leading-relaxed">
                            Complimentary express shipping on all orders over $500. Carbon-neutral delivery within 2–4
                            business days. Returns accepted within 14 days in original condition.
                        </p>
                    </details>
                </div>
            </div>
        </div>

        {{-- Đánh giá khách hàng --}}
        <section class="mt-space-xl pt-space-lg border-t border-outline-variant/20">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-space-lg">
                <div>
                    <span class="text-label-md text-on-surface-variant uppercase tracking-widest mb-2 block">
                        Client Feedback
                    </span>
                    <h2 class="font-headline-md text-headline-md text-primary">Reviews &amp; Ratings</h2>
                </div>
                <div class="mt-space-sm md:mt-0 flex items-center gap-4">
                    <div class="text-3xl font-headline-md">4.9 / 5.0</div>
                    <div class="text-body-sm text-on-surface-variant">Based on 38 verified client reviews</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
                <div class="p-space-md bg-surface-container-low border border-outline-variant/20 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1 mb-space-xs text-primary">
                            @for ($i = 0; $i < 5; $i++)
                                <span class="material-symbols-outlined" style="font-size: 16px; font-variation-settings: 'FILL' 1;">star</span>
                            @endfor
                        </div>
                        <h3 class="font-headline-sm text-headline-sm mb-space-xs">Exquisite Craftsmanship</h3>
                        <p class="font-body-sm text-on-surface-variant leading-relaxed mb-space-md">
                            The weight of the silk is phenomenal. It holds its architectural shape beautifully while
                            feeling feather-light when worn. Truly an investment piece.
                        </p>
                    </div>
                    <div class="text-label-md text-primary font-medium">— Eleonora V., Milan</div>
                </div>

                <div class="p-space-md bg-surface-container-low border border-outline-variant/20 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1 mb-space-xs text-primary">
                            @for ($i = 0; $i < 5; $i++)
                                <span class="material-symbols-outlined" style="font-size: 16px; font-variation-settings: 'FILL' 1;">star</span>
                            @endfor
                        </div>
                        <h3 class="font-headline-sm text-headline-sm mb-space-xs">Understated Perfection</h3>
                        <p class="font-body-sm text-on-surface-variant leading-relaxed mb-space-md">
                            The ivory hue is rich and subtle. I receive endless compliments whenever I wear this coat
                            out to evening events. Worth every penny.
                        </p>
                    </div>
                    <div class="text-label-md text-primary font-medium">— Julian M., Paris</div>
                </div>

                <div class="p-space-md bg-surface-container-low border border-outline-variant/20 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1 mb-space-xs text-primary">
                            @for ($i = 0; $i < 4; $i++)
                                <span class="material-symbols-outlined" style="font-size: 16px; font-variation-settings: 'FILL' 1;">star</span>
                            @endfor
                            <span class="material-symbols-outlined" style="font-size: 16px; font-variation-settings: 'FILL' 0;">star</span>
                        </div>
                        <h3 class="font-headline-sm text-headline-sm mb-space-xs">Stunning Silhouette</h3>
                        <p class="font-body-sm text-on-surface-variant leading-relaxed mb-space-md">
                            Fits true to size with a wonderfully relaxed drape. The belt adds fantastic versatility.
                            Packaging was immaculate as well.
                        </p>
                    </div>
                    <div class="text-label-md text-primary font-medium">— Sophia R., New York</div>
                </div>
            </div>
        </section>
    </main>
    <div id="my-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl">
            {{-- Header sản phẩm: ảnh + tên + giá + 1 nút đóng duy nhất --}}
            <div class="relative flex gap-4 p-5 pb-4">
                <img
                    id="modal-product-image"
                    class="h-28 w-24 shrink-0 rounded-xl bg-gray-100 object-cover"
                    src="{{ asset('storage/' . ($product->primaryImage?->image_path ?? 'default.png')) }}"
                    alt="{{ $product->name }}"
                >

                <div class="flex flex-1 flex-col justify-between py-0.5 pr-8">
                    <div>
                        <h4 class="line-clamp-2 text-sm font-semibold leading-snug text-gray-900">
                            {{ $product->name }}
                        </h4>
                        <p id="modal-variant-price" class="mt-1.5 text-lg font-bold tracking-tight text-gray-900">
                            {{ number_format($product->base_price, 0, ',', '.') }}đ
                        </p>
                    </div>
                    <p id="modal-variant-stock" class="text-xs font-medium text-gray-400">
                        Chọn phân loại sản phẩm
                    </p>
                </div>

                <button type="button" id="close-modal-btn"
                        class="absolute right-4 top-4 flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-500 transition hover:bg-gray-200 hover:text-black">
                    &times;
                </button>
            </div>

            <div class="h-px bg-gray-100"></div>

            {{-- Phần chọn phân loại --}}
            <div class="space-y-5 p-5">
                {{-- Màu sắc --}}
                <div>
                    <div class="flex justify-between items-center mb-space-xs">
                        <span class="text-label-md font-label-md uppercase tracking-wider text-on-surface">Color</span>
                        <span class="text-label-md text-on-surface-variant">Ivory Ecru</span>
                    </div>
                    <div id="color_section_modal" class="flex items-center gap-space-xs">
                        @foreach ($product->variants as $index => $variant)
                            <button type="button"
                                    data-color="{{ $variant->color }}"
                                    title="{{ $variant->color }}"
                                    style="background-color: {{ $variant->color }};"
                                    class="color-btn-modal w-8 h-8 rounded-full border-2 border-gray-400">
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Chọn Size --}}
                <div>
                    <div class="flex justify-between items-center mb-space-xs">
                        <span class="text-label-md font-label-md uppercase tracking-wider text-on-surface">Size</span>
                        <button type="button" class="text-label-md text-on-surface-variant underline underline-offset-4 hover:text-primary transition-colors">
                            Size Guide
                        </button>
                    </div>
                    <div id="size-selector-modal" class="grid grid-cols-5 gap-space-xs">
                        @if ($product->variants)
                            @foreach ($product->variants as $index => $variant)
                                <button type="button"
                                        class="size-btn-modal py-3 border border-outline-variant text-center text-label-md hover:border-primary transition-all"
                                        data-size="{{ $variant->size }}">
                                    {{ $variant->size }}
                                </button>
                            @endforeach
                        @endif
                    </div>
                </div>

                {{-- Số lượng (đã bỏ viền input) --}}
                <div class="flex items-center justify-between pt-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Số lượng</span>
                    <div class="flex items-center gap-1 rounded-full bg-gray-100 p-1">
                        <button type="button" id="modal-qty-minus"
                                class="flex h-7 w-7 items-center justify-center rounded-full bg-white text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-900 hover:text-white">
                            −
                        </button>
                        <input type="text"
                            id="modal-qty-input"
                            value="1"
                            inputmode="numeric"
                            readonly
                            class="w-10 border-0 bg-transparent p-0 text-center text-sm font-semibold text-gray-900 focus:outline-none focus:ring-0">
                        <button type="button" id="modal-qty-plus"
                                class="flex h-7 w-7 items-center justify-center rounded-full bg-white text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-900 hover:text-white">
                            +
                        </button>
                    </div>
                </div>
            </div>

            {{-- Footer nút bấm full ngang --}}
            <div class="bg-gray-50/70 p-4">
                <button type="button" id="modal-confirm-btn"
                        class="w-full rounded-xl bg-gray-900 py-3.5 text-sm font-semibold tracking-wide text-white transition hover:bg-black active:scale-[0.99]">
                    Thêm vào giỏ hàng
                </button>
            </div>
        </div>
    </div>
    <script src="{{  asset('js/api.js')  }}"></script>
    <script>
    let selectedSize = null;
    let selectedColor = null;
    let stock = 0;
    let quantity = 1;

    const variants = @json($product->variants);
    const dataProduct = @json($product);

    const modal = document.getElementById('my-modal');
    const openBtn = document.getElementById('btn-addcard');
    const closeBtns = document.querySelectorAll('#close-modal-btn, #cancel-modal-btn');
    const qtyInput = document.getElementById('modal-qty-input');
    const qtyMinus = document.getElementById('modal-qty-minus');
    const qtyPlus = document.getElementById('modal-qty-plus');
    const confirmBtn = document.getElementById('modal-confirm-btn');

    // Lấy variant đang khớp với màu & size đã chọn
    function getSelectedVariant() {
        if (!selectedColor || !selectedSize) return null;
        return variants.find(v => v.color === selectedColor && v.size === selectedSize) || null;
    }

    // Kiểm tra hợp lệ trước khi thêm giỏ hàng
    function checkVariant() {
        if (!selectedColor) {
            alert('Vui lòng chọn màu sắc');
            return null;
        }
        if (!selectedSize) {
            alert('Vui lòng chọn kích thước (size)');
            return null;
        }
        const variant = getSelectedVariant();
        if (!variant || Number(variant.stock) <= 0) {
            alert('Phân loại này đã hết hàng');
            return null;
        }
        if (quantity < 1 || quantity > Number(variant.stock)) {
            alert(`Số lượng không hợp lệ (tối đa ${variant.stock})`);
            return null;
        }
        return variant;
    }

    // Cập nhật tồn kho trên trang chính và trong modal
    function updateStock() {
        const stockEl = document.getElementById('stock-id');
        const modalStockEl = document.getElementById('modal-variant-stock');

        if (selectedColor && selectedSize) {
            const variant = getSelectedVariant();
            stock = variant ? Number(variant.stock) : 0;
        } else if (selectedColor) {
            stock = variants
                .filter(v => v.color === selectedColor)
                .reduce((sum, el) => sum + Number(el.stock || 0), 0);
        } else if (selectedSize) {
            stock = variants
                .filter(v => v.size === selectedSize)
                .reduce((sum, el) => sum + Number(el.stock || 0), 0);
        } else {
            stock = variants.reduce((sum, el) => sum + Number(el.stock || 0), 0);
        }

        if (stockEl) stockEl.textContent = `Tồn kho: ${stock}`;
        if (modalStockEl) {
            modalStockEl.textContent = (selectedColor && selectedSize)
                ? `Tồn kho: ${stock}`
                : 'Chọn phân loại sản phẩm';
        }

        // Nếu số lượng đang chọn vượt quá tồn kho mới thì ép về bằng stock (tối thiểu 1)
        if (stock > 0 && quantity > stock) {
            quantity = stock;
            if (qtyInput) qtyInput.value = quantity;
        }
    }

    // Cập nhật trạng thái UI (tô đậm nút đang chọn + làm mờ nút hết hàng)
    function syncUI() {
        // Đồng bộ nút MÀU ở cả trang chính và modal
        document.querySelectorAll('#color_section button, #color_section_modal button').forEach(btn => {
            const color = btn.dataset.color;
            const isSelected = color === selectedColor;

            let isOutOfStock = false;
            if (selectedSize) {
                const match = variants.find(v => v.color === color && v.size === selectedSize);
                isOutOfStock = !match || Number(match.stock) <= 0;
            } else {
                const totalStock = variants
                    .filter(v => v.color === color)
                    .reduce((sum, v) => sum + Number(v.stock || 0), 0);
                isOutOfStock = totalStock <= 0;
            }

            btn.disabled = isOutOfStock;
            btn.classList.toggle('opacity-40', isOutOfStock);
            btn.classList.toggle('cursor-not-allowed', isOutOfStock);
            btn.classList.toggle('pointer-events-none', isOutOfStock);

            btn.classList.toggle('border-black', isSelected && !isOutOfStock);
            btn.classList.toggle('border-gray-400', !isSelected || isOutOfStock);
        });

        // Đồng bộ nút SIZE ở cả trang chính và modal
        document.querySelectorAll('#size-selector button, #size-selector-modal button').forEach(btn => {
            const size = btn.dataset.size;
            const isSelected = size === selectedSize;

            let isOutOfStock = false;
            if (selectedColor) {
                const match = variants.find(v => v.color === selectedColor && v.size === size);
                isOutOfStock = !match || Number(match.stock) <= 0;
            } else {
                const totalStock = variants
                    .filter(v => v.size === size)
                    .reduce((sum, v) => sum + Number(v.stock || 0), 0);
                isOutOfStock = totalStock <= 0;
            }

            btn.disabled = isOutOfStock;
            btn.classList.toggle('opacity-40', isOutOfStock);
            btn.classList.toggle('bg-gray-200', isOutOfStock);
            btn.classList.toggle('cursor-not-allowed', isOutOfStock);
            btn.classList.toggle('pointer-events-none', isOutOfStock);
            btn.classList.toggle('line-through', isOutOfStock);

            btn.classList.toggle('border-primary', isSelected && !isOutOfStock);
            btn.classList.toggle('bg-primary', isSelected && !isOutOfStock);
            btn.classList.toggle('text-on-primary', isSelected && !isOutOfStock);
            btn.classList.toggle('border-outline-variant', !isSelected || isOutOfStock);
        });

        updateStock();
    }

    // Gắn sự kiện chọn màu (dùng chung cho trang chính và modal)
    function bindColorEvents() {
        document.querySelectorAll('#color_section, #color_section_modal').forEach(container => {
            container.addEventListener('click', (e) => {
                const btn = e.target.closest('button[data-color]');
                if (!btn || btn.disabled) return;

                selectedColor = (selectedColor === btn.dataset.color) ? null : btn.dataset.color;

                // Nếu size đang chọn hết hàng với màu mới thì bỏ chọn size
                if (selectedColor && selectedSize) {
                    const match = getSelectedVariant();
                    if (!match || Number(match.stock) <= 0) selectedSize = null;
                }

                syncUI();
            });
        });
    }

    // Gắn sự kiện chọn size (dùng chung cho trang chính và modal)
    function bindSizeEvents() {
        document.querySelectorAll('#size-selector, #size-selector-modal').forEach(container => {
            container.addEventListener('click', (e) => {
                const btn = e.target.closest('button[data-size]');
                if (!btn || btn.disabled) return;

                selectedSize = (selectedSize === btn.dataset.size) ? null : btn.dataset.size;

                // Nếu màu đang chọn hết hàng với size mới thì bỏ chọn màu
                if (selectedColor && selectedSize) {
                    const match = getSelectedVariant();
                    if (!match || Number(match.stock) <= 0) selectedColor = null;
                }

                syncUI();
            });
        });
    }

    // Mở / đóng modal
    function openModal() {
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        syncUI();
    }

    function closeModal() {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    if (openBtn) {
        openBtn.addEventListener('click', () => {
            @guest
                window.location.href = "{{ route('login') }}";
                return;
            @endguest

            openModal();
        });
    }

    closeBtns.forEach(btn => btn.addEventListener('click', closeModal));

    // Bấm ra nền đen để đóng modal
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    }

    // Tăng / giảm số lượng trong modal
    if (qtyMinus && qtyInput) {
        qtyMinus.addEventListener('click', () => {
            if (quantity > 1) {
                quantity--;
                qtyInput.value = quantity;
            }
        });
    }

    if (qtyPlus && qtyInput) {
        qtyPlus.addEventListener('click', () => {
            const maxStock = stock > 0 ? stock : 1;
            if (quantity < maxStock) {
                quantity++;
                qtyInput.value = quantity;
            }
        });
    }

    // Chuẩn bị dữ liệu gửi lên backend
    function getDataProduct(variant) {
        return {
            product_id: dataProduct.id,
            variant_id: variant.id,
            category_id: dataProduct.category?.id ?? null,
            name: dataProduct.name,
            color: variant.color,
            size: variant.size,
            quantity: quantity
        };
    }

    // Xác nhận thêm vào giỏ hàng từ modal
    if (confirmBtn) {
        confirmBtn.addEventListener('click', async () => {
            const variant = checkVariant();
            if (!variant) return;

            const payload = getDataProduct(variant);
            const originalText = confirmBtn.textContent;

            confirmBtn.disabled = true;
            confirmBtn.textContent = 'Đang thêm...';

            const res = await api("{{ route('user.cart.add') }}", 'POST', {
                variant_id: payload.variant_id,
                quantity: payload.quantity
            });

            confirmBtn.disabled = false;
            confirmBtn.textContent = originalText;

            if (!res.success) {
                if (res.status === 401) {
                    window.location.href = "{{ route('login') }}";
                    return;
                }
                alert(res.message);
                return;
            }

            // res.data chính là JSON mà addCart() trả về
            const cartCountEl = document.getElementById('cart-count');
            if (cartCountEl && res.data.total_items !== undefined) {
                cartCountEl.textContent = res.data.total_items;
            }

            alert(res.message);
            closeModal();

            quantity = 1;
            if (qtyInput) qtyInput.value = 1;
        });
    }


    // Khởi chạy
    bindColorEvents();
    bindSizeEvents();
    syncUI();
</script>

</x-app-layout>
