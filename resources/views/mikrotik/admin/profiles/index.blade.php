@extends('layouts.mikrotik.admin.app')
@section('title', 'Profil Paket')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900">Profil Paket</h2>
            <p class="text-sm text-slate-500">Kelola paket Hotspot dan PPPoE untuk sinkronisasi MikroTik.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            {{-- Toggle View Card / Table --}}
            <div class="inline-flex rounded-xl border border-slate-200 bg-slate-100 p-1">
                <button
                    type="button"
                    id="btn-view-cards"
                    onclick="setViewMode('cards')"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-700 transition"
                >
                    Card
                </button>
                <button
                    type="button"
                    id="btn-view-table"
                    onclick="setViewMode('table')"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition"
                >
                    Tabel
                </button>
            </div>

            <button
                type="button"
                onclick="toggleProfileForm()"
                class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
            >
                <span>+ Tambah Profil</span>
            </button>
        </div>
    </div>

    {{-- Ringkasan singkat & Filter --}}
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2" id="type-filters">
            <button
                type="button"
                data-filter="all"
                onclick="setTypeFilter('all')"
                class="filter-btn rounded-full bg-slate-900 px-3.5 py-1.5 text-xs font-semibold text-white transition"
            >
                Semua ({{ $profiles->count() }})
            </button>
            <button
                type="button"
                data-filter="hotspot"
                onclick="setTypeFilter('hotspot')"
                class="filter-btn rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50"
            >
                Hotspot ({{ $profiles->where('type', 'hotspot')->count() }})
            </button>
            <button
                type="button"
                data-filter="pppoe"
                onclick="setTypeFilter('pppoe')"
                class="filter-btn rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50"
            >
                PPPoE ({{ $profiles->where('type', 'pppoe')->count() }})
            </button>
        </div>
    </div>

    {{-- TAMPILAN CARD --}}
    <div id="view-cards" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($profiles as $p)
            @php
                $isHotspot = $p->type === 'hotspot';
            @endphp
            <div
                data-type="{{ $p->type }}"
                class="profile-item group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm transition duration-150 hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md"
            >
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide {{ $isHotspot ? 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/70' : 'bg-sky-50 text-sky-700 ring-1 ring-sky-200/70' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $isHotspot ? 'bg-amber-500' : 'bg-sky-500' }}"></span>
                            {{ $p->type }}
                        </span>
                        <span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] text-slate-600">
                            {{ $p->router_profile }}
                        </span>
                    </div>

                    <h3 class="mt-4 text-base font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">
                        {{ $p->name }}
                    </h3>

                    <div class="mt-3 flex items-baseline justify-between gap-2">
                        <p class="text-2xl font-extrabold tabular-nums text-slate-900">
                            Rp {{ number_format((float) $p->price, 0, ',', '.') }}
                        </p>
                        <span class="text-xs font-medium text-slate-500">
                            {{ $p->duration_minutes ? $p->duration_minutes . ' menit' : 'Unlimited' }}
                        </span>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                        <span class="inline-flex items-center rounded-lg bg-slate-50 px-2.5 py-1 ring-1 ring-slate-200/70">
                            Speed: <strong class="ml-1 font-semibold text-slate-700">{{ $p->speed_label ?: '-' }}</strong>
                        </span>
                    </div>
                </div>

                <form
                    method="POST"
                    action="{{ route('mikrotik.profiles.destroy', $p) }}"
                    class="mt-5 flex items-center justify-end border-t border-slate-100 pt-3.5"
                    onsubmit="return confirm('Hapus profil {{ addslashes($p->name) }}?')"
                >
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 hover:text-rose-700"
                    >
                        Hapus profil
                    </button>
                </form>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <p class="text-sm font-medium text-slate-600">Belum ada profil paket.</p>
                <p class="mt-1 text-xs text-slate-400">Klik tombol "+ Tambah Profil" untuk membuat paket baru.</p>
            </div>
        @endforelse
    </div>

    {{-- TAMPILAN TABEL --}}
    <div id="view-table" class="hidden overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50/90 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Paket</th>
                        <th class="px-4 py-3.5">Tipe</th>
                        <th class="px-4 py-3.5">Router Profile</th>
                        <th class="px-4 py-3.5">Kecepatan</th>
                        <th class="px-4 py-3.5">Durasi</th>
                        <th class="px-4 py-3.5 text-right">Harga</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($profiles as $p)
                        @php
                            $isHotspot = $p->type === 'hotspot';
                        @endphp
                        <tr
                            data-type="{{ $p->type }}"
                            class="profile-item transition hover:bg-slate-50/80"
                        >
                            <td class="px-5 py-3.5 font-semibold text-slate-900">
                                {{ $p->name }}
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase {{ $isHotspot ? 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/70' : 'bg-sky-50 text-sky-700 ring-1 ring-sky-200/70' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $isHotspot ? 'bg-amber-500' : 'bg-sky-500' }}"></span>
                                    {{ $p->type }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs text-slate-600">
                                {{ $p->router_profile }}
                            </td>
                            <td class="px-4 py-3.5 text-slate-600">
                                {{ $p->speed_label ?: '-' }}
                            </td>
                            <td class="px-4 py-3.5 tabular-nums text-slate-600">
                                {{ $p->duration_minutes ? $p->duration_minutes . ' menit' : 'Unlimited' }}
                            </td>
                            <td class="px-4 py-3.5 text-right font-bold tabular-nums text-slate-900">
                                Rp {{ number_format((float) $p->price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <form
                                    method="POST"
                                    action="{{ route('mikrotik.profiles.destroy', $p) }}"
                                    class="inline"
                                    onsubmit="return confirm('Hapus profil {{ addslashes($p->name) }}?')"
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
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-400">
                                Belum ada profil paket.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- FORM TAMBAH PROFIL --}}
    <div
        id="profile-form"
        class="{{ $errors->any() ? '' : 'hidden ' }}mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
    >
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-900">Tambah profil</h3>
                <p class="text-xs text-slate-500">Pastikan nama router profile sudah ada di MikroTik.</p>
            </div>
            <button
                type="button"
                onclick="toggleProfileForm()"
                class="rounded-lg px-2.5 py-1 text-xs font-medium text-slate-500 hover:bg-slate-100 hover:text-slate-700"
            >
                Tutup
            </button>
        </div>

        <form method="POST" action="{{ route('mikrotik.profiles.store') }}" class="grid gap-4 sm:grid-cols-2">
            @csrf

            <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">Nama paket</label>
                <input
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Contoh: Voucher 3 Jam"
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none"
                >
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">Tipe</label>
                <select
                    name="type"
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none"
                >
                    <option value="hotspot" @selected(old('type') === 'hotspot')>Hotspot</option>
                    <option value="pppoe" @selected(old('type') === 'pppoe')>PPPoE</option>
                </select>
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">Router profile</label>
                <input
                    name="router_profile"
                    value="{{ old('router_profile') }}"
                    required
                    placeholder="Nama profile di MikroTik"
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none"
                >
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">Harga (Rp)</label>
                <input
                    name="price"
                    type="number"
                    min="0"
                    step="1"
                    value="{{ old('price') }}"
                    required
                    placeholder="0"
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none"
                >
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">Durasi (menit)</label>
                <input
                    name="duration_minutes"
                    type="number"
                    min="1"
                    step="1"
                    value="{{ old('duration_minutes') }}"
                    placeholder="Kosongkan jika unlimited"
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none"
                >
            </div>

            <div>
                <label class="mb-1 block text-xs font-medium text-slate-600">Kecepatan</label>
                <input
                    name="speed_label"
                    value="{{ old('speed_label') }}"
                    placeholder="Contoh: 10 Mbps"
                    class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none"
                >
            </div>

            <div class="flex justify-end gap-2 sm:col-span-2">
                <button
                    type="button"
                    onclick="toggleProfileForm()"
                    class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                >
                    Simpan
                </button>
            </div>
        </form>
    </div>

    <script>
        const VIEW_STORAGE_KEY = 'mikrotik_profiles_view_mode';

        function toggleProfileForm() {
            const form = document.getElementById('profile-form');
            form.classList.toggle('hidden');
            if (!form.classList.contains('hidden')) {
                form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        function setViewMode(mode) {
            const cards = document.getElementById('view-cards');
            const table = document.getElementById('view-table');
            const btnCards = document.getElementById('btn-view-cards');
            const btnTable = document.getElementById('btn-view-table');

            const isTable = mode === 'table';
            cards.classList.toggle('hidden', isTable);
            table.classList.toggle('hidden', !isTable);

            btnCards.className = isTable
                ? 'rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:text-slate-900'
                : 'rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-slate-900 shadow-sm transition';

            btnTable.className = isTable
                ? 'rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-slate-900 shadow-sm transition'
                : 'rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:text-slate-900';

            try {
                localStorage.setItem(VIEW_STORAGE_KEY, mode);
            } catch (_) {}
        }

        function setTypeFilter(type) {
            document.querySelectorAll('.filter-btn').forEach((btn) => {
                const active = btn.dataset.filter === type;
                btn.className = active
                    ? 'filter-btn rounded-full bg-slate-900 px-3.5 py-1.5 text-xs font-semibold text-white transition'
                    : 'filter-btn rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50';
            });

            document.querySelectorAll('.profile-item').forEach((el) => {
                const match = type === 'all' || el.dataset.type === type;
                el.classList.toggle('hidden', !match);
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            let savedMode = 'cards';
            try {
                savedMode = localStorage.getItem(VIEW_STORAGE_KEY) || 'cards';
            } catch (_) {}
            setViewMode(savedMode);
        });
    </script>
@endsection