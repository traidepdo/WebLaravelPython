<section
    class="snap-start min-h-[calc(100vh-4rem)] flex flex-col justify-center max-w-6xl mx-auto px-6 md:px-8 pt-10 pb-8"
    id="collection-{{ $collection->slug }}">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <span class="text-xs font-medium uppercase tracking-widest text-zinc-500 block mb-2">
                Bộ sưu tập
            </span>
            <h2 class="text-3xl md:text-4xl font-serif text-black leading-tight">
                {{ $collection->name }}
            </h2>
            @if ($collection->description)
                <p class="text-sm md:text-base text-zinc-600 mt-1.5 max-w-xl">
                    {{ $collection->description }}
                </p>
            @endif
        </div>
        <a href="{{ url('/search?collection=' . $collection->slug) }}"
           class="text-xs font-medium uppercase tracking-widest text-black underline underline-offset-4 hover:opacity-70 shrink-0">
            Xem tất cả
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-5 md:gap-6">
        @foreach ($collection->products->take(4) as $product)
            <a href="{{ url('/product-detail/' . $product->slug) }}" class="group block">
                <div class="aspect-[3/4] overflow-hidden bg-[#f6f3f2] mb-3">
                    <img src="{{ asset('storage/' . ($product->primaryimage->image_path ?? $collection->banner_image ?? 'default.png')) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                </div>
                <h3 class="text-sm md:text-base font-medium text-black truncate group-hover:opacity-75 transition-opacity">
                    {{ $product->name }}
                </h3>
                <p class="text-xs text-zinc-600 mt-0.5">
                    {{ number_format($product->price ?? 0, 0, ',', '.') }} VND
                </p>
            </a>
        @endforeach
    </div>
</section>
