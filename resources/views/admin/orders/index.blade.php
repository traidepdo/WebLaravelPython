<x-admin.admin-layout>
    <div class="max-w-6xl mx-auto">

        {{-- 1. HEADER TRANG --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-zinc-900 tracking-tight">Quản lý đơn hàng</h2>
                <p class="text-sm text-zinc-500 mt-1">Theo dõi, lọc trạng thái và xử lý đơn hàng của toàn bộ khách hàng.</p>
            </div>
        </div>

        {{-- 2. TABS LỌC TRẠNG THÁI --}}
        @php
            $statusTabs = [
                'all'        => ['label' => 'Tất cả',        'count' => $counts['all'] ?? 0],
                'pending'    => ['label' => 'Chờ xác nhận',  'count' => $counts['pending'] ?? 0],
                'confirmed'  => ['label' => 'Đã xác nhận',   'count' => $counts['confirmed'] ?? 0],
                'processing' => ['label' => 'Đang chuẩn bị', 'count' => $counts['processing'] ?? 0],
                'shipping'   => ['label' => 'Đang giao',     'count' => $counts['shipping'] ?? 0],
                'delivered'  => ['label' => 'Hoàn thành',    'count' => $counts['delivered'] ?? 0],
                'cancelled'  => ['label' => 'Đã hủy',        'count' => $counts['cancelled'] ?? 0],
            ];

            $statusBadge = [
                'pending'    => ['label' => 'Chờ xác nhận',  'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                'confirmed'  => ['label' => 'Đã xác nhận',   'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
                'processing' => ['label' => 'Đang chuẩn bị', 'class' => 'bg-indigo-50 text-indigo-700 border-indigo-200'],
                'shipping'   => ['label' => 'Đang giao',     'class' => 'bg-purple-50 text-purple-700 border-purple-200'],
                'delivered'  => ['label' => 'Hoàn thành',    'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                'cancelled'  => ['label' => 'Đã hủy',        'class' => 'bg-red-50 text-red-700 border-red-200'],
            ];

            $paymentBadge = [
                'unpaid'   => ['label' => 'Chưa thanh toán', 'class' => 'bg-zinc-100 text-zinc-600'],
                'paid'     => ['label' => 'Đã thanh toán',   'class' => 'bg-emerald-50 text-emerald-700'],
                'refunded' => ['label' => 'Đã hoàn tiền',    'class' => 'bg-orange-50 text-orange-700'],
            ];
        @endphp

        <div class="flex items-center gap-2 overflow-x-auto pb-2 mb-4">
            @foreach ($statusTabs as $key => $tabInfo)
                @php
                    $isActive = ($status ?? 'all') === $key;
                @endphp
                <a href="{{ route('admin.orders.index', array_filter(['status' => $key, 'search' => $search, 'payment_status' => $paymentStatus !== 'all' ? $paymentStatus : null])) }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-xs font-medium whitespace-nowrap border transition-all
                          {{ $isActive
                              ? 'bg-[#18181B] text-white border-[#18181B] shadow-sm'
                              : 'bg-white text-zinc-600 border-zinc-200 hover:bg-zinc-50 hover:text-zinc-900' }}">
                    <span>{{ $tabInfo['label'] }}</span>
                    <span class="px-1.5 py-0.5 rounded-md text-[11px] {{ $isActive ? 'bg-white/20 text-white' : 'bg-zinc-100 text-zinc-500' }}">
                        {{ $tabInfo['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        {{-- 3. THANH TÌM KIẾM & LỌC THANH TOÁN --}}
        <div class="bg-white p-4 rounded-xl border border-zinc-200/80 shadow-sm mb-5">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <input type="hidden" name="status" value="{{ $status ?? 'all' }}">

                <div class="sm:col-span-6 min-w-0">
                    <label for="search" class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                        Tìm kiếm
                    </label>
                    <input type="text" id="search" name="search" value="{{ $search ?? '' }}"
                           placeholder="Mã đơn, tên khách, SĐT hoặc email..."
                           class="w-full text-sm text-zinc-800 bg-zinc-50/70 placeholder-zinc-400 border border-zinc-200 rounded-lg px-3.5 py-2 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                </div>

                <div class="sm:col-span-3 min-w-0">
                    <label for="payment_status" class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                        Thanh toán
                    </label>
                    <select id="payment_status" name="payment_status"
                            class="w-full text-sm text-zinc-800 bg-zinc-50/70 border border-zinc-200 rounded-lg px-3.5 py-2 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none cursor-pointer">
                        <option value="all" {{ ($paymentStatus ?? 'all') === 'all' ? 'selected' : '' }}>Tất cả</option>
                        <option value="unpaid" {{ ($paymentStatus ?? '') === 'unpaid' ? 'selected' : '' }}>Chưa thanh toán</option>
                        <option value="paid" {{ ($paymentStatus ?? '') === 'paid' ? 'selected' : '' }}>Đã thanh toán</option>
                        <option value="refunded" {{ ($paymentStatus ?? '') === 'refunded' ? 'selected' : '' }}>Đã hoàn tiền</option>
                    </select>
                </div>

                <div class="sm:col-span-3 flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-2 bg-[#18181B] hover:bg-zinc-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        <span>Lọc</span>
                    </button>
                    <a href="{{ route('admin.orders.index') }}"
                       class="inline-flex items-center justify-center px-3.5 py-2 text-sm font-medium text-zinc-600 bg-white border border-zinc-200 hover:bg-zinc-100 rounded-lg transition-colors">
                        Đặt lại
                    </a>
                </div>
            </form>
        </div>

        {{-- 4. BẢNG DANH SÁCH ĐƠN HÀNG --}}
        <div class="bg-white rounded-xl border border-zinc-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-zinc-50/80 border-b border-zinc-200/80 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                            <th class="px-5 py-3.5">Đơn hàng</th>
                            <th class="px-5 py-3.5">Khách hàng</th>
                            <th class="px-5 py-3.5">Tổng tiền</th>
                            <th class="px-5 py-3.5">Thanh toán</th>
                            <th class="px-5 py-3.5">Trạng thái</th>
                            <th class="px-5 py-3.5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 text-sm">
                        @forelse ($orders as $order)
                            @php
                                $firstItem = $order->items->first();
                                $thumb = $firstItem?->productVariant?->imagevaraiant?->image_path
                                    ?? $firstItem?->productVariant?->product?->primaryImage?->image_path
                                    ?? null;
                                $thumbUrl = $thumb ? (str_starts_with($thumb, 'http') ? $thumb : asset('storage/' . $thumb)) : null;

                                $st = $statusBadge[$order->status] ?? ['label' => $order->status, 'class' => 'bg-zinc-100 text-zinc-600 border-zinc-200'];
                                $pay = $paymentBadge[$order->payment_status] ?? ['label' => $order->payment_status, 'class' => 'bg-zinc-100 text-zinc-600'];
                            @endphp
                            <tr class="hover:bg-zinc-50/90 transition-colors">
                                {{-- Mã đơn + ảnh sản phẩm đại diện --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($thumbUrl)
                                            <img src="{{ $thumbUrl }}" alt="{{ $order->order_number }}"
                                                 class="w-11 h-11 rounded-lg object-cover border border-zinc-200 shrink-0">
                                        @else
                                            <span class="w-11 h-11 rounded-lg bg-zinc-100 text-zinc-400 flex items-center justify-center border border-zinc-200 shrink-0">
                                                <i class="fa-solid fa-bag-shopping text-sm"></i>
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.orders.show', $order) }}"
                                               class="font-semibold text-zinc-900 hover:underline block">
                                                {{ $order->order_number }}
                                            </a>
                                            <div class="text-xs text-zinc-400 mt-0.5">
                                                {{ $order->created_at?->format('d/m/Y H:i') }} · {{ $order->items->sum('quantity') }} sp
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Khách hàng --}}
                                <td class="px-5 py-4">
                                    <div class="font-medium text-zinc-800">{{ $order->customer_name }}</div>
                                    <div class="text-xs text-zinc-500 mt-0.5">{{ $order->customer_phone }}</div>
                                </td>

                                {{-- Tổng tiền --}}
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-zinc-900">
                                        {{ number_format($order->total_amount, 0, ',', '.') }}đ
                                    </div>
                                    <div class="text-[11px] uppercase text-zinc-400 mt-0.5">
                                        {{ $order->payment_method }}
                                    </div>
                                </td>

                                {{-- Thanh toán --}}
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium {{ $pay['class'] }}">
                                        {{ $pay['label'] }}
                                    </span>
                                </td>

                                {{-- Trạng thái đơn --}}
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium border {{ $st['class'] }}">
                                        {{ $st['label'] }}
                                    </span>
                                </td>

                                {{-- Thao tác --}}
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-zinc-700 bg-white border border-zinc-200 hover:bg-zinc-100 hover:text-zinc-900 rounded-lg transition-colors">
                                        <i class="fa-regular fa-eye text-[11px]"></i>
                                        <span>Chi tiết</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 px-6 text-center">
                                    <div class="w-12 h-12 rounded-full bg-zinc-100 text-zinc-400 flex items-center justify-center mx-auto mb-3">
                                        <i class="fa-solid fa-box-open text-lg"></i>
                                    </div>
                                    <p class="text-sm font-medium text-zinc-800">Không tìm thấy đơn hàng nào</p>
                                    <p class="text-xs text-zinc-400 mt-1">Thử thay đổi bộ lọc trạng thái hoặc từ khóa tìm kiếm.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Footer phân trang --}}
            @if ($orders->hasPages() || $orders->total() > 0)
                <div class="px-5 py-3.5 bg-zinc-50/50 border-t border-zinc-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-zinc-500">
                    <span>Hiển thị {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }} / {{ $orders->total() }} đơn hàng</span>
                    <div>
                        {{ $orders->links() }}
                    </div>
                </div>
            @endif
        </div>

    </div>
</x-admin.admin-layout>
