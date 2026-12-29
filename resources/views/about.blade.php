<x-app-layout>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&amp;family=Inter:wght@300;400;500;600&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>

    <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          "colors": {
            "on-primary-container": "#858383",
            "on-tertiary": "#ffffff",
            "primary": "#000000",
            "surface-container-lowest": "#ffffff",
            "primary-fixed": "#e5e2e1",
            "on-surface-variant": "#444748",
            "secondary-fixed": "#e0e5cc",
            "surface-tint": "#5f5e5e",
            "secondary-container": "#e0e5cc",
            "on-tertiary-fixed-variant": "#464745",
            "surface-container": "#f0eded",
            "on-tertiary-container": "#848482",
            "secondary-fixed-dim": "#c4c9b1",
            "tertiary-fixed": "#e3e2df",
            "on-primary": "#ffffff",
            "error-container": "#ffdad6",
            "surface-container-high": "#eae7e7",
            "tertiary-container": "#1b1c1a",
            "inverse-primary": "#c8c6c5",
            "primary-container": "#1c1b1b",
            "on-tertiary-fixed": "#1b1c1a",
            "primary-fixed-dim": "#c8c6c5",
            "surface-dim": "#dcd9d9",
            "on-primary-fixed-variant": "#474746",
            "background": "#fcf9f8",
            "secondary": "#5c614d",
            "on-secondary-fixed": "#191d0e",
            "surface-container-low": "#f6f3f2",
            "on-primary-fixed": "#1c1b1b",
            "tertiary-fixed-dim": "#c7c6c4",
            "on-secondary-container": "#626753",
            "surface": "#fcf9f8",
            "on-error-container": "#93000a",
            "error": "#ba1a1a",
            "outline": "#747878",
            "surface-variant": "#e4e2e1",
            "on-secondary": "#ffffff",
            "on-surface": "#1b1c1c",
            "outline-variant": "#c4c7c7",
            "on-secondary-fixed-variant": "#444937",
            "surface-bright": "#fcf9f8",
            "on-error": "#ffffff",
            "tertiary": "#000000",
            "inverse-surface": "#303030",
            "surface-container-highest": "#e4e2e1",
            "inverse-on-surface": "#f3f0f0",
            "on-background": "#1b1c1c"
          },
          "borderRadius": {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
          "spacing": {
            "space-xs": "0.5rem",
            "space-sm": "1rem",
            "gutter": "2rem",
            "space-lg": "4rem",
            "margin": "3rem",
            "space-md": "2rem",
            "space-xl": "8rem"
          },
          "fontFamily": {
            "headline-lg": ["Bodoni Moda"],
            "label-sm": ["Inter"],
            "body-md": ["Inter"],
            "headline-xl": ["Bodoni Moda"],
            "headline-lg-mobile": ["Bodoni Moda"],
            "body-lg": ["Inter"],
            "body-sm": ["Inter"],
            "label-md": ["Inter"],
            "headline-md": ["Bodoni Moda"],
            "headline-sm": ["Bodoni Moda"]
          },
          "fontSize": {
            "headline-lg": ["40px", { "lineHeight": "48px", "letterSpacing": "-0.01em", "fontWeight": "400" }],
            "label-sm": ["10px", { "lineHeight": "14px", "letterSpacing": "0.08em", "fontWeight": "500" }],
            "body-md": ["14px", { "lineHeight": "22px", "fontWeight": "400" }],
            "headline-xl": ["56px", { "lineHeight": "64px", "letterSpacing": "-0.02em", "fontWeight": "400" }],
            "headline-lg-mobile": ["32px", { "lineHeight": "40px", "fontWeight": "400" }],
            "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
            "body-sm": ["12px", { "lineHeight": "18px", "fontWeight": "400" }],
            "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500" }],
            "headline-md": ["28px", { "lineHeight": "36px", "fontWeight": "400" }],
            "headline-sm": ["20px", { "lineHeight": "28px", "fontWeight": "400" }]
          }
        }
      }
    }
  </script>
</head>
<body class="bg-surface text-on-surface antialiased selection:bg-primary selection:text-on-primary">
<!-- TopNavBar -->
@include('components.user.components.header-user')
<main>
<!-- 1. Hero Section -->
<section class="max-w-7xl mx-auto px-gutter pt-space-lg pb-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-end">
<div class="lg:col-span-7">
<p class="font-label-sm text-label-sm text-on-surface-variant mb-space-sm">VỀ CHÚNG TÔI — LUXE ATELIER</p>
<h1 class="font-headline-lg-mobile text-headline-lg-mobile md:font-headline-xl md:text-headline-xl text-primary mb-space-md">
            Kiến Trúc Của Sự Tĩnh Lặng
          </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-xl">
            Tại LUXE, thời trang không phải là sự phô trương nhất thời mà là nghệ thuật tiết chế. Mỗi thiết kế là một cấu trúc tĩnh lặng, nơi phom dáng thuần khiết và chất liệu nguyên bản tự lên tiếng.
          </p>
</div>
<div class="lg:col-span-5">
<div class="aspect-[4/5] w-full bg-surface-container-low overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Editorial black and white fashion photograph of a poised model wearing a structured minimalist dark wool overcoat in a sunlit Parisian atelier with raw plaster walls, soft natural window light casting architectural shadows, high-fashion minimalism, serene gallery-like mood, warm neutral monochrome tones." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAZ9KExSNUD1QIw5oEOjp_Xgipgc3v8zCaKPNf9eDjfBRMHSaQkJ5F6LW9O9X9Zv9NYCUKfU-Mv0EQmtVxZ357dgWdtlNdXf7UiOB4Uk6mNklTJBkGZpa3lGLZk3cVJGTW7xUrS7NV_W7zBcodtw6e4Q0QrFB9Yn7CWsMICXhOymaPU3nieXBET8yX8Dkte-8CnIfdNsy0G1Q0xXvsnYCKQnahWAtMmiP0xaSQ0jPK9"/>
</div>
</div>
</div>
</section>
<!-- 2. Triết lý & Câu chuyện thương hiệu (Philosophy) -->
<section class="bg-surface-container-low py-space-xl">
<div class="max-w-7xl mx-auto px-gutter">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<div class="lg:col-span-4 lg:sticky lg:top-28">
<p class="font-label-sm text-label-sm text-on-surface-variant mb-space-xs">01 / TRIẾT LÝ THƯƠNG HIỆU</p>
<h2 class="font-headline-lg text-headline-lg text-primary">
              Thiết Kế Từ Sự Tiết Chế
            </h2>
</div>
<div class="lg:col-span-7 lg:col-start-6 space-y-space-md">
<p class="font-body-lg text-body-lg text-on-surface">
              Khởi nguồn từ năm 2024, LUXE ra đời với khát vọng kiến tạo một tủ đồ vượt thời gian cho những tâm hồn đề cao vẻ đẹp tinh giản và chiều sâu nội tại.
            </p>
<p class="font-body-md text-body-md text-on-surface-variant">
              Chúng tôi loại bỏ mọi chi tiết thừa thãi để tập trung tuyệt đối vào bản chất của trang phục: những thước lụa thô dệt thủ công, len cấu trúc giữ phom hoàn hảo và da bê Ý mềm mại được xử lý tự nhiên.
            </p>
<p class="font-body-md text-body-md text-on-surface-variant">
              Mỗi đường cắt may tại xưởng chế tác đều tuân thủ tỷ lệ kiến trúc chuẩn xác, ôm lấy cơ thể một cách tự nhiên nhất mà vẫn giữ được sự phóng khoáng, đĩnh đạc trong từng chuyển động.
            </p>
<div class="pt-space-md">
<div class="aspect-[16/10] w-full bg-surface-container overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Close-up editorial photograph of raw ivory silk, structured charcoal wool fabric, and supple Italian calfskin leather laid out on a minimalist travertine stone cutting table, soft diffused daylight, refined luxury atelier aesthetic, warm off-white and deep charcoal palette." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBldk0pCTy7WrD5cr52Nzgmx3ts1JXKnrXWu866Ro6SS77VqZjZXpOAo2U73TPfKlBNulKlNJTVkrc4LLCEnPBYVNK_RtvovJ2RO3GyvmGSeXChFVxcbFPCsAY7mbe2FtOPg6RXW3DlIXX5pz1L1FCPWba75skJH_bBj6scCIIVt1Pil0CslQWt1dmIL2w-Ztw3-nc9VvT158Zhs4qbWatxThz_AWCcLh1wfnAJ_Am7"/>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- 3. Giá trị cốt lõi (Core Pillars) -->
<section class="max-w-7xl mx-auto px-gutter py-space-xl">
<div class="mb-space-lg">
<p class="font-label-sm text-label-sm text-on-surface-variant mb-space-xs">02 / GIÁ TRỊ CỐT LÕI</p>
<h2 class="font-headline-lg text-headline-lg text-primary">Ba Trụ Cột Của LUXE</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg border-t border-outline-variant/20 pt-space-lg">
<div class="space-y-space-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant block">01</span>
<h3 class="font-headline-md text-headline-md text-primary">Chất liệu bền vững</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Tuyển chọn khắt khe các dòng sợi tự nhiên có nguồn gốc minh bạch, thân thiện với môi trường và giữ nguyên vẻ đẹp nguyên bản theo năm tháng.
          </p>
</div>
<div class="space-y-space-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant block">02</span>
<h3 class="font-headline-md text-headline-md text-primary">Kỹ nghệ thủ công</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Từng đường kim mũi chỉ được thực hiện bởi những nghệ nhân lành nghề, kết hợp kỹ thuật may đo truyền thống với tư duy cấu trúc hiện đại.
          </p>
</div>
<div class="space-y-space-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant block">03</span>
<h3 class="font-headline-md text-headline-md text-primary">Tỷ lệ vượt thời gian</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            Không chạy theo xu hướng ngắn hạn, mỗi phom dáng được tính toán chuẩn mực để đồng hành bền bỉ cùng phong thái riêng của người mặc.
          </p>
</div>
</div>
</section>
<!-- 4. Không gian Flagship & Xưởng chế tác (Atelier & Flagship) -->
<section class="bg-surface-container-low py-space-xl">
<div class="max-w-7xl mx-auto px-gutter">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-7">
<div class="aspect-[4/3] w-full bg-surface-container overflow-hidden">
<img class="w-full h-full object-cover" data-alt="Minimalist luxury fashion flagship store interior featuring raw architectural concrete walls, natural travertine stone plinths, sparse curated garments hanging on sleek black steel rails, soft gallery lighting, serene and sophisticated light-mode atmosphere." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDBZRZ1bRKHdTpHFLBFNrqyx93OksNi5G1OhrWiehLTvsmoSZBYCprvIb8sm501DtiOM0cY0vGVqAvdAKMQd365aKxO1q8n-BpZYQaqlgmCXzBMzDKewlWOq3X2anwKBi31lWIuGJ38zDCtD29m7j17HYYjbBCLeO9zkPw2sMtikvL_bqnsfZod08jN0-O6dfml6PErJCcaRPlFko3Q9gwqGIRTOXIqg2baORdGf8Nx"/>
</div>
</div>
<div class="lg:col-span-5 space-y-space-md">
<div>
<p class="font-label-sm text-label-sm text-on-surface-variant mb-space-xs">03 / ATELIER &amp; FLAGSHIP</p>
<h2 class="font-headline-lg text-headline-lg text-primary">Không Gian Trải Nghiệm</h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">
              Tọa lạc tại trung tâm thành phố, Flagship &amp; Xưởng chế tác của LUXE được thiết kế như một phòng trưng bày nghệ thuật đương đại với bê tông trần và đá tự nhiên.
            </p>
<div class="border-t border-outline-variant/20 pt-space-sm space-y-space-xs">
<p class="font-body-md text-body-md text-primary">Số 18 Đồng Khởi, Quận 1, TP. Hồ Chí Minh</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Thứ Hai – Chủ Nhật: 10:00 – 21:00</p>
</div>
<div class="pt-space-xs">
<button class="bg-primary-container text-on-primary font-label-md text-label-md px-space-md py-space-sm hover:bg-secondary transition-colors duration-300" id="appointment-btn" type="button">
                Đặt lịch hẹn riêng
              </button>
</div>
</div>
</div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="bg-surface-container-low dark:bg-inverse-surface border-t border-outline-variant/20 dark:border-outline-variant/10">
<div class="flex flex-col md:flex-row justify-between items-center w-full px-gutter py-space-lg max-w-7xl mx-auto gap-space-md">
<div class="flex flex-col md:flex-row items-center gap-space-md">
<a class="text-headline-sm font-headline-sm tracking-widest text-primary dark:text-inverse-primary" href="#">LUXE</a>
<p class="text-body-sm font-body-sm text-on-surface-variant dark:text-surface-variant">© 2024 LUXE Flagship. All rights reserved.</p>
</div>
<div class="flex flex-wrap justify-center items-center gap-space-md">
<a class="text-label-md font-label-md text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#">Client Services</a>
<a class="text-label-md font-label-md text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#">Shipping &amp; Returns</a>
<a class="text-label-md font-label-md text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#">Sustainability</a>
<a class="text-label-md font-label-md text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#">Press</a>
<a class="text-label-md font-label-md text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-inverse-primary transition-colors duration-200" href="#">Legal &amp; Privacy</a>
</div>
</div>
</footer>
<script>
    const appointmentBtn = document.getElementById('appointment-btn');
    if (appointmentBtn) {
      appointmentBtn.addEventListener('click', () => {
        appointmentBtn.textContent = 'Đã ghi nhận yêu cầu';
        setTimeout(() => {
          appointmentBtn.textContent = 'Đặt lịch hẹn riêng';
        }, 2500);
      });
    }
  </script>
</x-app-layout>
