<x-admin.admin-layout>
    <div class="flex flex-col h-[calc(100vh-4rem)] overflow-hidden bg-gray-50">

        {{-- Header --}}
        <div class="shrink-0 flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Sửa sản phẩm</h1>
                <p class="text-xs text-gray-500 mt-0.5">Cập nhật thông tin, hình ảnh và biến thể.</p>
            </div>
            <a href="{{ route('admin.product') }}"
               class="px-3.5 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                ← Quay lại
            </a>
        </div>

        <form id="product-form" class="flex flex-col flex-1 min-h-0" enctype="multipart/form-data">

            {{-- Nội dung (cuộn) --}}
            <div class="flex-1 overflow-y-auto px-6 py-5">
                <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-5">

                    {{-- Cột trái --}}
                    <div class="lg:col-span-2 space-y-5">

                        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-4">
                            <h2 class="text-sm font-semibold text-gray-900 border-b border-gray-100 pb-2.5">Thông tin cơ bản</h2>

                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Tên sản phẩm <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" required class="input">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="sku" class="block text-sm font-medium text-gray-700 mb-1">Mã SKU</label>
                                    <input type="text" id="sku" name="sku" class="input">
                                </div>
                                <div>
                                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Danh mục <span class="text-red-500">*</span></label>
                                    <select id="category_id" name="category_id" required class="input bg-white">
                                        <option value="">-- Chọn danh mục --</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Mô tả</label>
                                <textarea id="description" name="description" rows="3" class="input"></textarea>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-4">
                            <h2 class="text-sm font-semibold text-gray-900 border-b border-gray-100 pb-2.5">Giá bán</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="base_price" class="block text-sm font-medium text-gray-700 mb-1">Giá gốc (VNĐ) <span class="text-red-500">*</span></label>
                                    <input type="number" id="base_price" name="base_price" min="0" required class="input">
                                </div>
                                <div>
                                    <label for="sale_price" class="block text-sm font-medium text-gray-700 mb-1">Giá khuyến mãi (VNĐ)</label>
                                    <input type="number" id="sale_price" name="sale_price" min="0" placeholder="Để trống nếu không giảm" class="input">
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-3">
                            <div class="flex items-center justify-between border-b border-gray-100 pb-2.5">
                                <h2 class="text-sm font-semibold text-gray-900">Biến thể sản phẩm</h2>
                                <button type="button" id="add-variant-btn"
                                        class="px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100">
                                    + Thêm biến thể
                                </button>
                            </div>
                            <div id="variants-container" class="space-y-2.5"></div>
                        </div>
                    </div>

                    {{-- Cột phải --}}
                    <div class="space-y-5">
                        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-3">
                            <h2 class="text-sm font-semibold text-gray-900 border-b border-gray-100 pb-2.5">Hình ảnh chung</h2>

                            <label for="images"
                                   class="flex flex-col items-center justify-center w-full h-36 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                <p class="text-xs text-gray-600 font-medium">Chọn ảnh tải lên</p>
                                <p class="text-[11px] text-gray-400 mt-0.5">PNG, JPG, WEBP (chọn nhiều lần được)</p>
                                {{-- Không đặt name: ảnh mới được gửi riêng lúc submit --}}
                                <input id="images" type="file" class="hidden" accept="image/*" multiple>
                            </label>

                            <div id="image-preview" class="grid grid-cols-2 gap-2"></div>
                        </div>

                        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm space-y-3">
                            <h2 class="text-sm font-semibold text-gray-900 border-b border-gray-100 pb-2.5">Trạng thái</h2>
                            <select id="status" name="status" class="input bg-white">
                                <option value="active">Đang bán</option>
                                <option value="draft">Bản nháp</option>
                                <option value="inactive">Tạm ẩn</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="shrink-0 flex justify-end gap-3 px-6 py-3 bg-white border-t border-gray-200">
                <a href="{{ route('admin.product') }}"
                   class="px-5 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Hủy</a>
                <button type="submit" id="submit-btn"
                        class="px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    Cập nhật sản phẩm
                </button>
            </div>
        </form>
    </div>

    <style>
        .input { width: 100%; padding: .5rem .875rem; font-size: .875rem; border: 1px solid #d1d5db; border-radius: .5rem; }
        .input:focus { outline: none; box-shadow: 0 0 0 2px #3b82f6; }
    </style>

    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/admin/main.js') }}"></script>
    <script>
        const BASE_STORAGE = "{{ asset('storage') }}/";
        const productId = window.location.pathname.split('/')[3]; // /admin/product/{id}/edit

        const form = document.getElementById('product-form');
        const imagesInput = document.getElementById('images');
        const imagePreview = document.getElementById('image-preview');
        const variantsContainer = document.getElementById('variants-container');
        const categorySelect = document.getElementById('category_id');

        let variantIndex = 0;

        // ================== ẢNH CHUNG ==================
        let oldImages = [];        // ảnh cũ từ server: { id, image_path, is_primary }
        let newImages = [];        // ảnh mới chọn:     { file, url, is_primary }
        let deletedImageIds = [];  // id các ảnh cũ bị xóa



        // Chọn thêm ảnh: cộng dồn vào newImages
        imagesInput.addEventListener('change', function () {
            for (const file of this.files) {
                newImages.push({
                    file: file,
                    url: URL.createObjectURL(file),
                    is_primary: false
                });
            }

            imagesInput.value = '';  // reset để lần sau chọn lại cùng file vẫn nhận
            ensureOnePrimary();
            renderImages();
        });

        // Đảm bảo luôn có đúng 1 ảnh chính (nếu có ảnh)
        function ensureOnePrimary() {
            const allImages = [...oldImages, ...newImages];
            if (allImages.length === 0) return;

            const hasPrimary = allImages.some(img => img.is_primary === true);
            if (!hasPrimary) {
                allImages[0].is_primary = true;
            }
        }

        // Đặt 1 ảnh làm chính: tất cả false, riêng ảnh này true
        function setPrimary(image) {
            for (const img of [...oldImages, ...newImages]) {
                img.is_primary = false;
            }
            image.is_primary = true;
            renderImages();
        }

        function removeOldImage(image) {
            deletedImageIds.push(image.id);
            oldImages = oldImages.filter(img => img !== image);
            ensureOnePrimary();
            renderImages();
        }

        function removeNewImage(image) {
            newImages = newImages.filter(img => img !== image);
            ensureOnePrimary();
            renderImages();
        }

        // Vẽ lại toàn bộ danh sách ảnh
        function renderImages() {
            imagePreview.innerHTML = '';

            for (const img of oldImages) {
                const src = BASE_STORAGE + img.image_path;
                imagePreview.appendChild(createImageCard(src, img, () => removeOldImage(img)));
            }

            for (const img of newImages) {
                imagePreview.appendChild(createImageCard(img.url, img, () => removeNewImage(img)));
            }
        }

        // Tạo 1 ô ảnh: ảnh + nút chọn ảnh chính + nút xóa
        function createImageCard(src, image, onRemove) {
            const card = document.createElement('div');
            card.className = 'relative';

            const picture = document.createElement('img');
            picture.src = src;
            picture.className = 'w-full h-24 object-cover rounded-lg border-2 '
                + (image.is_primary ? 'border-blue-600' : 'border-gray-200');

            const primaryBtn = document.createElement('button');
            primaryBtn.type = 'button';
            primaryBtn.textContent = image.is_primary ? '★ Ảnh chính' : 'Đặt làm chính';
            primaryBtn.className = 'absolute bottom-1 left-1 text-[10px] px-1.5 py-0.5 rounded text-white '
                + (image.is_primary ? 'bg-blue-600' : 'bg-black/50 hover:bg-black/70');
            primaryBtn.addEventListener('click', () => setPrimary(image));

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.textContent = '✕';
            removeBtn.className = 'absolute top-1 right-1 w-5 h-5 text-xs leading-5 text-white bg-red-500 rounded-full';
            removeBtn.addEventListener('click', onRemove);

            card.append(picture, primaryBtn, removeBtn);
            return card;
        }

        // ================== ẢNH BIẾN THỂ ==================
        function previewVariantImage(input) {
            const file = input.files[0];
            if (!file) return;
            input.closest('label').querySelector('.variant-preview').innerHTML =
                `<img src="${URL.createObjectURL(file)}" class="w-full h-full object-cover rounded-md">`;
        }

        // ================== BIẾN THỂ ==================
        function addVariantRow(v = {}) {
            const i = variantIndex++;
            const img = v.imagevaraiant?.image_path ?? v.image_path;
            const field = 'w-full px-2.5 py-1.5 text-sm border border-gray-300 rounded-md bg-white';

            variantsContainer.insertAdjacentHTML('beforeend', `
                <div class="variant-row flex items-center gap-2.5 bg-gray-50 p-2.5 rounded-lg border border-gray-200">
                    <input type="hidden" name="variants[${i}][id]" value="${v.id ?? ''}">

                    <label class="shrink-0 w-12 h-12 rounded-md border-2 border-dashed border-gray-300 bg-white flex items-center justify-center cursor-pointer overflow-hidden" title="Chọn ảnh biến thể">
                        <div class="variant-preview w-full h-full flex items-center justify-center text-gray-400 text-xs">
                            ${img ? `<img src="${BASE_STORAGE}${img}" class="w-full h-full object-cover rounded-md">` : '+'}
                        </div>
                        <input type="file" name="variants[${i}][image]" accept="image/*" class="hidden"
                               onchange="previewVariantImage(this)">
                    </label>

                    <div class="flex-1 grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <input type="text"   name="variants[${i}][color]" value="${v.color ?? ''}" placeholder="Màu sắc" class="${field}">
                        <input type="text"   name="variants[${i}][size]"  value="${v.size ?? ''}"  placeholder="Size (M, L)" class="${field}">
                        <input type="number" name="variants[${i}][stock]" value="${v.stock ?? 0}"  placeholder="Tồn kho" min="0" class="${field}">
                        <input type="number" name="variants[${i}][price]" value="${v.price ?? ''}" placeholder="Giá riêng" min="0" class="${field}">
                    </div>

                    <button type="button" onclick="this.closest('.variant-row').remove()"
                            class="shrink-0 p-1.5 text-red-500 hover:bg-red-50 rounded-md" title="Xóa biến thể">✕</button>
                </div>`);
        }

        document.getElementById('add-variant-btn').addEventListener('click', () => addVariantRow());

        // ================== LOAD DỮ LIỆU ==================
        async function initEditPage() {
            const categorySelect = document.getElementById('category_id');

            const catRes = await getCategories("{{ route('admin.category') }}", 'GET');
            const categories = catRes?.data?.categories ?? catRes?.categories ?? [];
            printParent(categories, categorySelect, null, '');

            const res = await api(`/admin/product/${productId}`, 'GET');
            const product = res?.data?.product ?? res?.product;

            if (!product) {
                alert(res?.message || 'Không tìm thấy sản phẩm.');
                return;
            }
            // Đổ dữ liệu cơ bản
            ['name', 'sku', 'category_id', 'description', 'base_price', 'sale_price', 'status'].forEach(key => {
                if (product[key] !== null && product[key] !== undefined) {
                    document.getElementById(key).value = product[key];
                }
            });

            // Ảnh cũ: dùng product.images, nếu không có thì dùng primary_image
            const serverImages = product.images ?? (product.primary_image ? [product.primary_image] : []);


            oldImages = serverImages.map(img => ({
                id: img.id,
                image_path: img.image_path,
                is_primary: Boolean(img.is_primary),   // 1/0 từ DB → true/false
                is_New : true
            }));

            ensureOnePrimary();
            renderImages();

            // Biến thể
            variantsContainer.innerHTML = '';
            if (product.variants?.length) {
                product.variants.forEach(v => addVariantRow(v));
            } else {
                addVariantRow();
            }
        }

        document.addEventListener('DOMContentLoaded', initEditPage);

        // ================== SUBMIT (PUT) ==================
        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const btn = document.getElementById('submit-btn');
            btn.disabled = true;
            btn.textContent = 'Đang cập nhật...';

            // Các field thường + ảnh biến thể
            const formData = new FormData(form);

            // POST + _method=PUT để Laravel hiểu là PUT (vì có upload file)
            formData.append('_method', 'PUT');

            // Ảnh cũ: gửi id + is_primary (1/0)
            oldImages.forEach((img, i) => {
                formData.append(`old_images[${i}][id]`, img.id);
                formData.append(`old_images[${i}][is_primary]`, img.is_primary ? 1 : 0);
            });

            // Ảnh mới: gửi file + is_primary (1/0)
            newImages.forEach((img, i) => {
                formData.append(`new_images[${i}][file]`, img.file);
                formData.append(`new_images[${i}][is_primary]`, img.is_primary ? 1 : 0);
            });

            // Ảnh cũ bị xóa
            deletedImageIds.forEach(id => formData.append('delete_image_ids[]', id));

            try {
                const res = await api(`/admin/product/${productId}`, 'POST', formData);

                if (res.success) {
                    window.location.href = "{{ route('admin.product') }}";
                } else {
                    const firstError = Object.values(res.data || {})[0]?.[0];
                    alert(firstError || res.message);
                }
            } catch (err) {
                console.error(err);
                alert('Không thể kết nối máy chủ.');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Cập nhật sản phẩm';
            }
        });
    </script>
</x-admin.admin-layout>