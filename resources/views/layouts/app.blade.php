<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteName = config('app.name', 'LUXE');
        $seoTitle = isset($title) ? trim((string) $title) : $siteName;
        $seoDescription = isset($description)
            ? trim((string) $description)
            : 'Khám phá bộ sưu tập thời trang tối giản cao cấp tại ' . $siteName . '. Thiết kế tinh tế, chất liệu chọn lọc, giao hàng toàn quốc.';
        $seoKeywords = isset($keywords)
            ? trim((string) $keywords)
            : 'thời trang cao cấp, thời trang tối giản, áo dài, ready-to-wear, outerwear, phụ kiện, ' . $siteName;
        $seoCanonical = isset($canonical) ? trim((string) $canonical) : url()->current();
        $seoRobots = isset($robots) ? trim((string) $robots) : 'index, follow';
        $seoOgType = isset($ogType) ? trim((string) $ogType) : 'website';
        $seoOgImage = isset($ogImage)
            ? trim((string) $ogImage)
            : 'https://dolong.com.vn/wp-content/uploads/2024/11/HDD_8323-scaled.jpg';
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonical }}">

    {{-- Open Graph / Facebook / Zalo --}}
    <meta property="og:type" content="{{ $seoOgType }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="vi_VN">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoOgImage }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoOgImage }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{ $seo ?? '' }}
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

    @include('components.user.luxu-assistant')
</body>

</html>
