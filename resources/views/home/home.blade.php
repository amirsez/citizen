<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="{{ asset('assets/js/tailwind.js') }}"></script>
    <link rel="stylesheet" href="./assets/css/style.css">
    <title>citizen | فروشگاه ساعت</title>
    <style>
        .lable:hover .lable-1{
            visibility: visible;
            max-height: 50px;
        }
    </style>
</head>
<body>
    <div class="">
        <header class="fixed top-3 left-1/2 z-100 w-9/10 -translate-x-1/2 rounded-xl bg-white/90 shadow-lg backdrop-blur-md md:w-95/100">
            <section class="relative flex min-h-14 items-center justify-between gap-3 px-3 md:px-5">
                <a href="{{url('/')}}" class="shrink-0 text-2xl font-bold font-mono tracking-tight md:text-4xl">CITIZEN</a>

                <nav id="mainNav" class="absolute right-0 top-full z-[110] mt-2 max-h-0 w-full overflow-hidden rounded-xl bg-white p-0 opacity-0 shadow-xl transition-[max-height,opacity,padding] duration-500 ease-in-out md:static md:mt-0 md:max-h-none md:w-auto md:flex-1 md:overflow-visible md:bg-transparent md:p-0 md:opacity-100 md:shadow-none">
                    <ul class="relative flex flex-col items-stretch gap-1 md:flex-row md:items-center md:justify-center md:gap-5 lg:gap-8">
                        <li class="relative btn-ripple px-3 py-2 text-zinc-600 transition hover:bg-white hover:text-zinc-900 md:px-1 md:py-3"><a href="">مردانه</a></li>
                        <li class="relative btn-ripple px-3 py-2 text-zinc-600 transition hover:bg-white hover:text-zinc-900 md:px-1 md:py-3"><a href="">زنانه</a></li>
                        <li class="relative btn-ripple px-3 py-2 text-zinc-600 transition hover:bg-white hover:text-zinc-900 md:px-1 md:py-3"><a href="">مدل ها</a></li>
                        <li class="relative btn-ripple px-3 py-2 text-zinc-600 transition hover:bg-white hover:text-zinc-900 md:px-1 md:py-3"><a href="">درباره ما</a></li>
                        <li class="relative btn-ripple px-3 py-2 text-zinc-600 transition hover:bg-white hover:text-zinc-900 md:px-1 md:py-3"><a href="">هدیه</a></li>
                        <li class="relative btn-ripple px-3 py-2 text-zinc-600 transition hover:bg-white hover:text-zinc-900 md:px-1 md:py-3"><a href="">ارتباط با ما</a></li>
                    </ul>
                </nav>

                <div class="flex shrink-0 items-center gap-2 sm:gap-3 md:gap-4">
                    <div class="hidden items-center gap-2 whitespace-nowrap text-xs text-[#C8102E] lg:flex xl:text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="currentColor" viewBox="0 0 512 512" aria-hidden="true">
                            <path d="M213.4 157.4c-8.8-17.9-34.3-17.9-43.1 0l-46.3 94L20.5 266.5C.9 269.3-7 293.5 7.2 307.4l74.9 73.2L64.5 483.9c-3.4 19.6 17.2 34.6 34.8 25.3l92.6-48.8 92.6 48.8c17.6 9.3 38.2-5.7 34.8-25.3L301.6 380.6l74.9-73.2c14.2-13.9 6.4-38.1-13.3-40.9L259.7 251.4l-46.3-94z"/>
                        </svg>
                        <span>بند های رایگان ساعت</span>
                    </div>



                    <div class="flex items-center gap-2 border-l border-zinc-300 pl-2 md:gap-3 md:pl-3">
                        @if(Auth::check())
                            <div class="relative rounded-md p-1 transition hover:bg-zinc-100 lable" aria-label="حساب کاربری">
                                <!-- <div class="">ایجاد حساب کاربری</div> -->
                                <a href="{{url('/admin')}}" class="p-2">
                                     <svg class="size-5 md:size-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" stroke-width="1.5"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                                </a>
                                <div class="lable-1 absolute w-30 max-h-0 overflow-hidden transition-all duration-500 ease-out invisible bg-white">
                                    <a href="{{url('user/logout')}}">خروج از حساب</a>
                                </div>
                            </div>
                        @else
                            <a href="{{url('user/login')}}" class="rounded-md p-1 transition hover:bg-zinc-100" aria-label="حساب کاربری">
                                <div class="">ایجاد حساب کاربری</div>
                                <!-- <svg class="size-5 md:size-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" stroke-width="1.5"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg> -->
                            </a>
                        @endif
                        <a href="" class="rounded-md p-1 transition hover:bg-zinc-100" aria-label="سبد خرید">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="size-5 md:size-6"><path d="M14.01373 20H5.6659c-3.06636 0-5.41876-1.10755-4.75057-5.56522l.77803-6.04119c.4119-2.22426 1.83066-3.07551 3.07551-3.07551h10.17849c1.26316 0 2.59954.91533 3.07552 3.07551l.77803 6.04119C19.36842 18.38902 17.08009 20 14.01373 20Z"/><path d="M14.151 5.0984a4.32967 4.32967 0 0 0-8.65904 0"/></svg>
                        </a>
                        <a href="" class="rounded-md p-1 transition hover:bg-zinc-100" aria-label="جستجو">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 md:size-6"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                        </a>
                    </div>
                    <button id="menuToggle" type="button" class="flex size-9 flex-col items-center justify-center gap-1.5 rounded-lg border border-zinc-200 md:hidden" aria-label="باز کردن منو" aria-controls="mainNav" aria-expanded="false">
                        <span class="h-0.5 w-5 rounded bg-zinc-800"></span>
                        <span class="h-0.5 w-5 rounded bg-zinc-800"></span>
                        <span class="h-0.5 w-5 rounded bg-zinc-800"></span>
                    </button>
                </div>
            </section>
        </header>
        <main class="relative z-99">
            <!-- hero slider -->
            <section class="relative w-full">
                <div class="bg-black">
                    <video id="bgVideo" class="hidden md:block w-full h-[100dvh] object-cover object-center" playsinline loop muted autoplay></video>
                    <video id="bgVideoMB" class="block md:hidden w-full h-[100dvh] object-cover object-center" playsinline loop muted autoplay></video>
                </div>
                <div class="absolute top-3/4 left-0 -translate-y-1/2 w-full flex items-center justify-start md:justify-center gap-3 md:gap-5 overflow-x-auto px-3 scroll-smooth 
                            [&::-webkit-scrollbar]:h-0
                            ">
                    <div class="slide active min-w-25 max-w-25 md:min-w-40 md:max-w-40 h-50 md:h-65 shrink-0 rounded-xl bg-white/80 overflow-hidden transition-all duration-700 ease-in-out flex" data-video="./assets/img/slaider/pc_4.mp4" data-mobile-video="./assets/img/slaider/mobile_4.mp4">
                        <button class="max-w-25 min-w-25 max-h-full min-h-40 md:max-w-40 md:min-w-40 md:max-h-65 md:min-h-65 shrink-0 flex flex-col items-center justify-center md:justify-around">
                            <div class="slider_title">اسپرت لوکس</div>
                            <img src="./assets/img/category/category_4.webp" class="slider_image transition-all duration-700 ease-in-out max-w-23 max-h-38 md:max-w-30 md:max-h-45" alt="">
                        </button>
                        <div class="slide-content hidden min-w-0 flex-1 flex-col items-start justify-start gap-4 px-3 md:px-4 py-5">
                            <h2 class="text-sm md:text-lg font-bold">اسپرت لوکس</h2>
                            <h4 class="text-[9px] sm:text-xs md:text-sm text-zinc-500">Eco-Drive</h4>
                            <h3 class="text-xs sm:text-sm md:text-base line-clamp-3 w-full">
                                با انرژی نور و طراحی‌شده برای ماجراجویی؛
                                همراه شما در هر مسیر.
                            </h3>
                            <a href="" class="w-full flex items-center justify-center text-sm sm:text-base bg-[#C8102E] text-white py-3 rounded-md">
                                مشاهده محصولات جدید
                            </a>
                        </div>
                    </div>
                    <div class="slide min-w-25 max-w-25 md:min-w-40 md:max-w-40 h-50 md:h-65 shrink-0 rounded-xl bg-white/80 overflow-hidden transition-all duration-700 ease-in-out flex" data-video="./assets/img/slaider/pc_3.mp4" data-mobile-video="./assets/img/slaider/mobile_3.mp4">
                        <button class="max-w-25 min-w-25 max-h-full min-h-40 md:max-w-40 md:min-w-40 md:max-h-65 md:min-h-65 shrink-0 flex flex-col items-center justify-center md:justify-around">
                            <div class="slider_title">اسپرت لوکس</div>
                            <img src="./assets/img/category/category_3.webp" class="slider_image transition-all duration-700 ease-in-out max-w-23 max-h-38 md:max-w-30 md:max-h-45" alt="">
                        </button>
                        <div class="slide-content hidden min-w-0 flex-1 flex-col items-start justify-start gap-4 px-3 md:px-4 py-5">
                            <h2 class="text-sm md:text-lg font-bold">اسپرت لوکس</h2>
                            <h4 class="text-[9px] sm:text-xs md:text-sm text-zinc-500">Eco-Drive</h4>
                            <h3 class="text-xs sm:text-sm md:text-base line-clamp-3 w-full">
                                با انرژی نور و طراحی‌شده برای ماجراجویی؛
                                همراه شما در هر مسیر.
                            </h3>
                            <a href="" class="w-full flex items-center justify-center text-sm sm:text-base bg-[#C8102E] text-white py-3 rounded-md">
                                مشاهده محصولات جدید
                            </a>
                        </div>
                    </div>
                    <div class="slide min-w-25 max-w-25 md:min-w-40 md:max-w-40 h-50 md:h-65 shrink-0 rounded-xl bg-white/80 overflow-hidden transition-all duration-700 ease-in-out flex" data-video="./assets/img/slaider/pc_4.mp4" data-mobile-video="./assets/img/slaider/mobile_2.mp4">
                        <button class="max-w-25 min-w-25 max-h-full min-h-40 md:max-w-40 md:min-w-40 md:max-h-65 md:min-h-65 shrink-0 flex flex-col items-center justify-center md:justify-around">
                            <div class="slider_title">اسپرت لوکس</div>
                            <img src="./assets/img/category/category_2.webp" class="slider_image transition-all duration-700 ease-in-out max-w-23 max-h-38 md:max-w-30 md:max-h-45" alt="">
                        </button>
                        <div class="slide-content hidden min-w-0 flex-1 flex-col items-start justify-start gap-4 px-3 md:px-4 py-5">
                            <h2 class="text-sm md:text-lg font-bold">اسپرت لوکس</h2>
                            <h4 class="text-[9px] sm:text-xs md:text-sm text-zinc-500">Eco-Drive</h4>
                            <h3 class="text-xs sm:text-sm md:text-base line-clamp-3 w-full">
                                با انرژی نور و طراحی‌شده برای ماجراجویی؛
                                همراه شما در هر مسیر.
                            </h3>
                            <a href="" class="w-full flex items-center justify-center text-sm sm:text-base bg-[#C8102E] text-white py-3 rounded-md">
                                مشاهده محصولات جدید
                            </a>
                        </div>
                    </div>
                    <div class="slide min-w-25 max-w-25 md:min-w-40 md:max-w-40 h-50 md:h-65 shrink-0 rounded-xl bg-white/80 overflow-hidden transition-all duration-700 ease-in-out flex" data-video="./assets/img/slaider/pc_1.mp4" data-mobile-video="./assets/img/slaider/mobile_1.mp4">
                        <button class="max-w-25 min-w-25 max-h-full min-h-40 md:max-w-40 md:min-w-40 md:max-h-65 md:min-h-65 shrink-0 flex flex-col items-center justify-center md:justify-around">
                            <div class="slider_title">اسپرت لوکس</div>
                            <img src="./assets/img/category/category_1.webp" class="slider_image transition-all duration-700 ease-in-out max-w-23 max-h-38 md:max-w-30 md:max-h-45" alt="">
                        </button>
                        <div class="slide-content hidden min-w-0 flex-1 flex-col items-start justify-start gap-4 px-3 md:px-4 py-5">
                            <h2 class="text-sm md:text-lg font-bold">اسپرت لوکس</h2>
                            <h4 class="text-[9px] sm:text-xs md:text-sm text-zinc-500">Eco-Drive</h4>
                            <h3 class="text-xs sm:text-sm md:text-base line-clamp-3 w-full">
                                با انرژی نور و طراحی‌شده برای ماجراجویی؛
                                همراه شما در هر مسیر.
                            </h3>
                            <a href="" class="w-full flex items-center justify-center text-sm sm:text-base bg-[#C8102E] text-white py-3 rounded-md">
                                مشاهده محصولات جدید
                            </a>
                        </div>
                    </div>
                </div>
            </section>
            <!-- product slider -->
            <section aria-label="محصولات ساعت" class="w-full mx-auto mt-20">
                <div class="mb-15 flex flex-col items-center justify-center gap-4">
                    <h2 class="text-2xl font-semibold sm:text-5xl">محصولات ما</h2>
                    <!-- <p class="mt-2 text-sm text-neutral-400">برای دیدن جزئیات، محصول فعال را در مرکز قرار دهید.</p> -->
                    <!-- <div class="hidden text-sm text-neutral-500 sm:block">۱۰ محصول منتخب</div> -->
                </div>

                <div class="relative">
                    <div id="productViewport"
                        class="overflow-hidden touch-pan-y select-none"
                        aria-roledescription="carousel"
                        aria-label="اسلایدر محصولات">
                        <div id="productTrack" class="flex items-center will-change-transform transition-transform duration-700 ease-in-out"
                            style="direction:ltr;">
                            <!-- کارت‌ها با JavaScript از آرایه products ساخته می‌شوند. -->
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col items-center justify-between gap-4">
                        <p id="slideCounter" class="text-xs hidden tracking-widest text-neutral-400" aria-live="polite">۰۱ / ۱۰</p>
                        <div class="flex items-center justify-between gap-3">
                            <button id="nextBtn" type="button" aria-label="محصول بعدی"
                                class="grid h-12 w-12 place-items-center rounded-full border border-neutral-700 text-xl transition hover:border-amber-400 hover:text-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400 disabled:cursor-not-allowed disabled:opacity-40">
                                    &#8594;
                            </button>
                            <button id="prevBtn" type="button" aria-label="محصول قبلی"
                                class="grid h-12 w-12 place-items-center rounded-full border border-neutral-700 text-xl transition hover:border-amber-400 hover:text-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-400 disabled:cursor-not-allowed disabled:opacity-40">
                                    &#8592;
                            </button>
                        </div>
                    </div>
                </div>
            </section>
            <!-- baner -->
            <section class="w-full flex flex-col md:flex-row my-24">
                <div class="w-full lg:w-1/2 relative">
                    <img class="w-full object-cover bg-center" src="./assets/img/baner/baner-1.webp" alt="">
                    <a href="" class="absolute w-45 lg:w-65 flex items-center justify-center bg-(--chakra-colors-red-600) hover:bg-(--chakra-colors-orange-200) py-2 text-sm lg:text-lg text-white top-3/4 left-1/2 -translate-x-1/2">
                        محصولات زنانه
                    </a>
                </div>
                <div class="w-full lg:w-1/2 relative">
                    <img class="w-full object-cover bg-center" src="./assets/img/baner/baner-2.webp" alt="">
                    <a href="" class="absolute w-45 lg:w-65 flex items-center justify-center bg-(--chakra-colors-red-600) hover:bg-(--chakra-colors-orange-200) py-2 text-sm lg:text-lg text-white top-3/4 left-1/2 -translate-x-1/2">
                        محصولات مردانه
                    </a>
                </div>
            </section>
            <!-- توضیحات -->
            <section class="w-95/100 flex flex-col md:flex-row max-lg:items-center max-lg:justify-center gap-5 my-24 mx-auto">
                <div class="w-1/2 flex flex-col justify-center  items-center lg:justify-start gap-5">
                    <div class="flex flex-col max-lg:items-center max-lg:justify-center gap-5">
                        <img class="w-60" src="./assets/img/logo_icone/eco-drive_logo.webp" alt="">
                        <div class="flex flex-col text-3xl font-bold">
                            <span class="">
                                شارژ شدن با هر نوری.
                            </span>
                            <span class="">
                                شب یا روز.
                            </span>
                        </div>
                    </div>
                </div>
                <div class="w-1/2 flex flex-col max-lg:items-center max-lg:justify-center gap-5">
                    <span class="w-9/10 line-clamp-5">
                        فناوری «اکو-درایو» (Eco-Drive) تمام نورهای پیرامون شما — از نور خورشید و چراغ‌های شب گرفته تا لامپ‌های فلورسنت و حتی نور چراغ‌قوه‌ها — را به انرژی برای ساعتتان تبدیل می‌کند.
                         انرژی مازاد در یک منبع ذخیره انرژی (باتری) ذخیره می‌شود تا ساعت شما با یک بار شارژ کامل، حتی در تاریکی مطلق، ماه‌ها به کار خود ادامه دهد.
                         به عبارت دیگر، هر کجا که بروید،
                         ساعتتان همچنان به کار کردن ادامه خواهد داد.
                    </span>
                    <a href="" class="w-45 lg:w-65 flex items-center justify-center bg-(--chakra-colors-red-600) hover:bg-(--chakra-colors-orange-200) py-2 text-sm lg:text-lg text-white">دیدن نمونه های این مدل</a>
                </div>
            </section>
            <!-- baner-vid -->
            <section class="w-95/100 flex flex-col md:flex-row gap-5 my-24 mx-auto">
                <div class="lg:w-1/2 relative hidden lg:flex">
                    <img class="w-full object-cover bg-center" src="./assets/img/baner/Holiday_Image3.webp" alt="">
                </div>
                <div class="w-full lg:w-1/2 relative">
                    <video class="w-full object-cover object-center" src="./assets/img/baner/Holiday_Video5.mp4" playsinline loop muted autoplay>
                    </video>
                </div>
            </section>
            <!-- slider-product-2 -->
            <section class="w-full flex flex-col items-center justify-center gap-10 my-24">
                <h2 class="text-4xl font-bold">راهنمای هدایای تعطیلات</h2>
                <!-- Buttons -->
                <div class="flex gap-3 mb-5">
                    <button class="tab-btn active" data-tab="0">برای مردان</button>
                    <button class="tab-btn" data-tab="1">برای زنان</button>
                </div>
                <!-- Content -->
                <div class="w-full relative overflow-hidden">
                    <div class="tab-content active w-full flex flex-row items-start justify-center gap-5">
                        <div class="w-full lg:w-5/12 h-full">
                            <div class="w-full bg-zinc-100 flex items-center justify-center py-10">
                                <img class="max-w-60 max-h-100" src="./assets/img/slider_baner/baner-slider-item_1.webp" alt="">
                            </div>
                            <div class="flex flex-col max-lg:items-center max-lg:justify-center gap-5 mt-5">
                                <!-- title -->
                                <h3 class="text-2xl font-bold">بهترین هدیه برای اقایان</h3>
                                <!-- discribtion -->
                                <div class="w-2/3 line-clamp-3 text-zinc-500">
                                    بهترین هدیه برای مردان خوش صلیقه و خاص پسند مناسب هدیه روز مرد تولد روز پدر هدیه نامزدی 
                                    بهترین هدیه برای مردان خوش صلیقه و خاص پسند مناسب هدیه روز مرد تولد روز پدر هدیه نامزدی 
                                
                                </div>
                                <!-- addres -->
                                <a href="" class="w-65 flex items-center justify-center bg-(--chakra-colors-red-600) hover:bg-(--chakra-colors-orange-200) py-2 text-lg text-white transition-all">
                                    مشاهده محصول
                                </a>
                            </div>
                        </div>
                        <div class="lg:w-7/12 h-full hidden lg:flex">
                            <img class="w-full h-full object-cover bg-center min-h-180" src="./assets/img/slider_baner/baner-slider-img_1.webp" alt="">
                        </div>
                    </div>
                    <div class="tab-content w-full flex-row items-start justify-center gap-5">
                        <div class="w-full lg:w-5/12 h-full">
                            <div class="w-full bg-zinc-100 flex items-center justify-center py-10">
                                <img class="max-w-60 max-h-100" src="./assets/img/slider_baner/baner-slider-item_2.webp" alt="">
                            </div>
                            <div class="flex flex-col max-lg:items-center max-lg:justify-center gap-5 mt-5">
                                <!-- title -->
                                <h3 class="text-2xl font-bold">بهترین هدیه برای بانوان</h3>
                                <!-- discribtion -->
                                <div class="w-2/3 line-clamp-3 text-zinc-500">
                                    بهترین هدیه برای مردان خوش صلیقه و خاص پسند مناسب هدیه روز مرد تولد روز پدر هدیه نامزدی 
                                    بهترین هدیه برای مردان خوش صلیقه و خاص پسند مناسب هدیه روز مرد تولد روز پدر هدیه نامزدی 
                                
                                </div>
                                <!-- addres -->
                                <a href="" class="w-45 lg:w-65 flex items-center justify-center bg-(--chakra-colors-red-600) hover:bg-(--chakra-colors-orange-200) py-2 text-lg text-white transition-all">
                                    مشاهده محصول
                                </a>
                            </div>
                        </div>
                        <div class="lg:w-7/12 h-full hidden lg:flex">
                            <img class="w-full h-full object-cover bg-center min-h-180" src="./assets/img/slider_baner/baner-slider-img_2.webp" alt="">
                        </div>
                    </div>
                </div>
            </section>
            <!-- product-pack -->
            <section class="w-full flex flex-col lg:flex-row items-start justify-center gap-5 my-40">
                <div class="w-full lg:w-7/12 h-full">
                    <img class="w-full h-full object-cover bg-center min-h-120 lg:min-h-180" src="./assets/img/baner/baner-3.webp" alt="">
                </div>
                <div class="w-full lg:w-5/12 h-full">
                    <div class="w-full bg-zinc-100 flex items-center justify-center py-10">
                        <img class="max-w-40 lg:max-w-60 max-h-75 lg:max-h-100 fade-up relative z-2" src="./assets/img/baner/prosuct-baner-3-man.webp" alt="">
                        <img class="max-w-40 lg:max-w-60 max-h-75 lg:max-h-100 relative z-3" src="./assets/img/baner/prosuct-baner-4-man.webp" alt="">
                    </div>
                    <div class="flex flex-col max-lg:items-center max-lg:justify-center  gap-5 mt-5">
                        <!-- title -->
                        <h3 class="text-2xl font-bold">بهترین هدیه برای اقایان</h3>
                        <!-- discribtion -->
                        <div class="w-2/3 line-clamp-3 text-zinc-500">
                            بهترین هدیه برای مردان خوش صلیقه و خاص پسند مناسب هدیه روز مرد تولد روز پدر هدیه نامزدی 
                            بهترین هدیه برای مردان خوش صلیقه و خاص پسند مناسب هدیه روز مرد تولد روز پدر هدیه نامزدی 
                        
                        </div>
                        <!-- addres -->
                        <a href="" class="w-45 lg:w-65 flex items-center justify-center bg-(--chakra-colors-red-600) hover:bg-(--chakra-colors-orange-200) py-2 text-lg text-white transition-all">
                            مشاهده محصول
                        </a>
                    </div>
                </div>
            </section>
            <!-- slider-product-3 -->
            <section class="w-full flex flex-col items-center justify-center gap-10 my-24">
                <h2 class="text-4xl font-bold">راهنمای هدایای تعطیلات</h2>
                <!-- Buttons -->
                <div class="flex gap-3 mb-5">
                    <button class="tab-btn-2 text-xs font-semibold md:text-sm lg:text-base active-2" data-tab="0">مدل اقتصادی</button>
                    <button class="tab-btn-2 text-xs font-semibold md:text-sm lg:text-base" data-tab="1">مدل اتوماتیک</button>
                    <button class="tab-btn-2 text-xs font-semibold md:text-sm lg:text-base" data-tab="2">مدل جذاب</button>
                </div>
                <!-- Content -->
                <div class="w-full relative overflow-hidden">
                    <div class="tab-content-2 active-2 w-full flex flex-row items-start justify-center gap-5">
                        <div class="w-full lg:w-5/12 h-full">
                            <div class="w-full bg-zinc-100 flex items-center justify-center py-10">
                                <img class="max-w-40 lg:max-w-60 max-h-75 lg:max-h-100" src="./assets/img/slider_baner/baner-slider-item_3.webp" alt="">
                            </div>
                            <div class="flex flex-col max-lg:items-center max-lg:justify-center gap-5 mt-5">
                                <!-- title -->
                                <h3 class="text-2xl font-bold">بهترین هدیه برای اقایان</h3>
                                <!-- discribtion -->
                                <div class="w-2/3 line-clamp-3 text-zinc-500">
                                    بهترین هدیه برای مردان خوش صلیقه و خاص پسند مناسب هدیه روز مرد تولد روز پدر هدیه نامزدی 
                                    بهترین هدیه برای مردان خوش صلیقه و خاص پسند مناسب هدیه روز مرد تولد روز پدر هدیه نامزدی 
                                
                                </div>
                                <!-- addres -->
                                <a href="" class="w-45 lg:w-65 flex items-center justify-center bg-(--chakra-colors-red-600) hover:bg-(--chakra-colors-orange-200) py-2 text-lg text-white transition-all">
                                    مشاهده محصول
                                </a>
                            </div>
                        </div>
                        <div class="w-full lg:w-7/12 h-full hidden lg:flex">
                            <img class="w-full h-full object-cover bg-center min-h-180 max-h-180" src="./assets/img/slider_baner/baner-slider-img_3.webp" alt="">
                        </div>
                    </div>
                    <div class="tab-content-2 w-full  flex-row items-start justify-center gap-5">
                        <div class="w-full lg:w-5/12 h-full">
                            <div class="w-full bg-zinc-100 flex items-center justify-center py-10">
                                <img class="max-w-40 lg:max-w-60 max-h-75 lg:max-h-100" src="./assets/img/slider_baner/baner-slider-item_4.webp" alt="">
                            </div>
                            <div class="flex flex-col max-lg:items-center max-lg:justify-center gap-5 mt-5">
                                <!-- title -->
                                <h3 class="text-2xl font-bold">بهترین هدیه برای بانوان</h3>
                                <!-- discribtion -->
                                <div class="w-2/3 line-clamp-3 text-zinc-500">
                                    بهترین هدیه برای مردان خوش صلیقه و خاص پسند مناسب هدیه روز مرد تولد روز پدر هدیه نامزدی 
                                    بهترین هدیه برای مردان خوش صلیقه و خاص پسند مناسب هدیه روز مرد تولد روز پدر هدیه نامزدی 
                                
                                </div>
                                <!-- addres -->
                                <a href="" class="w-45 lg:w-65 flex items-center justify-center bg-(--chakra-colors-red-600) hover:bg-(--chakra-colors-orange-200) py-2 text-lg text-white transition-all">
                                    مشاهده محصول
                                </a>
                            </div>
                        </div>
                        <div class="w-full lg:w-7/12 h-full hidden lg:flex">
                            <video class="w-full object-cover object-center min-h-180 max-h-180" src="./assets/img/slider_baner/baner-slider-img_4.mp4" playsinline loop muted autoplay>
                            </video>
                        </div>
                    </div>
                    <div class="tab-content-2 w-full  flex-row items-start justify-center gap-5">
                        <div class="w-full lg:w-5/12 h-full">
                            <div class="w-full bg-zinc-100 flex items-center justify-center py-10">
                                <img class="max-w-40 lg:max-w-60 max-h-75 lg:max-h-100" src="./assets/img/slider_baner/baner-slider-item_5.png" alt="">
                            </div>
                            <div class="flex flex-col max-lg:items-center max-lg:justify-center gap-5 mt-5">
                                <!-- title -->
                                <h3 class="text-2xl font-bold">بهترین هدیه برای بانوان</h3>
                                <!-- discribtion -->
                                <div class="w-2/3 line-clamp-3 text-zinc-500">
                                    بهترین هدیه برای مردان خوش صلیقه و خاص پسند مناسب هدیه روز مرد تولد روز پدر هدیه نامزدی 
                                    بهترین هدیه برای مردان خوش صلیقه و خاص پسند مناسب هدیه روز مرد تولد روز پدر هدیه نامزدی 
                                
                                </div>
                                <!-- addres -->
                                <a href="" class="w-45 lg:w-65 flex items-center justify-center bg-(--chakra-colors-red-600) hover:bg-(--chakra-colors-orange-200) py-2 text-lg text-white transition-all">
                                    مشاهده محصول
                                </a>
                            </div>
                        </div>
                        <div class="w-full lg:w-7/12 h-full hidden lg:flex">
                            <img class="w-full h-full object-cover bg-center min-h-180 max-h-180" src="./assets/img/slider_baner/baner-slider-img_5.webp" alt="">
                        </div>
                    </div>
                </div>
            </section>
            <!-- styki slider -->
             <section class="w-full">
                <div class="sticky top-0">
                    <div class="relative">
                        <img class="w-full h-[100vh] object-cover bg-center" src="./assets/img/service/Holiday_Image7.webp" alt="">
                        <div class="absolute top-1/2 translate-x-1/2 md:translate-x-3/4 right-1/2 md:right-3/4 max-md:w-9/10 flex flex-col items-center justify-center gap-5">
                            <div class="text-white text-3xl font-bold">Disney | citizen</div>
                            <div class="text-zinc-300 text-base line-clamp-3">Bring some holiday magic to the Disney lover in your life. Featuring original artwork from renowned Disney artists, there's a perfect gift for every fan.</div>
                            <div class="text-zinc-300 text-base">© 2026 Disney</div>
                            <a href="" class="w-45 md:w-65 lg:w-full flex items-center justify-center bg-(--chakra-colors-red-600) hover:bg-(--chakra-colors-orange-200) py-2 text-lg text-white transition-all">
                                    مشاهده محصول
                            </a>
                        </div>
                    </div>
                </div>
                <div class="sticky top-0">
                    <div class="relative">
                        <img class="w-full h-[100vh] object-cover bg-center" src="./assets/img/service/Holiday_Image8.webp" alt="">
                        <div class="absolute top-1/2 translate-x-1/2 md:translate-x-3/4 right-1/2 md:right-3/4 max-md:w-9/10 flex flex-col items-center justify-center gap-5">
                            <div class="text-white text-3xl font-bold">Marvel | Citizen</div>
                            <div class="text-zinc-300 text-base line-clamp-3">Doom's mask on the dial, his signature green in the stitching, and a collectible coin in the box, it's a watch worthy of Latveria.</div>
                            <div class="text-zinc-300 text-base">© 2026 Marvel</div>
                            <a href="" class="w-45 md:w-65 lg:w-full flex items-center justify-center bg-(--chakra-colors-red-600) hover:bg-(--chakra-colors-orange-200) py-2 text-lg text-white transition-all">
                                    مشاهده محصول
                            </a>
                        </div>
                    </div>
                </div>
                <div class="sticky top-0">
                    <div class="relative">
                        <img class="w-full h-[100vh] object-cover bg-center" src="./assets/img/service/Holiday_Image9__1_.webp" alt="">
                        <div class="absolute top-1/2 translate-x-1/2 md:translate-x-3/4 right-1/2 md:right-3/4 max-md:w-9/10 flex flex-col items-center justify-center gap-5">
                            <div class="text-white text-3xl font-bold">Star Wars™ | Citizen</div>
                            <div class="text-zinc-300 text-base line-clamp-3">A moon-sized battle station, on a watch that follows our own. The ATTESA Death Star-Phase glows across a fully luminous dial, under anti-reflective sapphire crystal.</div>
                            <div class="text-zinc-300 text-base">© & TM Lucasfilm Ltd.</div>
                            <a href="" class="w-45 md:w-65 lg:w-full flex items-center justify-center bg-(--chakra-colors-red-600) hover:bg-(--chakra-colors-orange-200) py-2 text-lg text-white transition-all">
                                    مشاهده محصول
                            </a>
                        </div>
                    </div>
                </div>
             </section>
        </main>
        <footer class="bg-black text-white px-6 md:px-12 pt-16 pb-6">

            <!-- Benefits -->
            <div class="max-w-[1500px] mx-auto">

                <h3 class="text-center text-lg font-semibold mb-16">
                مزایای خرید از فروشگاه ما
                </h3>

                <div class="grid grid-cols-2 md:grid-cols-5 gap-10 text-center mb-24">

                <a href="#" class="group flex flex-col items-center gap-4">
                    <i class="fa-regular fa-clock text-2xl text-gray-300 group-hover:text-white"></i>
                    <span class="text-sm">ثبت ساعت</span>
                </a>

                <a href="#" class="group flex flex-col items-center gap-4">
                    <i class="fa-solid fa-box-open text-2xl text-gray-300 group-hover:text-white"></i>
                    <span class="text-sm">پیگیری سفارش</span>
                </a>

                <a href="#" class="group flex flex-col items-center gap-4">
                    <i class="fa-solid fa-store text-2xl text-gray-300 group-hover:text-white"></i>
                    <span class="text-sm">فروشگاه‌ها</span>
                </a>

                <a href="#" class="group flex flex-col items-center gap-4">
                    <i class="fa-regular fa-file-lines text-2xl text-gray-300 group-hover:text-white"></i>
                    <span class="text-sm">راهنمای خرید</span>
                </a>

                <a href="#" class="group flex flex-col items-center gap-4">
                    <i class="fa-solid fa-screwdriver-wrench text-2xl text-gray-300 group-hover:text-white"></i>
                    <span class="text-sm">خدمات پس از فروش</span>
                </a>

                </div>

                <div class="border-t border-white/50 pt-16">

                <!-- Footer columns -->
                <div class="grid grid-cols-2 lg:grid-cols-5 gap-12 mb-40">

                    <!-- Newsletter -->
                    <div class="col-span-2 lg:col-span-2">
                    <h3 class="text-lg font-bold mb-5">
                        عضویت در خبرنامه
                    </h3>

                    <p class="text-sm text-gray-400 mb-6">
                        برای اطلاع از جدیدترین محصولات و پیشنهادهای ویژه ایمیل خود را وارد کنید.
                    </p>

                    <form class="flex border-b border-white/60 pb-3 max-w-md">
                        <input
                        type="email"
                        placeholder="ایمیل شما"
                        class="bg-transparent outline-none text-sm flex-1 placeholder:text-gray-500"
                        >
                        <button type="submit" aria-label="ثبت ایمیل">
                        <i class="fa-solid fa-arrow-left text-xl"></i>
                        </button>
                    </form>

                    <div class="flex gap-6 mt-9 text-xl">
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-telegram"></i></a>
                        <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="#"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                    </div>

                    <!-- Column 1 -->
                    <div>
                    <h3 class="font-bold text-lg mb-6">دسترسی سریع</h3>
                    <ul class="space-y-5 text-sm text-gray-300">
                        <li><a href="#" class="hover:text-white">صفحه اصلی</a></li>
                        <li><a href="#" class="hover:text-white">فروشگاه</a></li>
                        <li><a href="#" class="hover:text-white">محصولات جدید</a></li>
                        <li><a href="#" class="hover:text-white">تخفیف‌ها</a></li>
                    </ul>
                    </div>

                    <!-- Column 2 -->
                    <div>
                    <h3 class="font-bold text-lg mb-6">خدمات مشتریان</h3>
                    <ul class="space-y-5 text-sm text-gray-300">
                        <li><a href="#" class="hover:text-white">پیگیری سفارش</a></li>
                        <li><a href="#" class="hover:text-white">شرایط ارسال</a></li>
                        <li><a href="#" class="hover:text-white">بازگشت کالا</a></li>
                        <li><a href="#" class="hover:text-white">سوالات متداول</a></li>
                        <li><a href="#" class="hover:text-white">تماس با ما</a></li>
                    </ul>
                    </div>

                    <!-- Column 3 -->
                    <div>
                    <h3 class="font-bold text-lg mb-6">قوانین و مقررات</h3>
                    <ul class="space-y-5 text-sm text-gray-300">
                        <li><a href="#" class="hover:text-white">قوانین خرید</a></li>
                        <li><a href="#" class="hover:text-white">حریم خصوصی</a></li>
                        <li><a href="#" class="hover:text-white">ضمانت محصولات</a></li>
                        <li><a href="#" class="hover:text-white">شرایط استفاده</a></li>
                    </ul>
                    </div>

                </div>

                <!-- Big Logo -->
                <div class="flex flex-col md:flex-row items-end justify-between gap-6">

                    <h1 class="text-[18vw] md:text-[15vw] leading-[0.75] font-serif font-bold tracking-[-0.07em]">
                    YOUR BRAND
                    </h1>

                    <p class="text-xs text-gray-400 pb-2 whitespace-nowrap">
                    © 2026 تمامی حقوق محفوظ است.
                    </p>

                </div>

                </div>
            </div>
        </footer>
    </div>
    <script src="./assets/js/hamberger.js"></script>
</body>
</html>