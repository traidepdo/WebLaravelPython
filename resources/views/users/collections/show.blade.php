@php
    $seoSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'CollectionPage',
                'name' => $collection->name,
                'description' => Str::limit(strip_tags($collection->description ?? ''), 160),
                'url' => route('collections.show', $collection->slug),
                'image' => asset('storage/' . ($collection->banner_image ?? 'default.png')),
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Trang chủ', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Bộ sưu tập', 'item' => route('view-products')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $collection->name, 'item' => route('collections.show', $collection->slug)],
                ],
            ],
        ],
    ];
@endphp

<x-app-layout>
    <x-slot:title>{{ $collection->meta_title ?: $collection->name . ' — LUXE' }}</x-slot:title>
    <x-slot:description>{{ $collection->meta_description ?: Str::limit(strip_tags($collection->description ?? ''), 160) }}</x-slot:description>
    <x-slot:canonical>{{ route('collections.show', $collection->slug) }}</x-slot:canonical>
    <x-slot:ogImage>{{ asset('storage/' . ($collection->banner_image ?? 'default.png')) }}</x-slot:ogImage>

    <x-slot:seo>
        <script type="application/ld+json">
            @json($seoSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        </script>
    </x-slot:seo>

    <x-slot:header>
        @include('components.user.components.header-user')
    </x-slot:header>

    @if ($collection->builder_css)
        <style>{!! $collection->builder_css !!}</style>
    @endif

    <main id="collection-custom-content" class="min-h-[calc(100vh-4rem)]">
        {!! $renderedHtml !!}
    </main>
</x-app-layout>
