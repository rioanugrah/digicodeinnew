@extends('layouts.mikrotik.users.app')
@section('content')

    <body
        class="bg-slate-100 text-slate-900 dark:bg-slate-950 dark:text-slate-100 font-sans antialiased min-h-screen flex flex-col items-center justify-center p-4 sm:p-6 transition-colors duration-200">

        <!-- Tombol Ubah Tema (Pojok Kanan Atas) -->
        <button id="themeToggle"
            class="fixed top-4 right-4 p-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 shadow-sm transition-colors print:hidden"
            title="Ubah Tema">
            <i data-lucide="sun" class="w-4 h-4 hidden dark:block"></i>
            <i data-lucide="moon" class="w-4 h-4 block dark:hidden"></i>
        </button>

        <!-- Kartu Utama Pembayaran Berhasil -->
        <main
            class="w-full max-w-xl bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-xl overflow-hidden">
            <!-- Header Sukses dengan Gradien -->
            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 px-6 py-8 sm:py-10 text-center text-white relative">
                <div
                    class="w-16 h-16 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mx-auto mb-4 ring-4 ring-white/10">
                    <i data-lucide="check-circle-2" class="w-9 h-9 text-white"></i>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Pembayaran Berhasil!</h1>
                <p class="text-emerald-100 text-sm mt-1.5 max-w-md mx-auto">Terima kasih, transaksi Anda telah
                    terverifikasi. Berikut adalah detail pesanan dan kode voucher WiFi Anda.</p>
            </div>

            <!-- Isi Detail -->
            <div class="p-6 sm:p-8 space-y-6">

                <!-- Kotak Kode Voucher Utama -->
                <div
                    class="p-5 sm:p-6 rounded-2xl bg-slate-50 dark:bg-slate-950 border-2 border-dashed border-emerald-400/70 dark:border-emerald-500/40 text-center">
                    <span
                        class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-widest text-emerald-700 dark:text-emerald-400">
                        <i data-lucide="wifi" class="w-3.5 h-3.5"></i>
                        Kode Voucher WiFi
                    </span>

                    <div class="mt-3 flex flex-col sm:flex-row items-center justify-center gap-3">
                        <span id="voucherCode"
                            class="font-mono text-3xl sm:text-4xl font-extrabold tracking-widest text-slate-900 dark:text-white select-all">{{ $payment->voucher_code }}</span>
                        <button onclick="copyVoucherCode()"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition-all active:scale-95 print:hidden">
                            <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                            Salin Kode
                        </button>
                    </div>

                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-3">
                        Masukkan kode di atas sebagai <strong class="text-slate-700 dark:text-slate-200">Kode Voucher</strong> pada halaman login
                        hotspot.
                    </p>
                </div>

                <!-- Rincian Transaksi -->
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider">Rincian
                            Transaksi</h2>
                        <span
                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Lunas
                        </span>
                    </div>

                    <div
                        class="divide-y divide-slate-100 dark:divide-slate-800 border-t border-b border-slate-100 dark:border-slate-800">
                        <div class="flex justify-between items-center py-3 gap-4">
                            <span class="text-slate-500 dark:text-slate-400">No. Invoice</span>
                            <span
                                class="font-mono font-semibold text-xs bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-lg">{{ $payment->voucher_invoice_number }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3 gap-4">
                            <span class="text-slate-500 dark:text-slate-400">Tanggal &amp; Waktu</span>
                            <span class="font-medium text-right">{{ $payment->voucher_created_at }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3 gap-4">
                            <span class="text-slate-500 dark:text-slate-400">Nama Pembeli</span>
                            <span class="font-medium text-right">Budi Santoso</span>
                        </div>
                        <div class="flex justify-between items-center py-3 gap-4">
                            <span class="text-slate-500 dark:text-slate-400">Paket Layanan</span>
                            <span class="font-semibold text-right">{{ $payment->voucher->profile->name }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3 gap-4">
                            <span class="text-slate-500 dark:text-slate-400">Profile MikroTik</span>
                            <span
                                class="font-mono text-xs bg-blue-50 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400 px-2 py-0.5 rounded-md">{{ $payment->voucher->profile->router_profile }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3 gap-4">
                            <span class="text-slate-500 dark:text-slate-400">Metode Pembayaran</span>
                            <span class="font-medium text-right">{{ $payment->voucher_payment_method }}</span>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="flex justify-between items-center pt-2">
                        <span class="font-semibold text-slate-700 dark:text-slate-300">Total Pembayaran</span>
                        <span class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ 'Rp. '.number_format($payment->voucher_total_amount,0,',','.') }}</span>
                    </div>
                </div>

                <!-- Panduan Singkat -->
                <div
                    class="p-4 rounded-xl bg-blue-50/70 dark:bg-blue-500/10 border border-blue-100 dark:border-blue-500/20 text-xs text-blue-800 dark:text-blue-300 space-y-1.5">
                    <p class="font-semibold flex items-center gap-1.5">
                        <i data-lucide="info" class="w-4 h-4"></i>
                        Cara Menggunakan Voucher:
                    </p>
                    <ol class="list-decimal list-inside space-y-1 text-blue-700 dark:text-blue-300/90 pl-0.5">
                        <li>Hubungkan perangkat ke jaringan WiFi Hotspot {{ env('MIKROTIK_WIFI_NAME') }}.</li>
                        <li>Tunggu halaman login muncul atau buka browser.</li>
                        <li>Masukkan kode voucher lalu tekan tombol <strong>Login</strong>.</li>
                    </ol>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex flex-col sm:flex-row gap-3 pt-2 print:hidden">
                    <button onclick="window.print()"
                        class="flex-1 py-3 px-4 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-100 text-sm font-semibold flex items-center justify-center gap-2 transition-colors">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        Cetak Struk
                    </button>
                    <a href="#" onclick="showToast('Kembali ke halaman katalog...'); return false;"
                        class="flex-1 py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold flex items-center justify-center gap-2 shadow-md shadow-blue-500/20 transition-all active:scale-95">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </main>

        <!-- Toast Notification -->
        <div id="toast"
            class="fixed bottom-5 right-5 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none flex items-center gap-2.5 bg-slate-900 dark:bg-white text-white dark:text-slate-900 px-4 py-3 rounded-xl shadow-xl print:hidden">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 dark:text-emerald-600"></i>
            <span id="toastMessage" class="text-sm font-medium">Berhasil!</span>
        </div>

        <script>
            // Inisialisasi ikon Lucide
            lucide.createIcons();

            // Fungsi salin kode voucher (aman di iFrame)
            function copyVoucherCode() {
                const code = document.getElementById('voucherCode').textContent.trim();
                const tempInput = document.createElement('input');
                tempInput.value = code;
                document.body.appendChild(tempInput);
                tempInput.select();
                try {
                    document.execCommand('copy');
                    showToast(`Kode "${code}" berhasil disalin!`);
                } catch (err) {
                    showToast('Gagal menyalin kode.');
                }
                document.body.removeChild(tempInput);
            }

            // Notifikasi Toast
            let toastTimeout;

            function showToast(message) {
                const toast = document.getElementById('toast');
                document.getElementById('toastMessage').textContent = message;
                toast.classList.remove('translate-y-20', 'opacity-0');
                clearTimeout(toastTimeout);
                toastTimeout = setTimeout(() => {
                    toast.classList.add('translate-y-20', 'opacity-0');
                }, 2800);
            }

            // Toggle Dark Mode
            document.getElementById('themeToggle').addEventListener('click', () => {
                document.documentElement.classList.toggle('dark');
            });
        </script>
    </body>
@endsection
