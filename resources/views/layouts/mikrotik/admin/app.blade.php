<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · VoucherNet</title>
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-800">
    <div class="min-h-screen lg:flex">
        <aside class="hidden w-64 shrink-0 border-r border-slate-200 bg-white lg:flex lg:flex-col">
            <div class="flex h-16 items-center gap-3 border-b px-6">
                <div class="grid h-9 w-9 place-items-center rounded-xl bg-indigo-600 font-bold text-white">V</div>
                <div>
                    <div class="font-bold">Voucher<span class="text-indigo-600">Net</span></div>
                    <div class="text-xs text-slate-400">MikroTik Manager</div>
                </div>
            </div>
            <nav class="flex-1 space-y-1 px-4 py-6">
                <p class="mb-3 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Workspace</p>
                @foreach (
                [
                    ['Dashboard', route('mikrotik.frontend.index'), '▦'], 
                    ['Voucher', route('mikrotik.vouchers.index'), '▤'], 
                    ['Profil Paket', route('mikrotik.profiles.index'), '◫'], 
                    ['MikroTik', route('mikrotik.index'), '⌁']
                ] as [$label, $url, $icon])
                    <a href="{{ $url }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium {{ request()->url() === $url ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50' }}"><span
                            class="text-lg">{{ $icon }}</span>{{ $label }}</a>
                @endforeach
            </nav>
            <div class="border-t p-4">
                <div class="text-sm font-semibold">{{ auth()->user()->name }}</div>
                <div class="text-xs text-slate-400">Administrator</div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">@csrf<button
                        class="text-xs font-semibold text-rose-600">Keluar</button></form>
            </div>
        </aside>
        <main class="min-w-0 flex-1">
            <header
                class="sticky top-0 z-10 flex h-16 items-center justify-between border-b bg-white/90 px-5 backdrop-blur md:px-8">
                <div>
                    <p class="text-xs text-slate-400">Workspace / @yield('title')</p>
                    <h1 class="font-bold">@yield('title')</h1>
                </div><span class="rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700">● Single
                    Router</span>
            </header>
            <div class="mx-auto max-w-7xl p-5 md:p-8">
                @if (session('success'))
                    <div
                        class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>