@extends('layouts.mikrotik.users.app')
@section('title')
    Dashboard List Voucher Wifi
@endsection
@section('content')

    <body
        data-checkout-url="{{ route('mikrotik.payment.store') }}"
        class="bg-slate-100 text-slate-900 dark:bg-slate-950 dark:text-slate-100 font-sans antialiased min-h-screen transition-colors duration-200">

        <!-- Header Sederhana -->
        <header
            class="max-w-6xl mx-auto px-4 sm:px-6 pt-10 pb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="text-center sm:text-left">
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400 mb-3">
                    <i data-lucide="wifi" class="w-3.5 h-3.5"></i>
                    Katalog Layanan MikroTik
                </span>
                <h1 class="text-3xl font-bold tracking-tight">Pilih Paket Layanan Anda</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1.5">Tersedia paket Voucher Hotspot dan langganan
                    PPPoE sesuai kebutuhan.</p>
            </div>

            <div class="flex items-center justify-center sm:justify-end gap-2">
                <!-- Theme Toggle -->
                <button id="themeToggle"
                    class="p-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 shadow-sm transition-colors"
                    title="Ubah Tema">
                    <i data-lucide="sun" class="w-4 h-4 hidden dark:block"></i>
                    <i data-lucide="moon" class="w-4 h-4 block dark:hidden"></i>
                </button>
            </div>
        </header>

        <!-- Filter Tipe (hotspot / pppoe) -->
        <div class="max-w-6xl mx-auto px-4 sm:px-6 pb-6 flex justify-center sm:justify-start">
            <div
                class="inline-flex p-1 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
                <button onclick="setTypeFilter('all')" id="btn-all"
                    class="filter-btn px-4 py-1.5 rounded-lg text-sm font-medium transition-colors bg-blue-600 text-white">Semua</button>
                <button onclick="setTypeFilter('hotspot')" id="btn-hotspot"
                    class="filter-btn px-4 py-1.5 rounded-lg text-sm font-medium transition-colors text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white">Hotspot</button>
                <button onclick="setTypeFilter('pppoe')" id="btn-pppoe"
                    class="filter-btn px-4 py-1.5 rounded-lg text-sm font-medium transition-colors text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white">PPPoE</button>
            </div>
        </div>

        <!-- Grid Card Harga Voucher -->
        <main class="max-w-6xl mx-auto px-4 sm:px-6 pb-16">
            <div id="voucherGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                <!-- Card akan dirender oleh JavaScript -->
            </div>
        </main>

        <footer
            class="border-t border-slate-200 dark:border-slate-800 py-5 text-center text-xs text-slate-500 dark:text-slate-400">
            &copy; 2026 — Digicodein
        </footer>

        <!-- Modal Popup Checkout & Metode Pembayaran -->
        <div id="checkoutModal" class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center p-0 sm:p-4"
            aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <!-- Backdrop -->
            <div id="checkoutBackdrop"
                class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm transition-opacity opacity-0 duration-300"
                onclick="closeCheckoutModal()"></div>

            <!-- Modal Panel -->
            <div id="checkoutPanel"
                class="relative w-full max-w-lg bg-white dark:bg-slate-900 rounded-t-3xl sm:rounded-2xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden transform translate-y-4 sm:translate-y-0 sm:scale-95 opacity-0 transition-all duration-300 flex flex-col max-h-[94dvh] sm:max-h-[90dvh] mb-[env(safe-area-inset-bottom)] sm:mb-0">
                <!-- Header Modal -->
                <div
                    class="sticky top-0 z-10 flex items-center justify-between gap-3 px-4 sm:px-6 py-3.5 sm:py-4 border-b border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shrink-0">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white" id="modal-title">Checkout Paket</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Lengkapi data dan pilih metode pembayaran</p>
                    </div>
                    <button onclick="closeCheckoutModal()"
                        class="p-2 rounded-xl text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                        title="Tutup">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Body Modal (Scrollable) -->
                <form id="checkoutForm" onsubmit="submitCheckout(event)"
                    class="px-4 sm:px-6 py-4 sm:py-6 space-y-4 sm:space-y-5 overflow-y-auto overscroll-contain flex-1 min-h-0">
                    <!-- Ringkasan Paket yang Dipilih -->
                    <div
                        class="p-3 sm:p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                            <div id="modalPackageIcon"
                                class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                                <i data-lucide="wifi" class="w-5 h-5"></i>
                            </div>
                            <div class="min-w-0">
                                <p id="modalPackageName" class="text-sm font-bold text-slate-900 dark:text-white truncate">-
                                </p>
                                <p id="modalPackageMeta" class="text-xs text-slate-500 dark:text-slate-400 truncate">-</p>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Total</p>
                            <p id="modalPackagePrice"
                                class="text-sm sm:text-base font-extrabold text-blue-600 dark:text-blue-400 break-words">Rp
                                0</p>
                        </div>
                    </div>

                    <!-- Data Pelanggan -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Data
                            Pelanggan</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="customerName"
                                    class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Nama
                                    Lengkap</label>
                                <input type="text" name="customer_name" id="customerName" required
                                    placeholder="Contoh: Budi Santoso"
                                    class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-colors">
                            </div>
                            <div>
                                <label for="customerEmail"
                                    class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Email</label>
                                <input type="email" name="customer_email" id="customerEmail" required
                                    placeholder="Email Customer"
                                    class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-colors">
                            </div>
                            <div>
                                <label for="customerPhone"
                                    class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">No.
                                    WhatsApp</label>
                                <input type="tel" name="customer_phone" id="customerPhone" required
                                    placeholder="0812xxxxxxxx"
                                    class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-colors">
                            </div>
                        </div>
                        <!-- Field Khusus PPPoE (tampil otomatis jika tipe pppoe) -->
                        <div id="pppoeExtraField" class="hidden">
                            <label for="customerAddress"
                                class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">Alamat Pemasangan
                                / ID Pelanggan</label>
                            <input type="text" id="customerAddress"
                                placeholder="Contoh: Jl. Melati No. 12 atau ID-PPPOE-01"
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl bg-white dark:bg-slate-950 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 transition-colors">
                        </div>
                    </div>

                    <!-- Pilihan Model / Metode Pembayaran -->
                    <div class="space-y-2.5">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Pilih
                            Metode Pembayaran</h4>
                        <div id="paymentMethodsContainer"
                            class="space-y-2 max-h-56 sm:max-h-64 overflow-y-auto overscroll-contain pr-1">
                            <!-- Opsi pembayaran dirender oleh JS -->
                        </div>
                    </div>

                    <!-- Rincian Biaya -->
                    <div class="pt-3 border-t border-dashed border-slate-200 dark:border-slate-800 space-y-1.5 text-sm">
                        <div class="flex justify-between text-slate-500 dark:text-slate-400">
                            <span>Harga Paket</span>
                            <span id="summaryBasePrice">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-slate-500 dark:text-slate-400">
                            <span>Biaya Admin</span>
                            <span id="summaryFee">Rp 0</span>
                        </div>
                        <div
                            class="flex justify-between font-bold text-slate-900 dark:text-white text-base pt-1.5 border-t border-slate-100 dark:border-slate-800">
                            <span>Total Bayar</span>
                            <span id="summaryTotal">Rp 0</span>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div
                        class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center gap-2 sm:gap-3 pt-2 sticky bottom-0 bg-white dark:bg-slate-900 pb-[max(0.25rem,env(safe-area-inset-bottom))]">
                        <button type="button" onclick="closeCheckoutModal()"
                            class="w-full sm:w-1/3 py-2.5 px-4 rounded-xl text-sm font-semibold border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                            Batal
                        </button>
                        <button type="submit" id="submitCheckoutBtn"
                            class="w-full sm:w-2/3 min-h-11 py-2.5 px-4 rounded-xl text-sm font-semibold bg-blue-600 hover:bg-blue-700 text-white flex items-center justify-center gap-2 transition-all active:scale-95 shadow-lg shadow-blue-600/20">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                            Bayar Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Sukses Pembayaran / Instruksi -->
        <div id="paymentInstructionModal"
            class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center p-0 sm:p-4" role="dialog"
            aria-modal="true">
            <div class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm" onclick="closeInstructionModal()"></div>
            <div
                class="relative w-full max-w-md max-h-[92dvh] overflow-y-auto overscroll-contain bg-white dark:bg-slate-900 rounded-t-3xl sm:rounded-2xl border border-slate-200 dark:border-slate-800 shadow-2xl p-4 sm:p-6 pb-[max(1rem,env(safe-area-inset-bottom))] text-center space-y-4">
                <div
                    class="w-14 h-14 mx-auto rounded-full bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                    <i data-lucide="check-circle-2" class="w-8 h-8"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">Pesanan Berhasil Dibuat!</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Kode Referensi: <span id="refCode"
                            class="font-mono font-bold text-slate-800 dark:text-slate-200">-</span></p>
                </div>
                <div
                    class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200 dark:border-slate-700 text-left space-y-2 text-sm">
                    <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                        <span class="text-slate-500 dark:text-slate-400">Paket</span>
                        <span id="instrPackage" class="font-semibold text-slate-900 dark:text-white">-</span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:justify-between gap-1">
                        <span class="text-slate-500 dark:text-slate-400">Metode</span>
                        <span id="instrMethod" class="font-semibold text-slate-900 dark:text-white">-</span>
                    </div>
                    <div
                        class="flex flex-col sm:flex-row sm:justify-between gap-1 pt-2 border-t border-slate-200 dark:border-slate-700">
                        <span class="text-slate-500 dark:text-slate-400">Total Tagihan</span>
                        <span id="instrTotal" class="font-bold text-blue-600 dark:text-blue-400">-</span>
                    </div>
                </div>
                <div id="paymentInstructionText"
                    class="rounded-xl bg-blue-50 dark:bg-blue-500/10 p-3 text-left text-sm text-blue-800 dark:text-blue-200 whitespace-pre-line">
                    Instruksi pembayaran akan ditampilkan setelah pesanan berhasil dibuat.</div>
                <div id="paymentQrContainer" class="hidden rounded-xl border border-slate-200 dark:border-slate-700 p-4">
                    <p class="text-xs font-semibold text-slate-600 dark:text-slate-300 mb-3">Scan QR untuk membayar</p>
                    <img id="paymentQrImage" src="" alt="QR pembayaran"
                        class="mx-auto max-w-[220px] w-full h-auto object-contain">
                </div>
                <a id="paymentLink" href="#" target="_blank" rel="noopener noreferrer"
                    class="hidden w-full py-3 px-4 rounded-xl text-sm font-semibold bg-blue-600 hover:bg-blue-700 text-white transition-colors">Lanjutkan
                    Pembayaran</a>
                <p class="text-xs text-slate-500 dark:text-slate-400">Nomor WhatsApp <strong id="instrPhone"
                        class="text-slate-700 dark:text-slate-200">-</strong>.</p>
                <button onclick="closeInstructionModal()"
                    class="w-full py-2.5 px-4 rounded-xl text-sm font-semibold bg-slate-900 dark:bg-white text-white dark:text-slate-900 hover:opacity-90 transition-opacity">
                    Selesai
                </button>
            </div>
        </div>

        <!-- Toast Notification -->
        <div id="toast"
            class="fixed bottom-5 right-5 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none flex items-center gap-2.5 bg-slate-900 dark:bg-white text-white dark:text-slate-900 px-4 py-3 rounded-xl shadow-xl">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 dark:text-emerald-600"></i>
            <span id="toastMessage" class="text-sm font-medium">Paket dipilih!</span>
        </div>

        <script>
            // Data sesuai skema tabel `mikrotik_voucher_profiles`
            // Catatan: Di Laravel Blade, ganti baris di bawah ini menjadi:
            const voucherProfiles = @json($stats['listVouchers']);
            // const voucherProfiles = [
            //     {
            //         id: 1,
            //         name: 'Voucher 3 Jam',
            //         type: 'hotspot',
            //         router_profile: 'hs-3jam',
            //         price: 3000,
            //         duration_minutes: 180,
            //         speed_label: 'Up to 5 Mbps',
            //         is_active: true
            //     },
            //     {
            //         id: 2,
            //         name: 'Voucher Harian 24 Jam',
            //         type: 'hotspot',
            //         router_profile: 'hs-24jam',
            //         price: 10000,
            //         duration_minutes: 1440,
            //         speed_label: 'Up to 10 Mbps',
            //         is_active: true
            //     },
            //     {
            //         id: 3,
            //         name: 'Voucher Mingguan',
            //         type: 'hotspot',
            //         router_profile: 'hs-7hari',
            //         price: 35000,
            //         duration_minutes: 10080,
            //         speed_label: 'Up to 15 Mbps',
            //         is_active: true
            //     },
            //     {
            //         id: 4,
            //         name: 'PPPoE Home 10 Mbps',
            //         type: 'pppoe',
            //         router_profile: 'pppoe-10m',
            //         price: 150000,
            //         duration_minutes: 43200,
            //         speed_label: '10 Mbps Unlimited',
            //         is_active: true
            //     },
            //     {
            //         id: 5,
            //         name: 'PPPoE Home 20 Mbps',
            //         type: 'pppoe',
            //         router_profile: 'pppoe-20m',
            //         price: 225000,
            //         duration_minutes: 43200,
            //         speed_label: '20 Mbps Unlimited',
            //         is_active: true
            //     }
            // ];

            // Channel pembayaran dinamis dari Tripay (dikirim oleh Controller Laravel).
            const paymentResponse = @json($stats['listPayments'] ?? []);
            // Mendukung array langsung atau respons API Tripay {success:true,data:[...]}.
            const paymentPayload = paymentResponse?.data ?? paymentResponse;
            const paymentChannels = Array.isArray(paymentPayload) ?
                paymentPayload :
                (paymentPayload.payment_channels ?? paymentPayload.channels ?? Object.values(paymentPayload));
            const paymentMethods = (Array.isArray(paymentChannels) ? paymentChannels : Object.values(paymentChannels))
                .map(channel => ({
                    group: channel.group ?? 'Pembayaran',
                    code: String(channel.code ?? ''),
                    name: channel.name ?? channel.code ?? 'Metode pembayaran',
                    type: channel.type ?? 'direct',
                    feeMerchant: channel.fee_merchant ?? {
                        flat: 0,
                        percent: 0
                    },
                    // Biaya yang dibebankan ke pembeli hanya fee_customer, bukan total_fee.
                    feeCustomer: channel.fee_customer ?? 0,
                    minimumFee: channel.minimum_fee ?? null,
                    maximumFee: channel.maximum_fee ?? null,
                    minimumAmount: Number(channel.minimum_amount ?? 0),
                    maximumAmount: Number(channel.maximum_amount ?? Number.MAX_SAFE_INTEGER),
                    iconUrl: channel.icon_url ?? null,
                    active: channel.active === true || channel.active === 1 || ['1', 'true', 'active'].includes(String(
                        channel.active).toLowerCase())
                }))
                .filter(channel => channel.code && channel.active);

            let currentType = 'all';
            let selectedPackage = null;
            let selectedPaymentId = paymentMethods[0]?.code ?? null;
            let isSubmitting = false;
            const checkoutUrl = document.body.dataset.checkoutUrl;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            function escapeHTML(value) {
                return String(value ?? '').replace(/[&<>"']/g, char => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                } [char]));
            }

            // Normalisasi nominal dari database/API.
            // Mendukung 150000, "150000", "150.000", "150.000,00", dan "Rp 150.000".
            function toAmount(value) {
                if (typeof value === 'number') {
                    return Number.isFinite(value) ? Math.round(value) : 0;
                }

                let raw = String(value ?? '').trim().replace(/[^0-9,.-]/g, '');
                if (!raw) return 0;

                // Format Indonesia: titik sebagai pemisah ribuan, koma sebagai desimal.
                if (raw.includes(',')) {
                    raw = raw.replace(/\./g, '').replace(',', '.');
                } else if (/^-?\d{1,3}(\.\d{3})+$/.test(raw)) {
                    // Contoh: 150.000 -> 150000, bukan 150.
                    raw = raw.replace(/\./g, '');
                }

                const parsed = Number(raw);
                return Number.isFinite(parsed) ? Math.round(parsed) : 0;
            }

            // Format Rupiah dari nominal integer.
            function formatRupiah(amount) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(toAmount(amount));
            }

            // Format durasi dari `duration_minutes` (nullable)
            function formatDuration(minutes) {
                if (!minutes) return 'Unlimited / Sesuai tagihan';
                if (minutes < 60) return `${minutes} Menit`;
                const hours = minutes / 60;
                if (hours < 24) return `${Number.isInteger(hours) ? hours : hours.toFixed(1)} Jam`;
                const days = hours / 24;
                return `${Number.isInteger(days) ? days : days.toFixed(1)} Hari`;
            }

            // Filter tombol tipe
            function setTypeFilter(type) {
                currentType = type;
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('bg-blue-600', 'text-white');
                    btn.classList.add('text-slate-600', 'dark:text-slate-400');
                });
                const activeBtn = document.getElementById(`btn-${type}`);
                if (!activeBtn) return;
                activeBtn.classList.add('bg-blue-600', 'text-white');
                activeBtn.classList.remove('text-slate-600', 'dark:text-slate-400');
                renderCards();
            }

            // Render Daftar Card Harga
            function renderCards() {
                const grid = document.getElementById('voucherGrid');
                grid.innerHTML = '';

                // Filter berdasarkan `is_active` & `type`
                const filtered = voucherProfiles.filter(p => {
                    const matchType = currentType === 'all' || p.type === currentType;
                    const active = p.is_active === true || p.is_active === 1 || ['1', 'true', 'active'].includes(String(
                        p.is_active).toLowerCase());
                    return active && matchType;
                });

                if (filtered.length === 0) {
                    grid.innerHTML = `
                    <div class="col-span-full text-center py-12 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800">
                        <p class="text-slate-500 dark:text-slate-400 text-sm">Belum ada paket aktif untuk kategori ini.</p>
                    </div>
                `;
                    return;
                }

                filtered.forEach(p => {
                    const isHotspot = p.type === 'hotspot';
                    const accent = isHotspot ? 'from-blue-600 to-cyan-500' : 'from-purple-600 to-indigo-500';
                    const badgeClass = isHotspot ?
                        'bg-blue-50 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400' :
                        'bg-purple-50 text-purple-700 dark:bg-purple-500/10 dark:text-purple-400';
                    const btnClass = isHotspot ?
                        'bg-blue-600 hover:bg-blue-700 text-white' :
                        'bg-purple-600 hover:bg-purple-700 text-white';

                    const card = document.createElement('div');
                    card.className =
                        'relative bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col';

                    card.innerHTML = `
                    <!-- Garis Aksen Atas -->
                    <div class="h-1.5 w-full bg-gradient-to-r ${accent}"></div>

                    <!-- Bagian Judul, Tipe & Harga -->
                    <div class="p-6 pb-5">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider ${badgeClass}">
                                <i data-lucide="${isHotspot ? 'wifi' : 'router'}" class="w-3 h-3"></i>
                                ${escapeHTML(p.type)}
                            </span>
                            <span class="font-mono text-[11px] text-slate-400 dark:text-slate-500 bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded-md">
                                ${escapeHTML(p.router_profile)}
                            </span>
                        </div>

                        <h2 class="text-lg font-bold">${escapeHTML(p.name)}</h2>

                        <div class="mt-4 flex items-baseline gap-1">
                            <span class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">${formatRupiah(p.price)}</span>
                            <span class="text-xs font-medium text-slate-500 dark:text-slate-400">/ ${formatDuration(p.duration_minutes)}</span>
                        </div>
                    </div>

                    <!-- Garis Pemisah Putus-putus -->
                    <div class="border-t border-dashed border-slate-200 dark:border-slate-800 mx-6"></div>

                    <!-- Detail Spesifikasi & Tombol -->
                    <div class="p-6 pt-5 flex-grow flex flex-col justify-between gap-6">
                        <ul class="space-y-3 text-sm text-slate-600 dark:text-slate-300">
                            <li class="flex items-center gap-2.5">
                                <i data-lucide="zap" class="w-4 h-4 shrink-0 ${isHotspot ? 'text-blue-500' : 'text-purple-500'}"></i>
                                <span>Kecepatan: <strong>${escapeHTML(p.speed_label ?? 'Default Profile')}</strong></span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <i data-lucide="clock" class="w-4 h-4 shrink-0 ${isHotspot ? 'text-blue-500' : 'text-purple-500'}"></i>
                                <span>Masa Aktif: <strong>${formatDuration(p.duration_minutes)}</strong></span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <i data-lucide="shield-check" class="w-4 h-4 shrink-0 ${isHotspot ? 'text-blue-500' : 'text-purple-500'}"></i>
                                <span>Status: <strong class="text-emerald-600 dark:text-emerald-400">Tersedia</strong></span>
                            </li>
                        </ul>

                        <button onclick="openCheckoutModal('${Number(p.id)}')" class="w-full py-2.5 px-4 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition-all active:scale-95 ${btnClass}">
                            <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                            Pilih Paket
                        </button>
                    </div>
                `;
                    grid.appendChild(card);
                });

                lucide.createIcons();
            }

            // Menghitung biaya yang dibebankan kepada pelanggan dari fee_customer Tripay.
            // fee_customer dapat berupa angka (biaya final) atau object { flat, percent }.
            // Jangan memakai total_fee karena dapat mencakup fee_merchant.
            function getCustomerFee(method, amount) {
                const baseAmount = toAmount(amount);
                const fee = method?.feeCustomer ?? 0;
                let value = 0;

                if (typeof fee === 'number' || typeof fee === 'string') {
                    // Jika API memberikan fee_customer sebagai angka/string, anggap itu nominal final.
                    value = toAmount(fee);
                } else if (fee && typeof fee === 'object') {
                    const flat = toAmount(fee.flat ?? fee.amount ?? 0);
                    const percentRaw = String(fee.percent ?? 0).replace(',', '.');
                    const percent = Number(percentRaw) || 0;
                    value = flat + (baseAmount * percent / 100);
                }

                if (method?.minimumFee !== null && method?.minimumFee !== undefined) {
                    value = Math.max(value, toAmount(method.minimumFee));
                }
                if (method?.maximumFee !== null && method?.maximumFee !== undefined) {
                    value = Math.min(value, toAmount(method.maximumFee));
                }

                return Math.max(0, Math.round(value));
            }

            // Satu sumber perhitungan untuk ringkasan checkout.
            function calculateCheckoutTotal(packagePrice, method) {
                const baseAmount = toAmount(packagePrice);
                const adminFee = method ? getCustomerFee(method, baseAmount) : 0;
                return {
                    baseAmount,
                    adminFee,
                    totalAmount: baseAmount + adminFee
                };
            }

            function renderPaymentMethods() {
                const container = document.getElementById('paymentMethodsContainer');
                container.innerHTML = '';
                const amount = toAmount(selectedPackage?.price);
                const available = paymentMethods.filter(m => m.active && amount >= m.minimumAmount && amount <= m
                .maximumAmount);
                if (!available.length) {
                    const reason = paymentMethods.length === 0 ?
                        'Data channel pembayaran Tripay kosong atau belum dikirim dari Controller.' :
                        'Tidak ada channel aktif yang memenuhi batas minimum dan maksimum nominal paket ini.';
                    container.innerHTML =
                        `<p class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">${escapeHTML(reason)}</p>`;
                    selectedPaymentId = null;
                    updateCheckoutSummary();
                    return;
                }
                if (!available.some(m => m.code === selectedPaymentId)) selectedPaymentId = available[0].code;

                available.forEach(method => {
                    const selected = method.code === selectedPaymentId;
                    const fee = getCustomerFee(method, amount);
                    const label = document.createElement('label');
                    label.className =
                        `flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition-all ${selected ? 'border-blue-600 bg-blue-50/70 dark:border-blue-500 dark:bg-blue-500/10 ring-1 ring-blue-500/30' : 'border-slate-200 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700 bg-white dark:bg-slate-900'}`;
                    const safeIconUrl = /^https?:\/\//i.test(String(method.iconUrl ?? '')) ? method.iconUrl : null;
                    const icon = safeIconUrl ?
                        `<img src="${escapeHTML(safeIconUrl)}" alt="" class="w-9 h-9 object-contain rounded-lg bg-white p-1">` :
                        '<div class="w-9 h-9 rounded-lg flex items-center justify-center bg-slate-100 dark:bg-slate-800"><i data-lucide="landmark" class="w-4 h-4"></i></div>';
                    label.innerHTML =
                        `
                    <input type="radio" name="payment_method" value="${escapeHTML(method.code)}" ${selected ? 'checked' : ''} class="sr-only">
                    ${icon}
                    <div class="flex-grow min-w-0">
                        <div class="flex flex-wrap items-center gap-2"><span class="text-sm font-semibold text-slate-900 dark:text-white">${escapeHTML(method.name)}</span><span class="text-[10px] font-bold px-1.5 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400">${escapeHTML(method.group)}</span></div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Kode: ${escapeHTML(method.code)} · ${escapeHTML(method.type)}</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Min. ${formatRupiah(method.minimumAmount)} · Maks. ${formatRupiah(method.maximumAmount)}</p>
                    </div>
                    <div class="text-right shrink-0"><span class="text-xs font-semibold ${fee === 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-600 dark:text-slate-300'}">${fee === 0 ? 'Gratis' : '+' + formatRupiah(fee)}</span></div>`;
                    label.querySelector('input').addEventListener('change', () => selectPaymentMethod(method.code));
                    container.appendChild(label);
                });
                if (window.lucide) lucide.createIcons();
                updateCheckoutSummary();
            }

            function selectPaymentMethod(code) {
                selectedPaymentId = code;
                renderPaymentMethods();
            }

            function updateCheckoutSummary() {
                if (!selectedPackage) return;
                const method = paymentMethods.find(m => m.code === selectedPaymentId);
                const calculation = calculateCheckoutTotal(selectedPackage.price, method);
                document.getElementById('summaryBasePrice').textContent = formatRupiah(calculation.baseAmount);
                document.getElementById('summaryFee').textContent = calculation.adminFee === 0 ?
                    'Rp 0 (Gratis)' :
                    formatRupiah(calculation.adminFee);
                document.getElementById('summaryTotal').textContent = formatRupiah(calculation.totalAmount);
                // Harga yang ditampilkan pada bagian atas modal adalah total tagihan.
                document.getElementById('modalPackagePrice').textContent = formatRupiah(calculation.totalAmount);
            }

            // Buka Modal Checkout
            function openCheckoutModal(packageId) {
                const pkg = voucherProfiles.find(p => String(p.id) === String(packageId));
                if (!pkg) return;

                selectedPackage = pkg;
                const isHotspot = pkg.type === 'hotspot';

                // Isi info paket
                document.getElementById('modalPackageName').textContent = pkg.name;
                document.getElementById('modalPackageMeta').textContent =
                    `${pkg.speed_label ?? 'Default'} • ${formatDuration(pkg.duration_minutes)}`;

                const iconBox = document.getElementById('modalPackageIcon');
                iconBox.className = `w-10 h-10 rounded-xl flex items-center justify-center shrink-0 ${
                isHotspot
                    ? 'bg-blue-100 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400'
                    : 'bg-purple-100 dark:bg-purple-500/20 text-purple-600 dark:text-purple-400'
            }`;
                iconBox.innerHTML = `<i data-lucide="${isHotspot ? 'wifi' : 'router'}" class="w-5 h-5"></i>`;

                // Tampilkan field alamat khusus jika paket PPPoE
                const pppoeField = document.getElementById('pppoeExtraField');
                const addressInput = document.getElementById('customerAddress');
                if (!isHotspot) {
                    pppoeField.classList.remove('hidden');
                    addressInput.required = true;
                } else {
                    pppoeField.classList.add('hidden');
                    addressInput.required = false;
                }

                renderPaymentMethods();

                // Tampilkan modal dengan animasi
                const modal = document.getElementById('checkoutModal');
                const backdrop = document.getElementById('checkoutBackdrop');
                const panel = document.getElementById('checkoutPanel');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');

                requestAnimationFrame(() => {
                    backdrop.classList.remove('opacity-0');
                    panel.classList.remove('translate-y-4', 'sm:scale-95', 'opacity-0');
                    panel.classList.add('translate-y-0', 'opacity-100');
                });
            }

            // Tutup Modal Checkout
            function closeCheckoutModal() {
                const modal = document.getElementById('checkoutModal');
                const backdrop = document.getElementById('checkoutBackdrop');
                const panel = document.getElementById('checkoutPanel');

                backdrop.classList.add('opacity-0');
                panel.classList.remove('translate-y-0', 'opacity-100');
                panel.classList.add('translate-y-4', 'opacity-0');

                setTimeout(() => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.classList.remove('overflow-hidden');
                }, 250);
            }

            // Proses Submit Checkout
            async function submitCheckout(event) {
                event.preventDefault();
                if (!selectedPackage || isSubmitting) return;

                const form = document.getElementById('checkoutForm');
                if (!form.reportValidity()) return;

                const name = document.getElementById('customerName').value.trim();
                const phone = document.getElementById('customerPhone').value.replace(/[\s-]/g, '');
                const email = document.getElementById('customerEmail').value.trim();
                const method = paymentMethods.find(m => m.code === selectedPaymentId);

                if (!method) return showToast('Silakan pilih metode pembayaran.');
                const packageAmount = toAmount(selectedPackage.price);
                if (packageAmount < method.minimumAmount || packageAmount > method.maximumAmount) {
                    showToast('Nominal paket di luar batas transaksi metode pembayaran ini.');
                    return;
                }
                if (!/^(?:\+?62|0)8[1-9][0-9]{6,11}$/.test(phone)) {
                    showToast('Format nomor WhatsApp tidak valid.');
                    document.getElementById('customerPhone').focus();
                    return;
                }
                if (!email) {
                    showToast('Email wajib diisi.');
                    document.getElementById('customerEmail').focus();
                    return;
                }

                // Harga dan biaya admin harus dihitung ulang di server, bukan dipercaya dari browser.
                const payload = {
                    package_id: selectedPackage.id,
                    customer_name: name,
                    customer_phone: phone,
                    customer_email: email,
                    customer_address: selectedPackage.type === 'pppoe' ?
                        document.getElementById('customerAddress').value.trim() :
                        null,
                    payment_method: method.code
                };

                const button = document.getElementById('submitCheckoutBtn');
                const originalHTML = button.innerHTML;
                isSubmitting = true;
                button.disabled = true;
                button.classList.add('opacity-60', 'cursor-not-allowed');
                button.innerHTML = '<i data-lucide="loader-circle" class="w-4 h-4 animate-spin"></i> Memproses...';
                lucide.createIcons();

                try {
                    if (!checkoutUrl) throw new Error('URL checkout belum dikonfigurasi pada route Laravel.');
                    if (!csrfToken) throw new Error('Token CSRF tidak ditemukan. Muat ulang halaman.');

                    const response = await fetch(checkoutUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify(payload)
                    });

                    const result = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        const errors = result.errors ? Object.values(result.errors).flat().join(' ') : '';
                        throw new Error(errors || result.message || 'Pesanan gagal diproses.');
                    }

                    const order = result.data ?? result;
                    const invoiceOrReference = order.reference || order.invoice_number;
                    if (result.success === false || !invoiceOrReference) {
                        throw new Error(result.message || 'Respons server tidak valid.');
                    }

                    document.getElementById('refCode').textContent = invoiceOrReference;
                    document.getElementById('instrPackage').textContent = order.package_name || order.package ||
                        selectedPackage.name;
                    document.getElementById('instrMethod').textContent = order.payment_method_name || order.payment_name ||
                        order.payment_method || method.name;
                    // Gunakan total_amount dan admin_fee aktual dari backend/Tripay.
                    // Jangan menghitung ulang dari estimasi frontend jika server sudah mengirim nominal final.
                    const actualAdminFee = order.admin_fee !== undefined ?
                        toAmount(order.admin_fee) :
                        getCustomerFee(method, packageAmount);
                    const actualTotal = order.amount !== undefined ?
                        toAmount(order.amount) :
                        (order.total !== undefined ?
                            toAmount(order.total) :
                            packageAmount + actualAdminFee);

                    document.getElementById('instrTotal').textContent = formatRupiah(actualTotal);
                    document.getElementById('summaryFee').textContent = formatRupiah(actualAdminFee);
                    document.getElementById('summaryTotal').textContent = formatRupiah(actualTotal);
                    document.getElementById('instrPhone').textContent = order.customer_phone || phone;

                    const instruction = document.getElementById('paymentInstructionText');
                    const paymentCode = order.payment_reference || order.pay_code;
                    const paymentUrl = order.checkout_url || order.pay_url;
                    let instructionMessage = order.payment_instruction ||
                        'Silakan selesaikan pembayaran sesuai instruksi dari Tripay.';
                    if (paymentCode) instructionMessage += `\n\nKode pembayaran: ${paymentCode}`;
                    if (order.expired_time) {
                        const expiredDate = new Date(Number(order.expired_time) * 1000);
                        if (!Number.isNaN(expiredDate.getTime())) {
                            instructionMessage += `\nBatas pembayaran: ${expiredDate.toLocaleString('id-ID')}`;
                        }
                    }
                    if (instruction) instruction.textContent = instructionMessage;

                    const paymentLink = document.getElementById('paymentLink');
                    if (paymentUrl && /^https?:\/\//i.test(paymentUrl)) {
                        paymentLink.href = paymentUrl;
                        paymentLink.classList.remove('hidden');
                        paymentLink.textContent = 'Lanjutkan Pembayaran';
                    } else {
                        paymentLink.removeAttribute('href');
                        paymentLink.classList.add('hidden');
                    }

                    const qrContainer = document.getElementById('paymentQrContainer');
                    const qrImage = document.getElementById('paymentQrImage');
                    if (order.qr_url && /^https?:\/\//i.test(order.qr_url)) {
                        qrImage.src = order.qr_url;
                        qrContainer.classList.remove('hidden');
                    } else {
                        qrImage.removeAttribute('src');
                        qrContainer.classList.add('hidden');
                    }

                    closeCheckoutModal();
                    setTimeout(() => {
                        const modal = document.getElementById('paymentInstructionModal');
                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                        document.body.classList.add('overflow-hidden');
                        lucide.createIcons();
                    }, 260);
                } catch (error) {
                    showToast(error.message || 'Terjadi kesalahan. Silakan coba lagi.');
                } finally {
                    isSubmitting = false;
                    button.disabled = false;
                    button.classList.remove('opacity-60', 'cursor-not-allowed');
                    button.innerHTML = originalHTML;
                    lucide.createIcons();
                }
            }

            function closeInstructionModal() {
                const instrModal = document.getElementById('paymentInstructionModal');
                instrModal.classList.add('hidden');
                instrModal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
                document.getElementById('checkoutForm').reset();
                document.getElementById('paymentLink').classList.add('hidden');
                document.getElementById('paymentLink').removeAttribute('href');
                document.getElementById('paymentQrImage').removeAttribute('src');
                document.getElementById('paymentQrContainer').classList.add('hidden');
                showToast('Silakan selesaikan pembayaran sesuai instruksi.');
            }

            // Tutup modal dengan tombol ESC
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    const instructionModal = document.getElementById('paymentInstructionModal');
                    const checkoutModal = document.getElementById('checkoutModal');
                    if (!instructionModal.classList.contains('hidden')) closeInstructionModal();
                    else if (!checkoutModal.classList.contains('hidden')) closeCheckoutModal();
                }
            });

            // Toast Notification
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
            const savedTheme = localStorage.getItem('mikrotik-theme');
            if (savedTheme === 'light') document.documentElement.classList.remove('dark');
            if (savedTheme === 'dark') document.documentElement.classList.add('dark');

            document.getElementById('themeToggle').addEventListener('click', () => {
                document.documentElement.classList.toggle('dark');
                localStorage.setItem('mikrotik-theme',
                    document.documentElement.classList.contains('dark') ? 'dark' : 'light');
            });

            document.addEventListener('DOMContentLoaded', () => {
                renderCards();
                lucide.createIcons();
            });
        </script>
    </body>
@endsection
