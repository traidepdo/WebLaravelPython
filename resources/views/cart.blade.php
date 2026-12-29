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

    <div class="max-w-7xl mx-auto px-gutter py-space-lg">
        <!-- Page Header -->
        <div class="mb-space-lg flex flex-col md:flex-row md:items-end justify-between gap-4 text-center md:text-left">
            <div>
                <h1 class="text-headline-lg font-headline-lg text-primary mb-space-xs">Shopping Bag &amp; Secure Checkout</h1>
                <p class="text-body-lg text-on-surface-variant">Review your curated selections and complete your acquisition securely.</p>
            </div>
            <a href="{{ route('user.orders.index') }}"
               class="inline-flex items-center justify-center gap-2 text-label-md uppercase tracking-widest text-primary border border-outline-variant px-4 py-2.5 hover:border-primary transition-colors whitespace-nowrap">
                <span class="material-symbols-outlined text-sm">receipt_long</span>
                <span>Xem đơn hàng của tôi</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
            <!-- Left Column: Itemized Bag Summary & Checkout Form -->
            <div class="lg:col-span-7 space-y-space-lg">
                <!-- Section 1: Itemized Bag Summary -->
                <section class="bg-surface-container-low p-space-md rounded border border-outline-variant/20">
                    <div class="flex justify-between items-center mb-space-sm pb-space-xs border-b border-outline-variant/20">
                        <h2 class="text-headline-sm font-headline-sm">Bag Summary (<span id="bag-total-items">{{ $totalItems }}</span> Items)</h2>
                        <span class="text-label-md text-on-surface-variant">Complimentary Express Shipping</span>
                    </div>

                    <div class="divide-y divide-outline-variant/20" id="cart-items-list">
                        @forelse ($cart as $key => $item)
                            <div class="py-space-md flex gap-space-sm items-start cart-item"
                                 data-variant-id="{{ $item['variant_id'] }}"
                                 data-stock="{{ $item['stock'] ?? 0 }}">
                                <img class="w-24 h-32 object-cover bg-surface-container"
                                     src="{{ asset('storage/' . ($item['image'] ?? 'default.png')) }}"
                                     alt="{{ $item['name'] }}">

                                <div class="flex-1">
                                    @php
                                        $itemBasePrice = (float) ($item['base_price'] ?? $item['price']);
                                        $itemSalePrice = (float) $item['price'];
                                        $hasSale = $itemBasePrice > $itemSalePrice;
                                    @endphp
                                    <div class="flex justify-between gap-4">
                                        <div>
                                            <h3 class="text-body-lg font-medium text-primary">{{ $item['name'] }}</h3>
                                            <div class="mt-0.5 flex items-center gap-2 text-body-sm">
                                                @if ($hasSale)
                                                    <span class="text-on-surface-variant line-through">
                                                        {{ number_format($itemBasePrice, 0, ',', '.') }} VND
                                                    </span>
                                                    <span class="font-medium text-error">
                                                        {{ number_format($itemSalePrice, 0, ',', '.') }} VND
                                                    </span>
                                                @else
                                                    <span class="text-on-surface-variant">
                                                        {{ number_format($itemSalePrice, 0, ',', '.') }} VND
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="text-right whitespace-nowrap">
                                            @if ($hasSale)
                                                <span class="item-base-total block text-body-sm text-on-surface-variant line-through">
                                                    {{ number_format($itemBasePrice * $item['quantity'], 0, ',', '.') }} VND
                                                </span>
                                            @endif
                                            <span class="item-total text-body-lg font-medium {{ $hasSale ? 'text-error' : '' }}">
                                                {{ number_format($itemSalePrice * $item['quantity'], 0, ',', '.') }} VND
                                            </span>
                                        </div>
                                    </div>

                                    <p class="text-body-sm text-on-surface-variant mt-1 flex items-center gap-2">
                                        <span>Color:</span>
                                        <span class="inline-block w-3 h-3 rounded-full border border-outline-variant"
                                              style="background-color: {{ $item['color'] }};"
                                              title="{{ $item['color'] }}"></span>
                                        <span>/ Size: {{ $item['size'] }}</span>
                                        <span class="text-on-surface-variant/70">(Còn {{ $item['stock'] ?? 0 }})</span>
                                    </p>

                                    <div class="flex justify-between items-center mt-space-sm">
                                        <div class="flex items-center border border-outline-variant">
                                            <button type="button"
                                                    class="btn-qty-minus px-3 py-1 text-on-surface-variant hover:text-primary transition-colors"
                                                    data-variant-id="{{ $item['variant_id'] }}">-</button>
                                            <span class="qty-value px-3 py-1 text-label-md">{{ $item['quantity'] }}</span>
                                            <button type="button"
                                                    class="btn-qty-plus px-3 py-1 text-on-surface-variant hover:text-primary transition-colors"
                                                    data-variant-id="{{ $item['variant_id'] }}">+</button>
                                        </div>

                                        <button type="button"
                                                class="btn-remove-item text-label-md text-on-surface-variant hover:text-error transition-colors flex items-center gap-1"
                                                data-variant-id="{{ $item['variant_id'] }}">
                                            <span class="material-symbols-outlined text-sm">delete</span> Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="py-space-lg text-center text-on-surface-variant">
                                <p class="text-body-lg mb-space-sm">Giỏ hàng của bạn đang trống.</p>
                                <a href="{{ url('/') }}"
                                   class="inline-block bg-primary text-on-primary px-space-md py-3 text-label-md uppercase tracking-widest hover:bg-surface-tint transition-colors">
                                    Tiếp tục mua sắm
                                </a>
                            </div>
                        @endforelse
                    </div>

                    <!-- Promo Code Input -->
                    <div class="mt-space-md pt-space-md border-t border-outline-variant/20 flex gap-2">
                        <input class="flex-1 bg-background border border-outline-variant px-space-sm py-2 text-body-md text-on-background focus:outline-none focus:border-primary"
                               placeholder="Promo or Privilege Code" type="text"/>
                        <button type="button"
                                class="bg-primary-container text-on-primary-container px-space-md py-2 text-label-md font-label-md hover:bg-primary hover:text-on-primary transition-colors">
                            Apply
                        </button>
                    </div>
                </section>

                <!-- Section 2: Checkout Form -->
                <section class="bg-surface-container-low p-space-md rounded border border-outline-variant/20">
                    <h2 class="text-headline-sm font-headline-sm mb-space-md">Shipping &amp; Payment Details</h2>
                    <div id="order-success-box" class="hidden mb-space-md p-space-md bg-secondary-container/40 border border-secondary/30 rounded">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-secondary mt-0.5">check_circle</span>
                            <div class="text-body-md">
                                <p class="font-medium text-primary">Đặt hàng thành công!</p>
                                <p class="text-on-surface-variant mt-1">
                                    Mã đơn hàng của bạn: <strong id="order-success-number" class="text-primary"></strong>
                                </p>
                                <p class="text-body-sm text-on-surface-variant mt-1">
                                    Phương thức thanh toán: Thanh toán khi nhận hàng (COD).
                                </p>
                                <div class="mt-3 flex flex-wrap items-center gap-4">
                                    <a href="{{ route('user.orders.index') }}"
                                       class="inline-block text-label-md uppercase tracking-widest text-primary underline hover:opacity-75">
                                        Xem đơn hàng của tôi
                                    </a>
                                    <a href="{{ url('/') }}"
                                       class="inline-block text-label-md uppercase tracking-widest text-on-surface-variant underline hover:text-primary">
                                        Tiếp tục mua sắm
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <form id="checkout-form" class="space-y-space-md">
                        <!-- 1. Shipping Address -->
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-space-sm">
                                <h3 class="text-body-lg font-medium">1. Shipping Address</h3>
                                <div class="flex items-center gap-4">
                                    <a href="{{ route('user.addresses.index') }}"
                                       class="text-label-md text-on-surface-variant hover:text-primary underline transition-colors">
                                        Quản lý sổ địa chỉ
                                    </a>
                                    <button type="button"
                                            id="btn-open-quick-address"
                                            class="inline-flex items-center gap-1 text-label-md text-primary border border-outline-variant px-3 py-1.5 hover:border-primary transition-colors">
                                        <span class="material-symbols-outlined text-sm">add</span>
                                        <span>Thêm địa chỉ mới</span>
                                    </button>
                                </div>
                            </div>

                            <div id="checkout-address-list" class="space-y-3">
                                @php
                                    $hasDefaultAddress = $addresses->contains('is_default', true);
                                @endphp
                                @forelse ($addresses as $address)
                                    @php
                                        $isSelected = $address->is_default || (!$hasDefaultAddress && $loop->first);
                                    @endphp
                                    <label class="address-option flex items-start gap-3 p-4 rounded border cursor-pointer transition-colors {{ $isSelected ? 'border-primary bg-surface-container-lowest' : 'border-outline-variant/40 bg-background hover:border-outline' }}">
                                        <input type="radio"
                                               name="address_id"
                                               value="{{ $address->id }}"
                                               class="mt-1 text-primary focus:ring-primary border-outline-variant"
                                               {{ $isSelected ? 'checked' : '' }}
                                               required>
                                        <div class="flex-1 text-body-md">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="font-medium text-primary">{{ $address->recipient_name }}</span>
                                                <span class="text-on-surface-variant">|</span>
                                                <span class="text-on-surface-variant">{{ $address->recipient_phone }}</span>
                                                @if ($address->is_default)
                                                    <span class="px-2 py-0.5 text-label-sm uppercase bg-primary text-on-primary rounded">
                                                        Mặc định
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-body-sm text-on-surface-variant mt-1">
                                                {{ $address->full_address }}
                                            </p>
                                        </div>
                                    </label>
                                @empty
                                    <div id="empty-address-notice" class="p-space-md bg-background border border-dashed border-outline-variant rounded text-center text-on-surface-variant">
                                        <p class="text-body-md mb-2">Bạn chưa có địa chỉ giao hàng nào.</p>
                                        <button type="button"
                                                onclick="document.getElementById('btn-open-quick-address').click()"
                                                class="text-label-md uppercase tracking-widest text-primary underline hover:opacity-75">
                                            + Thêm địa chỉ ngay
                                        </button>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- 2. Payment Method -->
                        <div class="pt-space-md border-t border-outline-variant/20">
                            <h3 class="text-body-lg font-medium mb-space-sm">2. Payment Method</h3>
                            <label class="flex items-start gap-3 p-4 rounded border border-primary bg-surface-container-lowest cursor-pointer">
                                <input type="radio"
                                       name="payment_method"
                                       value="cod"
                                       checked
                                       class="mt-1 text-primary focus:ring-primary border-outline-variant">
                                <div class="flex-1 text-body-md">
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-lg text-primary">payments</span>
                                        <span class="font-medium text-primary">Thanh toán khi nhận hàng (COD)</span>
                                    </div>
                                    <p class="text-body-sm text-on-surface-variant mt-1">
                                        Bạn sẽ thanh toán bằng tiền mặt trực tiếp cho nhân viên giao hàng khi nhận được sản phẩm.
                                    </p>
                                </div>
                            </label>

                            <div class="mt-space-sm">
                                <label for="customer_note" class="block text-label-md text-on-surface-variant mb-1">
                                    Ghi chú đơn hàng (không bắt buộc)
                                </label>
                                <textarea id="customer_note"
                                          name="customer_note"
                                          rows="3"
                                          maxlength="1000"
                                          placeholder="Ví dụ: Giao giờ hành chính, gọi trước khi giao..."
                                          class="w-full bg-background border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary"></textarea>
                            </div>
                        </div>

                        <button id="btn-checkout-submit"
                                class="w-full bg-primary text-on-primary py-4 text-label-md font-label-md uppercase tracking-widest hover:bg-surface-tint transition-colors mt-space-md disabled:opacity-50"
                                type="submit" {{ empty($cart) ? 'disabled' : '' }}>
                            Complete Acquisition (<span id="checkout-btn-total">{{ number_format($subtotal, 0, ',', '.') }} VND</span>)
                        </button>
                    </form>
                </section>
            </div>

            <!-- Right Column: Order Summary & Calculations -->
            <div class="lg:col-span-5">
                <div class="bg-surface-container-low p-space-md rounded border border-outline-variant/20 sticky top-28">
                    <h2 class="text-headline-sm font-headline-sm mb-space-md pb-space-xs border-b border-outline-variant/20">Order Totals</h2>
                    <div class="space-y-space-sm text-body-md">
                        <div class="flex justify-between text-on-surface-variant">
                            <span>Bag Subtotal</span>
                            <span id="cart-subtotal">{{ number_format($subtotal, 0, ',', '.') }} VND</span>
                        </div>
                        <div class="flex justify-between text-on-surface-variant">
                            <span>Express Delivery</span>
                            <span>Complimentary</span>
                        </div>
                        <div class="flex justify-between text-on-surface-variant">
                            <span>Estimated Duties &amp; Taxes</span>
                            <span>Calculated at checkout</span>
                        </div>
                        <div class="pt-space-sm border-t border-outline-variant/20 flex justify-between text-body-lg font-medium text-primary">
                            <span>Total</span>
                            <span id="cart-total">{{ number_format($subtotal, 0, ',', '.') }} VND</span>
                        </div>
                    </div>
                    <div class="mt-space-lg p-space-sm bg-surface-container border border-outline-variant/10 text-body-sm text-on-surface-variant">
                        <div class="flex items-center gap-2 mb-1 text-primary font-medium">
                            <span class="material-symbols-outlined text-sm">verified</span>
                            <span>Private Client Services</span>
                        </div>
                        <p>Every LUXE acquisition is carefully packaged in our signature archival boxes with insured white-glove delivery.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Thêm Nhanh Địa Chỉ Tại Trang Giỏ Hàng -->
    <div id="quick-address-modal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
         aria-hidden="true">
        <div class="bg-background w-full max-w-lg rounded border border-outline-variant/30 p-space-md shadow-xl">
            <div class="flex items-center justify-between mb-space-md pb-space-xs border-b border-outline-variant/20">
                <h3 class="text-headline-sm font-headline-sm text-primary">Thêm địa chỉ giao hàng mới</h3>
                <button type="button" id="btn-close-quick-address" class="text-on-surface-variant hover:text-primary">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form id="quick-address-form" class="space-y-space-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                    <div>
                        <label class="block text-label-md text-on-surface-variant mb-1">Tên người nhận</label>
                        <input type="text" name="recipient_name" required
                               class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-label-md text-on-surface-variant mb-1">Số điện thoại</label>
                        <input type="text" name="recipient_phone" required
                               class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
                    <div>
                        <label class="block text-label-md text-on-surface-variant mb-1">Tỉnh / Thành phố</label>
                        <input type="text" name="province" required
                               class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-label-md text-on-surface-variant mb-1">Quận / Huyện</label>
                        <input type="text" name="district" required
                               class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-label-md text-on-surface-variant mb-1">Phường / Xã</label>
                        <input type="text" name="ward" required
                               class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                    </div>
                </div>

                <div>
                    <label class="block text-label-md text-on-surface-variant mb-1">Số nhà, tên đường</label>
                    <input type="text" name="street_address" required placeholder="Ví dụ: 123 Đường Nguyễn Trãi"
                           class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                </div>

                <label class="flex items-center gap-2 pt-1 cursor-pointer">
                    <input type="checkbox" name="is_default" value="1"
                           class="rounded border-outline-variant text-primary focus:ring-primary">
                    <span class="text-body-md text-on-surface">Đặt làm địa chỉ mặc định</span>
                </label>

                <div class="pt-space-sm flex justify-end gap-2">
                    <button type="button" id="btn-cancel-quick-address"
                            class="px-space-md py-2 text-label-md border border-outline-variant text-on-surface-variant hover:text-primary hover:border-primary transition-colors">
                        Hủy
                    </button>
                    <button type="submit" id="btn-save-quick-address"
                            class="px-space-md py-2 text-label-md uppercase tracking-widest bg-primary text-on-primary hover:bg-surface-tint transition-colors">
                        Lưu &amp; Chọn địa chỉ này
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/api.js') }}"></script>
    <script>
        const formatVND = (num) => Number(num).toLocaleString('vi-VN') + ' VND';

        const escapeHtml = (str) => String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');

        function syncTotals(data) {
            const subtotalEl = document.getElementById('cart-subtotal');
            const totalEl = document.getElementById('cart-total');
            const checkoutTotalEl = document.getElementById('checkout-btn-total');
            const bagCountEl = document.getElementById('bag-total-items');
            const headerCountEl = document.getElementById('cart-count');
            const checkoutBtn = document.getElementById('btn-checkout-submit');

            if (subtotalEl) subtotalEl.textContent = formatVND(data.subtotal);
            if (totalEl) totalEl.textContent = formatVND(data.subtotal);
            if (checkoutTotalEl) checkoutTotalEl.textContent = formatVND(data.subtotal);
            if (bagCountEl) bagCountEl.textContent = data.total_items;
            if (headerCountEl) headerCountEl.textContent = data.total_items;
            if (checkoutBtn) checkoutBtn.disabled = data.total_items <= 0;
        }

        // ===== Xử lý Giỏ hàng (+ / - / Xóa) =====
        const list = document.getElementById('cart-items-list');

        if (list) {
            list.addEventListener('click', async (e) => {
                const minusBtn = e.target.closest('.btn-qty-minus');
                const plusBtn = e.target.closest('.btn-qty-plus');
                const removeBtn = e.target.closest('.btn-remove-item');

                if (minusBtn || plusBtn) {
                    const btn = minusBtn || plusBtn;
                    const itemEl = btn.closest('.cart-item');
                    const variantId = btn.dataset.variantId;
                    const maxStock = Number(itemEl.dataset.stock);
                    const qtyEl = itemEl.querySelector('.qty-value');
                    const itemTotalEl = itemEl.querySelector('.item-total');
                    const currentQty = Number(qtyEl.textContent.trim());

                    const newQty = plusBtn ? currentQty + 1 : Math.max(1, currentQty - 1);
                    if (newQty === currentQty) return;

                    if (plusBtn && newQty > maxStock) {
                        alert(`Chỉ còn ${maxStock} sản phẩm trong kho.`);
                        return;
                    }

                    btn.disabled = true;
                    const res = await api("{{ route('user.cart.update') }}", 'POST', {
                        variant_id: variantId,
                        quantity: newQty
                    });
                    btn.disabled = false;

                    if (!res.success) {
                        if (res.status === 401) {
                            window.location.href = "{{ route('login') }}";
                            return;
                        }
                        alert(res.message);
                        return;
                    }

                    qtyEl.textContent = res.data.quantity;
                    if (itemTotalEl) itemTotalEl.textContent = formatVND(res.data.item_total);
                    const itemBaseTotalEl = itemEl.querySelector('.item-base-total');
                    if (itemBaseTotalEl && res.data.item_base_total !== undefined) {
                        itemBaseTotalEl.textContent = formatVND(res.data.item_base_total);
                    }
                    itemEl.dataset.stock = res.data.stock;
                    syncTotals(res.data);
                }

                if (removeBtn) {
                    const itemEl = removeBtn.closest('.cart-item');
                    const variantId = removeBtn.dataset.variantId;

                    removeBtn.disabled = true;
                    const res = await api("{{ route('user.cart.remove') }}", 'POST', {
                        variant_id: variantId
                    });
                    removeBtn.disabled = false;

                    if (!res.success) {
                        if (res.status === 401) {
                            window.location.href = "{{ route('login') }}";
                            return;
                        }
                        alert(res.message);
                        return;
                    }

                    itemEl.remove();
                    syncTotals(res.data);

                    if (res.data.total_items <= 0) {
                        list.innerHTML = `
                            <div class="py-space-lg text-center text-on-surface-variant">
                                <p class="text-body-lg mb-space-sm">Giỏ hàng của bạn đang trống.</p>
                                <a href="{{ url('/') }}"
                                   class="inline-block bg-primary text-on-primary px-space-md py-3 text-label-md uppercase tracking-widest hover:bg-surface-tint transition-colors">
                                    Tiếp tục mua sắm
                                </a>
                            </div>
                        `;
                    }
                }
            });
        }

        // ===== Xử lý Chọn & Thêm nhanh Địa chỉ =====
        const addressList = document.getElementById('checkout-address-list');
        const quickModal = document.getElementById('quick-address-modal');
        const quickForm = document.getElementById('quick-address-form');
        const openQuickBtn = document.getElementById('btn-open-quick-address');
        const closeQuickBtn = document.getElementById('btn-close-quick-address');
        const cancelQuickBtn = document.getElementById('btn-cancel-quick-address');
        const saveQuickBtn = document.getElementById('btn-save-quick-address');

        function openQuickModal() {
            quickModal.classList.remove('hidden');
            quickModal.classList.add('flex');
        }

        function closeQuickModal() {
            quickModal.classList.add('hidden');
            quickModal.classList.remove('flex');
        }

        openQuickBtn?.addEventListener('click', () => {
            quickForm.reset();
            openQuickModal();
        });
        closeQuickBtn?.addEventListener('click', closeQuickModal);
        cancelQuickBtn?.addEventListener('click', closeQuickModal);
        quickModal?.addEventListener('click', (e) => {
            if (e.target === quickModal) closeQuickModal();
        });

        addressList?.addEventListener('change', (e) => {
            if (e.target.name !== 'address_id') return;
            addressList.querySelectorAll('.address-option').forEach((label) => {
                label.classList.remove('border-primary', 'bg-surface-container-lowest');
                label.classList.add('border-outline-variant/40', 'bg-background');
            });
            const selectedLabel = e.target.closest('.address-option');
            if (selectedLabel) {
                selectedLabel.classList.remove('border-outline-variant/40', 'bg-background');
                selectedLabel.classList.add('border-primary', 'bg-surface-container-lowest');
            }
        });

        quickForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(quickForm);
            const payload = {
                recipient_name: formData.get('recipient_name'),
                recipient_phone: formData.get('recipient_phone'),
                province: formData.get('province'),
                district: formData.get('district'),
                ward: formData.get('ward'),
                street_address: formData.get('street_address'),
                is_default: formData.get('is_default') ? 1 : 0,
            };

            saveQuickBtn.disabled = true;
            const res = await api("{{ route('user.addresses.store') }}", 'POST', payload);
            saveQuickBtn.disabled = false;

            if (!res.success) {
                if (res.status === 401) {
                    window.location.href = "{{ route('login') }}";
                    return;
                }
                alert(res.message || 'Không thể lưu địa chỉ.');
                return;
            }

            const addr = res.data.address;
            const fullAddress = `${addr.street_address}, ${addr.ward}, ${addr.district}, ${addr.province}`;

            document.getElementById('empty-address-notice')?.remove();

            addressList.querySelectorAll('.address-option').forEach((label) => {
                label.classList.remove('border-primary', 'bg-surface-container-lowest');
                label.classList.add('border-outline-variant/40', 'bg-background');
                const radio = label.querySelector('input[type="radio"]');
                if (radio) radio.checked = false;
            });

            const newLabel = document.createElement('label');
            newLabel.className = 'address-option flex items-start gap-3 p-4 rounded border cursor-pointer transition-colors border-primary bg-surface-container-lowest';
            newLabel.innerHTML = `
                <input type="radio" name="address_id" value="${escapeHtml(addr.id)}" checked required
                       class="mt-1 text-primary focus:ring-primary border-outline-variant">
                <div class="flex-1 text-body-md">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-medium text-primary">${escapeHtml(addr.recipient_name)}</span>
                        <span class="text-on-surface-variant">|</span>
                        <span class="text-on-surface-variant">${escapeHtml(addr.recipient_phone)}</span>
                        ${addr.is_default ? '<span class="px-2 py-0.5 text-label-sm uppercase bg-primary text-on-primary rounded">Mặc định</span>' : ''}
                    </div>
                    <p class="text-body-sm text-on-surface-variant mt-1">${escapeHtml(fullAddress)}</p>
                </div>
            `;

            addressList.prepend(newLabel);
            closeQuickModal();
        });

        // ===== Xử lý Đặt hàng (COD) =====
        const checkoutForm = document.getElementById('checkout-form');
        const checkoutBtn = document.getElementById('btn-checkout-submit');
        const orderSuccessBox = document.getElementById('order-success-box');
        const orderSuccessNumber = document.getElementById('order-success-number');

        checkoutForm?.addEventListener('submit', async (e) => {
            e.preventDefault();

            const selectedAddress = checkoutForm.querySelector('input[name="address_id"]:checked');
            if (!selectedAddress) {
                alert('Vui lòng chọn hoặc thêm địa chỉ giao hàng.');
                return;
            }

            const paymentMethod = checkoutForm.querySelector('input[name="payment_method"]:checked')?.value || 'cod';
            const customerNote = checkoutForm.querySelector('textarea[name="customer_note"]')?.value?.trim() || null;

            const originalText = checkoutBtn.innerHTML;
            checkoutBtn.disabled = true;
            checkoutBtn.textContent = 'Đang xử lý đơn hàng...';

            const res = await api("{{ route('user.orders.store') }}", 'POST', {
                address_id: Number(selectedAddress.value),
                payment_method: paymentMethod,
                customer_note: customerNote,
            });

            if (!res.success) {
                checkoutBtn.disabled = false;
                checkoutBtn.innerHTML = originalText;

                if (res.status === 401) {
                    window.location.href = "{{ route('login') }}";
                    return;
                }

                alert(res.message || 'Không thể đặt hàng. Vui lòng thử lại.');
                return;
            }

            const order = res.data.order;
            if (orderSuccessNumber && order?.order_number) {
                orderSuccessNumber.textContent = order.order_number;
            }
            orderSuccessBox?.classList.remove('hidden');

            checkoutForm.reset();
            checkoutBtn.innerHTML = 'Complete Acquisition (<span id="checkout-btn-total">0 VND</span>)';
            syncTotals({ subtotal: 0, total_items: 0 });

            if (list) {
                list.innerHTML = `
                    <div class="py-space-lg text-center text-on-surface-variant">
                        <p class="text-body-lg mb-space-sm">Giỏ hàng của bạn đang trống.</p>
                        <a href="{{ url('/') }}"
                           class="inline-block bg-primary text-on-primary px-space-md py-3 text-label-md uppercase tracking-widest hover:bg-surface-tint transition-colors">
                            Tiếp tục mua sắm
                        </a>
                    </div>
                `;
            }

            orderSuccessBox?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    </script>
</x-app-layout>
