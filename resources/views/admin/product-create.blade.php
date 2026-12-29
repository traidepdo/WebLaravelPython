<x-admin.admin-layout>
    <!-- Khung cố định đúng 1 màn hình, chỉnh 4rem (64px) cho khớp chiều cao navbar của bạn -->
    <div class="flex flex-col h-[calc(100vh-4rem)] overflow-hidden bg-gray-50">

        <!-- 1. Header cố định trên cùng -->
        <div class="shrink-0 flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Thêm sản phẩm mới</h1>
                <p class="text-xs text-gray-500 mt-0.5">Điền thông tin cơ bản, hình ảnh và biến thể cho sản phẩm.</p>
            </div>
            <a href="{{ route('admin.product') }}" class="inline-flex items-center px-3.5 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                ← Quay lại
            </a>
        </div>

        <!-- Form bao cả vùng cuộn và footer -->
        <form id="create-product-form" class="flex flex-col flex-1 min-h-0" enctype="multipart/form-data">

            <!-- 2. Vùng nội dung duy nhất được phép cuộn -->
            <div class="flex-1 overflow-y-auto px-6 py-5">
                <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-5">

                    <!-- Cột trái: Thông tin chính (2 cột) -->
                    <div class="lg:col-span-2 space-y-5">
                        <!-- Card: Thông tin cơ bản -->
                        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-4">
                            <h2 class="text-sm font-semibold text-gray-900 border-b border-gray-100 pb-2.5">Thông tin cơ bản</h2>

                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Tên sản phẩm <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" required
                                    placeholder="VD: Áo thun nam basic cotton"
                                    class="w-full px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="sku" class="block text-sm font-medium text-gray-700 mb-1">Mã SKU</label>
                                    <input type="text" id="sku" name="sku"
                                        placeholder="Để trống nếu tự động tạo"
                                        class="w-full px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>

                                <div>
                                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Danh mục <span class="text-red-500">*</span></label>
                                    <select id="category_id" name="category_id" required
                                        class="w-full px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">-- Chọn danh mục --</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="short_description" class="block text-sm font-medium text-gray-700 mb-1">Mô tả ngắn (1–2 câu)</label>
                                <textarea id="short_description" name="short_description" rows="2"
                                    placeholder="Tóm tắt ngắn gọn hiển thị ở đầu trang chi tiết..."
                                    class="w-full px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Mô tả chi tiết</label>
                                <textarea id="description" name="description" rows="3"
                                    placeholder="Mô tả chi tiết kiểu dáng, câu chuyện thiết kế..."
                                    class="w-full px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-gray-100">
                                <div>
                                    <label for="material" class="block text-sm font-medium text-gray-700 mb-1">Chất liệu (Material)</label>
                                    <input type="text" id="material" name="material" maxlength="255"
                                        placeholder="VD: Lụa tơ tằm 100%, Len cấu trúc..."
                                        class="w-full px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label for="fit" class="block text-sm font-medium text-gray-700 mb-1">Phom dáng (Fit)</label>
                                    <input type="text" id="fit" name="fit" maxlength="100"
                                        placeholder="VD: slim-fit, oversized, suông nhẹ"
                                        class="w-full px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>

                            <div>
                                <label for="style" class="block text-sm font-medium text-gray-700 mb-1">Phong cách / Dịp mặc (Style / Occasion)</label>
                                <input type="text" id="style" name="style" maxlength="255"
                                    placeholder="VD: tối giản, đi tiệc, công sở, mặc Tết"
                                    class="w-full px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label for="care_instructions" class="block text-sm font-medium text-gray-700 mb-1">Hướng dẫn bảo quản (Care Instructions)</label>
                                <textarea id="care_instructions" name="care_instructions" rows="2"
                                    placeholder="VD: Giặt tay nhẹ, không tẩy, ủi ở nhiệt độ thấp..."
                                    class="w-full px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>

                            <div class="grid grid-cols-1 gap-3 pt-2 border-t border-gray-100">
                                <div>
                                    <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-1">SEO Meta Title</label>
                                    <input type="text" id="meta_title" name="meta_title" maxlength="255"
                                        placeholder="Tiêu đề hiển thị trên Google..."
                                        class="w-full px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-1">SEO Meta Description</label>
                                    <textarea id="meta_description" name="meta_description" rows="2" maxlength="500"
                                        placeholder="Mô tả ngắn gọn chuẩn SEO (tối đa 500 ký tự)..."
                                        class="w-full px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Card: Giá bán -->
                        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-4">
                            <h2 class="text-sm font-semibold text-gray-900 border-b border-gray-100 pb-2.5">Giá bán</h2>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="base_price" class="block text-sm font-medium text-gray-700 mb-1">Giá gốc (VNĐ) <span class="text-red-500">*</span></label>
                                    <input type="number" id="base_price" name="base_price" min="0" required placeholder="0"
                                        class="w-full px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>

                                <div>
                                    <label for="sale_price" class="block text-sm font-medium text-gray-700 mb-1">Giá khuyến mãi (VNĐ)</label>
                                    <input type="number" id="sale_price" name="sale_price" min="0" placeholder="Để trống nếu không giảm"
                                        class="w-full px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>

                        <!-- Card: Biến thể sản phẩm (có ảnh riêng từng biến thể) -->
                        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-3">
                            <div class="flex items-center justify-between border-b border-gray-100 pb-2.5">
                                <h2 class="text-sm font-semibold text-gray-900">Biến thể sản phẩm</h2>
                                <button type="button" id="add-variant-btn"
                                    class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100">
                                    + Thêm biến thể
                                </button>
                            </div>

                            <div id="variants-container" class="space-y-2.5">
                                <!-- JS sẽ chèn các dòng biến thể vào đây -->
                            </div>
                        </div>
                    </div>

                    <!-- Cột phải: Hình ảnh chung & Trạng thái (1 cột) -->
                    <div class="space-y-5">
                        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-3">
                            <h2 class="text-sm font-semibold text-gray-900 border-b border-gray-100 pb-2.5">Hình ảnh chung</h2>

                            <label for="images" class="flex flex-col items-center justify-center w-full h-36 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition">
                                <div class="flex flex-col items-center justify-center text-center px-4">
                                    <svg class="w-7 h-7 mb-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    <p class="text-xs text-gray-600 font-medium">Chọn ảnh tải lên</p>
                                    <p class="text-[11px] text-gray-400 mt-0.5">PNG, JPG, WEBP</p>
                                </div>
                                <input id="images" name="images[]" type="file" class="hidden" accept="image/*" multiple>
                            </label>

                            <div id="image-preview" class="grid grid-cols-3 gap-2"></div>
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-3">
                            <h2 class="text-sm font-semibold text-gray-900 border-b border-gray-100 pb-2.5">Trạng thái</h2>
                            <select id="status" name="status"
                                class="w-full px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="active">Đang bán</option>
                                <option value="draft">Bản nháp</option>
                                <option value="inactive">Tạm ẩn</option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>

            <!-- 3. Footer nút bấm cố định dưới cùng -->
            <div class="shrink-0 flex justify-end gap-3 px-6 py-3 bg-white border-t border-gray-200">
                <a href="/admin/products" class="inline-block px-5 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                    Hủy
                </a>
                <button type="submit" id="submit-btn" class="inline-flex items-center px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Lưu sản phẩm
                </button>
            </div>
        </form>
    </div>

    <script>
    async function api(url, method = 'GET', data = null) {
        const isFormData = data instanceof FormData;

        const headers = {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
        };

        // Chỉ set Content-Type JSON khi KHÔNG phải FormData
        if (!isFormData) {
            headers['Content-Type'] = 'application/json';
        }

        const options = {
            method,
            headers,
        };

        if (data && method !== 'GET' && method !== 'HEAD') {
            options.body = isFormData ? data : JSON.stringify(data);
        }

        const response = await fetch(url, options);
        const result = await response.json();
        return {
            ok: response.ok,
            status: response.status,
            data: result,
            message: result.message || '',
            errors: result.errors || null,
        };
    }
    </script>
    <script src="{{ asset('js/admin/main.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', async function () {
            const categorySelect = document.getElementById('category_id');
            const data = await getCategories('{{ route('admin.category') }}', 'GET');
            const categories = data.data?.categories || [];
            printParent(categories, categorySelect, parentId = null, prefix = '');
        });

        // 1. Preview ảnh chung
        document.getElementById('images').addEventListener('change', function () {
            const preview = document.getElementById('image-preview');
            preview.innerHTML = '';
            Array.from(this.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const div = document.createElement('div');
                    div.className = 'relative';
                    div.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-16 object-cover rounded-lg border border-gray-200">
                        ${index === 0 ? '<span class="absolute bottom-1 left-1 bg-blue-600 text-white text-[10px] px-1.5 py-0.5 rounded">Chính</span>' : ''}
                    `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        });

        // 2. Preview ảnh cho từng biến thể
        function previewVariantImage(input, previewId) {
            const file = input.files[0];
            const box = document.getElementById(previewId);
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                box.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover rounded-md">`;
            };
            reader.readAsDataURL(file);
        }

        // 3. Thêm / Xóa dòng biến thể (có ô upload ảnh)
        const variantsContainer = document.getElementById('variants-container');
        let variantIndex = 0;

        function addVariantRow() {
            const idx = variantIndex++;
            const previewId = `variant-preview-${idx}`;
            const row = document.createElement('div');
            row.className = 'flex items-center gap-2.5 bg-gray-50 p-2.5 rounded-lg border border-gray-200 variant-row';
            row.innerHTML = `
                <!-- Ô chọn + xem trước ảnh biến thể -->
                <label class="shrink-0 w-12 h-12 rounded-md border-2 border-dashed border-gray-300 bg-white flex items-center justify-center cursor-pointer hover:border-blue-400 overflow-hidden" title="Chọn ảnh biến thể">
                    <div id="${previewId}" class="w-full h-full flex items-center justify-center text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <input type="file" name="variants[${idx}][image]" accept="image/*" class="hidden"
                        onchange="previewVariantImage(this, '${previewId}')">
                </label>

                <div class="flex-1 grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <input type="text" name="variants[${idx}][color]" placeholder="Màu sắc"
                        class="w-full px-2.5 py-1.5 text-sm border border-gray-300 rounded-md bg-white">
                    <input type="text" name="variants[${idx}][size]" placeholder="Size (M, L)"
                        class="w-full px-2.5 py-1.5 text-sm border border-gray-300 rounded-md bg-white">
                    <input type="number" name="variants[${idx}][stock]" min="0" value="0" placeholder="Tồn kho"
                        class="w-full px-2.5 py-1.5 text-sm border border-gray-300 rounded-md bg-white">
                    <input type="number" name="variants[${idx}][price]" min="0" placeholder="Giá riêng"
                        class="w-full px-2.5 py-1.5 text-sm border border-gray-300 rounded-md bg-white">
                </div>

                <button type="button" onclick="this.closest('.variant-row').remove()"
                    class="shrink-0 p-1.5 text-red-500 hover:bg-red-50 rounded-md" title="Xóa biến thể">
                    ✕
                </button>
            `;
            variantsContainer.appendChild(row);
        }

        document.getElementById('add-variant-btn').addEventListener('click', addVariantRow);
        addVariantRow(); // Thêm sẵn 1 dòng mặc định

        // 4. Submit FormData
        document.getElementById('create-product-form').addEventListener('submit', async function (e) {
            e.preventDefault();
            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Đang lưu...';

            const formData = new FormData(this);

            // Lấy từng trường cơ bản
            formData.append('name', document.getElementById('name').value.trim());
            formData.append('sku', document.getElementById('sku').value.trim());
            formData.append('category_id', document.getElementById('category_id').value);
            formData.append('short_description', document.getElementById('short_description').value.trim());
            formData.append('description', document.getElementById('description').value);
            formData.append('material', document.getElementById('material').value.trim());
            formData.append('fit', document.getElementById('fit').value.trim());
            formData.append('style', document.getElementById('style').value.trim());
            formData.append('care_instructions', document.getElementById('care_instructions').value.trim());
            formData.append('meta_title', document.getElementById('meta_title').value.trim());
            formData.append('meta_description', document.getElementById('meta_description').value.trim());
            formData.append('base_price', document.getElementById('base_price').value);
            formData.append('sale_price', document.getElementById('sale_price').value);
            formData.append('status', document.getElementById('status').value);

            // Lấy ảnh chung (nhiều file)
            const images = document.getElementById('images').files;
            for (let i = 0; i < images.length; i++) {
                formData.append('images[]', images[i]);
            }

            // Lấy từng biến thể động
            document.querySelectorAll('.variant-row').forEach((row, index) => {
                formData.append(`variants[${index}][color]`, row.querySelector('[name*="[color]"]').value);
                formData.append(`variants[${index}][size]`, row.querySelector('[name*="[size]"]').value);
                formData.append(`variants[${index}][stock]`, row.querySelector('[name*="[stock]"]').value);
                formData.append(`variants[${index}][price]`, row.querySelector('[name*="[price]"]').value);

                const imgInput = row.querySelector('input[type="file"]');
                if (imgInput.files[0]) {
                    formData.append(`variants[${index}][image]`, imgInput.files[0]);
                }
            });

            
            try {
                const re = await api('/admin/products', 'POST', formData);
                if (re.success || re.ok) {
                    window.location.href = '/admin/products';
                } else {
                    alert(re.message || 'Có lỗi xảy ra khi tạo sản phẩm.');
                }
            } catch (err) {
                console.error(err);
                alert('Không thể kết nối máy chủ.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Lưu sản phẩm';
            }
        });
    </script>
</x-admin.admin-layout>
