<x-app-layout>
    <x-slot:title>LUXE — Thời Trang Tối Giản Cao Cấp | Bộ Sưu Tập Mới Nhất</x-slot:title>
    <x-slot:description>Khám phá thời trang tối giản cao cấp tại LUXE: Ready-to-Wear, Outerwear, Phụ kiện và các bộ sưu tập theo mùa. Thiết kế tinh tế, chất liệu chọn lọc, giao hàng toàn quốc.</x-slot:description>
    <x-slot:keywords>LUXE, thời trang cao cấp, thời trang tối giản, bộ sưu tập thời trang, ready-to-wear, outerwear, phụ kiện thời trang</x-slot:keywords>
    <x-slot:canonical>{{ url('/') }}</x-slot:canonical>
    <x-slot:ogImage>https://dolong.com.vn/wp-content/uploads/2024/11/HDD_8323-scaled.jpg</x-slot:ogImage>
    <x-slot:seo>
        <script type="application/ld+json">
            {
                "@@context": "https://schema.org",
                "@graph": [
                    {
                        "@type": "Organization",
                        "name": "{{ config('app.name', 'LUXE') }}",
                        "url": "{{ url('/') }}",
                        "logo": "https://dolong.com.vn/wp-content/uploads/2024/11/HDD_8323-scaled.jpg"
                    },
                    {
                        "@type": "WebSite",
                        "name": "{{ config('app.name', 'LUXE') }}",
                        "url": "{{ url('/') }}",
                        "inLanguage": "vi-VN",
                        "potentialAction": {
                            "@type": "SearchAction",
                            "target": "{{ url('/products') }}?search={search_term_string}",
                            "query-input": "required name=search_term_string"
                        }
                    }
                ]
            }
        </script>
    </x-slot:seo>
    <x-slot:head>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&amp;family=Inter:wght@300;400;500;600&amp;display=swap"
            rel="stylesheet" />
        <link
            href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
            rel="stylesheet" />
        <script src="{{ asset('js/user/header.js') }}"></script>
    </x-slot:head>
    <x-slot:header>
        @include('components.user.components.header-user')
    </x-slot:header>
    <div class="h-[calc(100vh-4rem)] overflow-y-scroll snap-y snap-mandatory scroll-smooth">
        <section class="snap-start relative w-full h-[calc(100vh-4rem)] flex items-end px-gutter pb-space-lg">
            <div class="absolute inset-0 z-0 bg-cover bg-center"
                data-alt="A striking high-fashion editorial hero photograph set inside a minimalist brutalist concrete gallery with soft dramatic morning light streaming across the space. A sophisticated model stands poised wearing a structured charcoal wool overcoat with clean architectural lines, embodying an uncompromising sense of contemporary luxury and understated elegance. The scene is composed with generous negative space, emphasizing the serene, high-end gallery aesthetic and monochromatic color palette."
                style="background-image: url('https://dolong.com.vn/wp-content/uploads/2024/11/HDD_8323-scaled.jpg')">
                <div class="absolute inset-0 bg-gradient-to-t from-background/80 via-transparent to-transparent"></div>
            </div>
            <div
                class="relative z-10 max-w-7xl mx-auto w-full flex flex-col md:flex-row md:items-end justify-between gap-space-md">
                <div>
                    <span
                        class="text-label-md font-label-md uppercase tracking-widest text-on-surface-variant mb-space-xs block">Autumn
                        / Winter 2024 Flagship</span>
                    <h1 class="font-headline-xl text-headline-lg-mobile md:text-headline-xl text-primary max-w-2xl">The
                        Architecture of Silence</h1>
                </div>
                {{-- <div class="flex items-center gap-space-sm">
                    <a class="bg-primary text-on-primary px-space-md py-3 text-label-md font-label-md uppercase tracking-wider hover:bg-surface-tint transition-colors"
                        href="#collection">
                        Explore Collection
                    </a>
                </div> --}}
            </div>
        </section>
        <!-- Seasonal Collection Highlights -->
        <section
            {{-- class="snap-start h-[calc(100vh-4rem)] overflow-hidden flex flex-col justify-center max-w-7xl mx-auto px-gutter pt-20 pb-8"
            id="collection">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-6">
                <div>
                    <span
                        class="text-label-md font-label-md uppercase tracking-widest text-on-surface-variant block mb-2">Bộ
                        sưu tập Du Xuân</span>
                    <h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary">Sắc Xuân Tinh
                        Tế</h2>
                </div>
                <p class="text-body-lg text-on-surface-variant max-w-md mt-4 md:mt-0">
                    Giao thoa giữa nét thanh lịch hiện đại và tinh thần ngày Tết. Chế tác từ lụa tơ tằm, gấm cao cấp và
                    len dệt tinh xảo.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                <div class="group relative overflow-hidden bg-surface-container-low">
                    <div class="h-[46vh] w-full bg-cover bg-center transition-transform duration-700 group-hover:scale-105"
                        data-alt="An editorial close-up photograph showcasing a luxury black wool coat draped over a minimalist concrete chair inside a light-filled architectural studio. The lighting highlights the fine texture of the heavyweight fabric and sharp tailoring. The minimalist composition features soft neutral tones and an aura of high-fashion refinement."
                        style="background-image: url('https://dolong.com.vn/wp-content/uploads/2024/11/HDD_9635-scaled.jpg')">
                    </div>
                    <div class="p-space-md flex justify-between items-start">
                        <div>
                            <h3 class="font-headline-md text-headline-sm text-primary mb-1">Áo dài Tết</h3>
                            <p class="text-body-sm text-on-surface-variant">Tinh hoa truyền thống, vẹn nguyên giá trị.
                            </p>
                        </div>
                        <span
                            class="text-label-md font-label-md uppercase tracking-wider text-primary underline underline-offset-4">Discover</span>
                    </div>
                </div>
                <div class="group relative overflow-hidden bg-surface-container-low mt-0 md:mt-6">
                    <div class="h-[46vh] w-full bg-cover bg-center transition-transform duration-700 group-hover:scale-105"
                        data-alt="A striking minimalist editorial photograph of a model wearing an oversized cashmere turtleneck sweater and structured pleated trousers against a plain off-white studio backdrop. The composition is clean and focused, highlighting the luxurious drape and neutral color palette of the contemporary garments. Soft ambient lighting creates subtle shadows and rich depth."
                        style="background-image: url('https://www.lavender.com.vn/wp-content/uploads/cho-thue-ao-dai-nhat-binh-o-hue-gia-bao-nhieu.jpg')">
                    </div>
                    <div class="p-space-md flex justify-between items-start">
                        <div>
                            <h3 class="font-headline-md text-headline-sm text-primary mb-1">Áo Nhật Bình</h3>
                            <p class="text-body-sm text-on-surface-variant">Vẻ đẹp vương giả, tôn vinh khí chất.</p>
                        </div>
                        <span
                            class="text-label-md font-label-md uppercase tracking-wider text-primary underline underline-offset-4">Discover</span>
                    </div>
                </div>
            </div>
        </section> --}}
        {{-- KHU VỰC BST ĐỘNG TỪ ADMIN (Ngay sau banner chính) --}}
        @if (isset($homeCollections) && $homeCollections->isNotEmpty())
            @foreach ($homeCollections as $collection)
                @includeIf('components.user.collections.' . $collection->template, ['collection' => $collection])
            @endforeach
        @else
            {{-- Fallback: giữ nguyên section mặc định nếu admin chưa treo BST nào --}}
            {{-- <!-- Seasonal Collection Highlights --> --}}
            {{-- <section class="snap-start h-[calc(100vh-4rem)] overflow-hidden flex flex-col justify-center max-w-7xl mx-auto px-gutter pt-20 pb-8" id="collection">
                ... (giữ nguyên nội dung Seasonal Collection Highlights cũ của bạn ở đây) ...
            </section> --}}
        @endif
        <!-- Featured Categories -->
        <section
            class="snap-start h-[calc(100vh-4rem)] overflow-hidden flex flex-col justify-center bg-surface-container-low pt-20 pb-8">
            <div class="w-full max-w-7xl mx-auto px-gutter">
                <div class="text-center max-w-xl mx-auto mb-space-lg">
                    <span
                        class="text-label-md font-label-md uppercase tracking-widest text-on-surface-variant block mb-2">Classifications</span>
                    <h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary">Featured
                        Categories</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
                    @foreach ($categories as $category)
                        <a class="group relative block bg-surface aspect-[3/4] overflow-hidden" href="#">
                            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                                data-alt="An editorial lookbook image featuring luxury ready-to-wear apparel displayed in a serene minimalist gallery setting with vast expanses of warm white concrete and diffused natural daylight. The garments showcase exquisite draping and immaculate tailoring in an understated color palette."
                                style="background-image: url('{{  asset('storage/' . $category->image)  }}')">
                            </div>
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-background/90 via-transparent to-transparent flex flex-col justify-end p-space-md">
                                <h3 class="font-headline-md text-headline-sm text-primary mb-1">{{ $category->name }}</h3>
                                <span class="text-label-md font-label-md text-on-surface-variant">Explore Line</span>
                            </div>
                        </a>   
                    @endforeach
                </div>
            </div>
        </section>
        <!-- Trending Pieces -->
        <section
            class="snap-start min-h-[calc(100vh-4rem)] flex flex-col justify-center max-w-7xl mx-auto px-gutter py-12">
            <div class="flex justify-between items-end mb-space-lg">
                <div>
                    <span
                        class="text-label-md font-label-md uppercase tracking-widest text-on-surface-variant block mb-2">Objects
                        of Desire</span>
                    <h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary">Trending
                        Pieces
                    </h2>
                </div>
                <a class="text-label-md font-label-md uppercase tracking-wider underline underline-offset-4 text-primary"
                    href="#">View All</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-space-md">
                @foreach ($productTrend as $product)
                    <x-user.product-card :product="$product" :is-wishlisted="in_array($product->id, $wishlistIds ?? [], true)" />
                @endforeach
            </div>
        </section>
        <!-- Immersive Brand Story Section -->
        <section
            class="snap-start h-[calc(100vh-4rem)] overflow-hidden flex flex-col justify-center max-w-7xl mx-auto px-gutter pt-20 pb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg items-center">
                <div>
                    <span
                        class="text-label-md font-label-md uppercase tracking-widest text-on-surface-variant block mb-2">Philosophy</span>
                    <h2 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary mb-space-md">
                        Design Through Reduction</h2>
                    <p class="text-body-lg text-on-surface-variant mb-space-md">
                        LUXE operates on the premise that true elegance requires the elimination of the superfluous.
                        Every
                        garment is an exercise in restraint—relying on exceptional raw materials, uncompromising
                        tailoring,
                        and timeless proportions.
                    </p>
                    <a class="inline-block bg-primary text-on-primary px-space-md py-3 text-label-md font-label-md uppercase tracking-wider hover:bg-surface-tint transition-colors"
                        href="#">
                        Read Our Manifesto
                    </a>
                </div>
                <div class="aspect-[4/5] bg-surface-container-low relative overflow-hidden">
                    <div class="absolute inset-0 bg-cover bg-center"
                        data-alt="An artistic high-fashion editorial portrait capturing a model in profile against an austere, minimalist concrete wall with dramatic natural light casting deep, poetic shadows. The overall aesthetic is serene, atmospheric, and uncompromisingly sophisticated with a strict monochromatic color palette."
                        style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDd0HvOQCzGJ5VHd9qHNJPxgDN5vQRwdeoLuUYbuKY2FOIbUMwkIgjt-RNLimF14WNbG35dzlNSqTF6ccTaVtXH_eWR1pJ0H0q2fmyradI9ezbegz4QnFtCt04qH8NK_0QyRJG6BR4qmK79CRao0UCsUNsHhfl5puontL0QOwQkg_dOfdiM3ooTu2hCV1Vk4FoDSzMqaQve67psUhKushEDhPuftbNw5wP3OkaE6zFG')">
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>