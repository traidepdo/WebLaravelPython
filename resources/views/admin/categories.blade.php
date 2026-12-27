<x-admin.admin-layout>
    <div class="max-w-5xl mx-auto">

        {{-- 1. HEADER TRANG & NÚT THÊM MỚI --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-zinc-900 tracking-tight">Quản lý danh mục</h2>
                <p class="text-sm text-zinc-500 mt-1">Tổ chức và phân cấp danh mục sản phẩm cho cửa hàng của bạn.</p>
            </div>

            <button type="button" id="btnaddCategory"
                class="inline-flex items-center justify-center gap-2 bg-[#18181B] hover:bg-zinc-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-sm transition-all">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Thêm danh mục</span>
            </button>
        </div>

        {{-- FORM THÊM MỚI --}}
        <div id="addCategoryMain"
            class="addCategoryMain mb-6 bg-white p-5 rounded-xl border border-zinc-200/80 shadow-sm hidden">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-zinc-100">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-md bg-zinc-900 text-white flex items-center justify-center text-xs">
                        <i class="fa-solid fa-folder-plus"></i>
                    </span>
                    <h3 class="text-sm font-semibold text-zinc-800">Tạo danh mục mới</h3>
                </div>
                <span class="text-xs text-zinc-400">Để trống danh mục cha nếu là danh mục gốc</span>
            </div>

            <form id="addCategory" class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-end gap-4">
                    <div class="w-full sm:flex-1">
                        <label for="namePost"
                            class="block text-xs font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                            Tên danh mục <span class="text-red-500">*</span>
                        </label>
                        <input type="text" placeholder="Nhập tên danh mục..." value="" id="namePost" required
                            class="w-full text-sm text-zinc-800 bg-zinc-50/70 placeholder-zinc-400 border border-zinc-200 rounded-lg px-3.5 py-2.5 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all outline-none">
                    </div>

                    <div class="w-full sm:w-72">
                        <label for="parent"
                            class="block text-xs font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                            Danh mục cha
                        </label>
                        <select id="parent"
                            class="w-full text-sm text-zinc-800 bg-zinc-50/70 border border-zinc-200 rounded-lg px-3.5 py-2.5 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all outline-none cursor-pointer">
                            <option class="optionPost" value="">-- Đang tải --</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pt-1">
                    <div class="flex items-center gap-4 w-full sm:flex-1">
                        <div class="flex-1">
                            <label for="imagePost"
                                class="block text-xs font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                                Hình ảnh danh mục (tùy chọn)
                            </label>
                            <input type="file" id="imagePost" name="image"
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                class="block w-full text-xs text-zinc-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-zinc-900 file:text-white hover:file:bg-zinc-700 border border-zinc-200 rounded-lg bg-zinc-50/70 cursor-pointer">
                        </div>

                        <div id="imagePreviewWrap" class="hidden shrink-0">
                            <img id="imagePreview" src="" alt="Preview"
                                class="w-14 h-14 object-cover rounded-lg border border-zinc-200">
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#18181B] hover:bg-zinc-800 active:scale-[0.99] text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm transition-all shrink-0">
                        <span>Thêm danh mục</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- 2. KHUNG CHỨA DANH SÁCH (CARD TRẮNG BO GÓC) --}}
        <div class="bg-white rounded-xl border border-zinc-200/80 shadow-sm overflow-hidden">

            <div
                class="flex items-center justify-between px-6 py-3.5 bg-zinc-50/80 border-b border-zinc-200/80 text-xs font-semibold uppercase tracking-wider text-zinc-500">
                <span>Tên danh mục</span>
                <div class="flex items-center gap-8">
                    <span class="hidden sm:inline-block">Đường dẫn (Slug)</span>
                    <span class="w-20 text-right">Thao tác</span>
                </div>
            </div>

            <div id="category-list" class="divide-y divide-zinc-100">
                <div class="p-8 text-center text-sm text-zinc-400">
                    <i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Đang tải danh sách danh mục...
                </div>
            </div>

            {{-- Footer hiển thị tổng số lượng + Phân trang --}}
            <div
                class="px-6 py-3.5 bg-zinc-50/50 border-t border-zinc-100 text-xs text-zinc-500 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span id="total-count">Tổng cộng: 0 danh mục</span>
                    <select id="perPageSelect"
                        class="text-xs bg-white border border-zinc-200 rounded-md px-2 py-1 text-zinc-700 focus:border-zinc-900 focus:ring-0 outline-none cursor-pointer">
                        <option value="5">5 / trang</option>
                        <option value="10" selected>10 / trang</option>
                        <option value="20">20 / trang</option>
                    </select>
                </div>

                <div id="pagination-controls" class="flex items-center gap-1.5"></div>
            </div>
        </div>

        {{-- 3. KHUNG CHỈNH SỬA DANH MỤC (MỞ BÊN DƯỚI) --}}
        <div id="editCategoryMain"
            class="mt-6 bg-white p-5 rounded-xl border border-zinc-200/80 shadow-sm hidden">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-zinc-100">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-md bg-amber-500 text-white flex items-center justify-center text-xs">
                        <i class="fa-regular fa-pen-to-square"></i>
                    </span>
                    <h3 class="text-sm font-semibold text-zinc-800">
                        Chỉnh sửa danh mục: <span id="editCategoryTitle" class="text-zinc-500 font-normal"></span>
                    </h3>
                </div>
                <button type="button" id="btnCancelEdit"
                    class="text-xs text-zinc-500 hover:text-zinc-900 flex items-center gap-1 transition-colors">
                    <i class="fa-solid fa-xmark"></i> Đóng
                </button>
            </div>

            <form id="editCategoryForm" class="space-y-4">
                <input type="hidden" id="editId">

                <div class="flex flex-col sm:flex-row sm:items-end gap-4">
                    {{-- Tên danh mục --}}
                    <div class="w-full sm:flex-1">
                        <label for="editName"
                            class="block text-xs font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                            Tên danh mục <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="editName" required
                            class="w-full text-sm text-zinc-800 bg-zinc-50/70 placeholder-zinc-400 border border-zinc-200 rounded-lg px-3.5 py-2.5 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all outline-none">
                    </div>

                    {{-- Danh mục cha --}}
                    <div class="w-full sm:w-72">
                        <label for="editParent"
                            class="block text-xs font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                            Danh mục cha
                        </label>
                        <select id="editParent"
                            class="w-full text-sm text-zinc-800 bg-zinc-50/70 border border-zinc-200 rounded-lg px-3.5 py-2.5 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all outline-none cursor-pointer">
                            <option value="">-- Không có (Danh mục gốc) --</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-1">
                    {{-- Đổi ảnh + preview --}}
                    <div class="flex items-center gap-4 w-full sm:flex-1">
                        <div class="flex-1">
                            <label for="editImage"
                                class="block text-xs font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                                Hình ảnh mới (để trống nếu giữ nguyên)
                            </label>
                            <input type="file" id="editImage" name="image"
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                class="block w-full text-xs text-zinc-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-zinc-900 file:text-white hover:file:bg-zinc-700 border border-zinc-200 rounded-lg bg-zinc-50/70 cursor-pointer">
                        </div>

                        <div id="editImagePreviewWrap" class="hidden shrink-0">
                            <img id="editImagePreview" src="" alt="Preview"
                                class="w-14 h-14 object-cover rounded-lg border border-zinc-200">
                        </div>
                    </div>

                    {{-- Trạng thái is_active + Nút lưu --}}
                    <div class="flex items-center gap-4 shrink-0">
                        <label class="inline-flex items-center gap-2 text-sm text-zinc-700 cursor-pointer select-none">
                            <input type="checkbox" id="editIsActive" value="1"
                                class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                            <span>Hiển thị</span>
                        </label>

                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 bg-[#18181B] hover:bg-zinc-800 active:scale-[0.99] text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm transition-all">
                            <i class="fa-regular fa-floppy-disk text-xs"></i>
                            <span>Lưu thay đổi</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>

    <script src="{{ asset('js/api.js') }}"></script>

    <script>
        let allCategories = [];
        let flatCategories = [];
        let currentPage = 1;
        let perPage = 10;

        // Trải phẳng cây danh mục theo thứ tự cha -> con để phân trang không làm mất cấp bậc
        function flattenCategories(categories, parentId = null, level = 0, result = []) {
            categories.forEach(category => {
                if (category.parent_id == parentId) {
                    result.push({ ...category, level });
                    flattenCategories(categories, category.id, level + 1, result);
                }
            });
            return result;
        }

        function printParent(categories, parentOption, parentId = null, prefix = '', excludeId = null) {
            categories.forEach(category => {
                if (category.parent_id == parentId && category.id != excludeId) {
                    const option = document.createElement('option');
                    option.textContent = prefix + category.name;
                    option.value = category.id;
                    parentOption.appendChild(option);
                    printParent(categories, parentOption, category.id, prefix + '\u00A0\u00A0\u00A0|-- ', excludeId);
                }
            });
        }

        function btnCategory() {
            let isClick = false;
            const btnaddCategory = document.getElementById("btnaddCategory");
            const addCategoryMain = document.getElementById("addCategoryMain");

            btnaddCategory.addEventListener('click', () => {
                isClick = !isClick;
                if (isClick) {
                    btnaddCategory.classList.remove('bg-[#18181B]', 'hover:bg-zinc-800', 'text-white');
                    btnaddCategory.classList.add('bg-white', 'hover:bg-zinc-100', 'text-zinc-800', 'border', 'border-zinc-200');
                    btnaddCategory.innerHTML = `<i class="fa-solid fa-xmark text-xs"></i><span>Huỷ</span>`;
                    addCategoryMain.classList.remove('hidden');
                } else {
                    btnaddCategory.classList.remove('bg-white', 'hover:bg-zinc-100', 'text-zinc-800', 'border', 'border-zinc-200');
                    btnaddCategory.classList.add('bg-[#18181B]', 'hover:bg-zinc-800', 'text-white');
                    btnaddCategory.innerHTML = `<i class="fa-solid fa-plus text-xs"></i><span>Thêm danh mục</span>`;
                    addCategoryMain.classList.add('hidden');
                }
            });
        }

        function initImagePreview(inputId, wrapId, imgId) {
            const imageInput = document.getElementById(inputId);
            const previewWrap = document.getElementById(wrapId);
            const previewImg = document.getElementById(imgId);

            imageInput?.addEventListener('change', (e) => {
                const file = e.target.files?.[0];
                if (!file) {
                    previewImg.src = '';
                    previewWrap.classList.add('hidden');
                    return;
                }
                previewImg.src = URL.createObjectURL(file);
                previewWrap.classList.remove('hidden');
            });
        }

        async function addCategories(event) {
            event.preventDefault();
            const name = document.getElementById("namePost").value.trim();
            const parent = document.getElementById('parent').value;
            const imageFile = document.getElementById('imagePost').files?.[0];

            const formData = new FormData();
            formData.append('name', name);
            if (parent) formData.append('parent_id', parent);
            if (imageFile) formData.append('image', imageFile);

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

            const response = await fetch('{{ route('admin.categoriescreate') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData,
            });

            const res = await response.json();

            if (response.ok && res.success) {
                alert('Thêm thành công');
                document.getElementById('addCategory').reset();
                document.getElementById('imagePreview').src = '';
                document.getElementById('imagePreviewWrap').classList.add('hidden');
                await loadData();
            } else {
                alert(res.message || 'Không thành công');
            }
        }

        // Đóng mọi khung chỉnh sửa đang mở
        function closeEditCategory() {
            const existing = document.getElementById('inline-edit-panel');
            if (existing) existing.remove();
        }

        // Mở khung chỉnh sửa ngay bên dưới dòng danh mục được bấm
        function openEditCategory(id) {
            const category = allCategories.find(c => c.id == id);
            if (!category) return;

            // Nếu bấm lại đúng dòng đang mở thì đóng lại
            const existingPanel = document.getElementById('inline-edit-panel');
            if (existingPanel && existingPanel.dataset.id == String(id)) {
                existingPanel.remove();
                return;
            }
            closeEditCategory();

            const row = document.querySelector(`[data-category-row="${id}"]`);
            if (!row) return;

            const panel = document.createElement('div');
            panel.id = 'inline-edit-panel';
            panel.dataset.id = id;
            panel.className = 'bg-zinc-50/90 border-t border-zinc-200 px-6 py-4';

            const currentImg = category.image
                ? (category.image.startsWith('http') ? category.image : `/storage/${category.image}`)
                : '';

            panel.innerHTML = `
                <form onsubmit="updateCategory(event, ${category.id})" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                        <div class="sm:col-span-7 min-w-0">
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                                Tên danh mục <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" value="${category.name.replace(/"/g, '&quot;')}" required
                                class="w-full text-sm text-zinc-800 bg-white border border-zinc-200 rounded-lg px-3.5 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none">
                        </div>

                        <div class="sm:col-span-5 min-w-0">
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                                Danh mục cha
                            </label>
                            <select name="parent_id" id="inlineEditParent-${id}"
                                class="w-full text-sm text-zinc-800 bg-white border border-zinc-200 rounded-lg px-3.5 py-2 focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 outline-none cursor-pointer">
                                <option value="">-- Không có (Danh mục gốc) --</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/webp"
                                onchange="previewInlineImage(event, ${id})"
                                class="block w-full max-w-sm text-xs text-zinc-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-zinc-900 file:text-white hover:file:bg-zinc-700 border border-zinc-200 rounded-lg bg-white cursor-pointer">
                            <img id="inlineEditPreview-${id}" src="${currentImg}"
                                class="w-10 h-10 object-cover rounded-lg border border-zinc-200 shrink-0 ${currentImg ? '' : 'hidden'}" alt="Preview">
                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            <label class="inline-flex items-center gap-1.5 text-xs text-zinc-700 cursor-pointer select-none">
                                <input type="checkbox" name="is_active" value="1" ${category.is_active ? 'checked' : ''}
                                    class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                                <span>Hiển thị</span>
                            </label>

                            <button type="button" onclick="closeEditCategory()"
                                class="px-3.5 py-1.5 text-xs font-medium text-zinc-600 bg-white border border-zinc-200 hover:bg-zinc-100 rounded-lg transition-colors">
                                Huỷ
                            </button>
                            <button type="submit"
                                class="px-4 py-1.5 text-xs font-medium text-white bg-[#18181B] hover:bg-zinc-800 rounded-lg transition-colors">
                                Lưu
                            </button>
                        </div>
                    </div>
                </form>
            `;


            // Chèn ngay bên dưới dòng danh mục hiện tại
            row.insertAdjacentElement('afterend', panel);

            // Đổ dropdown danh mục cha (loại trừ chính nó)
            const selectEl = document.getElementById(`inlineEditParent-${id}`);
            printParent(allCategories, selectEl, null, '', category.id);
            selectEl.value = category.parent_id ?? '';
        }

        function previewInlineImage(event, id) {
            const file = event.target.files?.[0];
            const img = document.getElementById(`inlineEditPreview-${id}`);
            if (!file || !img) return;
            img.src = URL.createObjectURL(file);
            img.classList.remove('hidden');
        }

        async function updateCategory(event, id) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('name', form.name.value.trim());
            formData.append('is_active', form.is_active.checked ? 1 : 0);

            if (form.parent_id.value) {
                formData.append('parent_id', form.parent_id.value);
            }
            const imageFile = form.image.files?.[0];
            if (imageFile) {
                formData.append('image', imageFile);
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

            const response = await fetch(`/admin/category/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData,
            });

            const res = await response.json();

            if (response.ok && res.success) {
                closeEditCategory();
                await loadData();
            } else {
                alert(res.message || 'Cập nhật không thành công');
            }
        }


        function renderPage() {
            const container = document.getElementById('category-list');
            const totalCountEl = document.getElementById('total-count');
            const paginationEl = document.getElementById('pagination-controls');

            const total = flatCategories.length;
            const totalPages = Math.max(1, Math.ceil(total / perPage));
            if (currentPage > totalPages) currentPage = totalPages;

            totalCountEl.textContent = `Tổng cộng: ${total} danh mục`;

            if (total === 0) {
                container.innerHTML = `
                    <div class="py-12 px-6 text-center">
                        <div class="w-12 h-12 rounded-full bg-zinc-100 text-zinc-400 flex items-center justify-center mx-auto mb-3">
                            <i class="fa-solid fa-folder-open text-lg"></i>
                        </div>
                        <p class="text-sm font-medium text-zinc-800">Chưa có danh mục nào</p>
                        <p class="text-xs text-zinc-400 mt-1">Bấm nút "Thêm danh mục" ở góc trên để tạo danh mục đầu tiên.</p>
                    </div>
                `;
                paginationEl.innerHTML = '';
                return;
            }

            const start = (currentPage - 1) * perPage;
            const pageItems = flatCategories.slice(start, start + perPage);

            container.innerHTML = '';
            const divElement = document.createElement('div');
            divElement.className = 'flex flex-col divide-y divide-zinc-100';
            container.appendChild(divElement);

            pageItems.forEach(category => {
                const isRoot = category.level === 0;
                const padding = category.level === 0 ? '' : (category.level === 1 ? 'pl-8' : 'pl-16');

                const row = document.createElement('div');
                row.dataset.categoryRow = category.id;
                row.className = 'flex items-center justify-between px-6 py-3.5 hover:bg-zinc-50/90 transition-colors group';

                const leftCol = document.createElement('div');
                leftCol.className = `flex items-center gap-2.5 ${padding}`;

                const imageUrl = category.image
                    ? (category.image.startsWith('http') ? category.image : `/storage/${category.image}`)
                    : null;

                const thumbHtml = imageUrl
                    ? `<a href="${imageUrl}" target="_blank" title="Xem ảnh gốc" class="shrink-0 block">
                            <img src="${imageUrl}"
                                alt="${category.name}"
                                onerror="this.parentElement.outerHTML='<span class=\\'w-12 h-12 rounded-lg bg-zinc-100 text-zinc-400 flex items-center justify-center text-sm shrink-0 border border-zinc-200\\'><i class=\\'fa-regular fa-image\\'></i></span>'"
                                class="w-12 h-12 rounded-lg object-cover border border-zinc-200 hover:opacity-85 transition-opacity">
                    </a>`
                    : `<span class="w-12 h-12 rounded-lg bg-zinc-100 text-zinc-400 flex items-center justify-center text-sm shrink-0 border border-zinc-200">
                            <i class="fa-regular fa-image"></i>
                    </span>`;

                leftCol.innerHTML = isRoot
                    ? `${thumbHtml}<span class="text-sm font-semibold text-zinc-800">${category.name}</span>`
                    : `<span class="text-zinc-300 font-mono text-sm select-none">└──</span>${thumbHtml}<span class="text-sm font-medium text-zinc-600">${category.name}</span>`;

                const rightCol = document.createElement('div');
                rightCol.className = 'flex items-center gap-8';
                rightCol.innerHTML = `
                    <span class="hidden sm:inline-block text-xs font-mono text-zinc-400 bg-zinc-100 px-2 py-0.5 rounded">
                        /${category.slug || ''}
                    </span>
                    <div class="w-20 flex items-center justify-end gap-1.5">
                        <button type="button" onclick="openEditCategory(${category.id})" title="Chỉnh sửa"
                                class="p-1.5 text-zinc-400 hover:text-zinc-800 hover:bg-zinc-200/60 rounded-md transition-colors">
                            <i class="fa-regular fa-pen-to-square text-sm"></i>
                        </button>
                        <button type="button" onclick="deleteCategory(${category.id})" title="Xóa"
                                class="p-1.5 text-zinc-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-colors">
                            <i class="fa-regular fa-trash-can text-sm"></i>
                        </button>
                    </div>
                `;

                row.appendChild(leftCol);
                row.appendChild(rightCol);
                divElement.appendChild(row);
            });

            // Nút phân trang
            paginationEl.innerHTML = '';
            const makeBtn = (label, page, disabled = false, active = false) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.innerHTML = label;
                btn.disabled = disabled;
                btn.className = active
                    ? 'min-w-[28px] h-7 px-2 rounded-md bg-zinc-900 text-white text-xs font-medium'
                    : 'min-w-[28px] h-7 px-2 rounded-md border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-100 text-xs disabled:opacity-40 disabled:cursor-not-allowed transition-colors';
                if (!disabled && !active) {
                    btn.addEventListener('click', () => {
                        currentPage = page;
                        renderPage();
                    });
                }
                return btn;
            };

            paginationEl.appendChild(makeBtn('<i class="fa-solid fa-chevron-left text-[10px]"></i>', currentPage - 1, currentPage === 1));
            for (let i = 1; i <= totalPages; i++) {
                paginationEl.appendChild(makeBtn(String(i), i, false, i === currentPage));
            }
            paginationEl.appendChild(makeBtn('<i class="fa-solid fa-chevron-right text-[10px]"></i>', currentPage + 1, currentPage === totalPages));
        }

        async function loadData() {
            const res = await api("{{ route('admin.category') }}", 'GET');
            const categories = res.data?.categories || [];
            const parentOption = document.getElementById('parent');

            allCategories = categories;
            flatCategories = flattenCategories(categories, null);

            parentOption.innerHTML = '<option value="">-- Chọn danh mục cha --</option>';
            printParent(categories, parentOption, null);

            renderPage();
        }

        async function deleteCategory(id) {
            if (!id) return;
            if (!confirm('Bạn có chắc muốn xóa danh mục này không?')) return;

            const re = await api(`/admin/category/${id}`, 'DELETE');

            if (re.success) {
                alert(re.message || 'Xóa danh mục thành công!');
                await loadData();
            } else {
                alert(re.message || 'Xóa không thành công!');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            btnCategory();
            initImagePreview('imagePost', 'imagePreviewWrap', 'imagePreview');
            initImagePreview('editImage', 'editImagePreviewWrap', 'editImagePreview');
            loadData();

            document.getElementById('addCategory')?.addEventListener('submit', addCategories);
            document.getElementById('editCategoryForm')?.addEventListener('submit', updateCategory);
            document.getElementById('btnCancelEdit')?.addEventListener('click', closeEditCategory);
            document.getElementById('perPageSelect')?.addEventListener('change', (e) => {
                perPage = Number(e.target.value);
                currentPage = 1;
                renderPage();
            });
        });
    </script>
</x-admin.admin-layout>
