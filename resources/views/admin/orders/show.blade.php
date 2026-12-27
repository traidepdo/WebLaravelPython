<x-admin.admin-layout>
    @php
        $statusMap = [
            'pending'    => ['label' => 'Chờ xác nhận',  'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'confirmed'  => ['label' => 'Đã xác nhận',   'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
            'processing' => ['label' => 'Đang chuẩn bị', 'class' => 'bg-indigo-50 text-indigo-700 border-indigo-200'],
            'shipping'   => ['label' => 'Đang giao',     'class' => 'bg-purple-50 text-purple-700 border-purple-200'],
            'delivered'  => ['label' => 'Hoàn thành',    'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'cancelled'  => ['label' => 'Đã hủy',        'class' => 'bg-red-50 text-red-700 border-red-200'],
            'payment_unpaid'   => ['label' => 'Chưa thanh toán', 'class' => 'bg-zinc-100 text-zinc-700 border-zinc-200'],
            'payment_paid'     => ['label' => 'Đã thanh toán',   'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'payment_refunded' => ['label' => 'Đã hoàn tiền',    'class' => 'bg-orange-50 text-orange-700 border-orange-200'],
        ];

        $paymentMap = [
            'unpaid'   => ['label' => 'Chưa thanh toán', 'class' => 'bg-zinc-100 text-zinc-600'],
            'paid'     => ['label' => 'Đã thanh toán',   'class' => 'bg-emerald-50 text-emerald-700'],
            'refunded' => ['label' => 'Đã hoàn tiền',    'class' => 'bg-orange-50 text-orange-700'],
        ];

        $currentStatus = $statusMap[$order->status] ?? ['label' => $order->status, 'class' => 'bg-zinc-100 text-zinc-600 border-zinc-200'];
        $currentPayment = $paymentMap[$order->payment_status] ?? ['label' => $order->payment_status, 'class' => 'bg-zinc-100 text-zinc-600'];
    @endphp

    <div class="max-w-6xl mx-auto">

        {{-- 1. HEADER & NÚT QUAY LẠI --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div class="flex items-start gap-3">
                <a href="{{ route('admin.orders.index') }}"
                   class="mt-0.5 w-9 h-9 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-100 text-zinc-600 flex items-center justify-center transition-colors shrink-0">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-2xl font-bold text-zinc-900 tracking-tight">{{ $order->order_number }}</h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium border {{ $currentStatus['class'] }}">
                            {{ $currentStatus['label'] }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium {{ $currentPayment['class'] }}">
                            {{ $currentPayment['label'] }}
                        </span>
                    </div>
                    <p class="text-sm text-zinc-500 mt-1">
                        Đặt lúc {{ $order->created_at?->format('d/m/Y H:i') }}
                        @if ($order->user)
                            · Tài khoản: <span class="text-zinc-700 font-medium">{{ $order->user->name }}</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- 2. LAYOUT 2 CỘT --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- CỘT TRÁI (8 phần): Sản phẩm + Timeline lịch sử --}}
            <div class="lg:col-span-8 space-y-6">

                {{-- DANH SÁCH SẢN PHẨM --}}
                <div class="bg-white rounded-xl border border-zinc-200/80 shadow-sm overflow-hidden">
                    <div class="px-5 py-3.5 bg-zinc-50/80 border-b border-zinc-200/80 flex items-center justify-between">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-zinc-500">
                            Sản phẩm đã đặt ({{ $order->items->sum('quantity') }})
                        </h3>
                    </div>

                    <div class="divide-y divide-zinc-100">
                        @foreach ($order->items as $item)
                            @php
                                $thumb = $item->productVariant?->imagevaraiant?->image_path
                                    ?? $item->productVariant?->product?->primaryImage?->image_path
                                    ?? null;
                                $thumbUrl = $thumb
                                    ? (str_starts_with($thumb, 'http') ? $thumb : asset('storage/' . $thumb))
                                    : null;
                            @endphp
                            <div class="px-5 py-4 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    @if ($thumbUrl)
                                        <img src="{{ $thumbUrl }}" alt="{{ $item->product_name }}"
                                             class="w-14 h-14 rounded-lg object-cover border border-zinc-200 shrink-0">
                                    @else
                                        <span class="w-14 h-14 rounded-lg bg-zinc-100 text-zinc-400 flex items-center justify-center border border-zinc-200 shrink-0">
                                            <i class="fa-regular fa-image"></i>
                                        </span>
                                    @endif

                                    <div class="min-w-0">
                                        <div class="text-sm font-semibold text-zinc-900 truncate">
                                            {{ $item->product_name }}
                                        </div>
                                        @if ($item->variant_info)
                                            <div class="text-xs text-zinc-500 mt-0.5">{{ $item->variant_info }}</div>
                                        @endif
                                        @if ($item->sku)
                                            <div class="text-[11px] font-mono text-zinc-400 mt-0.5">SKU: {{ $item->sku }}</div>
                                        @endif
                                    </div>
                                </div>

                                <div class="text-right shrink-0">
                                    <div class="text-sm font-semibold text-zinc-900">
                                        {{ number_format($item->total_price, 0, ',', '.') }}đ
                                    </div>
                                    <div class="text-xs text-zinc-500 mt-0.5">
                                        {{ number_format($item->unit_price, 0, ',', '.') }}đ × {{ $item->quantity }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- TỔNG KẾT TIỀN --}}
                    <div class="px-5 py-4 bg-zinc-50/50 border-t border-zinc-100 space-y-2 text-sm">
                        <div class="flex items-center justify-between text-zinc-600">
                            <span>Tạm tính</span>
                            <span>{{ number_format($order->subtotal, 0, ',', '.') }}đ</span>
                        </div>
                        <div class="flex items-center justify-between text-zinc-600">
                            <span>Phí vận chuyển</span>
                            <span>{{ $order->shipping_fee > 0 ? number_format($order->shipping_fee, 0, ',', '.') . 'đ' : 'Miễn phí' }}</span>
                        </div>
                        @if ($order->discount_amount > 0)
                            <div class="flex items-center justify-between text-emerald-600">
                                <span>
                                    Giảm giá
                                    @if ($order->coupon)
                                        <span class="font-mono text-xs bg-emerald-50 px-1.5 py-0.5 rounded ml-1">{{ $order->coupon->code }}</span>
                                    @endif
                                </span>
                                <span>-{{ number_format($order->discount_amount, 0, ',', '.') }}đ</span>
                            </div>
                        @endif
                        <div class="flex items-center justify-between pt-2.5 border-t border-zinc-200/80 text-base font-bold text-zinc-900">
                            <span>Tổng cộng</span>
                            <span>{{ number_format($order->total_amount, 0, ',', '.') }}đ</span>
                        </div>
                    </div>
                </div>

                {{-- LỊCH SỬ TRẠNG THÁI (TIMELINE) --}}
                <div class="bg-white rounded-xl border border-zinc-200/80 shadow-sm overflow-hidden">
                    <div class="px-5 py-3.5 bg-zinc-50/80 border-b border-zinc-200/80">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-zinc-500">
                            Lịch sử trạng thái
                        </h3>
                    </div>

                    <div class="p-5">
                        @if ($order->statusHistories->isNotEmpty())
                            <div class="space-y-4 border-l-2 border-zinc-200 pl-4 ml-1.5">
                                @foreach ($order->statusHistories as $history)
                                    @php
                                        $hStatus = $statusMap[$history->status] ?? ['label' => $history->status, 'class' => 'bg-zinc-100 text-zinc-600 border-zinc-200'];
                                    @endphp
                                    <div class="relative">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium border {{ $hStatus['class'] }}">
                                                {{ $hStatus['label'] }}
                                            </span>
                                            <span class="text-xs text-zinc-400">
                                                {{ $history->created_at?->format('d/m/Y H:i') }}
                                            </span>
                                        </div>
                                        @if ($history->note)
                                            <p class="text-sm text-zinc-600 mt-1">{{ $history->note }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-zinc-400 text-center py-4">Chưa có lịch sử cập nhật trạng thái.</p>
                        @endif
                    </div>
                </div>

            </div>

            {{-- CỘT PHẢI (4 phần): Cập nhật trạng thái + Thanh toán + Thông tin khách --}}
            <div class="lg:col-span-4 space-y-6">

                {{-- CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG --}}
                <div class="bg-white rounded-xl border border-zinc-200/80 shadow-sm overflow-hidden">
                    <div class="px-5 py-3.5 bg-zinc-50/80 border-b border-zinc-200/80">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-zinc-500">
                            Cập nhật trạng thái
                        </h3>
                    </div>

                    <div class="p-5">
                        @if (!empty($allowedNextStatuses))
                            <form id="updateStatusForm" class="space-y-3.5">
                                <div>
                                    <label for="nextStatus" class="block text-xs font-medium text-zinc-600 mb-1.5">
                                        Chuyển sang trạng thái
                                    </label>
                                    <select id="nextStatus" name="status" required
                                            class="w-full text-sm text-zinc-800 bg-zinc-50/70 border border-zinc-200 rounded-lg px-3.5 py-2 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none cursor-pointer">
                                        @foreach ($allowedNextStatuses as $stKey)
                                            <option value="{{ $stKey }}">
                                                {{ $statusMap[$stKey]['label'] ?? $stKey }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="statusNote" class="block text-xs font-medium text-zinc-600 mb-1.5">
                                        Ghi chú / Lý do hủy (tùy chọn)
                                    </label>
                                    <textarea id="statusNote" name="note" rows="2"
                                              placeholder="Nhập ghi chú cập nhật..."
                                              class="w-full text-sm text-zinc-800 bg-zinc-50/70 placeholder-zinc-400 border border-zinc-200 rounded-lg px-3 py-2 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none"></textarea>
                                </div>

                                <button type="submit" id="btnSaveStatus"
                                        class="w-full inline-flex items-center justify-center gap-2 bg-[#18181B] hover:bg-zinc-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors">
                                    <span>Cập nhật đơn hàng</span>
                                </button>
                            </form>
                        @else
                            <p class="text-sm text-zinc-500">
                                Đơn hàng đang ở trạng thái <strong>{{ $currentStatus['label'] }}</strong> nên không thể chuyển tiếp trạng thái khác.
                            </p>
                        @endif
                    </div>
                </div>

                {{-- CẬP NHẬT THANH TOÁN --}}
                <div class="bg-white rounded-xl border border-zinc-200/80 shadow-sm overflow-hidden">
                    <div class="px-5 py-3.5 bg-zinc-50/80 border-b border-zinc-200/80">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-zinc-500">
                            Thanh toán
                        </h3>
                    </div>

                    <div class="p-5 space-y-3.5">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-zinc-500">Phương thức</span>
                            <span class="font-medium text-zinc-900 uppercase">{{ $order->payment_method }}</span>
                        </div>

                        <form id="updatePaymentForm" class="space-y-3 pt-2 border-t border-zinc-100">
                            <div>
                                <label for="paymentStatus" class="block text-xs font-medium text-zinc-600 mb-1.5">
                                    Trạng thái thanh toán
                                </label>
                                <select id="paymentStatus" name="payment_status"
                                        class="w-full text-sm text-zinc-800 bg-zinc-50/70 border border-zinc-200 rounded-lg px-3.5 py-2 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none cursor-pointer">
                                    <option value="unpaid" {{ $order->payment_status === 'unpaid' ? 'selected' : '' }}>Chưa thanh toán</option>
                                    <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                                    <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Đã hoàn tiền</option>
                                </select>
                            </div>

                            <button type="submit" id="btnSavePayment"
                                    class="w-full inline-flex items-center justify-center gap-2 bg-white hover:bg-zinc-100 text-zinc-800 border border-zinc-200 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                                <span>Lưu thanh toán</span>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- THÔNG TIN KHÁCH HÀNG & GIAO HÀNG --}}
                <div class="bg-white rounded-xl border border-zinc-200/80 shadow-sm overflow-hidden">
                    <div class="px-5 py-3.5 bg-zinc-50/80 border-b border-zinc-200/80">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-zinc-500">
                            Thông tin nhận hàng
                        </h3>
                    </div>

                    <div class="p-5 space-y-3 text-sm">
                        <div>
                            <div class="text-xs text-zinc-400">Người nhận</div>
                            <div class="font-medium text-zinc-900 mt-0.5">{{ $order->customer_name }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-zinc-400">Số điện thoại</div>
                            <div class="text-zinc-800 mt-0.5">{{ $order->customer_phone }}</div>
                        </div>
                        @if ($order->customer_email)
                            <div>
                                <div class="text-xs text-zinc-400">Email</div>
                                <div class="text-zinc-800 mt-0.5">{{ $order->customer_email }}</div>
                            </div>
                        @endif
                        <div>
                            <div class="text-xs text-zinc-400">Địa chỉ giao hàng</div>
                            <div class="text-zinc-800 mt-0.5 leading-relaxed">{{ $order->shipping_address }}</div>
                        </div>
                        @if ($order->customer_note)
                            <div class="pt-2.5 border-t border-zinc-100">
                                <div class="text-xs text-zinc-400">Ghi chú của khách</div>
                                <div class="text-zinc-700 mt-0.5 italic">"{{ $order->customer_note }}"</div>
                            </div>
                        @endif
                        @if ($order->status === 'cancelled' && ($order->cancel_reason || $order->cancel_note))
                            <div class="pt-2.5 border-t border-red-100 bg-red-50/60 -mx-5 -mb-5 px-5 py-3.5">
                                <div class="text-xs font-semibold text-red-700">Lý do hủy đơn</div>
                                <div class="text-sm text-red-600 mt-0.5">{{ $order->cancel_reason }}</div>
                                @if ($order->cancel_note)
                                    <div class="text-xs text-red-500 mt-0.5">{{ $order->cancel_note }}</div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

        // Cập nhật trạng thái đơn hàng
        document.getElementById('updateStatusForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const status = document.getElementById('nextStatus').value;
            const note = document.getElementById('statusNote').value.trim();

            if (status === 'cancelled' && !confirm('Bạn có chắc muốn hủy đơn hàng này? Tồn kho sẽ được hoàn lại.')) {
                return;
            }

            const btn = document.getElementById('btnSaveStatus');
            btn.disabled = true;

            try {
                const res = await fetch("{{ route('admin.orders.update-status', $order) }}", {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ status, note: note || null }),
                });

                const data = await res.json();
                if (res.ok && data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || 'Cập nhật trạng thái thất bại.');
                    btn.disabled = false;
                }
            } catch (err) {
                alert('Có lỗi kết nối, vui lòng thử lại.');
                btn.disabled = false;
            }
        });

        // Cập nhật trạng thái thanh toán
        document.getElementById('updatePaymentForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const paymentStatus = document.getElementById('paymentStatus').value;
            const btn = document.getElementById('btnSavePayment');
            btn.disabled = true;

            try {
                const res = await fetch("{{ route('admin.orders.update-payment-status', $order) }}", {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ payment_status: paymentStatus }),
                });

                const data = await res.json();
                if (res.ok && data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || 'Cập nhật thanh toán thất bại.');
                    btn.disabled = false;
                }
            } catch (err) {
                alert('Có lỗi kết nối, vui lòng thử lại.');
                btn.disabled = false;
            }
        });
    </script>
</x-admin.admin-layout>
