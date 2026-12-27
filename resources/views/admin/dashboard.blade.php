<x-admin.admin-layout>
    <div class="max-w-7xl mx-auto space-y-6">

        {{-- 1. HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-zinc-900 tracking-tight">Dashboard</h2>
                <p class="text-sm text-zinc-500 mt-1">Tổng quan doanh thu, đơn hàng, sản phẩm và hoạt động cửa hàng.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.orders.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-50 transition-colors">
                    <i class="fa-solid fa-shopping-cart text-xs"></i>
                    <span>Xem đơn hàng</span>
                </a>
                <a href="{{ route('admin.create-product') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium bg-[#18181B] hover:bg-zinc-800 text-white transition-colors">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>Thêm sản phẩm</span>
                </a>
            </div>
        </div>

        {{-- 2. KPI CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-xl border border-zinc-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500">Tổng doanh thu</span>
                    <span class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i class="fa-solid fa-sack-dollar"></i>
                    </span>
                </div>
                <p class="text-xl font-bold text-zinc-900">{{ number_format($stats['total_revenue'], 0, ',', '.') }} đ</p>
                <p class="text-xs text-emerald-600 mt-1">Tháng này: {{ number_format($stats['monthly_revenue'], 0, ',', '.') }} đ</p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-zinc-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500">Đơn hàng</span>
                    <span class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-receipt"></i>
                    </span>
                </div>
                <p class="text-2xl font-bold text-zinc-900">{{ number_format($stats['total_orders']) }}</p>
                <p class="text-xs {{ $stats['pending_orders'] > 0 ? 'text-amber-600 font-medium' : 'text-zinc-500' }} mt-1">
                    {{ $stats['pending_orders'] }} đơn đang chờ xác nhận
                </p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-zinc-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500">Sản phẩm &amp; Kho</span>
                    <span class="w-9 h-9 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </span>
                </div>
                <p class="text-2xl font-bold text-zinc-900">{{ number_format($stats['total_products']) }}</p>
                <p class="text-xs {{ $stats['low_stock'] > 0 ? 'text-amber-600 font-medium' : 'text-zinc-500' }} mt-1">
                    {{ $stats['low_stock'] }} biến thể sắp hết hàng (&le; 5)
                </p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-zinc-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500">Người dùng &amp; Đánh giá</span>
                    <span class="w-9 h-9 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center">
                        <i class="fa-solid fa-users"></i>
                    </span>
                </div>
                <p class="text-2xl font-bold text-zinc-900">{{ number_format($stats['total_users']) }}</p>
                <p class="text-xs text-zinc-500 mt-1">
                    @if ($stats['total_reviews'] > 0)
                        {{ number_format($stats['avg_rating'], 1) }}/5.0 ★ ({{ number_format($stats['total_reviews']) }} đánh giá)
                    @else
                        Chưa có đánh giá
                    @endif
                </p>
            </div>
        </div>

        {{-- 3. BIỂU ĐỒ DOANH THU 7 NGÀY & TOP SẢN PHẨM --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-7 bg-white p-5 rounded-xl border border-zinc-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-zinc-900">Doanh thu 7 ngày gần nhất</h3>
                        <p class="text-xs text-zinc-500 mt-0.5">Không tính đơn đã huỷ hoặc hoàn tiền</p>
                    </div>
                </div>

                @php
                    $maxRevenue = max(1, collect($dailyChart)->max('revenue'));
                @endphp

                <div class="h-52 flex items-end gap-3 pt-4 pb-2 border-b border-zinc-100">
                    @foreach ($dailyChart as $day)
                        @php
                            $pct = $day['revenue'] > 0 ? max(8, round(($day['revenue'] / $maxRevenue) * 100)) : 3;
                        @endphp
                        <div class="flex-1 flex flex-col items-center justify-end h-full group"
                             title="{{ $day['label'] }}: {{ number_format($day['revenue'], 0, ',', '.') }} đ ({{ $day['orders'] }} đơn)">
                            <span class="text-[10px] font-semibold text-zinc-600 mb-1">
                                {{ $day['orders'] }} đơn
                            </span>
                            <div class="w-full max-w-[44px] rounded-t-md transition-all duration-300 {{ $day['revenue'] > 0 ? 'bg-[#18181B] group-hover:bg-emerald-600' : 'bg-zinc-200' }}"
                                 style="height: {{ $pct }}%;"></div>
                        </div>
                    @endforeach
                </div>
                <div class="flex gap-3 mt-2">
                    @foreach ($dailyChart as $day)
                        <div class="flex-1 text-center text-[11px] text-zinc-500 font-medium">{{ $day['label'] }}</div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 bg-white p-5 rounded-xl border border-zinc-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-zinc-900">Top sản phẩm bán chạy</h3>
                        <p class="text-xs text-zinc-500 mt-0.5">Theo số lượng bán ra từ đơn hàng</p>
                    </div>
                    <a href="{{ route('admin.product') }}" class="text-xs font-medium text-zinc-600 hover:text-zinc-900 underline">
                        Xem tất cả
                    </a>
                </div>

                @if ($topProducts->isNotEmpty())
                    <ul class="divide-y divide-zinc-100">
                        @foreach ($topProducts as $idx => $item)
                            <li class="py-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-6 h-6 rounded-md text-xs font-bold flex items-center justify-center shrink-0 {{ $idx === 0 ? 'bg-[#18181B] text-white' : 'bg-zinc-100 text-zinc-600' }}">
                                        {{ $idx + 1 }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-zinc-900 truncate">{{ $item->name }}</p>
                                        <p class="text-xs text-zinc-500">{{ number_format($item->total_sold) }} sản phẩm</p>
                                    </div>
                                </div>
                                <span class="text-xs font-semibold text-zinc-900 whitespace-nowrap">
                                    {{ number_format($item->total_revenue, 0, ',', '.') }} đ
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="h-44 flex items-center justify-center text-sm text-zinc-400">
                        Chưa có dữ liệu sản phẩm bán ra.
                    </div>
                @endif
            </div>
        </div>

        {{-- 4. ĐƠN HÀNG GẦN ĐÂY --}}
        @php
            $statusBadge = [
                'pending'    => ['label' => 'Chờ xác nhận',  'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                'confirmed'  => ['label' => 'Đã xác nhận',   'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
                'processing' => ['label' => 'Đang chuẩn bị', 'class' => 'bg-indigo-50 text-indigo-700 border-indigo-200'],
                'shipping'   => ['label' => 'Đang giao',     'class' => 'bg-purple-50 text-purple-700 border-purple-200'],
                'delivered'  => ['label' => 'Hoàn thành',    'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                'cancelled'  => ['label' => 'Đã hủy',        'class' => 'bg-red-50 text-red-700 border-red-200'],
            ];
        @endphp

        <div class="bg-white rounded-xl border border-zinc-200/80 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-zinc-900">Đơn hàng gần đây</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-zinc-600 hover:text-zinc-900 underline">
                    Quản lý đơn hàng
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-zinc-50/80 border-b border-zinc-200/80 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                            <th class="px-5 py-3">Mã đơn</th>
                            <th class="px-5 py-3">Khách hàng</th>
                            <th class="px-5 py-3">Số SP</th>
                            <th class="px-5 py-3">Tổng tiền</th>
                            <th class="px-5 py-3">Trạng thái</th>
                            <th class="px-5 py-3 text-right">Ngày đặt</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse ($recentOrders as $order)
                            @php
                                $badge = $statusBadge[$order->status] ?? ['label' => $order->status, 'class' => 'bg-zinc-100 text-zinc-600 border-zinc-200'];
                            @endphp
                            <tr class="hover:bg-zinc-50/60 transition-colors">
                                <td class="px-5 py-3.5 font-semibold text-zinc-900 whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">
                                        #{{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-medium text-zinc-800">{{ $order->customer_name }}</p>
                                    <p class="text-xs text-zinc-500">{{ $order->customer_phone }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-zinc-600">{{ $order->items_count }}</td>
                                <td class="px-5 py-3.5 font-semibold text-zinc-900 whitespace-nowrap">
                                    {{ number_format($order->total_amount, 0, ',', '.') }} đ
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $badge['class'] }}">
                                        {{ $badge['label'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right text-xs text-zinc-500 whitespace-nowrap">
                                    {{ $order->created_at?->format('d/m/Y H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-zinc-400 text-sm">
                                    Chưa có đơn hàng nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin.admin-layout>
