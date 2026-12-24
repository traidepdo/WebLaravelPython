<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{ $head ?? '' }}
</head>

<body class="min-h-screen flex flex-col">
    {{-- 1. Header --}}
    <header>
        {{ $header ?? '' }}
    </header>


    {{-- 2. Main --}}
    <main class="w-full">
        {{ $slot }}
    </main>

    {{-- 3. Footer --}}
    <footer>
        {{ $footer ?? '' }}
    </footer>
</body>

</html>
