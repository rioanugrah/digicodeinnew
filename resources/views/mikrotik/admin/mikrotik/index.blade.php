@extends('layouts.mikrotik.admin.app')
@section('title', 'MikroTik')
@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-bold">Koneksi Router</h2>
        <p class="text-sm text-slate-500">Status router dan sesi aktif.</p>
    </div>
    <div class="rounded-2xl border bg-white p-6">
        <p class="text-sm text-slate-500">Router utama</p>
        <h3 class="mt-1 text-xl font-bold">{{ $config['host'] }}:{{ $config['port'] }}</h3><span
            class="mt-3 inline-block rounded-full px-3 py-1 text-xs font-bold {{ $connection['connected'] ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ $connection['connected'] ? 'Terhubung' : 'Terputus' }}</span>
        <p class="mt-3 text-sm">
            {{ $connection['connected'] ? 'Identity: ' . $connection['identity'] : $connection['message'] }}</p>
    </div>
    <div class="mt-5 grid gap-4 md:grid-cols-2">
        @foreach ([['Hotspot Active', $active['hotspot']], ['PPPoE Active', $active['pppoe']]] as [$label, $rows])
            <div class="rounded-2xl border bg-white p-5">
                <h3 class="mb-3 font-bold">{{ $label }} ({{ count($rows) }})</h3>
                @forelse(array_slice($rows,0,12) as $u)
                    <div class="flex justify-between border-t py-2 text-sm">
                        <span>{{ $u['user'] ?? ($u['name'] ?? '-') }}</span><span
                            class="text-xs text-slate-400">{{ $u['address'] ?? ($u['callerid'] ?? '-') }}</span>
                </div>@empty<p class="text-sm text-slate-400">Tidak ada pengguna aktif.</p>
                @endforelse
            </div>
        @endforeach
</div>@endsection
