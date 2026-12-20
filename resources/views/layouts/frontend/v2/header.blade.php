<header
    class="sticky top-0 z-40 border-b border-slate-200/70 dark:border-slate-800/70 bg-white/80 dark:bg-slate-950/80 backdrop-blur-xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">
            <!-- Brand Logo -->
            <a href="#beranda" class="flex items-center gap-2.5 shrink-0">
                <div
                    class="w-9 h-9 rounded-xl bg-gradient-to-br from-brand-600 to-violet-600 flex items-center justify-center text-white shadow-md shadow-brand-600/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 18l6-6-6-6M8 6l-6 6 6 6" />
                    </svg>
                </div>
                <span class="text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    Digi<span class="text-brand-600 dark:text-brand-500">Codein</span>
                </span>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden md:flex items-center gap-1">
                <a href="#beranda"
                    class="px-3.5 py-2 rounded-lg text-sm font-medium text-brand-600 dark:text-brand-400 bg-brand-50 dark:bg-brand-900/30">
                    Beranda
                </a>
                <a href="#webapps"
                    class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/70 transition-colors">
                    Web/Apps
                </a>
            </nav>

            <!-- Search Bar (Desktop) -->
            <div class="hidden sm:flex flex-1 max-w-md relative">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                </svg>
                <input id="search-input" type="text" placeholder="Cari template atau source code..."
                    class="w-full pl-10 pr-14 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:bg-white dark:focus:bg-slate-900 transition-all" />
                <kbd
                    class="absolute right-3 top-1/2 -translate-y-1/2 px-1.5 py-0.5 text-[11px] font-semibold text-slate-400 border border-slate-300 dark:border-slate-700 rounded-md bg-white dark:bg-slate-800">
                    esc
                </kbd>
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-2 shrink-0">
                <!-- Cart Button -->
                <button id="cart-btn" type="button" onclick="openCartModal()" aria-label="Keranjang Belanja"
                    class="relative p-2.5 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span id="cart-badge"
                        class="hidden absolute top-1 right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center shadow-sm">0</span>
                </button>

                <!-- Dark Mode Toggle -->
                <button id="theme-toggle" type="button" aria-label="Ganti tema"
                    class="p-2.5 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                    <svg id="icon-sun" class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg id="icon-moon" class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                    </svg>
                </button>

                <!-- Auth Buttons (Desktop) -->
                <div class="hidden sm:flex items-center gap-2">
                    <button onclick="openAuthModal('Masuk')"
                        class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        Masuk
                    </button>
                    <button onclick="openAuthModal('Daftar')"
                        class="px-4 py-2 rounded-xl text-sm font-semibold text-white bg-brand-600 hover:bg-brand-700 shadow-sm shadow-brand-600/25 transition-all">
                        Daftar
                    </button>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" type="button" aria-label="Menu"
                    class="md:hidden p-2.5 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Menu -->
        <div id="mobile-menu"
            class="hidden md:hidden pb-4 space-y-3 border-t border-slate-200 dark:border-slate-800 pt-3">
            <div class="relative">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none"
                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                </svg>
                <input id="search-input-mobile" type="text" placeholder="Cari template..."
                    class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-100 dark:bg-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500" />
            </div>
            <div class="flex flex-col gap-1">
                <a href="#beranda"
                    class="px-3 py-2 rounded-lg text-sm font-medium text-brand-600 bg-brand-50 dark:bg-brand-900/30 dark:text-brand-400">Beranda</a>
                <a href="#webapps"
                    class="px-3 py-2 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">Web/Apps</a>
            </div>
            <div class="grid grid-cols-2 gap-2 pt-1">
                <button onclick="openAuthModal('Masuk')"
                    class="w-full py-2 rounded-xl text-sm font-semibold border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-200">Masuk</button>
                <button onclick="openAuthModal('Daftar')"
                    class="w-full py-2 rounded-xl text-sm font-semibold bg-brand-600 text-white">Daftar</button>
            </div>
        </div>
    </div>
</header>
