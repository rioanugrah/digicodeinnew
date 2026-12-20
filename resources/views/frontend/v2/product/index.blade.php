@extends('layouts.frontend.v2.app')

@section('title')
{{ isset($listProduct) ? $listProduct->category . ' - ' : 'Semua Produk - ' }}DigiCodein
@endsection

@section('content')
@php
    $products = $listProduct ? $listProduct->products : collect();
@endphp
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-500 dark:text-slate-400 overflow-x-auto whitespace-nowrap pb-1" aria-label="Breadcrumb">
        <a href="{{ url('/') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Beranda</a>
        <svg class="w-4 h-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
        <span class="font-semibold text-slate-900 dark:text-white truncate">
            {{ $listProduct->category ?? 'Semua Produk' }}
        </span>
    </nav>

    <!-- Page Header Banner -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-indigo-950 to-blue-950 text-white p-6 sm:p-10 shadow-xl">
        <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-blue-500/20 blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white/10 border border-white/15 backdrop-blur-md">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Katalog Produk Digital
                </span>
                <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">
                    {{ $listProduct->category ?? 'Jelajahi Semua Produk' }}
                </h1>
                <p class="text-sm text-slate-300 max-w-xl">
                    Temukan template website, admin dashboard, dan source code berkualitas tinggi yang siap pakai untuk mempercepat proyek Anda.
                </p>
            </div>
            <div class="shrink-0 px-4 py-3 rounded-2xl bg-white/10 border border-white/15 backdrop-blur-md text-center">
                <span class="block text-2xl font-extrabold leading-none">
                    {{ $products->count() }}
                </span>
                <span class="text-[11px] font-medium text-slate-300 uppercase tracking-wider">Produk</span>
            </div>
        </div>
    </section>

    <!-- Filter & Search Toolbar -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <!-- Search Input (Client-side filter karena controller menggunakan ->get()) -->
        <div class="relative flex-1 max-w-md">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
            </svg>
            <input
                type="text"
                id="searchProductInput"
                placeholder="Cari nama produk di kategori ini..."
                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
            >
        </div>

        <!-- Category Links & Sort -->
        <div class="flex flex-wrap items-center gap-3">
            @if(isset($categorys) && count($categorys) > 0)
                <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
                    @foreach($categorys as $cat)
                        <a
                            href="{{ route('frontend.category_product', ['slug' => $cat->slug]) }}"
                            class="px-3.5 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-colors {{ (isset($listProduct) && $listProduct->id === $cat->id) ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-blue-50 dark:hover:bg-slate-700 hover:text-blue-600' }}"
                        >
                            {{ $cat->category }}
                        </a>
                    @endforeach
                </div>
            @endif

            <select
                id="sortProductSelect"
                aria-label="Urutkan produk"
                class="px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer shrink-0"
            >
                <option value="default">Urutan Default</option>
                <option value="price_asc">Harga Terendah</option>
                <option value="price_desc">Harga Tertinggi</option>
            </select>
        </div>
    </div>

    <!-- Product Grid -->
    <div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 sm:gap-6">
        @forelse ($products as $product)
            <a
                href="{{ route('frontend.product_detail', ['slug' => $product->slug]) }}"
                data-name="{{ strtolower($product->product_name) }}"
                data-price="{{ (float) $product->product_price }}"
                class="product-card group flex flex-col bg-white dark:bg-slate-900 rounded-3xl overflow-hidden border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-2xl hover:shadow-blue-600/10 hover:-translate-y-1.5 transition-all duration-300"
            >
                <!-- Image Container -->
                <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100 dark:bg-slate-800">
                    <!-- Category Badge -->
                    @if(isset($listProduct))
                        <span class="absolute top-3 left-3 z-10 inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-bold text-slate-800 dark:text-white bg-white/90 dark:bg-slate-900/90 backdrop-blur-md rounded-lg shadow-sm border border-white/40 dark:border-slate-700/60">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            {{ $listProduct->category }}
                        </span>
                    @endif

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
                    <h2 class="text-sm sm:text-base font-bold text-slate-900 dark:text-slate-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 line-clamp-2 leading-snug transition-colors duration-200">
                        {{ $product->product_name }}
                    </h2>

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
            <div class="col-span-full py-16 px-6 text-center rounded-3xl border border-dashed border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 space-y-3">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Produk tidak ditemukan</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 max-w-sm mx-auto">
                    Belum ada produk aktif pada kategori ini. Silakan jelajahi kategori lainnya.
                </p>
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition-colors">
                    Kembali ke Beranda
                </a>
            </div>
        @endforelse
    </div>

    <!-- Empty State untuk hasil pencarian client-side -->
    <div id="searchEmptyState" class="hidden py-16 px-6 text-center rounded-3xl border border-dashed border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 space-y-2">
        <h3 class="text-base font-bold text-slate-900 dark:text-white">Pencarian tidak ditemukan</h3>
        <p class="text-sm text-slate-500 dark:text-slate-400">Coba kata kunci produk yang lain.</p>
    </div>

</div>

<!-- Vanilla JS untuk Search & Sort instan di sisi klien -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchProductInput');
        const sortSelect = document.getElementById('sortProductSelect');
        const grid = document.getElementById('productGrid');
        const emptyState = document.getElementById('searchEmptyState');
        const cards = Array.from(document.querySelectorAll('.product-card'));

        if (!grid || cards.length === 0) return;

        function filterAndSort() {
            const query = (searchInput?.value || '').toLowerCase().trim();
            const sortType = sortSelect?.value || 'default';
            let visibleCount = 0;

            cards.forEach((card) => {
                const name = card.getAttribute('data-name') || '';
                const isMatch = name.includes(query);
                card.classList.toggle('hidden', !isMatch);
                if (isMatch) visibleCount++;
            });

            if (sortType === 'price_asc' || sortType === 'price_desc') {
                const sorted = [...cards].sort((a, b) => {
                    const priceA = parseFloat(a.getAttribute('data-price')) || 0;
                    const priceB = parseFloat(b.getAttribute('data-price')) || 0;
                    return sortType === 'price_asc' ? priceA - priceB : priceB - priceA;
                });
                sorted.forEach((card) => grid.appendChild(card));
            }

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }
        }

        searchInput?.addEventListener('input', filterAndSort);
        sortSelect?.addEventListener('change', filterAndSort);
    });
</script>
@endsection