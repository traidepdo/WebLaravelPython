@php
    $items = $collection->featuredProducts->isNotEmpty()
        ? $collection->featuredProducts->take(2)
        : $collection->products->take(2);

    $firstProduct = $items->first();
    $secondProduct = $items->skip(1)->first();
@endphp

<section
    class="snap-start min-h-[calc(100vh-4rem)] flex flex-col justify-center max-w-7xl mx-auto px-6 md:px-8 pt-20 pb-8"
    id="collection-{{ $collection->slug }}">
    {{-- Tiêu đề bộ sưu tập --}}
    <div class="mb-6">
        <span class="text-xs font-medium uppercase tracking-widest text-zinc-500 block mb-2">
            Bộ sưu tập
        </span>
        <h2 class="text-3xl md:text-4xl font-serif text-black leading-tight">
            <a href="{{ route('view-products', ['collection' => $collection->slug]) }}"
               class="hover:opacity-75 transition-opacity">
                {{ $collection->name }}
            </a>
        </h2>
    </div>

    {{-- Lưới 2 cột: Trái (Card lớn) - Phải (Chữ ở trên + Card nhỏ ở dưới) --}}
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-stretch">
        {{-- CỘT TRÁI: Card lớn --}}
        @if ($firstProduct)
            <a href="{{ url('/product-detail/' . $firstProduct->slug) }}"
               class="md:col-span-7 group relative flex flex-col overflow-hidden bg-[#f6f3f2]">
                <div class="w-full h-[56vh] bg-cover bg-top transition-transform duration-700 group-hover:scale-105"
                     style="background-image: url('{{ asset('storage/' . ($firstProduct->primaryimage->image_path ?? $collection->banner_image ?? 'default.png')) }}')">
                </div>
                <div class="p-6 flex justify-between items-center gap-4 text-left mt-auto">
                    <div class="min-w-0">
                        <h3 class="font-serif text-xl text-black mb-1 truncate" title="{{ $firstProduct->name }}">
                            {{ $firstProduct->name }}
                        </h3>
                        <p class="text-xs text-zinc-600 truncate">
                            {{ number_format($firstProduct->price ?? 0, 0, ',', '.') }} VND
                        </p>
                    </div>
                    <span class="text-xs font-medium uppercase tracking-wider text-black underline underline-offset-4 shrink-0">
                        Discover
                    </span>
                </div>
            </a>
        @endif

        {{-- CỘT PHẢI: Chữ ngang mép trên card lớn + Card nhỏ ngang mép dưới --}}
        <div class="md:col-span-5 flex flex-col justify-between gap-6">
            {{-- Mô tả + Xem tất cả nằm ngang hàng nhau --}}
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                @if ($collection->description)
                    <p class="text-sm md:text-base text-zinc-600 text-left leading-relaxed">
                        {{ $collection->description }}
                    </p>
                @endif

                <a href="{{ route('view-products', ['collection' => $collection->slug]) }}"
                class="group/btn relative inline-flex items-center gap-1.5 pb-1 text-xs font-medium uppercase tracking-widest text-black shrink-0 w-fit mt-0.5">
                    <span>Xem tất cả</span>
                    <span class="material-symbols-outlined text-sm transition-transform duration-300 ease-out group-hover/btn:translate-x-1.5">
                        arrow_forward
                    </span>
                    {{-- Đường gạch chân chạy từ trái sang phải --}}
                    <span class="absolute left-0 bottom-0 h-[1.5px] w-full bg-black origin-left scale-x-0 transition-transform duration-300 ease-out group-hover/btn:scale-x-100"></span>
                </a>

            </div>

            {{-- Card nhỏ --}}
            @if ($secondProduct)
                <a href="{{ url('/product-detail/' . $secondProduct->slug) }}"
                   class="group relative block overflow-hidden bg-[#f6f3f2]">
                    <div class="w-full h-[42vh] bg-cover bg-top transition-transform duration-700 group-hover:scale-105"
                         style="background-image: url('{{ asset('storage/' . ($secondProduct->primaryimage->image_path ?? $collection->banner_image ?? 'default.png')) }}')">
                    </div>
                    <div class="p-6 flex justify-between items-center gap-4 text-left">
                        <div class="min-w-0">
                            <h3 class="font-serif text-xl text-black mb-1 truncate" title="{{ $secondProduct->name }}">
                                {{ $secondProduct->name }}
                            </h3>
                            <p class="text-xs text-zinc-600 truncate">
                                {{ number_format($secondProduct->price ?? 0, 0, ',', '.') }} VND
                            </p>
                        </div>
                        <span class="text-xs font-medium uppercase tracking-wider text-black underline underline-offset-4 shrink-0">
                            Discover
                        </span>
                    </div>
                </a>
            @endif
        </div>
    </div>
</section>
