{{-- @extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ __('You are logged in!') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection --}}
@extends('layouts.admin.app')
@section('title')
    Dashboard
@endsection
@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Dashboard
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Selamat datang kembali, pantau
                performa transaksi secara real-time.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="https://devdigi.plesiranindonesia.com/admin/products"
                class="px-4 py-2.5 rounded-xl text-sm font-semibold bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                + Tambah Produk
            </a>
            <a href="https://devdigi.plesiranindonesia.com/admin/transactions"
                class="px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-brand-600 to-brand-700 shadow-lg shadow-brand-600/25 hover:brightness-105 transition">
                Lihat Transaksi
            </a>
        </div>
    </div>

    <!-- KPI Grid -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="panel relative overflow-hidden p-5">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-600 to-indigo-400"></div>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total
                        Transaksi</p>
                    <p class="mt-2 text-2xl font-extrabold text-slate-900 dark:text-white">{{ 'Rp. ' . number_format($total_transaksi, 0, ',', '.') }}</p>
                    <p class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-slate-500">
                        <span
                            class="px-1.5 py-0.5 rounded-md bg-brand-50 text-brand-600 dark:bg-brand-600/15 dark:text-blue-300">Akumulasi</span>
                        bulan ini
                    </p>
                </div>
                <span
                    class="h-12 w-12 rounded-2xl bg-brand-50 dark:bg-brand-600/15 text-brand-600 dark:text-blue-400 inline-flex items-center justify-center text-2xl shrink-0">
                    <iconify-icon icon="solar:card-search-line-duotone"></iconify-icon>
                </span>
            </div>
        </div>

        <div class="panel relative overflow-hidden p-5">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-400"></div>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Transaksi
                        Berhasil</p>
                    <p class="mt-2 text-2xl font-extrabold text-slate-900 dark:text-white">{{ 'Rp. ' . number_format($total_transaksi_berhasil, 0, ',', '.') }}</p>
                    <p class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-emerald-600">
                        <i class="ri-arrow-right-up-line"></i> 0% settlement
                    </p>
                </div>
                <span
                    class="h-12 w-12 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 inline-flex items-center justify-center text-2xl shrink-0">
                    <iconify-icon icon="solar:card-transfer-line-duotone"></iconify-icon>
                </span>
            </div>
        </div>

        <div class="panel relative overflow-hidden p-5">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-400 to-orange-400"></div>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Transaksi
                        Pending</p>
                    <p class="mt-2 text-2xl font-extrabold text-slate-900 dark:text-white">{{ 'Rp. ' . number_format($total_transaksi_menunggu, 0, ',', '.') }}</p>
                    <p class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-amber-600">
                        <i class="ri-time-line"></i> 75% menunggu bayar
                    </p>
                </div>
                <span
                    class="h-12 w-12 rounded-2xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 inline-flex items-center justify-center text-2xl shrink-0">
                    <iconify-icon icon="solar:card-transfer-line-duotone"></iconify-icon>
                </span>
            </div>
        </div>

        <div class="panel relative overflow-hidden p-5">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-rose-500 to-pink-500"></div>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Transaksi
                        Gagal</p>
                    <p class="mt-2 text-2xl font-extrabold text-slate-900 dark:text-white">{{ 'Rp. ' . number_format($total_transaksi_gagal, 0, ',', '.') }}</p>
                    <p class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-rose-600">
                        <i class="ri-close-circle-line"></i> 25% gagal/expired
                    </p>
                </div>
                <span
                    class="h-12 w-12 rounded-2xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 inline-flex items-center justify-center text-2xl shrink-0">
                    <iconify-icon icon="solar:card-search-outline"></iconify-icon>
                </span>
            </div>
        </div>
    </section>

    <!-- Breakdown & Quick Actions -->
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="panel p-6 lg:col-span-2">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Distribusi Status
                        Transaksi</h2>
                    <p class="text-xs text-slate-400">Proporsi nilai dari total Rp 800.000</p>
                </div>
                <span
                    class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">Live
                    Summary</span>
            </div>

            <div class="space-y-4">
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1.5">
                        <span class="text-slate-600 dark:text-slate-300">Pending</span>
                        <span class="text-amber-600">Rp 600.000 (75%)</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                        <div class="h-full w-3/4 rounded-full bg-gradient-to-r from-amber-400 to-orange-400">
                        </div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1.5">
                        <span class="text-slate-600 dark:text-slate-300">Gagal</span>
                        <span class="text-rose-600">Rp 200.000 (25%)</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                        <div class="h-full w-1/4 rounded-full bg-gradient-to-r from-rose-500 to-pink-500">
                        </div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1.5">
                        <span class="text-slate-600 dark:text-slate-300">Berhasil</span>
                        <span class="text-emerald-600">Rp 0 (0%)</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                        <div class="h-full w-0 rounded-full bg-gradient-to-r from-emerald-500 to-teal-400">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel p-6 flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Aksi Cepat</h2>
                <p class="text-xs text-slate-400 mt-0.5">Pintasan modul utama DigiCodein</p>
                <div class="mt-4 grid grid-cols-2 gap-2.5">
                    <a href="https://devdigi.plesiranindonesia.com/admin/orders"
                        class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/70 hover:bg-brand-50 dark:hover:bg-brand-600/15 transition">
                        <i class="ri-receipt-line text-xl text-brand-600"></i>
                        <p class="mt-2 text-xs font-bold">Orders</p>
                    </a>
                    <a href="https://devdigi.plesiranindonesia.com/admin/users"
                        class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/70 hover:bg-brand-50 dark:hover:bg-brand-600/15 transition">
                        <i class="ri-user-settings-line text-xl text-emerald-600"></i>
                        <p class="mt-2 text-xs font-bold">Pengguna</p>
                    </a>
                    <a href="https://devdigi.plesiranindonesia.com/admin/sliders"
                        class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/70 hover:bg-brand-50 dark:hover:bg-brand-600/15 transition">
                        <i class="ri-slideshow-line text-xl text-amber-500"></i>
                        <p class="mt-2 text-xs font-bold">Sliders</p>
                    </a>
                    <a href="https://devdigi.plesiranindonesia.com/admin/roles"
                        class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/70 hover:bg-brand-50 dark:hover:bg-brand-600/15 transition">
                        <i class="ri-shield-keyhole-line text-xl text-purple-600"></i>
                        <p class="mt-2 text-xs font-bold">Akses User</p>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
