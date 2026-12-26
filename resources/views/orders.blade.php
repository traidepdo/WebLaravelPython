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
                            "headline-lg": ["Bodoni Moda"],
                            "headline-sm": ["Bodoni Moda"],
                            "label-sm": ["Inter"],
                            "label-md": ["Inter"],
                            "body-lg": ["Inter"],
                            "body-sm": ["Inter"],
                            "body-md": ["Inter"]
                        },
                        "fontSize": {
                            "headline-lg": ["40px", { "lineHeight": "48px", "letterSpacing": "-0.01em", "fontWeight": "400" }],
                            "headline-sm": ["20px", { "lineHeight": "28px", "fontWeight": "400" }],
                            "label-sm": ["10px", { "lineHeight": "14px", "letterSpacing": "0.08em", "fontWeight": "500" }],
                            "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500" }],
                            "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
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

    @php
        $statusMap = [
            'pending'    => ['label' => 'Chờ xác nhận',  'class' => 'bg-amber-100 text-amber-800 border-amber-200'],
            'confirmed'  => ['label' => 'Đã xác nhận',   'class' => 'bg-blue-100 text-blue-800 border-blue-200'],
            'processing' => ['label' => 'Đang chuẩn bị', 'class' => 'bg-indigo-100 text-indigo-800 border-indigo-200'],
            'shipping'   => ['label' => 'Đang giao hàng','class' => 'bg-sky-100 text-sky-800 border-sky-200'],
            'delivered'  => ['label' => 'Đã hoàn thành', 'class' => 'bg-secondary-container text-on-secondary-fixed-variant border-secondary/30'],
            'cancelled'  => ['label' => 'Đã hủy',        'class' => 'bg-error-container text-on-error-container border-error/30'],
            'refunded'   => ['label' => 'Đã hoàn tiền',  'class' => 'bg-surface-container-high text-on-surface-variant border-outline-variant'],
        ];

        $paymentMethodMap = [
            'cod'           => 'Thanh toán khi nhận hàng (COD)',
            'vnpay'         => 'VNPay',
            'momo'          => 'MoMo',
            'bank_transfer' => 'Chuyển khoản ngân hàng',
        ];

        $tabs = [
            'all'       => ['label' => 'Tất cả',         'count' => $counts['all']],
            'active'    => ['label' => 'Đang thực hiện', 'count' => $counts['active']],
            'completed' => ['label' => 'Đã hoàn thành',  'count' => $counts['completed']],
            'cancelled' => ['label' => 'Đã hủy',         'count' => $counts['cancelled']],
        ];
    @endphp

    <div class="max-w-6xl mx-auto px-gutter py-space-lg">
        <!-- Header -->
        <div class="mb-space-md flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="text-headline-lg font-headline-lg text-primary mb-space-xs">Quản lý đơn hàng</h1>
                <p class="text-body-md text-on-surface-variant">
                    Theo dõi trạng thái, hủy đơn đang chờ xác nhận và gửi đánh giá cho các đơn đã hoàn thành.
                </p>
            </div>
            <a href="{{ url('/') }}"
               class="inline-flex items-center gap-2 text-label-md uppercase tracking-widest text-primary border border-outline-variant px-4 py-2 hover:border-primary transition-colors">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                <span>Tiếp tục mua sắm</span>
            </a>
        </div>

        <!-- Tabs -->
        <div class="flex flex-wrap gap-2 border-b border-outline-variant/30 mb-space-md">
            @foreach ($tabs as $key => $info)
                <a href="{{ route('user.orders.index', ['tab' => $key]) }}"
                   class="px-4 py-3 text-label-md uppercase tracking-wider border-b-2 transition-colors flex items-center gap-2 {{ $tab === $key ? 'border-primary text-primary font-semibold' : 'border-transparent text-on-surface-variant hover:text-primary' }}">
                    <span>{{ $info['label'] }}</span>
                    <span class="px-2 py-0.5 text-label-sm rounded-full {{ $tab === $key ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant' }}">
                        {{ $info['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        <!-- Order List -->
        <div class="space-y-space-md">
            @forelse ($orders as $order)
                @php
                    $badge = $statusMap[$order->status] ?? ['label' => $order->status, 'class' => 'bg-surface-container text-on-surface border-outline-variant'];
                @endphp
                <article class="bg-surface-container-low border border-outline-variant/30 rounded overflow-hidden">
                    <!-- Order Card Header -->
                    <div class="px-space-md py-4 bg-surface-container border-b border-outline-variant/20 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                            <span class="text-body-md font-semibold text-primary">#{{ $order->order_number }}</span>
                            <span class="text-body-sm text-on-surface-variant">
                                {{ $order->created_at?->format('d/m/Y H:i') }}
                            </span>
                            <span class="text-body-sm text-on-surface-variant">
                                {{ $paymentMethodMap[$order->payment_method] ?? strtoupper($order->payment_method) }}
                            </span>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-label-sm uppercase border {{ $badge['class'] }}">
                            {{ $badge['label'] }}
                        </span>
                    </div>

                    <!-- Order Items -->
                    <div class="px-space-md divide-y divide-outline-variant/20">
                        @foreach ($order->items as $item)
                            @php
                                $productId = $item->productVariant?->product_id;
                                $itemImage = $item->productVariant?->imagevaraiant?->image_path
                                    ?? $item->productVariant?->product?->primaryImage?->image_path;
                                $existingReview = $productId ? ($reviewsByProduct[$productId] ?? null) : null;
                            @endphp
                            <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-start gap-3 flex-1">
                                    <img class="w-16 h-20 object-cover bg-surface-container rounded border border-outline-variant/20 shrink-0"
                                         src="{{ asset('storage/' . ($itemImage ?? 'default.png')) }}"
                                         alt="{{ $item->product_name }}">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-body-md font-medium text-primary">{{ $item->product_name }}</p>
                                        <p class="text-body-sm text-on-surface-variant mt-0.5">
                                            @if ($item->variant_info)
                                                <span>{{ $item->variant_info }}</span>
                                                <span class="mx-1">·</span>
                                            @endif
                                            <span>SL: {{ $item->quantity }}</span>
                                            <span class="mx-1">·</span>
                                            <span>Đơn giá: {{ number_format($item->unit_price, 0, ',', '.') }} VND</span>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-4">
                                    <span class="text-body-md font-medium text-primary whitespace-nowrap">
                                        {{ number_format($item->total_price, 0, ',', '.') }} VND
                                    </span>

                                    @if ($order->status === 'delivered' && $productId)
                                        <button type="button"
                                                class="btn-open-review inline-flex items-center gap-1 px-3 py-1.5 text-label-sm uppercase tracking-wider border transition-colors {{ $existingReview ? 'border-secondary text-secondary hover:bg-secondary-container/40' : 'border-primary text-primary hover:bg-primary hover:text-on-primary' }}"
                                                data-order-id="{{ $order->id }}"
                                                data-order-url="{{ route('user.orders.review', $order) }}"
                                                data-product-id="{{ $productId }}"
                                                data-product-name="{{ $item->product_name }}"
                                                data-rating="{{ $existingReview->rating ?? 5 }}"
                                                data-comment="{{ $existingReview->comment ?? '' }}">
                                            <span class="material-symbols-outlined text-sm">star</span>
                                            <span>{{ $existingReview ? 'Sửa đánh giá (' . $existingReview->rating . '★)' : 'Gửi đánh giá' }}</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Cancel reason display if cancelled -->
                    @if ($order->status === 'cancelled' && ($order->cancel_reason || $order->cancel_note))
                        <div class="mx-space-md mb-4 p-3 rounded bg-error-container/40 border border-error/20 text-body-sm text-on-error-container">
                            <p class="font-medium">Lý do hủy: {{ $order->cancel_reason ?? 'Không có' }}</p>
                            @if ($order->cancel_note)
                                <p class="mt-1">Nội dung hủy đơn: {{ $order->cancel_note }}</p>
                            @endif
                            @if ($order->cancelled_at)
                                <p class="mt-1 opacity-80">Thời gian hủy: {{ $order->cancelled_at->format('d/m/Y H:i') }}</p>
                            @endif
                        </div>
                    @endif

                    <!-- Order Card Footer -->
                    <div class="px-space-md py-4 bg-background border-t border-outline-variant/20 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="text-body-sm text-on-surface-variant space-y-0.5">
                            <p>
                                <span class="font-medium text-primary">Giao đến:</span>
                                {{ $order->customer_name }} ({{ $order->customer_phone }}) — {{ $order->shipping_address }}
                            </p>
                            @if ($order->customer_note)
                                <p>
                                    <span class="font-medium text-primary">Ghi chú:</span>
                                    {{ $order->customer_note }}
                                </p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-4 justify-end">
                            <div class="text-right">
                                <span class="block text-label-sm uppercase text-on-surface-variant">Tổng thanh toán</span>
                                <span class="text-body-lg font-semibold text-primary">
                                    {{ number_format($order->total_amount, 0, ',', '.') }} VND
                                </span>
                            </div>

                            <a href="{{ route('user.orders.show', $order) }}"
                               class="px-4 py-2 text-label-md uppercase tracking-wider border border-outline-variant text-primary hover:border-primary transition-colors">
                                Xem chi tiết
                            </a>

                            @if ($order->status === 'pending')
                                <button type="button"
                                        class="btn-open-cancel px-4 py-2 text-label-md uppercase tracking-wider border border-error text-error hover:bg-error hover:text-on-error transition-colors"
                                        data-order-number="{{ $order->order_number }}"
                                        data-cancel-url="{{ route('user.orders.cancel', $order) }}">
                                    Hủy đơn hàng
                                </button>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="bg-surface-container-low border border-dashed border-outline-variant rounded py-space-lg px-space-md text-center">
                    <span class="material-symbols-outlined text-4xl text-on-surface-variant/60 mb-2">receipt_long</span>
                    <p class="text-body-lg text-on-surface-variant mb-space-sm">Chưa có đơn hàng nào trong mục này.</p>
                    <a href="{{ url('/') }}"
                       class="inline-block bg-primary text-on-primary px-space-md py-3 text-label-md uppercase tracking-widest hover:bg-surface-tint transition-colors">
                        Mua sắm ngay
                    </a>
                </div>
            @endforelse
        </div>

        @if ($orders->hasPages())
            <div class="mt-space-md">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Hủy Đơn Hàng -->
    <div id="cancel-order-modal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
         aria-hidden="true">
        <div class="bg-background w-full max-w-lg rounded border border-outline-variant/30 p-space-md shadow-xl">
            <div class="flex items-center justify-between mb-space-sm pb-space-xs border-b border-outline-variant/20">
                <div>
                    <h3 class="text-headline-sm font-headline-sm text-primary">Hủy đơn hàng</h3>
                    <p class="text-body-sm text-on-surface-variant">Mã đơn: <strong id="cancel-order-number"></strong></p>
                </div>
                <button type="button" id="btn-close-cancel-modal" class="text-on-surface-variant hover:text-primary">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form id="cancel-order-form" class="space-y-space-sm">
                <div>
                    <p class="text-body-md font-medium text-primary mb-2">Vui lòng chọn lý do hủy đơn:</p>
                    <div class="space-y-2">
                        @foreach ($cancelReasons as $reason)
                            <label class="flex items-center gap-2.5 p-2.5 rounded border border-outline-variant/40 bg-surface-container-lowest cursor-pointer hover:border-primary">
                                <input type="radio"
                                       name="cancel_reason"
                                       value="{{ $reason }}"
                                       required
                                       class="text-primary focus:ring-primary border-outline-variant">
                                <span class="text-body-md text-on-surface">{{ $reason }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="cancel_note" class="block text-label-md text-on-surface-variant mb-1">
                        Nội dung hủy đơn (chi tiết gửi admin)
                    </label>
                    <textarea id="cancel_note"
                              name="cancel_note"
                              rows="3"
                              maxlength="1000"
                              placeholder="Nhập thêm lý do chi tiết nếu có..."
                              class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary"></textarea>
                </div>

                <div class="pt-space-xs flex justify-end gap-2">
                    <button type="button" id="btn-cancel-modal-back"
                            class="px-4 py-2 text-label-md border border-outline-variant text-on-surface-variant hover:text-primary hover:border-primary transition-colors">
                        Quay lại
                    </button>
                    <button type="submit" id="btn-submit-cancel-order"
                            class="px-4 py-2 text-label-md uppercase tracking-wider bg-error text-on-error hover:opacity-90 transition-opacity">
                        Xác nhận hủy đơn
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Đánh Giá Sản Phẩm -->
    <div id="review-order-modal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
         aria-hidden="true">
        <div class="bg-background w-full max-w-lg rounded border border-outline-variant/30 p-space-md shadow-xl">
            <div class="flex items-center justify-between mb-space-sm pb-space-xs border-b border-outline-variant/20">
                <div>
                    <h3 class="text-headline-sm font-headline-sm text-primary">Đánh giá sản phẩm</h3>
                    <p id="review-product-name" class="text-body-sm text-on-surface-variant"></p>
                </div>
                <button type="button" id="btn-close-review-modal" class="text-on-surface-variant hover:text-primary">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form id="review-order-form" class="space-y-space-sm">
                <input type="hidden" name="product_id" id="review-product-id">
                <input type="hidden" name="rating" id="review-rating-value" value="5">

                <div>
                    <p class="text-body-md font-medium text-primary mb-2">Chất lượng sản phẩm:</p>
                    <div id="review-stars" class="flex items-center gap-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <button type="button"
                                    class="review-star-btn p-1 transition-transform hover:scale-110"
                                    data-value="{{ $i }}"
                                    aria-label="{{ $i }} sao">
                                <span class="material-symbols-outlined text-3xl text-amber-500" style="font-variation-settings: 'FILL' 1;">star</span>
                            </button>
                        @endfor
                    </div>
                </div>

                <div>
                    <label for="review_comment" class="block text-label-md text-on-surface-variant mb-1">
                        Nhận xét của bạn
                    </label>
                    <textarea id="review_comment"
                              name="comment"
                              rows="4"
                              maxlength="1000"
                              placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm..."
                              class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary"></textarea>
                </div>

                <div class="pt-space-xs flex justify-end gap-2">
                    <button type="button" id="btn-review-modal-back"
                            class="px-4 py-2 text-label-md border border-outline-variant text-on-surface-variant hover:text-primary hover:border-primary transition-colors">
                        Đóng
                    </button>
                    <button type="submit" id="btn-submit-review"
                            class="px-4 py-2 text-label-md uppercase tracking-widest bg-primary text-on-primary hover:bg-surface-tint transition-colors">
                        Gửi đánh giá
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/api.js') }}"></script>
    <script>
        // ===== Cancel Order Modal =====
        const cancelModal = document.getElementById('cancel-order-modal');
        const cancelForm = document.getElementById('cancel-order-form');
        const cancelOrderNumber = document.getElementById('cancel-order-number');
        const submitCancelBtn = document.getElementById('btn-submit-cancel-order');
        let activeCancelUrl = '';

        function openCancelModal(url, orderNumber) {
            activeCancelUrl = url;
            cancelOrderNumber.textContent = '#' + orderNumber;
            cancelForm.reset();
            cancelModal.classList.remove('hidden');
            cancelModal.classList.add('flex');
        }

        function closeCancelModal() {
            cancelModal.classList.add('hidden');
            cancelModal.classList.remove('flex');
            activeCancelUrl = '';
        }

        document.querySelectorAll('.btn-open-cancel').forEach((btn) => {
            btn.addEventListener('click', () => {
                openCancelModal(btn.dataset.cancelUrl, btn.dataset.orderNumber);
            });
        });

        document.getElementById('btn-close-cancel-modal')?.addEventListener('click', closeCancelModal);
        document.getElementById('btn-cancel-modal-back')?.addEventListener('click', closeCancelModal);
        cancelModal?.addEventListener('click', (e) => {
            if (e.target === cancelModal) closeCancelModal();
        });

        cancelForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const reason = cancelForm.querySelector('input[name="cancel_reason"]:checked')?.value;
            const note = cancelForm.querySelector('textarea[name="cancel_note"]')?.value?.trim() || null;

            if (!reason) {
                alert('Vui lòng chọn lý do hủy đơn hàng.');
                return;
            }

            submitCancelBtn.disabled = true;
            submitCancelBtn.textContent = 'Đang hủy...';

            const res = await api(activeCancelUrl, 'PATCH', {
                cancel_reason: reason,
                cancel_note: note,
            });

            submitCancelBtn.disabled = false;
            submitCancelBtn.textContent = 'Xác nhận hủy đơn';

            if (!res.success) {
                if (res.status === 401) {
                    window.location.href = "{{ route('login') }}";
                    return;
                }
                alert(res.message || 'Không thể hủy đơn hàng.');
                return;
            }

            window.location.reload();
        });

        // ===== Review Modal =====
        const reviewModal = document.getElementById('review-order-modal');
        const reviewForm = document.getElementById('review-order-form');
        const reviewProductName = document.getElementById('review-product-name');
        const reviewProductId = document.getElementById('review-product-id');
        const reviewRatingValue = document.getElementById('review-rating-value');
        const reviewComment = document.getElementById('review_comment');
        const submitReviewBtn = document.getElementById('btn-submit-review');
        let activeReviewUrl = '';

        function renderStars(rating) {
            reviewRatingValue.value = rating;
            document.querySelectorAll('.review-star-btn .material-symbols-outlined').forEach((icon, idx) => {
                const filled = idx < rating;
                icon.style.fontVariationSettings = filled ? "'FILL' 1" : "'FILL' 0";
                icon.classList.toggle('text-amber-500', filled);
                icon.classList.toggle('text-outline-variant', !filled);
            });
        }

        document.querySelectorAll('.review-star-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                renderStars(Number(btn.dataset.value));
            });
        });

        function openReviewModal(btn) {
            activeReviewUrl = btn.dataset.orderUrl;
            reviewProductName.textContent = btn.dataset.productName;
            reviewProductId.value = btn.dataset.productId;
            reviewComment.value = btn.dataset.comment || '';
            renderStars(Number(btn.dataset.rating) || 5);
            reviewModal.classList.remove('hidden');
            reviewModal.classList.add('flex');
        }

        function closeReviewModal() {
            reviewModal.classList.add('hidden');
            reviewModal.classList.remove('flex');
            activeReviewUrl = '';
        }

        document.querySelectorAll('.btn-open-review').forEach((btn) => {
            btn.addEventListener('click', () => openReviewModal(btn));
        });

        document.getElementById('btn-close-review-modal')?.addEventListener('click', closeReviewModal);
        document.getElementById('btn-review-modal-back')?.addEventListener('click', closeReviewModal);
        reviewModal?.addEventListener('click', (e) => {
            if (e.target === reviewModal) closeReviewModal();
        });

        reviewForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            submitReviewBtn.disabled = true;
            submitReviewBtn.textContent = 'Đang gửi...';

            const res = await api(activeReviewUrl, 'POST', {
                product_id: Number(reviewProductId.value),
                rating: Number(reviewRatingValue.value),
                comment: reviewComment.value.trim() || null,
            });

            submitReviewBtn.disabled = false;
            submitReviewBtn.textContent = 'Gửi đánh giá';

            if (!res.success) {
                if (res.status === 401) {
                    window.location.href = "{{ route('login') }}";
                    return;
                }
                alert(res.message || 'Không thể gửi đánh giá.');
                return;
            }

            window.location.reload();
        });
    </script>
</x-app-layout>
