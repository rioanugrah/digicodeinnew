@extends('layouts.frontend.v2.app')

@section('title')
DigiCodein
@endsection

@section('content')
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-12">

    <!-- Hero Carousel Section (Tailwind CSS + Vanilla JS) -->
    <div class="relative w-full overflow-hidden rounded-2xl sm:rounded-3xl shadow-xl ring-1 ring-slate-900/5 dark:ring-white/10 group bg-slate-900" id="heroCarousel">
        <!-- Slides Container -->
        <div class="relative h-48 sm:h-72 md:h-96 lg:h-[420px] w-full">
            @forelse ($sliders as $key => $item)
                <div
                    class="carousel-slide absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out {{ $key === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}"
                    data-slide-index="{{ $key }}"
                >
                    <img
                        src="{{ Storage::disk('s3')->url($item->images) }}"
                        alt="Slider {{ $key + 1 }}"
                        onerror="this.src='https://placehold.co/1280x420/1e293b/ffffff?text=DigiCodein+Banner'"
                        class="w-full h-full object-cover object-center"
                        loading="{{ $key === 0 ? 'eager' : 'lazy' }}"
                    >
                    <!-- Subtle gradient overlay agar indikator & tombol selalu jelas -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/10 pointer-events-none"></div>
                </div>
            @empty
                <div class="flex items-center justify-center w-full h-full bg-gradient-to-br from-indigo-900 via-slate-900 to-blue-900 text-white p-6 text-center">
                    <div>
                        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">DigiCodein</h1>
                        <p class="mt-2 text-sm sm:text-base text-slate-300">Marketplace Template &amp; Source Code Berkualitas</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Navigation Buttons -->
        @if(count($sliders) > 1)
            <button
                type="button"
                id="prevSlide"
                aria-label="Slide sebelumnya"
                class="absolute top-1/2 left-3 sm:left-4 -translate-y-1/2 z-20 flex items-center justify-center w-10 h-10 rounded-full bg-black/40 hover:bg-black/70 text-white backdrop-blur-md border border-white/15 transition-all duration-200 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 focus:opacity-100 focus:outline-none focus:ring-2 focus:ring-white/60"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>

            <button
                type="button"
                id="nextSlide"
                aria-label="Slide berikutnya"
                class="absolute top-1/2 right-3 sm:right-4 -translate-y-1/2 z-20 flex items-center justify-center w-10 h-10 rounded-full bg-black/40 hover:bg-black/70 text-white backdrop-blur-md border border-white/15 transition-all duration-200 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 focus:opacity-100 focus:outline-none focus:ring-2 focus:ring-white/60"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>

            <!-- Carousel Indicators -->
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2 px-3 py-1.5 rounded-full bg-black/25 backdrop-blur-sm">
                @foreach ($sliders as $key => $item)
                    <button
                        type="button"
                        class="carousel-indicator h-2 rounded-full transition-all duration-300 {{ $key === 0 ? 'w-6 bg-white' : 'w-2 bg-white/50 hover:bg-white/80' }}"
                        data-indicator-index="{{ $key }}"
                        aria-label="Pergi ke slide {{ $key + 1 }}"
                    ></button>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Category & Products Sections -->
    <div class="space-y-16">
        @foreach ($categorys as $item)
            <section class="w-full">
                <!-- Section Header -->
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5 mb-7 border-b border-slate-200/80 dark:border-slate-800">
                    <div class="flex items-center gap-3.5">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white text-xl shadow-lg shadow-blue-600/20 shrink-0">
                            {!! $item->icon !!}
                        </span>
                        <div>
                            <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white leading-tight">
                                {{ $item->category }}
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                                Koleksi template &amp; source code pilihan terbaik di kategori {{ $item->category }}.
                            </p>
                        </div>
                    </div>

                    <a
                        href="{{ route('frontend.category_product', ['slug' => $item->slug]) }}"
                        class="group inline-flex items-center justify-center gap-2 px-5 py-2.5 text-xs sm:text-sm font-semibold text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-500/10 hover:bg-blue-600 hover:text-white dark:hover:bg-blue-600 dark:hover:text-white rounded-xl border border-blue-200/70 dark:border-blue-500/20 transition-all duration-200 shrink-0 self-start sm:self-auto"
                    >
                        <span>Lihat Lainnya</span>
                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>

                <!-- Product Grid (Lebih lega agar preview dashboard terlihat jelas) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 sm:gap-6">
                    @forelse ($item->products as $product)
                        <a
                            href="{{ route('frontend.product_detail', ['slug' => $product->slug]) }}"
                            class="group flex flex-col bg-white dark:bg-slate-900 rounded-3xl overflow-hidden border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-2xl hover:shadow-blue-600/10 hover:-translate-y-1.5 transition-all duration-300"
                        >
                            <!-- Image Container -->
                            <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100 dark:bg-slate-800">
                                <!-- Category Badge -->
                                <span class="absolute top-3 left-3 z-10 inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold text-slate-800 dark:text-white bg-white/90 dark:bg-slate-900/90 backdrop-blur-md rounded-lg shadow-sm border border-white/40 dark:border-slate-700/60">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                    {{ $item->category }}
                                </span>

                                <img
                                    src="{{ Storage::disk('s3')->url($product->product_image_cover) }}"
                                    alt="{{ $product->product_name }}"
                                    onerror="this.src='https://placehold.co/640x400/e2e8f0/475569?text=DigiCodein'"
                                    class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                                    loading="lazy"
                                >

                                <!-- Hover Overlay CTA -->
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-slate-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center p-4">
                                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white text-slate-900 text-xs font-bold shadow-lg transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                        Lihat Detail
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                    </span>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="flex flex-col flex-1 p-5 space-y-4">
                                <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-slate-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 line-clamp-2 leading-snug transition-colors duration-200">
                                    {{ $product->product_name }}
                                </h3>

                                <!-- Price & Action Footer -->
                                <div class="mt-auto pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-3">
                                    <div>
                                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Harga</span>
                                        <span class="text-base sm:text-lg font-extrabold text-blue-600 dark:text-blue-400">
                                            {{ 'Rp ' . number_format((float) $product->product_price, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-200 shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full py-12 text-center rounded-3xl border border-dashed border-slate-300 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/50 text-sm text-slate-500 dark:text-slate-400">
                            Belum ada produk di kategori ini.
                        </div>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>

</div>

<!-- Vanilla JavaScript untuk Carousel (Support Autoplay, Hover Pause & Touch Swipe) -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const slides = document.querySelectorAll('.carousel-slide');
        const indicators = document.querySelectorAll('.carousel-indicator');
        const prevBtn = document.getElementById('prevSlide');
        const nextBtn = document.getElementById('nextSlide');
        const carousel = document.getElementById('heroCarousel');

        if (!carousel || slides.length <= 1) return;

        let currentIndex = 0;
        let autoSlideInterval = null;
        let touchStartX = 0;
        let touchEndX = 0;

        function showSlide(index) {
            slides.forEach((slide, i) => {
                const isActive = i === index;
                slide.classList.toggle('opacity-100', isActive);
                slide.classList.toggle('z-10', isActive);
                slide.classList.toggle('opacity-0', !isActive);
                slide.classList.toggle('z-0', !isActive);
                slide.classList.toggle('pointer-events-none', !isActive);
            });

            indicators.forEach((indicator, i) => {
                const isActive = i === index;
                indicator.classList.toggle('w-6', isActive);
                indicator.classList.toggle('bg-white', isActive);
                indicator.classList.toggle('w-2', !isActive);
                indicator.classList.toggle('bg-white/50', !isActive);
            });

            currentIndex = index;
        }

        function nextSlide() {
            showSlide((currentIndex + 1) % slides.length);
        }

        function prevSlide() {
            showSlide((currentIndex - 1 + slides.length) % slides.length);
        }

        function stopAutoSlide() {
            if (autoSlideInterval) {
                clearInterval(autoSlideInterval);
                autoSlideInterval = null;
            }
        }

        function startAutoSlide() {
            stopAutoSlide();
            autoSlideInterval = setInterval(nextSlide, 5000);
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                nextSlide();
                startAutoSlide();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                prevSlide();
                startAutoSlide();
            });
        }

        indicators.forEach((indicator) => {
            indicator.addEventListener('click', () => {
                const index = parseInt(indicator.getAttribute('data-indicator-index'), 10);
                if (!Number.isNaN(index)) {
                    showSlide(index);
                    startAutoSlide();
                }
            });
        });

        // Jeda autoplay saat hover
        carousel.addEventListener('mouseenter', stopAutoSlide);
        carousel.addEventListener('mouseleave', startAutoSlide);

        // Dukungan swipe untuk mobile / touchscreen
        carousel.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
            stopAutoSlide();
        }, { passive: true });

        carousel.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            const diff = touchStartX - touchEndX;
            if (Math.abs(diff) > 40) {
                if (diff > 0) {
                    nextSlide();
                } else {
                    prevSlide();
                }
            }
            startAutoSlide();
        }, { passive: true });

        startAutoSlide();
    });
</script>
@endsection