@props([
    'product',
    'isWishlisted' => false,
])

@php
    $imagePath = $product->primaryImage?->image_path ?? $product->primaryimage?->image_path ?? null;
    $imageUrl = $imagePath
        ? (str_starts_with($imagePath, 'http') ? $imagePath : asset('storage/' . $imagePath))
        : null;
    $basePrice = (float) ($product->base_price ?? 0);
    $salePrice = $product->sale_price !== null ? (float) $product->sale_price : null;
    $hasSale = $salePrice !== null && $salePrice > 0 && $salePrice < $basePrice;
    $productUrl = $product->slug ? route('get-product-by-slug', ['slug' => $product->slug]) : '#';
@endphp

<div class="group relative flex flex-col" data-product-card="{{ $product->id }}">
    <div class="aspect-[3/4] bg-surface-container-low mb-3 relative overflow-hidden">
        <a href="{{ $productUrl }}" class="block w-full h-full">
            @if ($imageUrl)
                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                     style="background-image: url('{{ $imageUrl }}')"></div>
            @else
                <div class="absolute inset-0 bg-zinc-200 flex items-center justify-center text-zinc-500 text-xs font-medium uppercase tracking-widest">
                    No Image
                </div>
            @endif
        </a>

        @if ($hasSale)
            <span class="absolute top-3 left-3 px-2 py-0.5 bg-error text-on-error text-[10px] font-medium uppercase tracking-wider">
                Sale
            </span>
        @endif

        <button type="button"
                class="btn-toggle-wishlist absolute top-3 right-3 z-10 cursor-pointer w-8 h-8 rounded-full bg-white/90 hover:bg-white shadow-sm flex items-center justify-center transition-transform active:scale-90"
                data-product-id="{{ $product->id }}"
                data-wishlisted="{{ $isWishlisted ? '1' : '0' }}"
                title="{{ $isWishlisted ? 'Bỏ yêu thích' : 'Thêm vào yêu thích' }}">
            <span class="material-symbols-outlined text-[18px] {{ $isWishlisted ? 'text-error' : 'text-primary' }}"
                  style="font-variation-settings: 'FILL' {{ $isWishlisted ? 1 : 0 }};">favorite</span>
        </button>
    </div>

    <a href="{{ $productUrl }}" class="block">
        <h4 class="font-body-lg text-primary mb-1 truncate">{{ $product->name }}</h4>
        <div class="flex items-center gap-2 text-body-sm">
            @if ($hasSale)
                <span class="font-medium text-error">{{ number_format($salePrice, 0, ',', '.') }} VND</span>
                <span class="text-on-surface-variant line-through">{{ number_format($basePrice, 0, ',', '.') }} VND</span>
            @else
                <span class="text-on-surface-variant">{{ number_format($basePrice, 0, ',', '.') }} VND</span>
            @endif
        </div>
    </a>
</div>
