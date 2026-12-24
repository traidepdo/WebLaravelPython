@php
    $items = $collection->featuredProducts->isNotEmpty()
        ? $collection->featuredProducts->take(2)
        : $collection->products->take(2);
@endphp

<section
    class="snap-start min-h-[calc(100vh-4rem)] flex flex-col justify-center max-w-7xl mx-auto px-6 md:px-8 pt-20 pb-8"
    id="collection-{{ $collection->slug }}">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-4">
        <div>
            <span class="text-xs font-medium uppercase tracking-widest text-zinc-500 block mb-2">
                Bộ sưu tập
            </span>
            <h2 class="text-3xl md:text-4xl font-serif text-black leading-tight">
                {{ $collection->name }}
            </h2>
        </div>
        @if ($collection->description)
            <p class="text-base text-zinc-600 max-w-md">
                {{ $collection->description }}
            </p>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        @foreach ($items as $product)
            <a href="{{ url('/product-detail/' . $product->slug) }}"
               class="group relative block overflow-hidden bg-[#f6f3f2] {{ $loop->index === 1 ? 'mt-0 md:mt-6' : '' }}">
                <div class="w-full bg-cover bg-top transition-transform duration-700 group-hover:scale-105"
                     style="height: 56vh; background-image: url('{{ asset('storage/' . ($product->primaryimage->image_path ?? $collection->banner_image ?? 'default.png')) }}')">
                </div>
                <div class="p-6 flex justify-between items-start gap-4">
                    <div>
                        <h3 class="font-serif text-xl text-black mb-1">{{ $product->name }}</h3>
                        <p class="text-xs text-zinc-600">
                            {{ number_format($product->price ?? 0, 0, ',', '.') }} VND
                        </p>
                    </div>
                    <span class="text-xs font-medium uppercase tracking-wider text-black underline underline-offset-4 shrink-0">
                        Discover
                    </span>
                </div>
            </a>
        @endforeach
    </div>
</section>
