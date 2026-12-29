<x-app-layout>
    <x-slot:head>
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&amp;family=Inter:wght@300;400;500;600&amp;display=swap" rel="stylesheet"/>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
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
        <div class="mb-space-md flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-outline-variant/20 pb-space-sm">
            <div>
                <h1 class="text-headline-lg font-headline-lg text-primary">Sản phẩm yêu thích</h1>
                <p class="text-body-sm text-on-surface-variant mt-1">
                    Danh sách những sản phẩm bạn đã lưu ({{ $products->total() }} sản phẩm).
                </p>
            </div>
            <a href="{{ route('view-products') }}"
               class="inline-flex items-center gap-2 text-label-md uppercase tracking-widest text-primary border border-outline-variant px-4 py-2 hover:border-primary transition-colors">
                <span>Tiếp tục mua sắm</span>
            </a>
        </div>

        @if ($products->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-space-md gap-y-space-lg" id="wishlist-grid">
                @foreach ($products as $product)
                    <x-user.product-card :product="$product" :is-wishlisted="true" />
                @endforeach
            </div>

            @if ($products->hasPages())
                <div class="mt-space-lg">
                    {{ $products->links() }}
                </div>
            @endif
        @else
            <div class="bg-surface-container-low border border-dashed border-outline-variant rounded py-space-lg px-space-md text-center">
                <span class="material-symbols-outlined text-4xl text-on-surface-variant/60 mb-2">favorite</span>
                <p class="text-body-lg text-on-surface-variant mb-space-sm">Bạn chưa có sản phẩm yêu thích nào.</p>
                <a href="{{ route('view-products') }}"
                   class="inline-block bg-primary text-on-primary px-space-md py-3 text-label-md uppercase tracking-widest hover:opacity-90 transition-opacity">
                    Khám phá sản phẩm
                </a>
            </div>
        @endif
    </main>
</x-app-layout>
