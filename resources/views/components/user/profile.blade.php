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

    <div class="max-w-4xl mx-auto px-gutter py-space-lg space-y-space-lg">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-space-sm border-b border-outline-variant/30">
            <div>
                <h1 class="text-headline-lg font-headline-lg text-primary mb-space-xs">Thông tin tài khoản</h1>
                <p class="text-body-md text-on-surface-variant">Cập nhật thông tin cá nhân và mật khẩu đăng nhập của bạn.</p>
            </div>
            <a href="{{ route('user.addresses.index') }}"
               class="inline-flex items-center gap-2 text-label-md font-label-md uppercase tracking-widest border border-outline-variant px-space-md py-3 text-primary hover:border-primary transition-colors shrink-0">
                <span class="material-symbols-outlined text-base">location_on</span>
                <span>Quản lý sổ địa chỉ</span>
            </a>
        </div>

        <!-- Section 1: Thông tin cá nhân -->
        <section class="bg-surface-container-low p-space-md rounded border border-outline-variant/20">
            <h2 class="text-headline-sm font-headline-sm mb-space-md pb-space-xs border-b border-outline-variant/20">
                Hồ sơ cá nhân
            </h2>

            @if (session('success'))
                <div class="mb-space-md p-space-sm bg-secondary-container text-on-secondary-fixed-variant border border-outline-variant/20 rounded text-body-md flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-space-md">
                @csrf
                @method('PUT')

                <!-- Ảnh bìa & Avatar -->
                <div class="relative mb-12">
                    <!-- Ảnh bìa -->
                    <div class="relative h-44 w-full rounded overflow-hidden bg-surface-container border border-outline-variant/30">
                        <img id="cover-preview"
                            src="{{ $user->cover_image ? asset('storage/' . $user->cover_image) : '' }}"
                            alt="Ảnh bìa"
                            class="w-full h-full object-cover {{ $user->cover_image ? '' : 'hidden' }}">
                        <label for="cover-input"
                            class="absolute top-3 right-3 cursor-pointer bg-background/90 text-primary px-3 py-1.5 text-label-md border border-outline-variant hover:border-primary transition-colors flex items-center gap-1 rounded">
                            <span class="material-symbols-outlined text-sm">photo_camera</span>
                            <span>Đổi ảnh bìa</span>
                        </label>
                        <input type="file" name="cover_image" id="cover-input" accept="image/*" class="hidden">
                    </div>

                    <!-- Avatar đè lên góc dưới ảnh bìa -->
                    <div class="absolute -bottom-10 left-6 flex items-end gap-4">
                        <div class="relative">
                            <img id="avatar-preview"
                                src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=000000&color=ffffff' }}"
                                alt="{{ $user->name }}"
                                class="w-24 h-24 rounded-full object-cover border-4 border-surface-container-low bg-background">
                            <label for="avatar-input"
                                class="absolute bottom-0 right-0 cursor-pointer w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center hover:bg-surface-tint transition-colors"
                                title="Đổi ảnh đại diện">
                                <span class="material-symbols-outlined text-sm">edit</span>
                            </label>
                            <input type="file" name="avatar" id="avatar-input" accept="image/*" class="hidden">
                        </div>
                    </div>
                </div>

                @error('avatar')
                    <p class="text-body-sm text-error">{{ $message }}</p>
                @enderror
                @error('cover_image')
                    <p class="text-body-sm text-error">{{ $message }}</p>
                @enderror

                <!-- Thông tin cơ bản -->
                <div class="space-y-space-sm pt-2">
                    <div>
                        <label class="block text-label-md text-on-surface-variant mb-1">Họ và tên</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                        @error('name')
                            <p class="text-body-sm text-error mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-space-sm">
                        <div>
                            <label class="block text-label-md text-on-surface-variant mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                            @error('email')
                                <p class="text-body-sm text-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-label-md text-on-surface-variant mb-1">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                            @error('phone')
                                <p class="text-body-sm text-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-label-md text-on-surface-variant mb-1">Giới tính</label>
                            <select name="gender"
                                    class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                                <option value="">-- Chọn giới tính --</option>
                                <option value="male" {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>Nam</option>
                                <option value="female" {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>Nữ</option>
                                <option value="other" {{ old('gender', $user->gender) === 'other' ? 'selected' : '' }}>Khác</option>
                            </select>
                            @error('gender')
                                <p class="text-body-sm text-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-label-md text-on-surface-variant mb-1">Ngày sinh</label>
                            <input type="date" name="birthday"
                                value="{{ old('birthday', $user->birthday?->format('Y-m-d')) }}"
                                class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                            @error('birthday')
                                <p class="text-body-sm text-error mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="pt-space-xs">
                    <button type="submit"
                            class="bg-primary text-on-primary px-space-md py-3 text-label-md font-label-md uppercase tracking-widest hover:bg-surface-tint transition-colors">
                        Lưu thay đổi
                    </button>
                </div>
            </form>


        </section>

        <!-- Section 2: Đổi mật khẩu -->
        <section class="bg-surface-container-low p-space-md rounded border border-outline-variant/20">
            <h2 class="text-headline-sm font-headline-sm mb-space-md pb-space-xs border-b border-outline-variant/20">
                Đổi mật khẩu
            </h2>

            @if (session('success_password'))
                <div class="mb-space-md p-space-sm bg-secondary-container text-on-secondary-fixed-variant border border-outline-variant/20 rounded text-body-md flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">check_circle</span>
                    <span>{{ session('success_password') }}</span>
                </div>
            @endif

            <form action="{{ route('user.profile.password') }}" method="POST" class="space-y-space-sm">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-label-md text-on-surface-variant mb-1">Mật khẩu hiện tại</label>
                    <input type="password" name="current_password" required
                           class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                    @error('current_password')
                        <p class="text-body-sm text-error mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-space-sm">
                    <div>
                        <label class="block text-label-md text-on-surface-variant mb-1">Mật khẩu mới</label>
                        <input type="password" name="password" required
                               class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                        @error('password')
                            <p class="text-body-sm text-error mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-label-md text-on-surface-variant mb-1">Xác nhận mật khẩu mới</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full bg-surface-container-lowest border border-outline-variant px-space-sm py-2 text-body-md focus:outline-none focus:border-primary">
                    </div>
                </div>

                <div class="pt-space-xs">
                    <button type="submit"
                            class="bg-primary text-on-primary px-space-md py-3 text-label-md font-label-md uppercase tracking-widest hover:bg-surface-tint transition-colors">
                        Cập nhật mật khẩu
                    </button>
                </div>
            </form>
        </section>
    </div>
    <script>
        const avatarInput = document.getElementById('avatar-input');
        const avatarPreview = document.getElementById('avatar-preview');
        const coverInput = document.getElementById('cover-input');
        const coverPreview = document.getElementById('cover-preview');

        avatarInput?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (file) avatarPreview.src = URL.createObjectURL(file);
        });

        coverInput?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (file) {
                coverPreview.src = URL.createObjectURL(file);
                coverPreview.classList.remove('hidden');
            }
        });
    </script>

</x-app-layout>
