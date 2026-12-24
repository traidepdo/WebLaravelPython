@php
    $featured = $collection->featuredProducts->first() ?? $collection->products->first();
@endphp

<section
    class="snap-start min-h-[calc(100vh-4rem)] flex flex-col justify-center max-w-6xl mx-auto px-6 md:px-8 pt-10 pb-8"
    id="collection-{{ $collection->slug }}">
    <div class="relative w-full overflow-hidden bg-zinc-200" style="height: 62vh;">
        @if ($collection->banner_image)
            <img src="{{ asset('storage/' . $collection->banner_image) }}"
                 alt="{{ $collection->name }}"
                 class="w-full h-full object-cover object-top">
        @endif

        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/25 to-transparent flex flex-col justify-end p-8 md:p-12 text-white">
            <p class="text-xs font-medium uppercase tracking-[0.2em] mb-2 text-white/80">
                Bộ sưu tập
            </p>
            <h2 class="font-serif text-3xl md:text-5xl leading-tight mb-3">
                {{ $collection->name }}
            </h2>
            @if ($collection->description)
                <p class="text-sm md:text-base max-w-xl text-white/90 mb-6 leading-relaxed">
                    {{ $collection->description }}
                </p>
            @endif
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ url('/search?collection=' . $collection->slug) }}"
                   class="inline-block bg-white text-black px-6 py-3 text-xs font-medium uppercase tracking-widest hover:bg-zinc-200 transition-colors">
                    Khám phá BST
                </a>
                @if ($featured)
                    <a href="{{ url('/product-detail/' . $featured->slug) }}"
                       class="inline-block border border-white text-white px-6 py-3 text-xs font-medium uppercase tracking-widest hover:bg-white/15 transition-colors">
                        Xem nổi bật: {{ $featured->name }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
