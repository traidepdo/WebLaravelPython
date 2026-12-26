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
                            "primary": "#000000",
                            "secondary-container": "#e0e5cc",
                            "on-secondary-fixed-variant": "#444937",
                            "on-error": "#ffffff",
                            "secondary": "#5c614d",
                            "on-error-container": "#93000a",
                            "on-surface-variant": "#444748",
                            "outline-variant": "#c4c7c7",
                            "error": "#ba1a1a",
                            "error-container": "#ffdad6",
                            "surface-container": "#f0eded",
                            "surface-container-lowest": "#ffffff",
                            "on-surface": "#1b1c1c",
                            "on-primary": "#ffffff"
                        },
                        "spacing": {
                            "gutter": "2rem",
                            "space-lg": "4rem",
                            "space-xs": "0.5rem",
                            "space-sm": "1rem",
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
                            "headline-lg": ["36px", { "lineHeight": "44px", "letterSpacing": "-0.01em", "fontWeight": "400" }],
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

        $paymentStatusMap = [
            'unpaid'   => 'Chưa thanh toán',
            'paid'     => 'Đã thanh toán',
            'failed'   => 'Thanh toán thất bại',
            'refunded' => 'Đã hoàn tiền',
        ];

        $badge = $statusMap[$order->status] ?? ['label' => $order->status, 'class' => 'bg-surface-container text-on-surface border-outline-variant'];
    @endphp

    <div class="max-w-6xl mx-auto px-gutter py-space-lg">
        <!-- Header -->
        <div class="mb-space-md flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <a href="{{ route('user.orders.index') }}"
                   class="inline-flex items-center gap-1 text-label-md uppercase tracking-wider text-on-surface-variant hover:text-primary mb-2">
                    <span class="material-symbols-outlined text-sm">arrow_back</span>
                    <span>Quay lại danh sách đơn hàng</span>
                </a>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-headline-lg font-headline-lg text-primary">Đơn hàng #{{ $order->order_number }}</h1>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-label-sm uppercase border {{ $badge['class'] }}">
                        {{ $badge['label'] }}
                    </span>
                </div>
                <p class="text-body-sm text-on-surface-variant mt-1">
                    Ngày đặt: {{ $order->created_at?->format('d/m/Y H:i') }}
                    @if ($order->tracking_code)
                        <span class="mx-2">·</span>
                        Mã vận đơn: <strong class="text-primary">{{ $order->tracking_code }}</strong>
                    @endif
                </p>
            </div>

            @if ($order->status === 'pending')
                <button type="button"
                        id="btn-open-cancel-detail"
                        class="px-4 py-2 text-label-md uppercase tracking-wider border border-error text-error hover:bg-error hover:text-on-error transition-colors"
                        data-order-number="{{ $order->order_number }}"
                        data-cancel-url="{{ route('user.orders.cancel', $order) }}">
                    Hủy đơn hàng
                </button>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-md">
            <!-- Left: Items -->
            <div class="lg:col-span-8 space-y-space-md">
                <section class="bg-surface-container-low border border-outline-variant/30 rounded overflow-hidden">
                    <div class="px-space-md py-4 bg-surface-container border-b border-outline-variant/20">
                        <h2 class="text-headline-sm font-headline-sm text-primary">
                            Sản phẩm trong đơn ({{ $order->items->sum('quantity') }})
                        </h2>
                    </div>

                    <div class="px-space-md divide-y divide-outline-variant/20">
                        @foreach ($order->items as $item)
                            @php
                                $productId = $item->productVariant?->product_id;
                                $itemImage = $item->productVariant?->imagevaraiant?->image_path
                                    ?? $item->productVariant?->product?->primaryImage?->image_path;
                                $existingReview = $productId ? ($reviewsByProduct[$productId] ?? null) : null;
                            @endphp
                            <div class="py-4 flex flex-col sm:flex-row gap-4">
                                <img class="w-24 h-32 object-cover bg-surface-container rounded border border-outline-variant/20 shrink-0"
                                     src="{{ asset('storage/' . ($itemImage ?? 'default.png')) }}"
                                     alt="{{ $item->product_name }}">

                                <div class="flex-1 flex flex-col justify-between gap-2">
                                    <div>
                                        <div class="flex flex-wrap justify-between gap-2">
                                            <h3 class="text-body-lg font-medium text-primary">{{ $item->product_name }}</h3>
                                            <span class="text-body-lg font-semibold text-primary whitespace-nowrap">
                                                {{ number_format($item->total_price, 0, ',', '.') }} VND
                                            </span>
                                        </div>

                                        @if ($item->sku)
                                            <p class="text-body-sm text-on-surface-variant mt-0.5">SKU: {{ $item->sku }}</p>
                                        @endif

                                        @if ($item->variant_info)
                                            <p class="text-body-sm text-on-surface-variant mt-0.5">{{ $item->variant_info }}</p>
                                        @endif
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                                        <p class="text-body-sm text-on-surface-variant">
                                            Đơn giá: <strong class="text-primary">{{ number_format($item->unit_price, 0, ',', '.') }} VND</strong>
                                            <span class="mx-2">×</span>
                                            Số lượng: <strong class="text-primary">{{ $item->quantity }}</strong>
                                        </p>

                                        @if ($order->status === 'delivered' && $productId)
                                            <button type="button"
                                                    class="btn-open-review inline-flex items-center gap-1 px-3 py-1.5 text-label-sm uppercase tracking-wider border transition-colors {{ $existingReview ? 'border-secondary text-secondary hover:bg-secondary-container/40' : 'border-primary text-primary hover:bg-primary hover:text-on-primary' }}"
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
                            </div>
                        @endforeach
                    </div>
                </section>

                @if ($order->status === 'cancelled' && ($order->cancel_reason || $order->cancel_note))
                    <section class="p-space-md rounded bg-error-container/40 border border-error/20 text-body-md text-on-error-container">
                        <h3 class="font-semibold mb-1">Thông tin hủy đơn</h3>
                        <p>Lý do hủy: <strong>{{ $order->cancel_reason ?? 'Không có' }}</strong></p>
                        @if ($order->cancel_note)
                            <p class="mt-1">Nội dung hủy đơn: {{ $order->cancel_note }}</p>
                        @endif
                        @if ($order->cancelled_at)
                            <p class="mt-1 text-body-sm opacity-80">Thời gian hủy: {{ $order->cancelled_at->format('d/m/Y H:i') }}</p>
                        @endif
                    </section>
                @endif

                @if ($order->statusHistories->isNotEmpty())
                    <section class="bg-surface-container-low border border-outline-variant/30 rounded p-space-md">
                        <h2 class="text-headline-sm font-headline-sm text-primary mb-space-sm">Lịch sử trạng thái</h2>
                        <ul class="space-y-3 text-body-sm">
                            @foreach ($order->statusHistories as $history)
                                <li class="flex items-start justify-between gap-4 border-l-2 border-primary pl-3">
                                    <div>
                                        <p class="font-medium text-primary">
                                            {{ $statusMap[$history->status]['label'] ?? $history->status }}
                                        </p>
                                        @if ($history->note)
                                            <p class="text-on-surface-variant mt-0.5">{{ $history->note }}</p>
                                        @endif
                                    </div>
                                    <span class="text-on-surface-variant whitespace-nowrap">
                                        {{ $history->created_at?->format('d/m/Y H:i') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>

            <!-- Right: Summary & Shipping -->
            <div class="lg:col-span-4 space-y-space-md">
                <section class="bg-surface-container-low border border-outline-variant/30 rounded p-space-md">
                    <h2 class="text-headline-sm font-headline-sm text-primary mb-space-sm pb-2 border-b border-outline-variant/20">
                        Tóm tắt thanh toán
                    </h2>
                    <div class="space-y-2 text-body-md">
                        <div class="flex justify-between text-on-surface-variant">
                            <span>Tạm tính</span>
                            <span>{{ number_format($order->subtotal, 0, ',', '.') }} VND</span>
                        </div>
                        <div class="flex justify-between text-on-surface-variant">
                            <span>Phí vận chuyển</span>
                            <span>{{ $order->shipping_fee > 0 ? number_format($order->shipping_fee, 0, ',', '.') . ' VND' : 'Miễn phí' }}</span>
                        </div>
                        @if ($order->discount_amount > 0)
                            <div class="flex justify-between text-secondary">
                                <span>Giảm giá {{ $order->coupon ? '(' . $order->coupon->code . ')' : '' }}</span>
                                <span>-{{ number_format($order->discount_amount, 0, ',', '.') }} VND</span>
                            </div>
                        @endif
                        <div class="pt-3 border-t border-outline-variant/20 flex justify-between text-body-lg font-semibold text-primary">
                            <span>Tổng thanh toán</span>
                            <span>{{ number_format($order->total_amount, 0, ',', '.') }} VND</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-outline-variant/20 space-y-1 text-body-sm text-on-surface-variant">
                        <p>Phương thức: <strong class="text-primary">{{ $paymentMethodMap[$order->payment_method] ?? strtoupper($order->payment_method) }}</strong></p>
                        <p>Trạng thái thanh toán: <strong class="text-primary">{{ $paymentStatusMap[$order->payment_status] ?? $order->payment_status }}</strong></p>
                    </div>
                </section>

                <section class="bg-surface-container-low border border-outline-variant/30 rounded p-space-md">
                    <h2 class="text-headline-sm font-headline-sm text-primary mb-space-sm pb-2 border-b border-outline-variant/20">
                        Thông tin nhận hàng
                    </h2>
                    <div class="space-y-1.5 text-body-sm text-on-surface-variant">
                        <p class="text-body-md font-medium text-primary">{{ $order->customer_name }}</p>
                        <p>{{ $order->customer_phone }}</p>
                        @if ($order->customer_email)
                            <p>{{ $order->customer_email }}</p>
                        @endif
                        <p class="pt-1">{{ $order->shipping_address }}</p>
                        @if ($order->customer_note)
                            <div class="mt-3 pt-3 border-t border-outline-variant/20">
                                <p class="font-medium text-primary">Ghi chú của bạn:</p>
                                <p class="mt-0.5">{{ $order->customer_note }}</p>
                            </div>
                        @endif
                    </div>
                </section>
            </div>
        </div>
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
                    <div class="flex items-center gap-2">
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
        const cancelModal = document.getElementById('cancel-order-modal');
        const cancelForm = document.getElementById('cancel-order-form');
        const cancelOrderNumber = document.getElementById('cancel-order-number');
        const submitCancelBtn = document.getElementById('btn-submit-cancel-order');
        let activeCancelUrl = '';

        const openCancelBtn = document.getElementById('btn-open-cancel-detail');
        openCancelBtn?.addEventListener('click', () => {
            activeCancelUrl = openCancelBtn.dataset.cancelUrl;
            cancelOrderNumber.textContent = '#' + openCancelBtn.dataset.orderNumber;
            cancelForm.reset();
            cancelModal.classList.remove('hidden');
            cancelModal.classList.add('flex');
        });

        function closeCancelModal() {
            cancelModal.classList.add('hidden');
            cancelModal.classList.remove('flex');
        }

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
                alert(res.message || 'Không thể hủy đơn hàng.');
                return;
            }

            window.location.reload();
        });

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
            btn.addEventListener('click', () => renderStars(Number(btn.dataset.value)));
        });

        document.querySelectorAll('.btn-open-review').forEach((btn) => {
            btn.addEventListener('click', () => {
                activeReviewUrl = btn.dataset.orderUrl;
                reviewProductName.textContent = btn.dataset.productName;
                reviewProductId.value = btn.dataset.productId;
                reviewComment.value = btn.dataset.comment || '';
                renderStars(Number(btn.dataset.rating) || 5);
                reviewModal.classList.remove('hidden');
                reviewModal.classList.add('flex');
            });
        });

        function closeReviewModal() {
            reviewModal.classList.add('hidden');
            reviewModal.classList.remove('flex');
        }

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
                alert(res.message || 'Không thể gửi đánh giá.');
                return;
            }

            window.location.reload();
        });
    </script>
</x-app-layout>
