<x-admin.admin-layout>
    <div class="max-w-5xl mx-auto">
        
        {{-- 1. HEADER TRANG & NÚT THÊM MỚI --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-zinc-900 tracking-tight">Quản lý danh mục</h2>
                <p class="text-sm text-zinc-500 mt-1">Tổ chức và phân cấp danh mục sản phẩm cho cửa hàng của bạn.</p>
            </div>

            <button type="button" id="btnaddCategory" class="inline-flex items-center justify-center gap-2 bg-[#18181B] hover:bg-zinc-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-sm transition-all">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Thêm danh mục</span>
            </button>
        </div>
        <div id="addCategoryMain" class="addCategoryMain mb-6 bg-white p-5 rounded-xl border border-zinc-200/80 shadow-sm hidden">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-zinc-100">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-md bg-zinc-900 text-white flex items-center justify-center text-xs">
                        <i class="fa-solid fa-folder-plus"></i>
                    </span>
                    <h3 class="text-sm font-semibold text-zinc-800">Tạo danh mục mới</h3>
                </div>
                <span class="text-xs text-zinc-400">Để trống danh mục cha nếu là danh mục gốc</span>
            </div>

            <form id="addCategory" class="flex flex-col sm:flex-row sm:items-end gap-4">
                {{-- Ô nhập tên danh mục --}}
                <div class="w-full sm:flex-1">
                    <label for="namePost" class="block text-xs font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                        Tên danh mục <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                        placeholder="Nhập tên danh mục..." 
                        value="" 
                        id="namePost" 
                        required
                        class="w-full text-sm text-zinc-800 bg-zinc-50/70 placeholder-zinc-400 border border-zinc-200 rounded-lg px-3.5 py-2.5 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all outline-none">
                </div>

                {{-- Ô chọn danh mục cha --}}
                <div class="w-full sm:w-72">
                    <label for="parent" class="block text-xs font-semibold uppercase tracking-wider text-zinc-500 mb-1.5">
                        Danh mục cha
                    </label>
                    <select id="parent"
                            class="w-full text-sm text-zinc-800 bg-zinc-50/70 border border-zinc-200 rounded-lg px-3.5 py-2.5 focus:bg-white focus:border-zinc-900 focus:ring-1 focus:ring-zinc-900 transition-all outline-none cursor-pointer">
                        <option class="optionPost" value="">-- Đang tải --</option>
                    </select>
                </div>

                {{-- Nút Submit --}}
                <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#18181B] hover:bg-zinc-800 active:scale-[0.99] text-white text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm transition-all shrink-0">
                    <span>Thêm danh mục</span>
                </button>
            </form>
        </div>
        {{-- 2. KHUNG CHỨA DANH SÁCH (CARD TRẮNG BO GÓC) --}}
        <div class="bg-white rounded-xl border border-zinc-200/80 shadow-sm overflow-hidden">
            
            {{-- Thanh tiêu đề cột --}}
            <div class="flex items-center justify-between px-6 py-3.5 bg-zinc-50/80 border-b border-zinc-200/80 text-xs font-semibold uppercase tracking-wider text-zinc-500">
                <span>Tên danh mục</span>
                <div class="flex items-center gap-8">
                    <span class="hidden sm:inline-block">Đường dẫn (Slug)</span>
                    <span class="w-20 text-right">Thao tác</span>
                </div>
            </div>

            {{-- Khung trống để JS đổ dữ liệu vào --}}
            <div id="category-list" class="divide-y divide-zinc-100">
                {{-- Trạng thái đang tải (Skeleton nhẹ) --}}
                <div class="p-8 text-center text-sm text-zinc-400">
                    <i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Đang tải danh sách danh mục...
                </div>
            </div>

            {{-- Footer hiển thị tổng số lượng --}}
            <div class="px-6 py-3 bg-zinc-50/50 border-t border-zinc-100 text-xs text-zinc-500 flex items-center justify-between">
                <span id="total-count">Tổng cộng: 0 danh mục</span>
                <span>Hiển thị theo cấu trúc cây phân cấp</span>
            </div>
        </div>

    </div>

    <script src="{{ asset('js/api.js') }}"></script>

    <script>
        async function printParent(categories, parentOption, parentId = null, prefix = ''){
            categories.forEach(category => {
                if(category.parent_id == parentId){
                    const option = document.createElement('option');
                    option.textContent = prefix + category.name,
                    option.value = category.id,
                    parentOption.appendChild(option);
                    printParent(categories, parentOption, category.id, prefix + '\u00A0\u00A0\u00A0\|-- ')
                }
            });
        }

        function btnCategory() {
            let isClick = false; // Đổi const thành let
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
        async function addCategories(event){
            event.preventDefault();
            const addCateogory = document.getElementById('addCategory');
            const name = document.getElementById("namePost").value;
            const parent = document.getElementById('parent').value || null;
            const payload = {
                name: name,
                parent_id: parent
            }
            const res = await api('{{ route('admin.categoriescreate') }}', 'POST', payload);
            if (res.success || res.ok ){
                alert('Thêm thành công');
                await loadData();
            }
            else {
                alert('Không thành công');
            }
        }

        async function loadData(){
            const res = await api("{{ route('admin.category') }}", 'GET');
            const container = document.getElementById('category-list');
            const totalCountEl = document.getElementById('total-count');
            const categories = res.data?.categories || [];
            const parentOption = document.getElementById('parent');
            const addCateogory = document.getElementById('addCategory');

            if (res.success && categories.length > 0) {
                container.innerHTML = '';
                totalCountEl.textContent = `Tổng cộng: ${categories.length} danh mục`;

                const divElement = document.createElement('div');
                divElement.className = 'flex flex-col divide-y divide-zinc-100';
                container.appendChild(divElement);
                parentOption.innerHTML = '<option value="">-- Chọn danh mục cha --</option>';
                printParent(categories, parentOption, null);
                // Render cây danh mục
                printList(categories, divElement);
            } else {
                container.innerHTML = `
                    <div class="py-12 px-6 text-center">
                        <div class="w-12 h-12 rounded-full bg-zinc-100 text-zinc-400 flex items-center justify-center mx-auto mb-3">
                            <i class="fa-solid fa-folder-open text-lg"></i>
                        </div>
                        <p class="text-sm font-medium text-zinc-800">Chưa có danh mục nào</p>
                        <p class="text-xs text-zinc-400 mt-1">Bấm nút "Thêm danh mục" ở góc trên để tạo danh mục đầu tiên.</p>
                    </div>
                `;
            }
            addCategory.addEventListener("submit", addCategories);
        }
        document.addEventListener('DOMContentLoaded', ()=> {
            btnCategory(); loadData();
        });

        function printList(categories, divElement, parentId = null, padding = '') {
            categories.forEach(category => {
                if (category.parent_id == parentId) {
                    const isRoot = parentId === null;

                    // Tạo dòng (Row) cho mỗi danh mục
                    const row = document.createElement('div');
                    row.className = 'flex items-center justify-between px-6 py-3.5 hover:bg-zinc-50/90 transition-colors group';

                    // Cột trái: Tên danh mục + Thụt lề + Icon phân cấp
                    const leftCol = document.createElement('div');
                    leftCol.className = `flex items-center gap-2.5 ${padding}`;

                    if (isRoot) {
                        leftCol.innerHTML = `
                            <span class="w-7 h-7 rounded-lg bg-zinc-100 text-zinc-600 flex items-center justify-center text-xs shrink-0">
                                <i class="fa-regular fa-folder"></i>
                            </span>
                            <span class="text-sm font-semibold text-zinc-800">${category.name}</span>
                        `;
                    } else {
                        leftCol.innerHTML = `
                            <span class="text-zinc-300 font-mono text-sm select-none">└──</span>
                            <span class="text-sm font-medium text-zinc-600">${category.name}</span>
                        `;
                    }

                    // Cột phải: Slug + Nút Sửa / Xóa
                    const rightCol = document.createElement('div');
                    rightCol.className = 'flex items-center gap-8';
                    rightCol.innerHTML = `
                        <span class="hidden sm:inline-block text-xs font-mono text-zinc-400 bg-zinc-100 px-2 py-0.5 rounded">
                            /${category.slug || ''}
                        </span>
                        <div class="w-20 flex items-center justify-end gap-1.5">
                            <a href="/admin/category/${category.id}/edit" title="Chỉnh sửa"
                               class="p-1.5 text-zinc-400 hover:text-zinc-800 hover:bg-zinc-200/60 rounded-md transition-colors">
                                <i class="fa-regular fa-pen-to-square text-sm"></i>
                            </a>
                            <button type="button" onclick="deleteCategory(${category.id})" title="Xóa"
                                    class="p-1.5 text-zinc-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-colors">
                                <i class="fa-regular fa-trash-can text-sm"></i>
                            </button>
                        </div>
                    `;

                    row.appendChild(leftCol);
                    row.appendChild(rightCol);
                    divElement.appendChild(row);

                    // Tăng độ thụt lề cho cấp con (cấp 1: pl-8, cấp 2+: pl-16)
                    const nextPadding = padding === '' ? 'pl-8' : 'pl-16';
                    printList(categories, divElement, category.id, nextPadding);
                }
            });
        }

        // Hàm mẫu xử lý xóa danh mục (bạn có thể nối với route DELETE của bạn)
        async function deleteCategory(id) {
            if (!id) return;
            if (!confirm('Bạn có chắc muốn xóa danh mục này không?')) return;

            const re = await api(`/admin/category/${id}`, 'DELETE');

            if (re.success) {
                alert(re.message || 'Xóa danh mục thành công!');
                await loadData(); // Tải lại danh sách mới ngay lập tức
            } else {
                alert(re.message || 'Xóa không thành công!');
            }
        }
    </script>
</x-admin.admin-layout>