<aside id="sidenav"
    class="fixed lg:sticky top-0 left-0 z-50 h-screen w-[264px] shrink-0 flex flex-col bg-white dark:bg-slate-900 border-r border-slate-200/70 dark:border-slate-800/80 -translate-x-full lg:translate-x-0 transition-transform duration-200">
    <!-- Sidebar Brand Slot (sejajar tinggi header 72px) -->
    <div
        class="h-[72px] px-5 flex items-center justify-between border-b border-slate-200/70 dark:border-slate-800/80 shrink-0">
        <a href="https://devdigi.plesiranindonesia.com/admin/home" class="flex items-center gap-2.5 min-w-0">
            <img src="https://devdigi.plesiranindonesia.com/logo/LogoDigiCodein.png" alt="DigiCodein"
                class="h-9 w-auto object-contain">
        </a>
        <button type="button" id="sidebar-close" class="lg:hidden icon-btn h-9 w-9" aria-label="Tutup menu">
            <i class="ri-close-line text-xl"></i>
        </button>
    </div>

    <!-- Sidebar Navigation -->
    <div class="flex-1 overflow-y-auto p-4">
        <nav class="space-y-0.5">
            <a href="https://devdigi.plesiranindonesia.com/admin/home" class="nav-item is-active">
                <span class="flex items-center gap-3"><i class="ri-home-5-line text-lg"></i> Beranda</span>
                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-white/20 text-white">5</span>
            </a>
            <a href="https://devdigi.plesiranindonesia.com/admin/transactions" class="nav-item">
                <span class="flex items-center gap-3"><i class="ri-exchange-dollar-line text-lg"></i>
                    Transaksi</span>
            </a>
            <a href="https://devdigi.plesiranindonesia.com/admin/orders" class="nav-item">
                <span class="flex items-center gap-3"><i class="ri-shopping-cart-2-line text-lg"></i>
                    Orders</span>
            </a>

            <div class="nav-section">Produk</div>
            <a href="https://devdigi.plesiranindonesia.com/admin/product_category" class="nav-item">
                <span class="flex items-center gap-3"><i class="ri-folder-3-line text-lg"></i> Kategori
                    Produk</span>
            </a>
            <a href="https://devdigi.plesiranindonesia.com/admin/products" class="nav-item">
                <span class="flex items-center gap-3"><i class="ri-box-3-line text-lg"></i> Produk</span>
            </a>

            <div class="nav-section">User Manajemen</div>
            <a href="https://devdigi.plesiranindonesia.com/admin/users" class="nav-item">
                <span class="flex items-center gap-3"><i class="ri-group-line text-lg"></i> Pengguna</span>
            </a>
            <a href="https://devdigi.plesiranindonesia.com/admin/roles" class="nav-item">
                <span class="flex items-center gap-3"><i class="ri-shield-user-line text-lg"></i> Akses
                    User</span>
            </a>
            <a href="https://devdigi.plesiranindonesia.com/admin/permissions" class="nav-item">
                <span class="flex items-center gap-3"><i class="ri-key-2-line text-lg"></i> Permissions</span>
            </a>

            <div class="nav-section">Pengaturan</div>
            <a href="https://devdigi.plesiranindonesia.com/admin/sliders" class="nav-item">
                <span class="flex items-center gap-3"><i class="ri-image-2-line text-lg"></i> Sliders</span>
            </a>
            <a href="https://devdigi.plesiranindonesia.com/admin/home#" class="nav-item">
                <span class="flex items-center gap-3"><i class="ri-sparkling-2-line text-lg"></i> Fiturs</span>
            </a>
        </nav>
    </div>
</aside>
