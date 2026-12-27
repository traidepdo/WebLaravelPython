<x-admin.admin-layout>
    <div class="max-w-6xl mx-auto">

        {{-- 1. HEADER & NÚT THÊM BIẾN THỂ --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div class="flex items-start gap-3">
                <a href="{{ route('admin.inventory.index') }}"
                   class="mt-0.5 w-9 h-9 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-100 text-zinc-600 flex items-center justify-center transition-colors shrink-0">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-zinc-900 tracking-tight">{{ $product->name }}</h2>
                    <p class="text-sm text-zinc-500 mt-1">
                        SKU: <span class="font-mono text-zinc-700">{{ $product->sku ?? '-' }}</span>
                        · Tổng biến thể: <span class="font-semibold text-zinc-800">{{ $variants->count() }}</span>
                        · Tổng tồn: <span id="pageTotalStock" class="font-semibold text-zinc-800">{{ $variants->sum('stock') }}</span>
                    </p>
                </div>
            </div>

            <button type="button" onclick="openAddVariantModal()"
                    class="inline-flex items-center justify-center gap-2 bg-[#18181B] hover:bg-zinc-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors shrink-0">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Thêm biến thể</span>
            </button>
        </div>

        {{-- 2. BỘ LỌC THEO MÀU, SIZE, TÊN/TỪ KHÓA, TỒN KHO --}}
        <div class="bg-white p-4 rounded-xl border border-zinc-200/80 shadow-sm mb-5">
            <form method="GET" action="{{ route('admin.inventory.show', $product) }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-4">
                    <label for="search" class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                        Tìm kiếm
                    </label>
                    <input type="text" id="search" name="search" value="{{ $search }}"
                           placeholder="Tên màu, size..."
                           class="w-full text-sm text-zinc-800 bg-zinc-50/70 placeholder-zinc-400 border border-zinc-200 rounded-lg px-3.5 py-2 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label for="color" class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                        Màu sắc
                    </label>
                    <select id="color" name="color"
                            class="w-full text-sm text-zinc-800 bg-zinc-50/70 border border-zinc-200 rounded-lg px-3 py-2 focus:bg-white focus:border-zinc-900 outline-none cursor-pointer">
                        <option value="">Tất cả</option>
                        @foreach ($colors as $c)
                            <option value="{{ $c }}" {{ $color === $c ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="size" class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                        Size
                    </label>
                    <select id="size" name="size"
                            class="w-full text-sm text-zinc-800 bg-zinc-50/70 border border-zinc-200 rounded-lg px-3 py-2 focus:bg-white focus:border-zinc-900 outline-none cursor-pointer">
                        <option value="">Tất cả</option>
                        @foreach ($sizes as $s)
                            <option value="{{ $s }}" {{ $size === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="stock" class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                        Tồn kho
                    </label>
                    <select id="stock" name="stock"
                            class="w-full text-sm text-zinc-800 bg-zinc-50/70 border border-zinc-200 rounded-lg px-3 py-2 focus:bg-white focus:border-zinc-900 outline-none cursor-pointer">
                        <option value="all" {{ $stock === 'all' ? 'selected' : '' }}>Tất cả</option>
                        <option value="in" {{ $stock === 'in' ? 'selected' : '' }}>Còn hàng</option>
                        <option value="low" {{ $stock === 'low' ? 'selected' : '' }}>Sắp hết (≤ 5)</option>
                        <option value="out" {{ $stock === 'out' ? 'selected' : '' }}>Hết hàng (0)</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 bg-[#18181B] hover:bg-zinc-800 text-white text-sm font-medium px-3 py-2 rounded-lg transition-colors">
                        Lọc
                    </button>
                    <a href="{{ route('admin.inventory.show', $product) }}"
                       class="px-3 py-2 text-sm font-medium text-zinc-600 bg-white border border-zinc-200 hover:bg-zinc-100 rounded-lg transition-colors">
                        Đặt lại
                    </a>
                </div>
            </form>
        </div>

        {{-- 3. LƯỚI CARD TỪNG BIẾN THỂ --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-stretch">
            @forelse ($variants as $variant)
                @php
                    $vPath = $variant->imagevaraiant?->image_path
                        ?? $product->primaryImage?->image_path
                        ?? null;
                    $vUrl = $vPath
                        ? (str_starts_with($vPath, 'http') ? $vPath : asset('storage/' . $vPath))
                        : null;
                    $label = collect([$variant->color, $variant->size])->filter()->join(' / ') ?: 'Mặc định';
                @endphp

                <div class="h-full bg-white rounded-xl border border-zinc-200/80 shadow-sm overflow-hidden flex flex-col">
                    <div class="w-full aspect-[4/5] bg-zinc-100 relative overflow-hidden shrink-0">
                        @if ($vUrl)
                            <img src="{{ $vUrl }}" alt="{{ $label }}"
                                 onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                                 class="w-full h-full object-cover">
                            <div class="hidden w-full h-full flex flex-col items-center justify-center text-zinc-400 gap-1">
                                <i class="fa-regular fa-image text-2xl"></i>
                                <span class="text-[11px]">Không có ảnh</span>
                            </div>
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-zinc-400 gap-1">
                                <i class="fa-regular fa-image text-2xl"></i>
                                <span class="text-[11px]">Chưa có ảnh</span>
                            </div>
                        @endif

                        <span id="variant-badge-{{ $variant->id }}" class="absolute top-2.5 left-2.5">
                            @if ($variant->stock === 0)
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-red-50 text-red-700 border border-red-200">Hết hàng</span>
                            @elseif ($variant->stock <= 5)
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-200">Sắp hết</span>
                            @else
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Còn hàng</span>
                            @endif
                        </span>
                    </div>

                    <div class="p-3.5 flex-1 flex flex-col justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-semibold text-zinc-900">{{ $label }}</h3>
                            <p class="text-xs text-zinc-500 mt-0.5">
                                Màu: <span class="text-zinc-700">{{ $variant->color ?? '-' }}</span>
                                · Size: <span class="text-zinc-700">{{ $variant->size ?? '-' }}</span>
                            </p>
                        </div>

                        <div class="flex items-center gap-2 pt-2 border-t border-zinc-100 mt-auto">
                            <input type="number" min="0" value="{{ $variant->stock }}"
                                   id="stock-input-{{ $variant->id }}"
                                   class="flex-1 min-w-0 text-sm text-center font-semibold border border-zinc-200 rounded-lg px-2 py-1.5 bg-zinc-50/70 focus:bg-white focus:border-zinc-900 outline-none">
                            <button type="button" onclick="saveVariantStock({{ $variant->id }}, this)"
                                    class="px-3 py-1.5 text-xs font-medium bg-[#18181B] hover:bg-zinc-800 text-white rounded-lg transition-colors shrink-0">
                                Lưu
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-xl border border-zinc-200/80 py-12 text-center">
                    <p class="text-sm font-medium text-zinc-800">Không có biến thể nào phù hợp</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- 4. MODAL THÊM BIẾN THỂ MỚI --}}
    <div id="addVariantModal"
         onclick="if (event.target === this) closeAddVariantModal()"
         class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-[1px] flex items-center justify-center p-4">
        <div class="bg-white rounded-xl border border-zinc-200 shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-5 py-4 bg-zinc-50/80 border-b border-zinc-200 flex items-center justify-between">
                <h3 class="text-base font-bold text-zinc-900">Thêm biến thể mới</h3>
                <button type="button" onclick="closeAddVariantModal()"
                        class="w-8 h-8 rounded-lg hover:bg-zinc-200/70 text-zinc-500 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form id="addVariantForm" class="p-5 space-y-3.5">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="newColor" class="block text-xs font-medium text-zinc-600 mb-1.5">Màu sắc</label>
                        <input type="text" id="newColor" placeholder="VD: Đen, Trắng..."
                               class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 bg-zinc-50/70 focus:bg-white focus:border-zinc-900 outline-none">
                    </div>
                    <div>
                        <label for="newSize" class="block text-xs font-medium text-zinc-600 mb-1.5">Size</label>
                        <input type="text" id="newSize" placeholder="VD: M, L, XL..."
                               class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 bg-zinc-50/70 focus:bg-white focus:border-zinc-900 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="newStock" class="block text-xs font-medium text-zinc-600 mb-1.5">Số lượng *</label>
                        <input type="number" id="newStock" min="0" value="0" required
                               class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 bg-zinc-50/70 focus:bg-white focus:border-zinc-900 outline-none">
                    </div>
                    <div>
                        <label for="newPrice" class="block text-xs font-medium text-zinc-600 mb-1.5">Giá riêng (nếu có)</label>
                        <input type="number" id="newPrice" min="0" placeholder="Bỏ trống nếu theo gốc"
                               class="w-full text-sm border border-zinc-200 rounded-lg px-3 py-2 bg-zinc-50/70 focus:bg-white focus:border-zinc-900 outline-none">
                    </div>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeAddVariantModal()"
                            class="px-4 py-2 text-sm font-medium text-zinc-700 bg-white border border-zinc-200 hover:bg-zinc-100 rounded-lg">
                        Hủy
                    </button>
                    <button type="submit" id="btnAddVariant"
                            class="px-4 py-2 text-sm font-medium bg-[#18181B] hover:bg-zinc-800 text-white rounded-lg">
                        Thêm biến thể
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

        function openAddVariantModal() {
            document.getElementById('addVariantModal').classList.remove('hidden');
        }
        function closeAddVariantModal() {
            document.getElementById('addVariantModal').classList.add('hidden');
        }

        // Lưu nhanh số lượng tồn kho
        async function saveVariantStock(variantId, btn) {
            const stock = parseInt(document.getElementById(`stock-input-${variantId}`).value, 10);
            if (isNaN(stock) || stock < 0) {
                alert('Số lượng không hợp lệ.');
                return;
            }

            btn.disabled = true;
            btn.textContent = '...';

            try {
                const res = await fetch(`/admin/inventory/variants/${variantId}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ stock }),
                });

                const data = await res.json();
                if (res.ok && data.success) {
                    const badge = document.getElementById(`variant-badge-${variantId}`);
                    if (badge) {
                        if (stock === 0) {
                            badge.innerHTML = '<span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-red-50 text-red-700 border border-red-200">Hết hàng</span>';
                        } else if (stock <= 5) {
                            badge.innerHTML = '<span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-200">Sắp hết</span>';
                        } else {
                            badge.innerHTML = '<span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Còn hàng</span>';
                        }
                    }

                    // Tính lại tổng tồn trên header
                    let total = 0;
                    document.querySelectorAll('input[id^="stock-input-"]').forEach(el => {
                        total += parseInt(el.value, 10) || 0;
                    });
                    const totalEl = document.getElementById('pageTotalStock');
                    if (totalEl) totalEl.textContent = total;

                    btn.textContent = 'Đã lưu';
                    setTimeout(() => { btn.textContent = 'Lưu'; btn.disabled = false; }, 1000);
                } else {
                    alert(data.message || 'Cập nhật thất bại.');
                    btn.textContent = 'Lưu';
                    btn.disabled = false;
                }
            } catch {
                alert('Có lỗi kết nối.');
                btn.textContent = 'Lưu';
                btn.disabled = false;
            }
        }

        // Submit thêm biến thể mới
        document.getElementById('addVariantForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('btnAddVariant');
            btn.disabled = true;

            const payload = {
                color: document.getElementById('newColor').value.trim() || null,
                size: document.getElementById('newSize').value.trim() || null,
                stock: parseInt(document.getElementById('newStock').value, 10),
                price: document.getElementById('newPrice').value !== '' ? parseFloat(document.getElementById('newPrice').value) : null,
            };

            try {
                const res = await fetch("{{ route('admin.inventory.variants.store', $product) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(payload),
                });

                const data = await res.json();
                if (res.ok && data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || 'Không thể thêm biến thể.');
                    btn.disabled = false;
                }
            } catch {
                alert('Có lỗi kết nối.');
                btn.disabled = false;
            }
        });
    </script>
</x-admin.admin-layout>
