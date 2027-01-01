@extends('layouts.mikrotik.admin.app')
@section('title', 'Voucher')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900">Manajemen Voucher</h2>
            <p class="text-sm text-slate-500">Generate akun Hotspot dan PPPoE serta pantau status sinkronisasi router.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            {{-- Toggle View Card / Table --}}
            <div class="inline-flex rounded-xl border border-slate-200 bg-slate-100 p-1">
                <button
                    type="button"
                    id="btn-view-table"
                    onclick="setVoucherViewMode('table')"
                    class="rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-slate-900 shadow-sm transition"
                >
                    Tabel
                </button>
                <button
                    type="button"
                    id="btn-view-cards"
                    onclick="setVoucherViewMode('cards')"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:text-slate-900"
                >
                    Card
                </button>
            </div>

            <button
                type="button"
                onclick="openGenerateModal()"
                class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
            >
                + Generate Voucher
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Filter & Pencarian --}}
    <form
        method="GET"
        action="{{ url()->current() }}"
        class="mb-5 flex flex-wrap items-center gap-2.5 rounded-2xl border border-slate-200/90 bg-white p-4 shadow-sm"
    >
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari username..."
            class="min-w-[200px] flex-1 rounded-xl border border-slate-200 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none"
        >

        <select
            name="type"
            class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none"
        >
            <option value="" @selected(request('type') === null || request('type') === '')>Semua jenis</option>
            <option value="hotspot" @selected(request('type') === 'hotspot')>Hotspot</option>
            <option value="pppoe" @selected(request('type') === 'pppoe')>PPPoE</option>
        </select>

        <button
            type="submit"
            class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800"
        >
            Filter
        </button>

        @if (request()->filled('search') || request()->filled('type'))
            <a
                href="{{ url()->current() }}"
                class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50"
            >
                Reset
            </a>
        @endif
    </form>

    {{-- TAMPILAN TABEL --}}
    <div id="view-table" class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50/90 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Username</th>
                        <th class="px-4 py-3.5">Jenis</th>
                        <th class="px-4 py-3.5">Profil</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Tanggal Buat</th>
                        <th class="px-4 py-3.5">Tanggal Update</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($vouchers as $v)
                        @php
                            $isHotspot = $v->type === 'hotspot';
                            $statusConfig = match ($v->status) {
                                'synced' => ['bg' => 'bg-emerald-50 text-emerald-700 ring-emerald-200/70', 'dot' => 'bg-emerald-500'],
                                'failed' => ['bg' => 'bg-rose-50 text-rose-700 ring-rose-200/70', 'dot' => 'bg-rose-500'],
                                default => ['bg' => 'bg-amber-50 text-amber-700 ring-amber-200/70', 'dot' => 'bg-amber-500'],
                            };
                        @endphp
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-3.5">
                                <div class="inline-flex items-center gap-2">
                                    <span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-900">
                                        {{ $v->username }}
                                    </span>
                                    <button
                                        type="button"
                                        onclick="copyUsername(@js($v->username), this)"
                                        class="rounded-md px-1.5 py-0.5 text-[11px] font-medium text-slate-500 transition hover:bg-slate-100 hover:text-slate-800"
                                        title="Salin username"
                                    >
                                        Copy
                                    </button>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase ring-1 {{ $isHotspot ? 'bg-amber-50 text-amber-700 ring-amber-200/70' : 'bg-sky-50 text-sky-700 ring-sky-200/70' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $isHotspot ? 'bg-amber-500' : 'bg-sky-500' }}"></span>
                                    {{ $v->type }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-medium text-slate-700">
                                {{ $v->profile?->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold capitalize ring-1 {{ $statusConfig['bg'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $statusConfig['dot'] }}"></span>
                                    {{ $v->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold capitalize">
                                    <span class="h-1.5 w-1.5 rounded-full"></span>
                                    {{ $v->created_at }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold capitalize">
                                    <span class="h-1.5 w-1.5 rounded-full"></span>
                                    {{ $v->updated_at }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    @if ($v->status !== 'synced')
                                        <form method="POST" action="{{ route('mikrotik.vouchers.sync', $v) }}" class="inline">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100"
                                            >
                                                Sync
                                            </button>
                                        </form>
                                    @endif

                                    <form
                                        method="POST"
                                        action="{{ route('mikrotik.vouchers.destroy', $v) }}"
                                        class="inline"
                                        onsubmit="return confirm('Hapus voucher {{ addslashes($v->username) }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="rounded-lg px-2.5 py-1 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 hover:text-rose-700"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-400">
                                Belum ada voucher yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- TAMPILAN CARD --}}
    <div id="view-cards" class="hidden grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($vouchers as $v)
            @php
                $isHotspot = $v->type === 'hotspot';
                $statusConfig = match ($v->status) {
                    'synced' => ['bg' => 'bg-emerald-50 text-emerald-700 ring-emerald-200/70', 'dot' => 'bg-emerald-500'],
                    'failed' => ['bg' => 'bg-rose-50 text-rose-700 ring-rose-200/70', 'dot' => 'bg-rose-500'],
                    default => ['bg' => 'bg-amber-50 text-amber-700 ring-amber-200/70', 'dot' => 'bg-amber-500'],
                };
            @endphp
            <div class="group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm transition duration-150 hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase ring-1 {{ $isHotspot ? 'bg-amber-50 text-amber-700 ring-amber-200/70' : 'bg-sky-50 text-sky-700 ring-sky-200/70' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $isHotspot ? 'bg-amber-500' : 'bg-sky-500' }}"></span>
                            {{ $v->type }}
                        </span>

                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold capitalize ring-1 {{ $statusConfig['bg'] }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $statusConfig['dot'] }}"></span>
                            {{ $v->status }}
                        </span>
                    </div>

                    <div class="mt-4 flex items-center justify-between gap-2 rounded-xl border border-dashed border-slate-200 bg-slate-50/80 px-3.5 py-2.5">
                        <span class="truncate font-mono text-sm font-bold text-slate-900">
                            {{ $v->username }}
                        </span>
                        <button
                            type="button"
                            onclick="copyUsername(@js($v->username), this)"
                            class="shrink-0 rounded-lg bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 shadow-sm ring-1 ring-slate-200 transition hover:bg-indigo-50 hover:text-indigo-700 hover:ring-indigo-200"
                        >
                            Copy
                        </button>
                    </div>

                    <div class="mt-3 flex items-center justify-between text-xs text-slate-500">
                        <span>Profil Paket</span>
                        <span class="font-semibold text-slate-800">{{ $v->profile?->name ?? '-' }}</span>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-end gap-2 border-t border-slate-100 pt-3.5">
                    @if ($v->status !== 'synced')
                        <form method="POST" action="{{ route('mikrotik.vouchers.sync', $v) }}" class="inline">
                            @csrf
                            <button
                                type="submit"
                                class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100"
                            >
                                Sync Router
                            </button>
                        </form>
                    @endif

                    <form
                        method="POST"
                        action="{{ route('mikrotik.vouchers.destroy', $v) }}"
                        class="inline"
                        onsubmit="return confirm('Hapus voucher {{ addslashes($v->username) }}?')"
                    >
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 hover:text-rose-700"
                        >
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <p class="text-sm font-medium text-slate-600">Belum ada voucher yang sesuai filter.</p>
                <p class="mt-1 text-xs text-slate-400">Klik tombol "+ Generate Voucher" untuk membuat batch akun baru.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $vouchers->withQueryString()->links() }}
    </div>

    {{-- Modal Generate Voucher --}}
    <div
        id="generate"
        onclick="if (event.target === this) closeGenerateModal()"
        class="{{ $errors->any() ? '' : 'hidden ' }}fixed inset-0 z-50 overflow-y-auto bg-slate-950/50 p-4 backdrop-blur-[1px]"
        role="dialog"
        aria-modal="true"
        aria-labelledby="generate-modal-title"
    >
        <div class="mx-auto mt-14 max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
            <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 id="generate-modal-title" class="text-base font-bold text-slate-900">Generate voucher</h3>
                    <p class="text-xs text-slate-500">Buat batch akun baru sesuai profil paket.</p>
                </div>
                <button
                    type="button"
                    onclick="closeGenerateModal()"
                    class="rounded-lg px-2 py-1 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                    aria-label="Tutup modal"
                >
                    ✕
                </button>
            </div>

            <form method="POST" action="{{ route('mikrotik.vouchers.store') }}" class="grid gap-3.5 sm:grid-cols-2">
                @csrf

                <label class="text-sm font-medium text-slate-700 sm:col-span-2">
                    Profil
                    <select
                        name="voucher_profile_id"
                        required
                        class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none"
                    >
                        @foreach ($profiles as $p)
                            <option value="{{ $p->id }}" @selected((string) old('voucher_profile_id') === (string) $p->id)>
                                {{ $p->name }} ({{ strtoupper($p->type) }})
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="text-sm font-medium text-slate-700">
                    Jumlah
                    <input
                        type="number"
                        name="quantity"
                        value="{{ old('quantity', 10) }}"
                        min="1"
                        max="500"
                        required
                        class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none"
                    >
                </label>

                <label class="text-sm font-medium text-slate-700">
                    Prefix
                    <input
                        type="text"
                        name="prefix"
                        value="{{ old('prefix', 'WIFI') }}"
                        maxlength="16"
                        class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none"
                    >
                </label>

                <label class="text-sm font-medium text-slate-700">
                    Panjang password
                    <input
                        type="number"
                        name="password_length"
                        value="{{ old('password_length', 6) }}"
                        min="4"
                        max="16"
                        required
                        class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none"
                    >
                </label>

                <label class="flex items-center gap-2.5 pt-5 text-sm font-medium text-slate-700">
                    <input
                        type="checkbox"
                        name="sync_now"
                        value="1"
                        @checked(old('sync_now', '1'))
                        class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                    >
                    Sinkron langsung
                </label>

                <div class="mt-2 flex justify-end gap-2 sm:col-span-2">
                    <button
                        type="button"
                        onclick="closeGenerateModal()"
                        class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                    >
                        Generate sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const VOUCHER_VIEW_KEY = 'mikrotik_vouchers_view_mode';

        function openGenerateModal() {
            document.getElementById('generate').classList.remove('hidden');
        }

        function closeGenerateModal() {
            document.getElementById('generate').classList.add('hidden');
        }

        function setVoucherViewMode(mode) {
            const table = document.getElementById('view-table');
            const cards = document.getElementById('view-cards');
            const btnTable = document.getElementById('btn-view-table');
            const btnCards = document.getElementById('btn-view-cards');

            const isCards = mode === 'cards';
            table.classList.toggle('hidden', isCards);
            cards.classList.toggle('hidden', !isCards);

            btnTable.className = isCards
                ? 'rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:text-slate-900'
                : 'rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-slate-900 shadow-sm transition';

            btnCards.className = isCards
                ? 'rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-slate-900 shadow-sm transition'
                : 'rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:text-slate-900';

            try {
                localStorage.setItem(VOUCHER_VIEW_KEY, mode);
            } catch (_) {}
        }

        function copyUsername(username, btn) {
            if (!navigator.clipboard) return;
            navigator.clipboard.writeText(username).then(() => {
                const prev = btn.textContent;
                btn.textContent = 'Tersalin';
                setTimeout(() => { btn.textContent = prev; }, 1200);
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeGenerateModal();
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            let saved = 'table';
            try {
                saved = localStorage.getItem(VOUCHER_VIEW_KEY) || 'table';
            } catch (_) {}
            setVoucherViewMode(saved);
        });
    </script>
@endsection