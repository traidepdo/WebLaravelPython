<x-app-layout>
    <x-slot:title>Đăng Nhập — {{ config('app.name', 'LUXE') }}</x-slot:title>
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

            <!-- Right Column: Sign In Form -->
            <div class="w-full max-w-md mx-auto min-w-0 px-2 lg:px-8">
                <div class="mb-space-md">
                    <h1 class="font-headline-lg-mobile md:font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary mb-space-xs">
                        Đăng Nhập
                    </h1>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Chào mừng bạn trở lại với LUXE.
                    </p>
                </div>

                @if (session('status'))
                    <div class="mb-space-sm p-3 text-body-sm bg-secondary-container text-on-secondary-fixed-variant border border-secondary/30">
                        {{ session('status') }}
                    </div>
                @endif

                <form class="flex flex-col gap-space-md" method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Field -->
                    <div class="flex flex-col gap-space-xs">
                        <label class="font-label-md text-label-md text-on-surface" for="email">Email</label>
                        <input class="w-full bg-transparent border-0 border-b @error('email') border-error @else border-outline-variant @enderror focus:border-primary px-0 py-3 font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/50 transition-colors duration-200 rounded-none"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="name@example.com"
                               required
                               autofocus
                               autocomplete="username"
                               type="email">
                        @error('email')
                            <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="flex flex-col gap-space-xs">
                        <label class="font-label-md text-label-md text-on-surface" for="password">Mật khẩu</label>
                        <div class="relative flex items-center">
                            <input class="w-full bg-transparent border-0 border-b @error('password') border-error @else border-outline-variant @enderror focus:border-primary px-0 py-3 pr-10 font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/50 transition-colors duration-200 rounded-none"
                                   id="password"
                                   name="password"
                                   placeholder="••••••••"
                                   required
                                   autocomplete="current-password"
                                   type="password">
                            <button aria-label="Hiện hoặc ẩn mật khẩu"
                                    class="absolute right-0 text-on-surface-variant hover:text-primary transition-colors duration-200 flex items-center justify-center p-1"
                                    id="toggle-password"
                                    type="button">
                                <span class="material-symbols-outlined text-[20px]" id="password-icon">visibility</span>
                            </button>
                        </div>
                        @error('password')
                            <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between pt-space-xs">
                        <label class="flex items-center gap-space-xs cursor-pointer group">
                            <input class="w-4 h-4 rounded-none border border-outline text-primary focus:ring-0 focus:ring-offset-0 bg-transparent checked:bg-primary checked:border-primary transition-colors cursor-pointer"
                                   id="remember"
                                   name="remember"
                                   type="checkbox">
                            <span class="font-body-sm text-body-sm text-on-surface-variant group-hover:text-primary transition-colors">
                                Ghi nhớ đăng nhập
                            </span>
                        </label>
                        @if (Route::has('password.request'))
                            <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary underline underline-offset-4 decoration-outline-variant hover:decoration-primary transition-colors"
                               href="{{ route('password.request') }}">
                                Quên mật khẩu?
                            </a>
                        @endif
                    </div>

                    <!-- Primary Submit Button -->
                    <div class="pt-space-sm">
                        <button class="w-full bg-primary-container hover:bg-secondary text-on-primary py-4 px-6 font-label-md text-label-md tracking-widest transition-colors duration-300 rounded-none cursor-pointer"
                                type="submit">
                            ĐĂNG NHẬP
                        </button>
                    </div>
                </form>

                <!-- Sign Up Link -->
                <div class="mt-space-lg pt-space-md border-t border-outline-variant/30 text-center">
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Chưa có tài khoản?
                        <a class="text-primary font-medium underline underline-offset-4 decoration-outline-variant hover:decoration-primary transition-colors ml-1"
                           href="{{ route('register') }}">
                            Tạo tài khoản mới
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </main>

    <script>
        const togglePasswordBtn = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        const passwordIcon = document.getElementById('password-icon');

        togglePasswordBtn?.addEventListener('click', () => {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            passwordIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
        });
    </script>
</x-app-layout>
