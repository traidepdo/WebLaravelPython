<x-app-layout>
    <x-slot:head>
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&amp;family=Inter:wght@300;400;500;600&amp;display=swap" rel="stylesheet"/>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>

        <script id="tailwind-config">
            tailwind.config = {
                darkMode: "class",
                theme: {
                    extend: {
                        "colors": {
                            "surface-container-low": "#f6f3f2",
                            "background": "#fcf9f8",
                            "surface-container-high": "#eae7e7",
                            "on-tertiary": "#ffffff",
                            "primary-fixed": "#e5e2e1",
                            "on-primary-fixed": "#1c1b1b",
                            "secondary-container": "#e0e5cc",
                            "primary": "#000000",
                            "on-tertiary-container": "#848482",
                            "inverse-on-surface": "#f3f0f0",
                            "on-secondary-fixed-variant": "#444937",
                            "on-error": "#ffffff",
                            "surface-variant": "#e4e2e1",
                            "on-primary-container": "#858383",
                            "secondary": "#5c614d",
                            "on-error-container": "#93000a",
                            "tertiary": "#000000",
                            "inverse-surface": "#303030",
                            "tertiary-fixed-dim": "#c7c6c4",
                            "on-surface-variant": "#444748",
                            "outline-variant": "#c4c7c7",
                            "on-primary-fixed-variant": "#474746",
                            "error": "#ba1a1a",
                            "error-container": "#ffdad6",
                            "inverse-primary": "#c8c6c5",
                            "primary-fixed-dim": "#c8c6c5",
                            "secondary-fixed": "#e0e5cc",
                            "surface": "#fcf9f8",
                            "on-tertiary-fixed": "#1b1c1a",
                            "tertiary-container": "#1b1c1a",
                            "surface-dim": "#dcd9d9",
                            "on-surface": "#1b1c1c",
                            "on-background": "#1b1c1c",
                            "surface-tint": "#5f5e5e",
                            "surface-container": "#f0eded",
                            "outline": "#747878",
                            "on-secondary-container": "#626753",
                            "surface-container-lowest": "#ffffff",
                            "primary-container": "#1c1b1b",
                            "secondary-fixed-dim": "#c4c9b1",
                            "tertiary-fixed": "#e3e2df",
                            "on-tertiary-fixed-variant": "#464745",
                            "surface-bright": "#fcf9f8",
                            "on-secondary": "#ffffff",
                            "on-secondary-fixed": "#191d0e",
                            "surface-container-highest": "#e4e2e1",
                            "on-primary": "#ffffff"
                        },
                        "borderRadius": {
                            "DEFAULT": "0.25rem",
                            "lg": "0.5rem",
                            "xl": "0.75rem",
                            "full": "9999px"
                        },
                        "spacing": {
                            "gutter": "2rem",
                            "space-lg": "4rem",
                            "space-xs": "0.5rem",
                            "space-xl": "8rem",
                            "space-sm": "1rem",
                            "margin": "3rem",
                            "space-md": "2rem"
                        },
                        "fontFamily": {
                            "headline-xl": ["Bodoni Moda"],
                            "headline-md": ["Bodoni Moda"],
                            "headline-lg-mobile": ["Bodoni Moda"],
                            "label-sm": ["Inter"],
                            "label-md": ["Inter"],
                            "body-lg": ["Inter"],
                            "headline-sm": ["Bodoni Moda"],
                            "headline-lg": ["Bodoni Moda"],
                            "body-sm": ["Inter"],
                            "body-md": ["Inter"]
                        },
                        "fontSize": {
                            "headline-xl": ["56px", { "lineHeight": "64px", "letterSpacing": "-0.02em", "fontWeight": "400" }],
                            "headline-md": ["28px", { "lineHeight": "36px", "fontWeight": "400" }],
                            "headline-lg-mobile": ["32px", { "lineHeight": "40px", "fontWeight": "400" }],
                            "label-sm": ["10px", { "lineHeight": "14px", "letterSpacing": "0.08em", "fontWeight": "500" }],
                            "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500" }],
                            "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                            "headline-sm": ["20px", { "lineHeight": "28px", "fontWeight": "400" }],
                            "headline-lg": ["40px", { "lineHeight": "48px", "letterSpacing": "-0.01em", "fontWeight": "400" }],
                            "body-sm": ["12px", { "lineHeight": "18px", "fontWeight": "400" }],
                            "body-md": ["14px", { "lineHeight": "22px", "fontWeight": "400" }]
                        }
                    }
                }
            }
        </script>
    </x-slot:head>

    <x-slot:header>
        @include('components.user.components.header-user')
    </x-slot:header>

    <div class="max-w-5xl mx-auto px-gutter py-space-lg">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-space-lg pb-space-sm border-b border-outline-variant/30">
            <div>
                <h1 class="text-headline-lg font-headline-lg text-primary mb-space-xs">Sổ địa chỉ giao hàng</h1>
                <p class="text-body-md text-on-surface-variant">Quản lý danh sách địa chỉ nhận hàng và chọn địa chỉ mặc định khi thanh toán.</p>
            </div>
            <button type="button"
                    id="btn-open-add-address"
                    class="inline-flex items-center justify-center gap-2 bg-primary text-on-primary px-space-md py-3 text-label-md font-label-md uppercase tracking-widest hover:bg-surface-tint transition-colors shrink-0">
                <span class="material-symbols-outlined text-base">add</span>
                <span>Thêm địa chỉ mới</span>
            </button>
        </div>

        <!-- Flash Success Message -->
        @if (session('success'))
            <div class="mb-space-md p-space-sm bg-secondary-container text-on-secondary-fixed-variant border border-outline-variant/20 rounded text-body-md flex items-center gap-2">
                <span class="material-symbols-outlined text-base">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-space-md p-space-sm bg-error-container text-on-error-container rounded text-body-md">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Address List -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
            @forelse ($addresses as $address)
                <div class="bg-surface-container-low p-space-md rounded border {{ $address->is_default ? 'border-primary' : 'border-outline-variant/30' }} flex flex-col justify-between gap-space-md">
                    <div>
                        <div class="flex items-start justify-between gap-2 mb-2">
                            <div>
                                <h2 class="text-body-lg font-medium text-primary">{{ $address->recipient_name }}</h2>
                                <p class="text-body-sm text-on-surface-variant">{{ $address->recipient_phone }}</p>
                            </div>
                            @if ($address->is_default)
                                <span class="px-2 py-0.5 text-label-sm font-label-sm uppercase bg-primary text-on-primary rounded">
                                    Mặc định
                                </span>
                            @endif
                        </div>
                        <p class="text-body-md text-on-surface mt-2">
                            {{ $address->full_address }}
                        </p>
                    </div>

                    <div class="pt-space-sm border-t border-outline-variant/20 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-4">
                            <button type="button"
                                    class="btn-edit-address text-label-md text-primary hover:opacity-70 transition-opacity flex items-center gap-1"
                                    data-address='@json($address)'
                                    data-update-url="{{ route('user.addresses.update', $address) }}">
                                <span class="material-symbols-outlined text-sm">edit</span> Sửa
                            </button>

                            <form action="{{ route('user.addresses.destroy', $address) }}"
                                  method="POST"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa địa chỉ này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-label-md text-on-surface-variant hover:text-error transition-colors flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">delete</span> Xóa
                                </button>
                            </form>
                        </div>

                        @if (!$address->is_default)
                            <form action="{{ route('user.addresses.default', $address) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="text-label-md text-on-surface-variant hover:text-primary border border-outline-variant px-3 py-1 rounded hover:border-primary transition-colors">
                                    Đặt mặc định
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 bg-surface-container-low p-space-lg rounded border border-outline-variant/20 text-center">
                    <span class="material-symbols-outlined text-4xl text-on-surface-variant mb-2">location_on</span>
                    <p class="text-body-lg text-on-surface-variant mb-space-sm">Bạn chưa lưu địa chỉ giao hàng nào.</p>
                    <button type="button"
                            onclick="document.getElementById('btn-open-add-address').click()"
                            class="inline-block bg-primary text-on-primary px-space-md py-3 text-label-md uppercase tracking-widest hover:bg-surface-tint transition-colors">
                        Thêm địa chỉ đầu tiên
                    </button>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Modal Thêm / Sửa Địa Chỉ -->
    <div id="address-modal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4"
         aria-hidden="true">
        <div class="bg-background w-full max-w-lg rounded border border-outline-variant/30 p-space-md shadow-xl">
            <div class="flex items-center justify-between mb-space-md pb-space-xs border-b border-outline-variant/20">
                <h3 id="modal-title" class="text-headline-sm font-headline-sm text-primary">Thêm địa chỉ mới</h3>
                <button type="button" id="btn-close-modal" class="text-on-surface-variant hover:text-primary">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form id="address-form" action="{{ route('user.addresses.store') }}" method="POST" class="space-y-space-sm">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                    <div>
                        <label class="block text-label-md text-on-surface-variant mb-1">Tên người nhận</label>
                        <input type="text" name="recipient_name" id="input-recipient-name" required
                               class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-label-md text-on-surface-variant mb-1">Số điện thoại</label>
                        <input type="text" name="recipient_phone" id="input-recipient-phone" required
                               class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
                    <div>
                        <label class="block text-label-md text-on-surface-variant mb-1">Tỉnh / Thành phố</label>
                        <input type="text" name="province" id="input-province" required
                               class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-label-md text-on-surface-variant mb-1">Quận / Huyện</label>
                        <input type="text" name="district" id="input-district" required
                               class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-label-md text-on-surface-variant mb-1">Phường / Xã</label>
                        <input type="text" name="ward" id="input-ward" required
                               class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                    </div>
                </div>

                <div>
                    <label class="block text-label-md text-on-surface-variant mb-1">Số nhà, tên đường</label>
                    <input type="text" name="street_address" id="input-street-address" required
                           placeholder="Ví dụ: 123 Đường Nguyễn Trãi"
                           class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                </div>

                <label class="flex items-center gap-2 pt-1 cursor-pointer">
                    <input type="checkbox" name="is_default" id="input-is-default" value="1"
                           class="rounded border-outline-variant text-primary focus:ring-primary">
                    <span class="text-body-md text-on-surface">Đặt làm địa chỉ mặc định</span>
                </label>

                <div class="pt-space-sm flex justify-end gap-2">
                    <button type="button" id="btn-cancel-modal"
                            class="px-space-md py-2 text-label-md border border-outline-variant text-on-surface-variant hover:text-primary hover:border-primary transition-colors">
                        Hủy
                    </button>
                    <button type="submit"
                            class="px-space-md py-2 text-label-md uppercase tracking-widest bg-primary text-on-primary hover:bg-surface-tint transition-colors">
                        Lưu địa chỉ
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('address-modal');
        const form = document.getElementById('address-form');
        const methodInput = document.getElementById('form-method');
        const modalTitle = document.getElementById('modal-title');
        const openAddBtn = document.getElementById('btn-open-add-address');
        const closeModalBtn = document.getElementById('btn-close-modal');
        const cancelModalBtn = document.getElementById('btn-cancel-modal');

        const inputName = document.getElementById('input-recipient-name');
        const inputPhone = document.getElementById('input-recipient-phone');
        const inputProvince = document.getElementById('input-province');
        const inputDistrict = document.getElementById('input-district');
        const inputWard = document.getElementById('input-ward');
        const inputStreet = document.getElementById('input-street-address');
        const inputDefault = document.getElementById('input-is-default');

        const storeUrl = "{{ route('user.addresses.store') }}";

        function openModal() {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Mở modal Thêm mới
        if (openAddBtn) {
            openAddBtn.addEventListener('click', () => {
                modalTitle.textContent = 'Thêm địa chỉ mới';
                form.action = storeUrl;
                methodInput.value = 'POST';
                form.reset();
                openModal();
            });
        }

        // Mở modal Sửa (dùng event delegation)
        document.addEventListener('click', (e) => {
            const editBtn = e.target.closest('.btn-edit-address');
            if (!editBtn) return;

            const address = JSON.parse(editBtn.dataset.address);
            modalTitle.textContent = 'Cập nhật địa chỉ';
            form.action = editBtn.dataset.updateUrl;
            methodInput.value = 'PUT';

            inputName.value = address.recipient_name || '';
            inputPhone.value = address.recipient_phone || '';
            inputProvince.value = address.province || '';
            inputDistrict.value = address.district || '';
            inputWard.value = address.ward || '';
            inputStreet.value = address.street_address || '';
            inputDefault.checked = Boolean(address.is_default);

            openModal();
        });

        closeModalBtn?.addEventListener('click', closeModal);
        cancelModalBtn?.addEventListener('click', closeModal);

        // Bấm ra ngoài nền tối để đóng modal
        modal?.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    </script>
</x-app-layout>
