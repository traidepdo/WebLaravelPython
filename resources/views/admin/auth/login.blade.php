<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng nhập Quản trị — {{ config('app.name', 'LUXE') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100 flex items-center justify-center p-4 antialiased">
    <div class="w-full max-w-md bg-zinc-900 border border-zinc-800 rounded-2xl p-8 shadow-2xl">
        <div class="text-center mb-8">
            <p class="text-xs uppercase tracking-[0.25em] text-zinc-400 mb-2">{{ config('app.name', 'LUXE') }}</p>
            <h1 class="text-2xl font-bold text-white tracking-tight">Đăng nhập Quản trị</h1>
            <p class="text-sm text-zinc-400 mt-1">Khu vực dành riêng cho quản trị viên hệ thống.</p>
        </div>

        <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">
                    Email
                </label>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       autocomplete="username"
                       placeholder="admin@example.com"
                       class="w-full bg-zinc-950 border @error('email') border-red-500 @else border-zinc-700 @enderror rounded-lg px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-white focus:ring-1 focus:ring-white outline-none">
                @error('email')
                    <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">
                    Mật khẩu
                </label>
                <input id="password"
                       type="password"
                       name="password"
                       required
                       autocomplete="current-password"
                       placeholder="••••••••"
                       class="w-full bg-zinc-950 border @error('password') border-red-500 @else border-zinc-700 @enderror rounded-lg px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-white focus:ring-1 focus:ring-white outline-none">
                @error('password')
                    <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-zinc-400 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-zinc-700 bg-zinc-950 text-white focus:ring-0">
                <span>Ghi nhớ đăng nhập</span>
            </label>

            <button type="submit"
                    class="w-full bg-white text-zinc-950 hover:bg-zinc-200 font-semibold text-sm py-3 rounded-lg transition-colors">
                Đăng nhập
            </button>
        </form>
    </div>
</body>
</html>
