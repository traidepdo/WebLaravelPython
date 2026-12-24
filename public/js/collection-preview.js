document.addEventListener('DOMContentLoaded', () => {
    const inputName = document.getElementById('inputName');
    const inputDescription = document.getElementById('inputDescription');
    const inputBanner = document.getElementById('inputBanner');
    const inputTemplate = document.getElementById('inputTemplate');
    const previewBadge = document.getElementById('previewTemplateBadge');
    const previewContainer = document.getElementById('livePreviewContainer');

    if (!previewContainer) return;

    // Lấy ảnh banner cũ (nếu có ở trang edit) từ data-banner
    let bannerPreviewUrl = previewContainer.dataset.banner || '';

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

    inputBanner?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (file) {
            bannerPreviewUrl = URL.createObjectURL(file);
        }
        renderPreview();
    });

    inputName?.addEventListener('input', renderPreview);
    inputDescription?.addEventListener('input', renderPreview);
    inputTemplate?.addEventListener('change', renderPreview);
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

    function renderPreview() {
        const name = escapeHtml(inputName?.value.trim() || 'Tên Bộ Sưu Tập');
        const description = escapeHtml(inputDescription?.value.trim() || 'Mô tả ngắn hiển thị tại đây...');
        const template = inputTemplate?.value || 'split_two';
        const { all, featured } = getSelectedProducts();

        if (previewBadge) previewBadge.textContent = template;

        if (template === 'hero_banner') {
            const target = featured[0] || all[0];
            const bg = bannerPreviewUrl || target?.image || '';
            previewContainer.innerHTML = `
                <div class="relative w-full overflow-hidden bg-zinc-200" style="height: 50vh;">
                    ${bg ? `<img src="${bg}" class="w-full h-full object-cover object-top" alt="${name}">` : ''}
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/25 to-transparent flex flex-col justify-end p-8 text-white">
                        <p class="text-xs font-medium uppercase tracking-[0.2em] mb-2 text-white/80">Bộ sưu tập</p>
                        <h2 class="font-serif text-3xl md:text-4xl leading-tight mb-2">${name}</h2>
                        <p class="text-sm max-w-xl text-white/90 mb-5">${description}</p>
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="inline-block bg-white text-black px-5 py-2.5 text-xs font-medium uppercase tracking-widest">Khám phá BST</span>
                            ${target ? `<span class="inline-block border border-white text-white px-5 py-2.5 text-xs font-medium uppercase tracking-widest">Xem nổi bật: ${escapeHtml(target.name)}</span>` : ''}
                        </div>
                    </div>
                </div>
            `;
            return;
        }

        if (template === 'grid_four') {
            const items = all.slice(0, 4);
            const cardsHtml = items.length
                ? items.map(p => {
                    const img = p.image || bannerPreviewUrl;
                    return `
                        <div class="group">
                            <div class="aspect-[3/4] overflow-hidden bg-[#f6f3f2] mb-2.5">
                                ${img ? `<img src="${img}" class="w-full h-full object-cover object-top" alt="${escapeHtml(p.name)}">` : ''}
                            </div>
                            <h3 class="text-sm font-medium text-black truncate">${escapeHtml(p.name)}</h3>
                            <p class="text-xs text-zinc-600 mt-0.5">${escapeHtml(p.price)}</p>
                        </div>
                    `;
                }).join('')
                : `<p class="col-span-full text-sm text-zinc-500 py-8 text-center bg-zinc-50 rounded-lg">Tick chọn sản phẩm ở trên để xem trước lưới 4 cột.</p>`;

            previewContainer.innerHTML = `
                <div class="max-w-6xl mx-auto">
                    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
                        <div>
                            <span class="text-xs font-medium uppercase tracking-widest text-zinc-500 block mb-2">Bộ sưu tập</span>
                            <h2 class="text-3xl font-serif text-black leading-tight">${name}</h2>
                            <p class="text-sm text-zinc-600 mt-1.5 max-w-xl">${description}</p>
                        </div>
                        <span class="text-xs font-medium uppercase tracking-widest text-black underline underline-offset-4">Xem tất cả</span>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">${cardsHtml}</div>
                </div>
            `;
            return;
        }

        const items = (featured.length ? featured : all).slice(0, 2);
        const splitHtml = items.length
            ? items.map((p, idx) => {
                const img = p.image || bannerPreviewUrl;
                return `
                    <div class="overflow-hidden bg-[#f6f3f2] ${idx === 1 ? 'mt-0 md:mt-6' : ''}">
                        <div class="w-full bg-cover bg-top bg-zinc-200" style="height: 38vh; ${img ? `background-image: url('${img}');` : ''}"></div>
                        <div class="p-5 flex justify-between items-start gap-4">
                            <div>
                                <h3 class="font-serif text-xl text-black mb-1">${escapeHtml(p.name)}</h3>
                                <p class="text-xs text-zinc-600">${escapeHtml(p.price)}</p>
                            </div>
                            <span class="text-xs font-medium uppercase tracking-wider text-black underline underline-offset-4 shrink-0">Discover</span>
                        </div>
                    </div>
                `;
            }).join('')
            : `<p class="col-span-full text-sm text-zinc-500 py-8 text-center bg-zinc-50 rounded-lg">Tick chọn tối đa 2 sản phẩm nổi bật (hoặc sản phẩm trong BST) để xem trước.</p>`;

        previewContainer.innerHTML = `
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-4">
                    <div>
                        <span class="text-xs font-medium uppercase tracking-widest text-zinc-500 block mb-2">Bộ sưu tập</span>
                        <h2 class="text-3xl font-serif text-black leading-tight">${name}</h2>
                    </div>
                    <p class="text-sm text-zinc-600 max-w-md">${description}</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">${splitHtml}</div>
            </div>
        `;
    }

    renderPreview();
});
