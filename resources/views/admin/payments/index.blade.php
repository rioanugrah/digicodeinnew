@extends('layouts.admin.app')

@section('title', 'Transactions')

@section('css')
    <style>
        .tx-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.28rem 0.7rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            line-height: 1;
            white-space: nowrap;
        }

        .tx-badge::before {
            content: '';
            width: 0.38rem;
            height: 0.38rem;
            border-radius: 9999px;
            background: currentColor;
        }

        .tx-badge-success {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .tx-badge-pending {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .tx-badge-failed {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .tx-badge-info {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        @media print {
            body * {
                visibility: hidden;
            }

            #txDetailPanel,
            #txDetailPanel * {
                visibility: visible;
            }

            #txDetailPanel {
                position: fixed;
                inset: 0;
                width: 100%;
                max-width: 100%;
                border: none;
                box-shadow: none;
                transform: none !important;
            }
        }
    </style>
@endsection

@section('content')
    <div class="mx-auto space-y-6">
        {{-- Header --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Transactions</h1>
                <p class="mt-1 text-sm text-slate-500">Riwayat pembayaran, biaya admin, status, dan detail transaksi.</p>
            </div>
            <ol class="flex items-center gap-2 text-xs font-medium text-slate-500">
                <li><a href="{{ route('admin.home') }}" class="transition hover:text-blue-600">Dashboard</a></li>
                <li class="text-slate-300">/</li>
                <li class="font-semibold text-slate-800">Transactions</li>
            </ol>
        </div>

        {{-- Table Card --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm">
            {{-- Toolbar --}}
            <div
                class="flex flex-col gap-3 border-b border-slate-200/80 bg-white px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2.5">
                    <h2 class="text-base font-semibold text-slate-900">Daftar Transaksi</h2>
                    <span id="txBadge"
                        class="rounded-full border border-slate-200 bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700 tabular-nums">
                        0 data
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative">
                        <i
                            class="ri-search-line pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-slate-400"></i>
                        <input id="txSearch" type="search" placeholder="Cari referensi / billing..."
                            class="w-60 rounded-xl border border-slate-200 bg-slate-50/70 py-2 pl-9 pr-3 text-sm text-slate-800 placeholder:text-slate-400 transition focus:border-blue-600 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-600/10">
                    </div>

                    <button id="txRefresh" type="button"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 active:translate-y-px">
                        <i id="txRefreshIcon" class="ri-restart-line text-base"></i>
                        <span>Refresh</span>
                    </button>
                </div>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse text-left text-sm">
                    <thead>
                        <tr
                            class="border-b border-slate-200/90 bg-slate-50/90 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <th class="whitespace-nowrap px-5 py-3.5">Tanggal Pembayaran</th>
                            <th class="whitespace-nowrap px-5 py-3.5">Referensi</th>
                            <th class="whitespace-nowrap px-5 py-3.5">Billing</th>
                            <th class="whitespace-nowrap px-5 py-3.5 text-right">Admin</th>
                            <th class="whitespace-nowrap px-5 py-3.5 text-right">Total</th>
                            <th class="whitespace-nowrap px-5 py-3.5 text-center">Status</th>
                            <th class="whitespace-nowrap px-5 py-3.5 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="txBody" class="divide-y divide-slate-100 text-slate-700">
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-400">Memuat data transaksi...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Footer --}}
            <div
                class="flex flex-col gap-3 border-t border-slate-200/80 bg-slate-50/50 px-5 py-3.5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                <div id="txInfo" class="tabular-nums">Menampilkan 0 data</div>
                <div id="txPager" class="flex items-center gap-1.5"></div>
            </div>
        </div>
    </div>

    {{-- Slide-Over Drawer Detail --}}
    <div id="txDetailDrawer" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true"
        aria-labelledby="txDetailTitle">
        {{-- Backdrop --}}
        <div data-close-drawer
            class="fixed inset-0 bg-slate-950/45 opacity-0 backdrop-blur-[2px] transition-opacity duration-200"></div>

        {{-- Panel --}}
        <div class="fixed inset-y-0 right-0 flex max-w-full pl-8 sm:pl-12">
            <div id="txDetailPanel"
                class="flex w-screen max-w-md translate-x-full flex-col border-l border-slate-200/90 bg-white shadow-2xl transition-transform duration-200 ease-out">
                {{-- Header --}}
                <div class="flex items-start justify-between gap-4 border-b border-slate-200/80 px-6 py-5">
                    <div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                <i class="ri-receipt-text-line text-base"></i>
                            </span>
                            <h3 id="txDetailTitle" class="text-base font-bold text-slate-900">Detail Transaksi</h3>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">Ringkasan pembayaran, biaya, dan status.</p>
                    </div>

                    <button type="button" data-close-drawer
                        class="rounded-xl p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                        aria-label="Tutup drawer">
                        <i class="ri-close-line text-xl"></i>
                    </button>
                </div>

                {{-- Body --}}
                <div class="flex-1 overflow-y-auto px-6 py-5">
                    {{-- Loading Skeleton --}}
                    <div id="detailLoading" class="hidden space-y-4" aria-live="polite">
                        <div class="flex items-center gap-2 text-xs font-semibold text-blue-600">
                            <i class="ri-loader-4-line animate-spin text-base"></i>
                            <span>Memuat detail transaksi...</span>
                        </div>
                        <div class="animate-pulse space-y-3">
                            <div class="h-24 rounded-2xl bg-slate-100"></div>
                            <div class="h-12 rounded-xl bg-slate-100"></div>
                            <div class="h-36 rounded-xl bg-slate-100"></div>
                        </div>
                    </div>

                    {{-- Error State --}}
                    <div id="detailError" class="hidden rounded-2xl border border-rose-200 bg-rose-50/90 p-4 text-rose-700">
                        <div class="flex items-start gap-3">
                            <i class="ri-error-warning-line mt-0.5 text-xl text-rose-600"></i>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold">Gagal memuat detail</p>
                                <p id="detailErrorText" class="mt-0.5 text-xs text-rose-600">
                                    Tidak dapat mengambil data transaksi.
                                </p>
                                <button type="button" id="detailRetryBtn"
                                    class="mt-3 inline-flex items-center gap-1.5 rounded-lg border border-rose-300 bg-white px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">
                                    <i class="ri-restart-line"></i> Coba lagi
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div id="detailContent" class="space-y-5">
                        {{-- Hero Summary --}}
                        <div
                            class="rounded-2xl border border-slate-200/80 bg-gradient-to-br from-slate-50 via-white to-blue-50/50 p-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total
                                    Pembayaran</span>
                                <span id="detailStatusBadge" class="tx-badge tx-badge-info">-</span>
                            </div>
                            <div id="detailTotal"
                                class="mt-1.5 text-2xl font-extrabold tracking-tight text-slate-900 tabular-nums">
                                -
                            </div>
                            <div class="mt-3 flex items-center justify-between gap-2 border-t border-slate-200/70 pt-3">
                                <div class="min-w-0">
                                    <span
                                        class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Referensi</span>
                                    <span id="detailReferensi"
                                        class="block truncate font-mono text-xs font-semibold text-slate-800">-</span>
                                </div>
                                <button type="button" id="copyRefBtn"
                                    class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                    <i id="copyRefIcon" class="ri-file-copy-line"></i>
                                    <span id="copyRefLabel">Salin</span>
                                </button>
                            </div>
                        </div>

                        {{-- Rincian --}}
                        <div class="rounded-2xl border border-slate-200/80 bg-white">
                            <div
                                class="border-b border-slate-100 px-4 py-2.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Rincian Transaksi
                            </div>
                            <dl class="divide-y divide-slate-100 px-4 text-sm">
                                <div class="flex items-center justify-between gap-4 py-3">
                                    <dt class="text-slate-500">Billing / Pelanggan</dt>
                                    <dd id="detailBilling" class="text-right font-medium text-slate-900">-</dd>
                                </div>
                                <div class="flex items-center justify-between gap-4 py-3">
                                    <dt class="text-slate-500">Metode Pembayaran</dt>
                                    <dd id="detailMethod" class="text-right font-medium text-slate-900">-</dd>
                                </div>
                                <div class="flex items-center justify-between gap-4 py-3">
                                    <dt class="text-slate-500">Biaya Admin</dt>
                                    <dd id="detailAdmin" class="text-right font-medium text-slate-900 tabular-nums">-</dd>
                                </div>
                                <div class="flex items-center justify-between gap-4 py-3">
                                    <dt class="text-slate-500">Tanggal Pembayaran</dt>
                                    <dd id="detailTanggalPembayaran"
                                        class="text-right font-medium text-slate-900 tabular-nums">-</dd>
                                </div>
                                <div class="flex items-center justify-between gap-4 py-3">
                                    <dt class="text-slate-500">ID Transaksi</dt>
                                    <dd id="detailId"
                                        class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-xs text-slate-600">-</dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>

                {{-- Footer --}}
                <div
                    class="flex items-center justify-between gap-3 border-t border-slate-200/80 bg-slate-50/70 px-6 py-3.5">
                    <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                        <i class="ri-printer-line text-sm"></i> Cetak
                    </button>
                    <button type="button" data-close-drawer
                        class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-slate-800">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        (() => {
            const indexUrl = "{{ route('admin.transaction.index') }}";
            const detailUrl = "{{ url('admin/transactions') }}";
            const perPage = 10;

            const bodyEl = document.getElementById('txBody');
            const searchEl = document.getElementById('txSearch');
            const refreshBtn = document.getElementById('txRefresh');
            const refreshIcon = document.getElementById('txRefreshIcon');
            const badgeEl = document.getElementById('txBadge');
            const infoEl = document.getElementById('txInfo');
            const pagerEl = document.getElementById('txPager');

            const drawer = {
                root: document.getElementById('txDetailDrawer'),
                backdrop: document.querySelector('#txDetailDrawer [data-close-drawer]'),
                panel: document.getElementById('txDetailPanel'),
                loading: document.getElementById('detailLoading'),
                error: document.getElementById('detailError'),
                errorText: document.getElementById('detailErrorText'),
                retryBtn: document.getElementById('detailRetryBtn'),
                content: document.getElementById('detailContent'),
                copyBtn: document.getElementById('copyRefBtn'),
                copyIcon: document.getElementById('copyRefIcon'),
                copyLabel: document.getElementById('copyRefLabel'),
                id: document.getElementById('detailId'),
                ref: document.getElementById('detailReferensi'),
                billing: document.getElementById('detailBilling'),
                date: document.getElementById('detailTanggalPembayaran'),
                method: document.getElementById('detailMethod'),
                admin: document.getElementById('detailAdmin'),
                total: document.getElementById('detailTotal'),
                statusBadge: document.getElementById('detailStatusBadge'),
            };

            const statusStyles = {
                paid: 'tx-badge-success',
                success: 'tx-badge-success',
                berhasil: 'tx-badge-success',
                settlement: 'tx-badge-success',
                pending: 'tx-badge-pending',
                unpaid: 'tx-badge-pending',
                menunggu: 'tx-badge-pending',
                failed: 'tx-badge-failed',
                expired: 'tx-badge-failed',
                cancel: 'tx-badge-failed',
                canceled: 'tx-badge-failed',
                gagal: 'tx-badge-failed',
            };

            let page = 1;
            let timer = null;
            let activeDetailId = null;
            let closeTimer = null;

            const esc = (v) => {
                const div = document.createElement('div');
                div.textContent = v == null ? '' : String(v);
                return div.innerHTML;
            };

            const normalizeStatus = (status) => String(status || '').replace(/<[^>]*>/g, '').trim();

            const renderStatus = (status) => {
                const label = normalizeStatus(status);
                const cls = statusStyles[label.toLowerCase()] || 'tx-badge-info';
                return `<span class="tx-badge ${cls}">${esc((label || '-').toUpperCase())}</span>`;
            };

            const renderEmpty = (text, isError = false) => {
                bodyEl.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center ${isError ? 'font-medium text-rose-600' : 'text-slate-400'}">
                            ${esc(text)}
                        </td>
                    </tr>`;
            };

            const renderRows = (rows) => {
                if (!rows.length) {
                    renderEmpty('Tidak ada data transaksi.');
                    return;
                }

                bodyEl.innerHTML = rows.map((r) => `
                    <tr class="group transition-colors even:bg-slate-50/40 hover:bg-blue-50/40">
                        <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-900 tabular-nums">${esc(r.tanggal_pembayaran || '-')}</td>
                        <td class="whitespace-nowrap px-5 py-3.5">
                            <span class="rounded-md bg-slate-100 px-2 py-1 font-mono text-xs text-slate-700 group-hover:bg-white">${esc(r.references || '-')}</span>
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-slate-700">${esc(r.billings || '-')}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums text-slate-600">${esc(r.fee_admin || '-')}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right font-semibold text-slate-900 tabular-nums">${esc(r.total || '-')}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-center">${renderStatus(r.status)}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-center">
                            <button
                                type="button"
                                data-detail-id="${esc(r.id || '')}"
                                class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700"
                            >
                                <i class="ri-eye-line"></i> Detail
                            </button>
                        </td>
                    </tr>
                `).join('');
            };

            const renderPager = (filtered, start) => {
                const totalPages = Math.max(1, Math.ceil(filtered / perPage));
                const current = Math.min(Math.floor(start / perPage) + 1, totalPages);

                if (filtered <= perPage) {
                    pagerEl.innerHTML = '';
                    return;
                }

                const cls =
                    'rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40';
                pagerEl.innerHTML = `
                    <button type="button" data-page="${current - 1}" ${current <= 1 ? 'disabled' : ''} class="${cls}">Prev</button>
                    <span class="px-2.5 font-semibold text-slate-700 tabular-nums">${current} / ${totalPages}</span>
                    <button type="button" data-page="${current + 1}" ${current >= totalPages ? 'disabled' : ''} class="${cls}">Next</button>
                `;
            };

            const fetchJson = async (url) => {
                const res = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        Accept: 'application/json'
                    },
                });
                if (!res.ok) throw new Error(`HTTP ${res.status}`);
                return res.json();
            };

            const load = async () => {
                const start = (page - 1) * perPage;
                const url = new URL(indexUrl, window.location.origin);
                url.searchParams.set('start', start);
                url.searchParams.set('length', perPage);
                url.searchParams.set('search[value]', (searchEl ? searchEl.value : '').trim());

                if (refreshIcon) refreshIcon.classList.add('animate-spin');

                try {
                    const json = await fetchJson(url.toString());
                    const rows = Array.isArray(json.data) ? json.data : [];
                    const total = Number(json.recordsTotal ?? json.total ?? rows.length);
                    const filtered = Number(json.recordsFiltered ?? total);

                    renderRows(rows);
                    renderPager(filtered, start);

                    badgeEl.textContent = `${filtered} data`;
                    const from = filtered ? start + 1 : 0;
                    const to = Math.min(start + rows.length, filtered);
                    infoEl.textContent =
                        `Menampilkan ${from}-${to} dari ${filtered} transaksi (Total: ${total})`;
                } catch (err) {
                    console.error(err);
                    renderEmpty('Gagal memuat data transaksi.', true);
                } finally {
                    if (refreshIcon) refreshIcon.classList.remove('animate-spin');
                }
            };

            const setDrawerState = (state, message = '') => {
                drawer.loading?.classList.toggle('hidden', state !== 'loading');
                drawer.error?.classList.toggle('hidden', state !== 'error');
                drawer.content?.classList.toggle('hidden', state !== 'ready');

                if (state === 'error' && drawer.errorText) {
                    drawer.errorText.textContent = message || 'Tidak dapat mengambil detail transaksi.';
                }
            };

            const openDrawer = () => {
                if (!drawer.root || !drawer.panel) return;
                clearTimeout(closeTimer);
                drawer.root.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');

                requestAnimationFrame(() => {
                    drawer.backdrop?.classList.remove('opacity-0');
                    drawer.backdrop?.classList.add('opacity-100');
                    drawer.panel.classList.remove('translate-x-full');
                    drawer.panel.classList.add('translate-x-0');
                });
            };

            const closeDrawer = () => {
                if (!drawer.root || !drawer.panel) return;
                drawer.backdrop?.classList.remove('opacity-100');
                drawer.backdrop?.classList.add('opacity-0');
                drawer.panel.classList.remove('translate-x-0');
                drawer.panel.classList.add('translate-x-full');

                closeTimer = setTimeout(() => {
                    drawer.root.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                }, 200);
            };

            const applyDrawerStatus = (status) => {
                if (!drawer.statusBadge) return;
                const label = normalizeStatus(status);
                const cls = statusStyles[label.toLowerCase()] || 'tx-badge-info';
                drawer.statusBadge.className = `tx-badge ${cls}`;
                drawer.statusBadge.textContent = (label || '-').toUpperCase();
            };

            const detail = async (id) => {
                if (!id) return;
                activeDetailId = id;

                setDrawerState('loading');
                openDrawer();

                try {
                    const result = await fetchJson(`${detailUrl}/${encodeURIComponent(id)}`);
                    const data = result.data || {};

                    const billingName =
                        data.billing_name || [data.billing_first_name, data.billing_last_name].filter(Boolean)
                        .join(' ') ||
                        '-';

                    if (drawer.id) drawer.id.textContent = data.id ?? id;
                    if (drawer.ref) drawer.ref.textContent = data.payment_references || '-';
                    if (drawer.billing) drawer.billing.textContent = billingName;
                    if (drawer.date) drawer.date.textContent = data.payment_date || '-';
                    if (drawer.method) drawer.method.textContent = data.payment_method || '-';
                    if (drawer.admin) drawer.admin.textContent = data.fee_admin || '-';
                    if (drawer.total) drawer.total.textContent = data.total || '-';
                    applyDrawerStatus(data.payment_status || data.status);

                    setDrawerState('ready');
                } catch (err) {
                    console.error(err);
                    setDrawerState('error', 'Tidak dapat mengambil detail transaksi.');
                }
            };

            if (refreshBtn) refreshBtn.addEventListener('click', load);
            if (searchEl) {
                searchEl.addEventListener('input', () => {
                    clearTimeout(timer);
                    timer = setTimeout(() => {
                        page = 1;
                        load();
                    }, 300);
                });
            }
            if (pagerEl) {
                pagerEl.addEventListener('click', (e) => {
                    const btn = e.target.closest('button[data-page]');
                    if (!btn || btn.disabled) return;
                    page = Number(btn.dataset.page);
                    load();
                });
            }
            if (bodyEl) {
                bodyEl.addEventListener('click', (e) => {
                    const btn = e.target.closest('[data-detail-id]');
                    if (btn) detail(btn.dataset.detailId);
                });
            }

            drawer.retryBtn?.addEventListener('click', () => {
                if (activeDetailId) detail(activeDetailId);
            });

            drawer.copyBtn?.addEventListener('click', async () => {
                const text = drawer.ref?.textContent?.trim();
                if (!text || text === '-') return;

                try {
                    await navigator.clipboard.writeText(text);
                    if (drawer.copyIcon) drawer.copyIcon.className = 'ri-check-line text-emerald-600';
                    if (drawer.copyLabel) drawer.copyLabel.textContent = 'Tersalin';
                    setTimeout(() => {
                        if (drawer.copyIcon) drawer.copyIcon.className = 'ri-file-copy-line';
                        if (drawer.copyLabel) drawer.copyLabel.textContent = 'Salin';
                    }, 1600);
                } catch {
                    // Fallback diabaikan jika clipboard tidak diizinkan
                }
            });

            drawer.root?.addEventListener('click', (e) => {
                if (e.target.closest('[data-close-drawer]')) closeDrawer();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && drawer.root && !drawer.root.classList.contains('hidden')) {
                    closeDrawer();
                }
            });

            window.reload = load;
            window.detail = detail;
            load();
        })();
    </script>
@endsection
