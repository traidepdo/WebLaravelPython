<x-admin.admin-layout>

<!-- Table -->
<div class="min-w-full">
  <div class="overflow-x-auto [&::-webkit-scrollbar]:h-2 [&::-webkit-scrollbar-thumb]:rounded-none [&::-webkit-scrollbar-track]:bg-scrollbar-track [&::-webkit-scrollbar-thumb]:bg-scrollbar-thumb">
    <table class="w-full divide-y divide-table-line">
      <thead>
        <tr>
          <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">SKU</th>
          <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Tên sản phẩm</th>
          <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Danh mục</th>
          <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Ảnh</th>
          <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Giá gốc</th>
          <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Giá KM</th>
          <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase">Action</th>
        </tr>
      </thead>
      <tbody id="content-tablet" class="divide-y divide-table-line">
           
      </tbody>
    </table>
        <div class="flex justify-end gap-2">
        <a href="/huy" class="inline-block px-8 py-2 bg-gray-200 rounded-full">Hủy</a>
        <a href="{{ route('admin.create-product') }}" class="inline-block px-8 py-2 bg-blue-600 text-white rounded-full"> Thêm sản phẩm </a>
        </div>


  </div>
</div>
<!-- End Table -->

<script src="{{ asset('js/api.js') }}"></script>
 
<script>
    // Hàm format tiền VND cho dễ nhìn
    function formatPrice(price) {
        if (price === null || price === undefined) return '-';
        return Number(price).toLocaleString('vi-VN') + ' đ';
    }

    async function getData() {
        const re = await api("/admin/products", "GET");
        
        if (re.success || re.ok) {
            const products = re.data.products.data;
            const contentTablet = document.getElementById('content-tablet'); // Sửa đúng dấu gạch ngang

            if (products.length === 0) {
                contentTablet.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-sm text-muted-foreground-1">
                            Chưa có sản phẩm nào.
                        </td>
                    </tr>
                `;
                return;
            }

            // Dùng map().join('') để gom toàn bộ HTML rồi gán 1 lần (nhanh và không bị ghi đè)
            contentTablet.innerHTML = products.map(product => {
                // Lấy tên danh mục an toàn (tránh lỗi nếu category bị null)
                const categoryName = product.category ? product.category.name : 'Chưa phân loại';
                
                // Lấy đường dẫn ảnh chính (đổi .image_url hoặc .path tùy tên cột trong bảng product_images của bạn)
                const imageUrl = product.primary_image 
                    ? `storage/${product.primary_image.image_path}` 
                    : '/images/no-image.png';

                return `
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-foreground">
                            ${product.sku ?? '-'}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-foreground">
                            ${product.name}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-foreground">
                            ${categoryName}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-foreground">
                            <img src="{{ asset('${imageUrl}') }}" alt="${product.name}" class="w-12 h-12 object-cover rounded">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-foreground">
                            ${formatPrice(product.base_price)}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-foreground">
                            ${formatPrice(product.sale_price)}
                        </td>
                        <td class="px-6 ps-4 whitespace-nowrap text-end text-sm font-medium">
                            <div class="flex gap-3 flex-row justify-end items-center">
                                <button type="button" onclick="deleteProduct(${product.id})" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg text-red-500 hover:text-primary-hover focus:outline-hidden focus:text-primary-focus disabled:opacity-50 disabled:pointer-events-none">
                                    Delete
                                </button>
                                <a href="/admin/product/${product.id}/edit" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg text-primary hover:text-primary-hover focus:outline-hidden focus:text-primary-focus">
                                    Sửa
                                </a>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }
    }
    async function deleteProduct(id){
        if (!confirm('Bạn có chắc muốn xóa sản phẩm này?')) return;
        const res = await api(`/admin/product/${id}`, 'DELETE');
        if(res.success || res.ok){
            await getData();
        }
        else{
            alert(`Không thể xoá được lỗi : ${res.message}`);
        }

    }

    document.addEventListener('DOMContentLoaded', getData);
</script>
</x-admin.admin-layout>