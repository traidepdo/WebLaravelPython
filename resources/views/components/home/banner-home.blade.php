@php
    $banners = $banners ?? [
        [
            'img' => 'https://img.magnific.com/hinh-chup-mien-phi/chan-dung-thoi-trang-cua-nguoi-mau-phu-nu-hippie-tre-tuoi-trong-ngay-he-nang-dep-trong-bo-quan-ao-hipster-day-mau-sac-tuoi-sang-doi-mu_158538-10586.jpg?semt=ais_hybrid&w=740&q=80',
            'label' => 'Streetwear',
            'tag' => '01',
            'class' => 'h-72 sm:h-80 md:-rotate-3 md:translate-y-6',
        ],
        [
            'img' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS9BK8ivGqtcICJojHJ7BMC90dfzvUs-PEBaOljYQ46qg&s=10',
            'label' => 'New Arrival',
            'tag' => '02',
            'class' => 'h-80 sm:h-[430px] z-10',
        ],
        [
            'img' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR1QNaQ_B11iFHjG0nOsBMOVMCX3MsHceY1ka5Wx6_eLA&s=10',
            'label' => 'Minimalist',
            'tag' => '03',
            'class' => 'h-72 sm:h-96 md:rotate-3 md:translate-y-2',
        ],
    ];
@endphp

<section class="relative bg-[#f7f4ef] py-16 sm:py-24 overflow-hidden">
    {{-- Nền lưới tạp chí + điểm nhấn màu ấm --}}
    <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_right,#0000000a_1px,transparent_1px),linear-gradient(to_bottom,#0000000a_1px,transparent_1px)] bg-[size:48px_48px]"></div>
    <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-amber-300/30 blur-3xl"></div>
    <div class="pointer-events-none absolute top-1/3 -right-24 w-96 h-96 rounded-full bg-rose-300/25 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Tiêu đề phong cách tạp chí --}}
        <div class="text-center max-w-4xl mx-auto">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 mb-6 text-xs font-semibold tracking-widest uppercase text-stone-800 border border-stone-300 rounded-full bg-white/80 backdrop-blur shadow-sm">
                <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                New Season • 2026
            </span>
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black tracking-tight text-stone-900 leading-[1.08]">
                Thời trang <span class="italic font-serif font-normal text-rose-600">không giới hạn</span>
            </h1>
            <p class="mt-5 text-base sm:text-lg text-stone-600 max-w-2xl mx-auto">
                Cập nhật xu hướng thời trang mới nhất. Thoả sức sáng tạo theo cách của bạn
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="#san-pham" class="px-8 py-3.5 bg-stone-900 text-white font-semibold text-sm rounded-full hover:bg-rose-600 transition shadow-lg">
                    Khám phá ngay
                </a>
                <a href="#bo-suu-tap" class="px-8 py-3.5 bg-white/80 backdrop-blur border border-stone-300 text-stone-900 font-semibold text-sm rounded-full hover:bg-white transition">
                    Xem bộ sưu tập
                </a>
            </div>
        </div>

        {{-- 3 ảnh bo góc xếp lệch kiểu lookbook --}}
        <div class="mt-14 sm:mt-20 grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 items-end">
            @foreach ($banners as $item)
                <div class="group relative overflow-hidden rounded-3xl shadow-2xl bg-stone-200 ring-1 ring-black/5 transition-all duration-500 hover:rotate-0 hover:-translate-y-2 {{ $item['class'] }}">
                    <img src="{{ $item['img'] }}"
                        alt="{{ $item['label'] }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>
                    <span class="absolute top-4 right-4 text-xs font-mono font-bold text-white/90 bg-black/40 backdrop-blur px-2.5 py-1 rounded-full">
                        {{ $item['tag'] }}
                    </span>
                    <span class="absolute bottom-5 left-5 text-white text-base font-semibold tracking-wide">
                        {{ $item['label'] }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</section>
