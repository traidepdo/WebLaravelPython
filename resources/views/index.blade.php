<x-app-layout>
    <x-slot:title>LUXE — Thời Trang Tối Giản Cao Cấp | Bộ Sưu Tập Mới Nhất</x-slot:title>
    <x-slot:description>Khám phá thời trang tối giản cao cấp tại LUXE: Ready-to-Wear, Outerwear, Phụ kiện và các bộ sưu tập theo mùa. Thiết kế tinh tế, chất liệu chọn lọc, giao hàng toàn quốc.</x-slot:description>
    <x-slot:keywords>LUXE, thời trang cao cấp, thời trang tối giản, bộ sưu tập thời trang, ready-to-wear, outerwear, phụ kiện thời trang</x-slot:keywords>
    <x-slot:canonical>{{ url('/') }}</x-slot:canonical>
    <x-slot:ogImage>https://dolong.com.vn/wp-content/uploads/2024/11/HDD_8323-scaled.jpg</x-slot:ogImage>
    <x-slot:seo>
        <script type="application/ld+json">
            {
                "@context": "https://schema.org",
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
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <link
            href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&amp;family=Inter:wght@300;400;500;600&amp;display=swap"
            rel="stylesheet" />
        <link
            href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
            rel="stylesheet" />
        <link
            href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
            rel="stylesheet" />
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
                        "borderRadius": {
                            "DEFAULT": "0.25rem",
                            "lg": "0.5rem",
                            "xl": "0.75rem",
                            "full": "9999px"
                        },
                        "spacing": {
                            "gutter": "2rem",
                            "space-lg": "4rem",
                            "space-xs": "0.5rem",
                            "space-xl": "8rem",
                            "space-sm": "1rem",
                            "margin": "3rem",
                            "space-md": "2rem"
                        },
                        "fontFamily": {
                            "headline-xl": ["Bodoni Moda"],
                            "headline-md": ["Bodoni Moda"],
                            "headline-lg-mobile": ["Bodoni Moda"],
                            "label-sm": ["Inter"],
                            "label-md": ["Inter"],
                            "body-lg": ["Inter"],
                            "headline-sm": ["Bodoni Moda"],
                            "headline-lg": ["Bodoni Moda"],
                            "body-sm": ["Inter"],
                            "body-md": ["Inter"]
                        },
                        "fontSize": {
                            "headline-xl": ["56px", {
                                "lineHeight": "64px",
                                "letterSpacing": "-0.02em",
                                "fontWeight": "400"
                            }],
                            "headline-md": ["28px", {
                                "lineHeight": "36px",
                                "fontWeight": "400"
                            }],
                            "headline-lg-mobile": ["32px", {
                                "lineHeight": "40px",
                                "fontWeight": "400"
                            }],
                            "label-sm": ["10px", {
                                "lineHeight": "14px",
                                "letterSpacing": "0.08em",
                                "fontWeight": "500"
                            }],
                            "label-md": ["12px", {
                                "lineHeight": "16px",
                                "letterSpacing": "0.05em",
                                "fontWeight": "500"
                            }],
                            "body-lg": ["16px", {
                                "lineHeight": "24px",
                                "fontWeight": "400"
                            }],
                            "headline-sm": ["20px", {
                                "lineHeight": "28px",
                                "fontWeight": "400"
                            }],
                            "headline-lg": ["40px", {
                                "lineHeight": "48px",
                                "letterSpacing": "-0.01em",
                                "fontWeight": "400"
                            }],
                            "body-sm": ["12px", {
                                "lineHeight": "18px",
                                "fontWeight": "400"
                            }],
                            "body-md": ["14px", {
                                "lineHeight": "22px",
                                "fontWeight": "400"
                            }]
                        }
                    }
                }
            }
        </script>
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
                <div class="flex items-center gap-space-sm">
                    <a class="bg-primary text-on-primary px-space-md py-3 text-label-md font-label-md uppercase tracking-wider hover:bg-surface-tint transition-colors"
                        href="#collection">
                        Explore Collection
                    </a>
                </div>
            </div>
        </section>
        <!-- Seasonal Collection Highlights -->
        {{-- <section
            class="snap-start h-[calc(100vh-4rem)] overflow-hidden flex flex-col justify-center max-w-7xl mx-auto px-gutter pt-20 pb-8"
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
                @includeIf('components.user.collections.' . $collection->template, [
                    'collection' => $collection,
                ])
            @endforeach
        @else
            {{-- Fallback: giữ nguyên section mặc định nếu admin chưa treo BST nào --}}
            <!-- Seasonal Collection Highlights -->
            <section
                class="snap-start h-[calc(100vh-4rem)] overflow-hidden flex flex-col justify-center max-w-7xl mx-auto px-gutter pt-20 pb-8"
                id="collection">
                ... (giữ nguyên nội dung Seasonal Collection Highlights cũ của bạn ở đây) ...
            </section>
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
                    <a class="group relative block bg-surface aspect-[3/4] overflow-hidden" href="#">
                        <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                            data-alt="An editorial lookbook image featuring luxury ready-to-wear apparel displayed in a serene minimalist gallery setting with vast expanses of warm white concrete and diffused natural daylight. The garments showcase exquisite draping and immaculate tailoring in an understated color palette."
                            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCW1xUf0vOfdSe7AtMhPUtHXmW6-ewuNg5NKI8tm8TBjYO7FtM9fuUI-YVogjl-5oOsH51ubqc3eIbeltFiSgmtPZTAolW1SU75O4tx_AjzvFkp3QYGwpUkDmOW6kVwMsVZj9klVjMv5AzUL25Ehg7r9bjbnIsk2Q4ttzOCgAYnwY3-P1Oh6qKrguAq4Cn-Fm0nj5flATL20f69yJmz1yXTntsJmf3kky0jANkz0UMi')">
                        </div>
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-background/90 via-transparent to-transparent flex flex-col justify-end p-space-md">
                            <h3 class="font-headline-md text-headline-sm text-primary mb-1">Ready-to-Wear</h3>
                            <span class="text-label-md font-label-md text-on-surface-variant">Explore Line</span>
                        </div>
                    </a>
                    <a class="group relative block bg-surface aspect-[3/4] overflow-hidden" href="#">
                        <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                            data-alt="A sophisticated outerwear showcase featuring a structured charcoal wool coat hanging in an immaculate minimalist interior space. The background consists of exposed micro-concrete walls and soft gallery lighting that accentuates the premium fabric grain and flawless construction."
                            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDuQIs3UtU1neVsXFOALy2eivJ5Tvd-hpTp2Mzd_lYsinTgSQgnfNun3vCo7aBX94JyDMCAPsSCOiD6Jv0JPfdx5J2I9l5vSk578sBYIiCPTrynRRKmfXsNKrWA26xXvS1AUk6Qru3gyojS3qxuhyoPPujRJu21TAP4p34hkKQW7P5kgYH9QDzQzRKxOzWWeEHn8OFX8PKGBUSDZNvvI9vA8BJVJ7-LuiGvtgTo5Xcd')">
                        </div>
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-background/90 via-transparent to-transparent flex flex-col justify-end p-space-md">
                            <h3 class="font-headline-md text-headline-sm text-primary mb-1">Outerwear</h3>
                            <span class="text-label-md font-label-md text-on-surface-variant">Explore Line</span>
                        </div>
                    </a>
                    <a class="group relative block bg-surface aspect-[3/4] overflow-hidden" href="#">
                        <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                            data-alt="A curated display of high-fashion leather accessories including a minimalist black calfskin tote bag and sleek sterling silver hardware arranged neatly on an authentic travertine stone plinth. The lighting is pristine and high-key, highlighting the exceptional material quality and quiet luxury aesthetic."
                            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDuXVTDUJ3B615xNKof-eKrWClTQJ2g514fvQlwPND_P0Mq18n04cjp2GDPKduu3hOvBUIhkeobrZ6EU2PeZ8TaWS_dYx_yaFsAFyqQoPAlV032tD4f3CuDVd0fEcI_FYr8CKj6UVlcCunlJNM7x7SduiPV6Fa_0k9EJWJ3OXdDdTsvEDYnV0FQ8b_xqsJpOyeFZnVvxKyoEesH_IzhWf9zeSqLbUudboo71HcbOrif')">
                        </div>
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-background/90 via-transparent to-transparent flex flex-col justify-end p-space-md">
                            <h3 class="font-headline-md text-headline-sm text-primary mb-1">Accessories</h3>
                            <span class="text-label-md font-label-md text-on-surface-variant">Explore Line</span>
                        </div>
                    </a>
                </div>
            </div>
        </section>
        <!-- Trending Pieces -->
        <section
            class="snap-start h-[calc(100vh-4rem)] overflow-hidden flex flex-col justify-center max-w-7xl mx-auto px-gutter pt-20 pb-8">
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
                    <div class="group cursor-pointer">
                        <div class="aspect-[3/4] bg-surface-container-low mb-space-sm relative overflow-hidden">
                            @if ($product->primaryimage?->image_path)
                                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                                    style="background-image: url('{{ asset('storage/' . $product->primaryimage->image_path) }}')">
                                </div>
                            @else
                                <div class="absolute inset-0 bg-zinc-200 flex items-center justify-center text-zinc-500 text-xs font-medium uppercase tracking-widest">
                                    No Image
                                </div>
                            @endif
                        </div>
                        <h4 class="font-body-lg text-primary mb-1">{{  $product->name  }}</h4>
                        <span class="text-body-sm text-on-surface-variant">{{  $product->base_price  }}</span>
                    </div>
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