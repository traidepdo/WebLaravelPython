<x-admin.admin-layout>
    <div class="max-w-5xl mx-auto space-y-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-zinc-900">Sửa BST: {{ $collection->name }}</h1>
                <p class="text-sm text-zinc-500 mt-1">Cập nhật thông tin tới đâu, khung xem trước bên dưới tự đổi tới đó.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.collections.preview', $collection) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 text-sm font-medium border border-zinc-300 rounded-lg text-zinc-700 hover:bg-zinc-100 transition-colors">
                    <i class="fa-regular fa-eye text-xs"></i>
                    <span>Mở trang xem trước</span>
                </a>
                <a href="{{ route('admin.collections.index') }}"
                   class="inline-flex items-center gap-1.5 text-sm text-zinc-600 hover:text-zinc-900">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                    <span>Quay lại</span>
                </a>
            </div>
        </div>

        <form action="{{ route('admin.collections.update', $collection) }}" method="POST" enctype="multipart/form-data"
              class="bg-white border border-zinc-200 rounded-xl p-6 space-y-5 shadow-sm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-700 mb-1.5">Tên BST *</label>
                    <input type="text" id="inputName" name="name" value="{{ old('name', $collection->name) }}" required
                           class="w-full border border-zinc-300 rounded-lg px-3.5 py-2 text-sm focus:ring-zinc-900 focus:border-zinc-900">
                    @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-zinc-700 mb-1.5">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $collection->slug) }}"
                           class="w-full border border-zinc-300 rounded-lg px-3.5 py-2 text-sm focus:ring-zinc-900 focus:border-zinc-900">
                    @error('slug') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-zinc-700 mb-1.5">Nội dung / Mô tả</label>
                <textarea id="inputDescription" name="description" rows="3"
                          class="w-full border border-zinc-300 rounded-lg px-3.5 py-2 text-sm focus:ring-zinc-900 focus:border-zinc-900">{{ old('description', $collection->description) }}</textarea>
                @error('description') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-700 mb-1.5">Ảnh Banner mới (bỏ trống nếu giữ cũ)</label>
                    <input type="file" id="inputBanner" name="banner_image" accept="image/*"
                           class="w-full text-sm text-zinc-600 border border-zinc-300 rounded-lg px-3 py-1.5 file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-zinc-100 file:text-zinc-700 hover:file:bg-zinc-200">
                    @if ($collection->banner_image)
                        <img src="{{ asset('storage/' . $collection->banner_image) }}"
                             alt="{{ $collection->name }}"
                             class="mt-2.5 w-36 h-20 object-cover rounded-lg border border-zinc-200">
                    @endif
                    @error('banner_image') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-zinc-700 mb-1.5">Template hiển thị *</label>
                    <select id="inputTemplate" name="template" required
                            class="w-full border border-zinc-300 rounded-lg px-3.5 py-2 text-sm focus:ring-zinc-900 focus:border-zinc-900">
                        @foreach ($templates as $key => $label)
                            <option value="{{ $key }}" @selected(old('template', $collection->template) === $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('template') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-6 pt-1">
                <label class="inline-flex items-center gap-2 text-sm text-zinc-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $collection->is_active))
                           class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                    <span>Bật bộ sưu tập</span>
                </label>

                <label class="inline-flex items-center gap-2 text-sm text-zinc-700 cursor-pointer">
                    <input type="checkbox" name="show_on_home" value="1" @checked(old('show_on_home', $collection->show_on_home))
                           class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                    <span>Treo lên trang chủ (ngay sau banner)</span>
                </label>
            </div>

            <div class="border-t border-zinc-200 pt-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-sm font-semibold text-zinc-900">Chọn sản phẩm trong BST</h2>
                    <span class="text-xs text-zinc-500">Chọn tối đa 2 sản phẩm nổi bật</span>
                </div>
                @error('featured_ids') <p class="text-xs text-red-600 mb-2">{{ $message }}</p> @enderror

                <div class="max-h-72 overflow-y-auto border border-zinc-200 rounded-lg divide-y divide-zinc-100">
                    @foreach ($products as $product)
                        @php
                            $imgUrl = $product->primaryimage?->image_path
                                ? asset('storage/' . $product->primaryimage->image_path)
                                : '';
                            $priceFormatted = number_format($product->price ?? 0, 0, ',', '.') . ' VND';
                        @endphp
                        <div class="flex items-center justify-between px-3.5 py-2.5 text-sm hover:bg-zinc-50">
                            <label class="flex items-center gap-2.5 cursor-pointer flex-1">
                                <input type="checkbox" name="product_ids[]" value="{{ $product->id }}"
                                       data-name="{{ $product->name }}"
                                       data-price="{{ $priceFormatted }}"
                                       data-image="{{ $imgUrl }}"
                                       @checked(in_array($product->id, old('product_ids', $selectedProductIds)))
                                       class="product-checkbox rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                                <span class="text-zinc-800">{{ $product->name }}</span>
                            </label>

                            <label class="flex items-center gap-1.5 text-xs font-medium text-amber-700 cursor-pointer whitespace-nowrap">
                                <input type="checkbox" name="featured_ids[]" value="{{ $product->id }}"
                                       @checked(in_array($product->id, old('featured_ids', $featuredProductIds)))
                                       class="featured-checkbox rounded border-amber-300 text-amber-600 focus:ring-amber-500">
                                <span>Nổi bật</span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-zinc-200">
                <a href="{{ route('admin.collections.index') }}"
                   class="px-4 py-2 text-sm font-medium border border-zinc-300 rounded-lg text-zinc-700 hover:bg-zinc-50 transition-colors">
                    Hủy
                </a>
                <button type="submit"
                        class="px-5 py-2 text-sm font-medium bg-[#18181B] text-white rounded-lg hover:bg-zinc-800 transition-colors">
                    Cập nhật BST
                </button>
            </div>
        </form>

        {{-- KHUNG XEM TRƯỚC TRỰC TIẾP (TỰ HIỆN SẴN Ở CUỐI TRANG) --}}
        <div class="border border-zinc-200 rounded-xl overflow-hidden bg-white shadow-sm">
            <div class="bg-[#18181B] text-white text-xs py-2.5 px-4 flex items-center justify-between">
                <span>
                    <i class="fa-regular fa-eye mr-1.5 text-emerald-400"></i>
                    Xem trước trực tiếp — Template:
                    <code id="previewTemplateBadge" class="bg-zinc-800 px-1.5 py-0.5 rounded">{{ old('template', $collection->template) }}</code>
                </span>
                <span class="text-zinc-400">Tự động cập nhật khi bạn sửa form ở trên</span>
            </div>
            <div id="livePreviewContainer" class="p-6 md:p-8 bg-white"></div>
        </div>
    </div>
    <script src="{{ asset('js/collection-preview.js') }}"></script>
    <script>
        const inputName = document.getElementById('inputName');
        const inputDescription = document.getElementById('inputDescription');
        const inputBanner = document.getElementById('inputBanner');
        const inputTemplate = document.getElementById('inputTemplate');
        const previewBadge = document.getElementById('previewTemplateBadge');
        const previewContainer = document.getElementById('livePreviewContainer');

        // Giữ sẵn ảnh banner cũ khi chưa chọn ảnh mới
        let bannerPreviewUrl = @json($collection->banner_image ? asset('storage/' . $collection->banner_image) : '');

        document.querySelectorAll('.featured-checkbox').forEach((cb) => {
            cb.addEventListener('change', () => {
                const checked = document.querySelectorAll('.featured-checkbox:checked');
                if (checked.length > 2) {
                    cb.checked = false;
                    alert('Chỉ được chọn tối đa 2 sản phẩm nổi bật.');
                }
                renderPreview();
            });
        });

        inputBanner.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (file) {
                bannerPreviewUrl = URL.createObjectURL(file);
            }
            renderPreview();
        });

        inputName.addEventListener('input', renderPreview);
        inputDescription.addEventListener('input', renderPreview);
        inputTemplate.addEventListener('change', renderPreview);
        document.querySelectorAll('.product-checkbox').forEach((cb) => {
            cb.addEventListener('change', renderPreview);
        });

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function getSelectedProducts() {
            const featuredIds = Array.from(document.querySelectorAll('.featured-checkbox:checked')).map(el => el.value);
            const allChecked = Array.from(document.querySelectorAll('.product-checkbox:checked')).map(el => ({
                id: el.value,
                name: el.dataset.name,
                price: el.dataset.price,
                image: el.dataset.image,
                isFeatured: featuredIds.includes(el.value),
            }));

            return {
                all: allChecked,
                featured: allChecked.filter(p => p.isFeatured),
            };
        }

        renderPreview();
    </script>
</x-admin.admin-layout>
