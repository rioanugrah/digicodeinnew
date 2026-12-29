@extends('layouts.mikrotik.admin.app')
@section('title', 'Dashboard')
@section('content')
    <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm text-slate-500">Ringkasan operasional jaringan Anda.</p>
            <h2 class="mt-1 text-2xl font-bold">Selamat datang 👋</h2>
        </div><a href="{{ route('vouchers.index') }}"
            class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white">+ Generate Voucher</a>
    </div>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([['Total Voucher', $stats['total'], 'Seluruh voucher', 'bg-indigo-50 text-indigo-700'], ['Tersinkron', $stats['synced'], 'Tersimpan di MikroTik', 'bg-emerald-50 text-emerald-700'], ['Terjual / Terpakai', $stats['sold'], 'Voucher digunakan', 'bg-amber-50 text-amber-700'], ['Profil Aktif', $stats['profiles'], 'Paket tersedia', 'bg-sky-50 text-sky-700']] as [$label, $value, $hint, $style])
            <div class="rounded-2xl border bg-white p-5 shadow-sm"><span
                    class="text-sm text-slate-500">{{ $label }}</span>
                <div class="mt-3 text-3xl font-bold">{{ number_format($value) }}</div>
                <p class="mt-1 text-xs text-slate-400">{{ $hint }}</p>
            </div>
        @endforeach
    </div>
    <div class="mt-7 overflow-hidden rounded-2xl border bg-white">
        <div class="border-b px-5 py-4 font-bold">Voucher terbaru</div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-5 py-3">Username</th>
                        <th class="px-5 py-3">Jenis</th>
                        <th class="px-5 py-3">Profil</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($recentVouchers as $v)
                        <tr>
                            <td class="px-5 py-3 font-semibold">{{ $v->username }}</td>
                            <td class="px-5 py-3">{{ strtoupper($v->type) }}</td>
                            <td class="px-5 py-3">{{ $v->profile?->name }}</td>
                            <td class="px-5 py-3">{{ $v->status }}</td>
                    </tr>@empty<tr>
                            <td colspan="4" class="p-6 text-center text-slate-400">Belum ada voucher.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
</div>
@endsection
