<header
    class="sticky top-0 z-30 h-[72px] bg-white/85 dark:bg-slate-900/85 backdrop-blur-xl border-b border-slate-200/70 dark:border-slate-800/80">
    <div class="h-full px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">

        <!-- Left: Mobile Toggle + Search -->
        <div class="flex items-center gap-3 min-w-0">
            <button type="button" id="sidebar-toggle" class="lg:hidden icon-btn shrink-0" aria-label="Buka menu">
                <i class="ri-menu-2-line text-xl"></i>
            </button>

            <button type="button" data-open-search
                class="hidden md:flex items-center gap-3 w-72 xl:w-80 px-3.5 py-2 rounded-xl bg-slate-100/80 dark:bg-slate-800/80 border border-slate-200/60 dark:border-slate-700/60 text-slate-400 text-sm hover:border-brand-500/50 transition">
                <i class="ri-search-2-line text-base text-slate-400"></i>
                <span class="flex-1 text-left">Cari transaksi, produk, user...</span>
                <kbd
                    class="text-[11px] font-semibold px-1.5 py-0.5 rounded-md bg-white dark:bg-slate-900 text-slate-500 border border-slate-200 dark:border-slate-700">⌘K</kbd>
            </button>
        </div>

        <!-- Right: Actions -->
        <div class="flex items-center gap-1.5 shrink-0">
            <button type="button" data-open-search class="md:hidden icon-btn" aria-label="Cari">
                <i class="ri-search-2-line text-xl"></i>
            </button>

            <!-- Notifications -->
            <div class="relative" data-dropdown>
                <button type="button" data-dropdown-toggle class="icon-btn" aria-label="Notifikasi">
                    <i class="ri-notification-3-line text-xl"></i>
                    <span id="noti-badge"
                        class="absolute top-2 right-2.5 h-2 w-2 rounded-full bg-rose-500 ring-2 ring-white dark:ring-slate-900"></span>
                </button>
                <div data-dropdown-menu class="dropdown-panel w-80 sm:w-96">
                    <div
                        class="px-4 py-3.5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <h6 class="text-sm font-bold">Notifikasi</h6>
                            <span id="noti-count"
                                class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-brand-50 text-brand-600 dark:bg-brand-600/20 dark:text-blue-300">3</span>
                        </div>
                        <button type="button" id="clear-notifications"
                            class="text-xs font-semibold text-brand-600 hover:underline">Bersihkan</button>
                    </div>
                    <div id="notification-list"
                        class="divide-y divide-slate-100 dark:divide-slate-800/80 max-h-80 overflow-y-auto">
                        <div class="flex items-start gap-3 px-4 py-3.5 hover:bg-slate-50/80 dark:hover:bg-slate-800/50"
                            data-notif-item>
                            <img src="{{ asset('assets/images/users/avatar-2.jpg') }}"
                                alt="" class="h-10 w-10 rounded-full object-cover shrink-0">
                            <div class="flex-1 min-w-0 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                                <p><span class="font-semibold text-slate-900 dark:text-white">Glady
                                        Haid</span> mengomentari status admin</p>
                                <span class="text-[11px] text-slate-400">25 menit lalu</span>
                            </div>
                            <button type="button" data-dismiss-notif
                                class="text-slate-400 hover:text-rose-500 p-1 rounded-lg" aria-label="Tutup">
                                <i class="ri-close-line text-base"></i>
                            </button>
                        </div>
                        <div class="flex items-start gap-3 px-4 py-3.5 hover:bg-slate-50/80 dark:hover:bg-slate-800/50"
                            data-notif-item>
                            <img src="{{ asset('assets/images/users/avatar-4.jpg') }}"
                                alt="" class="h-10 w-10 rounded-full object-cover shrink-0">
                            <div class="flex-1 min-w-0 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                                <p><span class="font-semibold text-slate-900 dark:text-white">Tommy
                                        Berry</span> mengirim donasi <span
                                        class="text-emerald-600 font-semibold">$100.00</span></p>
                                <span class="text-[11px] text-slate-400">58 menit lalu</span>
                            </div>
                            <button type="button" data-dismiss-notif
                                class="text-slate-400 hover:text-rose-500 p-1 rounded-lg" aria-label="Tutup">
                                <i class="ri-close-line text-base"></i>
                            </button>
                        </div>
                        <div class="flex items-start gap-3 px-4 py-3.5 hover:bg-slate-50/80 dark:hover:bg-slate-800/50"
                            data-notif-item>
                            <span
                                class="h-10 w-10 rounded-full bg-emerald-50 dark:bg-emerald-950 text-emerald-600 inline-flex items-center justify-center shrink-0 text-xl">
                                <iconify-icon icon="solar:wallet-money-bold-duotone"></iconify-icon>
                            </span>
                            <div class="flex-1 min-w-0 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                                <p>Penarikan saldo <span
                                        class="font-semibold text-slate-900 dark:text-white">$500</span>
                                    berhasil</p>
                                <span class="text-[11px] text-slate-400">2 jam lalu</span>
                            </div>
                            <button type="button" data-dismiss-notif
                                class="text-slate-400 hover:text-rose-500 p-1 rounded-lg" aria-label="Tutup">
                                <i class="ri-close-line text-base"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Theme Toggle -->
            <button type="button" id="theme-toggle" class="icon-btn" aria-label="Ganti Tema">
                <i id="theme-icon" class="ri-moon-line text-xl"></i>
            </button>

            <div class="h-6 w-px bg-slate-200 dark:bg-slate-800 mx-1 hidden sm:block"></div>

            <!-- Direct Logout Button on Header -->
            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                class="hidden">
                @csrf
            </form>
            <button type="button" onclick="document.getElementById('logout-form').submit()" title="Keluar"
                aria-label="Keluar"
                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 bg-rose-50/80 hover:bg-rose-100 dark:bg-rose-950/50 dark:text-rose-400 dark:hover:bg-rose-950 transition">
                <i class="ri-logout-box-r-line text-base"></i>
                <span class="hidden sm:inline">Keluar</span>
            </button>

            <!-- User Menu -->
            <div class="relative" data-dropdown>
                <button type="button" data-dropdown-toggle
                    class="flex items-center gap-2.5 pl-1 pr-2.5 py-1 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <img src="{{ asset('assets/images/users/avatar-1.jpg') }}"
                        alt="Administrator" class="h-8 w-8 rounded-full object-cover ring-2 ring-brand-600/20">
                    <div class="hidden lg:block text-left leading-tight">
                        <p class="text-xs font-bold text-slate-900 dark:text-white">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-slate-400">{{ auth()->user()->email }}</p>
                    </div>
                    <i class="ri-arrow-down-s-line hidden lg:block text-slate-400"></i>
                </button>
                <div data-dropdown-menu class="dropdown-panel w-56 p-1.5">
                    <div class="px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800/70 mb-1">
                        <p class="text-[11px] font-semibold text-slate-400">Saldo Wallet</p>
                        <p class="text-sm font-bold text-slate-900 dark:text-white">$89.25k</p>
                    </div>
                    <a href="javascript:void(0);"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm hover:bg-slate-100 dark:hover:bg-slate-800">
                        <i class="ri-account-circle-line text-slate-400"></i> Profil Saya
                    </a>
                    <a href="javascript:void(0);"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm hover:bg-slate-100 dark:hover:bg-slate-800">
                        <i class="ri-settings-3-line text-slate-400"></i> Pengaturan
                    </a>
                    <div class="my-1 border-t border-slate-100 dark:border-slate-800"></div>
                    <button type="button" onclick="document.getElementById('logout-form').submit()"
                        class="flex items-center gap-2.5 w-full px-3 py-2 rounded-xl text-sm font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/50">
                        <i class="ri-logout-box-r-line"></i> Keluar
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>
