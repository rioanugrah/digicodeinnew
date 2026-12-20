@extends('layouts.frontend.v2.app')

@section('title')
{{ $product->product_name }} - DigiCodein
@endsection

@section('content')
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-12">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-500 dark:text-slate-400 overflow-x-auto whitespace-nowrap pb-1" aria-label="Breadcrumb">
        <a href="{{ url('/') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Beranda</a>
        <svg class="w-4 h-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
        @if(isset($product->category))
            <a href="{{ route('frontend.category_product', ['slug' => $product->category->slug]) }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                {{ $product->category->category }}
            </a>
            <svg class="w-4 h-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        @endif
        <span class="font-semibold text-slate-900 dark:text-white truncate">{{ $product->product_name }}</span>
    </nav>

    <!-- Main Product Section (2 Columns on Desktop) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

        <!-- Left Column: Gallery & Tabs (8 Cols) -->
        <div class="lg:col-span-8 space-y-8">

            <!-- Title & Meta Header (Mobile & Desktop) -->
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    @if(isset($product->category))
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400 border border-blue-200/70 dark:border-blue-500/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            {{ $product->category->category }}
                        </span>
                    @endif
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-amber-400">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        4.9
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white leading-tight">
                    {{ $product->product_name }}
                </h1>
            </div>

            <!-- Image Gallery -->
            <div class="space-y-4">
                <!-- Main Preview Image -->
                <div class="relative aspect-[16/10] w-full overflow-hidden rounded-3xl bg-slate-100 dark:bg-slate-800 border border-slate-200/80 dark:border-slate-800 shadow-lg">
                    <img
                        id="mainProductImage"
                        src="{{ Storage::disk('s3')->url($product->product_image_cover) }}"
                        alt="{{ $product->product_name }}"
                        onerror="this.src='https://placehold.co/960x600/e2e8f0/475569?text=DigiCodein+Preview'"
                        class="w-full h-full object-cover object-center transition-all duration-300"
                    >
                </div>

                <!-- Thumbnails (Jika ada gambar tambahan di $product->galleries / $galleries) -->
                @php
                    $galleryList = $galleries ?? ($product->galleries ?? []);
                @endphp
                @if(count($galleryList) > 0)
                    <div class="grid grid-cols-4 sm:grid-cols-5 gap-3">
                        <button
                            type="button"
                            data-gallery-src="{{ Storage::disk('s3')->url($product->product_image_cover) }}"
                            class="gallery-thumb aspect-[16/10] rounded-xl overflow-hidden border-2 border-blue-600 focus:outline-none transition-all"
                        >
                            <img
                                src="{{ Storage::disk('s3')->url($product->product_image_cover) }}"
                                alt="Cover"
                                onerror="this.src='https://placehold.co/320x200/e2e8f0/475569?text=Cover'"
                                class="w-full h-full object-cover"
                            >
                        </button>
                        @foreach($galleryList as $gallery)
                            @php
                                $imgPath = is_string($gallery) ? $gallery : ($gallery->image ?? $gallery->images ?? '');
                            @endphp
                            @if($imgPath)
                                <button
                                    type="button"
                                    data-gallery-src="{{ Storage::disk('s3')->url($imgPath) }}"
                                    class="gallery-thumb aspect-[16/10] rounded-xl overflow-hidden border-2 border-transparent hover:border-blue-400 focus:outline-none transition-all"
                                >
                                    <img
                                        src="{{ Storage::disk('s3')->url($imgPath) }}"
                                        alt="Preview"
                                        onerror="this.src='https://placehold.co/320x200/e2e8f0/475569?text=Preview'"
                                        class="w-full h-full object-cover"
                                    >
                                </button>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Tabs: Deskripsi & Fitur -->
            <div class="rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
                <!-- Tab Buttons -->
                <div class="flex border-b border-slate-200/80 dark:border-slate-800 overflow-x-auto">
                    <button
                        type="button"
                        data-tab="deskripsi"
                        class="tab-btn px-6 py-4 text-sm font-bold text-blue-600 dark:text-blue-400 border-b-2 border-blue-600 dark:border-blue-400 whitespace-nowrap transition-colors"
                    >
                        Deskripsi Produk
                    </button>
                    <button
                        type="button"
                        data-tab="spesifikasi"
                        class="tab-btn px-6 py-4 text-sm font-semibold text-slate-500 dark:text-slate-400 border-b-2 border-transparent hover:text-slate-800 dark:hover:text-slate-200 whitespace-nowrap transition-colors"
                    >
                        Fitur &amp; Teknologi
                    </button>
                </div>

                <!-- Tab Content: Deskripsi -->
                <div id="tab-deskripsi" class="tab-panel p-6 sm:p-8 prose prose-slate dark:prose-invert max-w-none text-sm sm:text-base leading-relaxed">
                    @if(!empty($product->product_description))
                        {!! $product->product_description !!}
                    @else
                        <p>
                            Template <strong>{{ $product->product_name }}</strong> dirancang khusus dengan tampilan modern, responsif di semua perangkat, dan struktur kode yang rapi sehingga mudah dikustomisasi serta diintegrasikan ke proyek Anda.
                        </p>
                    @endif
                </div>

                <!-- Tab Content: Spesifikasi -->
                <div id="tab-spesifikasi" class="tab-panel hidden p-6 sm:p-8">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60">
                            <span class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-bold text-slate-900 dark:text-white">100% Responsif</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Nyaman dilihat di layar mobile, tablet, maupun desktop.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60">
                            <span class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-bold text-slate-900 dark:text-white">Clean Source Code</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Struktur folder rapi dan mudah dikembangkan ulang.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60">
                            <span class="w-8 h-8 rounded-lg bg-violet-100 dark:bg-violet-500/20 text-violet-600 dark:text-violet-400 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-bold text-slate-900 dark:text-white">Dokumentasi Lengkap</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Panduan instalasi dan konfigurasi disertakan.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60">
                            <span class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-bold text-slate-900 dark:text-white">Support Teknis</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Bantuan melalui email support@digicodein.com.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Sticky Purchase Card (4 Cols) -->
        <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-5">
            <div class="rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-6 shadow-xl shadow-slate-900/5 space-y-6">
                <!-- Price Display -->
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Harga Lisensi</span>
                    <div class="mt-1 flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-blue-600 dark:text-blue-400">
                            {{ 'Rp ' . number_format((float) $product->product_price, 0, ',', '.') }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Sekali bayar, akses download selamanya.</p>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <a
                        href="{{ Route::has('frontend.checkout') ? route('frontend.checkout', ['slug' => $product->slug]) : '#' }}"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-sm shadow-lg shadow-blue-600/25 transition-all duration-200"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Beli Sekarang</span>
                    </a>

                    @if(!empty($product->product_demo_url))
                        <a
                            href="{{ $product->product_demo_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-100 font-semibold text-sm transition-colors"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                            <span>Live Preview</span>
                        </a>
                    @endif
                </div>

                <!-- Benefits Checklist -->
                <div class="pt-5 border-t border-slate-100 dark:border-slate-800 space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Yang Anda Dapatkan</p>
                    <ul class="space-y-2.5 text-sm text-slate-600 dark:text-slate-300">
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Full Source Code siap pakai</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Kualitas diverifikasi tim DigiCodein</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Update &amp; dokumentasi gratis</span>
                        </li>
                    </ul>
                </div>

                <!-- Support Info -->
                <div class="p-4 rounded-2xl bg-blue-50/70 dark:bg-blue-500/10 border border-blue-100 dark:border-blue-500/20 text-xs text-slate-600 dark:text-slate-300">
                    Butuh bantuan sebelum membeli? Hubungi kami di
                    <a href="mailto:support@digicodein.com" class="font-bold text-blue-600 dark:text-blue-400 hover:underline">support@digicodein.com</a>
                </div>
            </div>
        </aside>
    </div>

    <!-- Related Products Section -->
    @if(isset($relatedProducts) && count($relatedProducts) > 0)
        <section class="pt-6 border-t border-slate-200/80 dark:border-slate-800 space-y-6">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    Produk Terkait
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
                @foreach ($relatedProducts as $related)
                    <a
                        href="{{ route('frontend.product_detail', ['slug' => $related->slug]) }}"
                        class="group flex flex-col bg-white dark:bg-slate-900 rounded-3xl overflow-hidden border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300"
                    >
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100 dark:bg-slate-800">
                            <img
                                src="{{ Storage::disk('s3')->url($related->product_image_cover) }}"
                                alt="{{ $related->product_name }}"
                                onerror="this.src='https://placehold.co/640x400/e2e8f0/475569?text=DigiCodein'"
                                class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                                loading="lazy"
                            >
                        </div>
                        <div class="flex flex-col flex-1 p-4 space-y-3">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 line-clamp-2 leading-snug transition-colors">
                                {{ $related->product_name }}
                            </h3>
                            <div class="mt-auto pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                                <span class="text-base font-extrabold text-blue-600 dark:text-blue-400">
                                    {{ 'Rp ' . number_format((float) $related->product_price, 0, ',', '.') }}
                                </span>
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</div>

<!-- Vanilla JS untuk Gallery Switcher & Tabs -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Gallery Switcher
        const mainImg = document.getElementById('mainProductImage');
        const thumbs = document.querySelectorAll('.gallery-thumb');

        if (mainImg && thumbs.length > 0) {
            thumbs.forEach((thumb) => {
                thumb.addEventListener('click', () => {
                    const newSrc = thumb.getAttribute('data-gallery-src');
                    if (newSrc) {
                        mainImg.src = newSrc;
                    }
                    thumbs.forEach((t) => {
                        t.classList.remove('border-blue-600');
                        t.classList.add('border-transparent');
                    });
                    thumb.classList.remove('border-transparent');
                    thumb.classList.add('border-blue-600');
                });
            });
        }

        // Tabs Switcher
        const tabButtons = document.querySelectorAll('.tab-btn');
        const tabPanels = document.querySelectorAll('.tab-panel');

        tabButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-tab');

                tabButtons.forEach((b) => {
                    const isActive = b === btn;
                    b.classList.toggle('text-blue-600', isActive);
                    b.classList.toggle('dark:text-blue-400', isActive);
                    b.classList.toggle('border-blue-600', isActive);
                    b.classList.toggle('dark:border-blue-400', isActive);
                    b.classList.toggle('font-bold', isActive);

                    b.classList.toggle('text-slate-500', !isActive);
                    b.classList.toggle('dark:text-slate-400', !isActive);
                    b.classList.toggle('border-transparent', !isActive);
                    b.classList.toggle('font-semibold', !isActive);
                });

                tabPanels.forEach((panel) => {
                    panel.classList.toggle('hidden', panel.id !== `tab-${target}`);
                });
            });
        });
    });
</script>
@endsection