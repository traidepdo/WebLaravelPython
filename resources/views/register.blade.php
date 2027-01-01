<x-app-layout>
    <x-slot:title>Đăng Ký — {{ config('app.name', 'LUXE') }}</x-slot:title>
    <x-slot:head>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..600;1,6..96,400&amp;family=Inter:wght@300;400;500;600&amp;display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
        <style>
            .material-symbols-outlined {
                font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
            }
            input:focus {
                outline: none;
                box-shadow: none;
            }
        </style>
    </x-slot:head>

    <x-slot:header>
        @include('components.user.components.header-user')
    </x-slot:header>

    <main class="flex-1 w-full max-w-7xl mx-auto px-gutter py-space-lg flex items-center bg-surface text-on-surface">
        <div class="w-full grid grid-cols-1 gap-space-lg items-center lg:grid-cols-2">
            <!-- Left Column: Editorial Image & Quote -->
            <div class="hidden lg:flex flex-col gap-space-sm min-w-0">
                <div class="relative w-full aspect-[3/4] bg-surface-container-low overflow-hidden">
                    <img class="w-full h-full object-cover object-center"
                         alt="LUXE Editorial"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuCUvxI9d3DDH6f6jHEx86hxCAwTuk6qGorlkA0OLh4bv4zXDw9fZveozNcrkgdNTn0oiRmZ06YhBga3rWyRaWn8Fkoi23At2L0E8wkPJ2bd6PQqH8NVGi5L4Cwz-bUo4DRk-Z48mg3uFQslU5qrNb8sbPHToIYTa8_DNht05DjLMrITxgIJYdW2LmyGgpjjfbLfpo-EtJ8kLF-_UVMvNp3BMaWIw8awWgnVzgwaUZLX">
                </div>
                <div class="pt-space-xs border-t border-outline-variant/40 flex flex-col sm:flex-row sm:items-baseline justify-between gap-space-xs">
                    <p class="font-headline-sm text-headline-sm italic text-on-surface">
                        “Sự tinh giản là đỉnh cao của vẻ đẹp vĩnh cửu.”
                    </p>
                    <span class="font-label-sm text-label-sm text-on-surface-variant tracking-widest uppercase">
                        TRIẾT LÝ LUXE
                    </span>
                </div>
            </div>

            <!-- Right Column: Register Form -->
            <div class="w-full max-w-md mx-auto min-w-0 px-2 lg:px-8">
                <div class="mb-space-md">
                    <h1 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary mb-space-xs">
                        Tạo Tài Khoản
                    </h1>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Đăng ký thành viên để mua sắm và theo dõi đơn hàng tại LUXE.
                    </p>
                </div>

                <form class="flex flex-col gap-space-md" method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name Field -->
                    <div class="flex flex-col gap-space-xs">
                        <label class="font-label-md text-label-md text-on-surface" for="name">Họ và tên</label>
                        <input class="w-full bg-transparent border-0 border-b @error('name') border-error @else border-outline-variant @enderror focus:border-primary px-0 py-3 font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/50 transition-colors duration-200 rounded-none"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Nguyễn Văn A"
                               required
                               autofocus
                               autocomplete="name"
                               type="text">
                        @error('name')
                            <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div class="flex flex-col gap-space-xs">
                        <label class="font-label-md text-label-md text-on-surface" for="email">Email</label>
                        <input class="w-full bg-transparent border-0 border-b @error('email') border-error @else border-outline-variant @enderror focus:border-primary px-0 py-3 font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/50 transition-colors duration-200 rounded-none"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="name@example.com"
                               required
                               autocomplete="username"
                               type="email">
                        @error('email')
                            <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="flex flex-col gap-space-xs">
                        <label class="font-label-md text-label-md text-on-surface" for="password">Mật khẩu</label>
                        <input class="w-full bg-transparent border-0 border-b @error('password') border-error @else border-outline-variant @enderror focus:border-primary px-0 py-3 font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/50 transition-colors duration-200 rounded-none"
                               id="password"
                               name="password"
                               placeholder="Tối thiểu 8 ký tự"
                               required
                               autocomplete="new-password"
                               type="password">
                        @error('password')
                            <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="flex flex-col gap-space-xs">
                        <label class="font-label-md text-label-md text-on-surface" for="password_confirmation">Xác nhận mật khẩu</label>
                        <input class="w-full bg-transparent border-0 border-b border-outline-variant focus:border-primary px-0 py-3 font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/50 transition-colors duration-200 rounded-none"
                               id="password_confirmation"
                               name="password_confirmation"
                               placeholder="Nhập lại mật khẩu"
                               required
                               autocomplete="new-password"
                               type="password">
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-space-sm">
                        <button class="w-full bg-primary-container hover:bg-secondary text-on-primary py-4 px-6 font-label-md text-label-md tracking-widest transition-colors duration-300 rounded-none cursor-pointer"
                                type="submit">
                            ĐĂNG KÝ
                        </button>
                    </div>
                </form>

                <!-- Sign In Link -->
                <div class="mt-space-lg pt-space-md border-t border-outline-variant/30 text-center">
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Đã có tài khoản?
                        <a class="text-primary font-medium underline underline-offset-4 decoration-outline-variant hover:decoration-primary transition-colors ml-1"
                           href="{{ route('login') }}">
                            Đăng nhập
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </main>
</x-app-layout>
