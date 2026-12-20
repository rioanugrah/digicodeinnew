<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DigiCodein — Marketplace Template &amp; Source Code</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <!-- Tailwind Custom Config -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            900: '#312e81',
                        },
                    },
                    backgroundImage: {
                        'grid-light': 'radial-gradient(#cbd5e1 1px, transparent 1px)',
                        'grid-dark': 'radial-gradient(#1e293b 1px, transparent 1px)',
                    },
                },
            },
        };
    </script>
    <style>
        .bg-dot-grid {
            background-size: 24px 24px;
        }
    </style>
    @yield('css')
</head>

<body
    class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 font-sans antialiased transition-colors duration-300 bg-grid-light dark:bg-grid-dark bg-dot-grid">

    <!-- Toast Notification (pengganti alert) -->
    <div id="toast"
        class="fixed bottom-5 right-5 z-50 hidden transform transition-all duration-300 translate-y-4 opacity-0">
        <div
            class="flex items-center gap-3 rounded-2xl bg-slate-900/95 dark:bg-white/95 backdrop-blur-md text-white dark:text-slate-900 px-4 py-3 shadow-2xl border border-white/10 dark:border-slate-200 text-sm font-medium">
            <div class="w-6 h-6 rounded-full bg-emerald-500/20 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-emerald-400 dark:text-emerald-600" fill="none" stroke="currentColor"
                    stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <span id="toast-message">Berhasil!</span>
        </div>
    </div>

    <!-- Navbar / Header -->
    @include('layouts.frontend.v2.header')

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    @include('layouts.frontend.v2.footer')

    <!-- Auth Modal (Masuk / Daftar) -->
    <div id="auth-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div
            class="w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-5">
                <h3 id="auth-modal-title" class="text-lg font-bold text-slate-900 dark:text-white">Masuk</h3>
                <button onclick="closeAuthModal()"
                    class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="auth-form" class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-slate-600 dark:text-slate-300 mb-1.5">Email</label>
                    <input type="email" required placeholder="nama@email.com"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 dark:text-slate-300 mb-1.5">Password</label>
                    <input type="password" required placeholder="••••••••"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500" />
                </div>
                <button type="submit"
                    class="w-full py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm transition-colors">
                    Lanjutkan
                </button>
            </form>
        </div>
    </div>

    <!-- Product Detail Modal -->
    <div id="detail-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div
            class="w-full max-w-2xl rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 overflow-hidden shadow-2xl">
            <div class="relative aspect-[16/9] bg-slate-100 dark:bg-slate-800">
                <img id="detail-img" src="" alt="" class="w-full h-full object-cover" />
                <button onclick="closeDetailModal()" aria-label="Tutup"
                    class="absolute top-4 right-4 w-9 h-9 rounded-full bg-slate-900/60 hover:bg-slate-900 text-white flex items-center justify-center backdrop-blur-md transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <span id="detail-badge"
                    class="absolute bottom-4 left-4 px-3 py-1 rounded-lg text-xs font-bold bg-white/95 dark:bg-slate-900/95 text-slate-900 dark:text-white shadow"></span>
            </div>
            <div class="p-6 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div>
                        <h3 id="detail-title" class="text-xl font-extrabold text-slate-900 dark:text-white"></h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Source code lengkap, responsif, dan
                            dokumentasi siap pakai.</p>
                    </div>
                    <span id="detail-price"
                        class="text-2xl font-extrabold text-brand-600 dark:text-brand-400 shrink-0"></span>
                </div>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm text-slate-600 dark:text-slate-300">
                    <li class="flex items-center gap-2"><span
                            class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Desain 100% Responsif</li>
                    <li class="flex items-center gap-2"><span
                            class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Struktur Kode Rapi</li>
                    <li class="flex items-center gap-2"><span
                            class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Mudah Dikustomisasi</li>
                    <li class="flex items-center gap-2"><span
                            class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Support Tim DigiCodein</li>
                </ul>
                <div class="flex gap-3 pt-2">
                    <button id="detail-add-cart"
                        class="flex-1 py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm transition-colors shadow-lg shadow-brand-600/25">
                        Tambah ke Keranjang
                    </button>
                    <button onclick="closeDetailModal()"
                        class="px-5 py-3 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 font-semibold text-sm hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Cart Modal -->
    <div id="cart-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div
            class="w-full max-w-md rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">Keranjang Belanja</h3>
                <button onclick="closeCartModal()"
                    class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div id="cart-items" class="space-y-3 max-h-64 overflow-y-auto pr-1"></div>
            <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Total</span>
                <span id="cart-total" class="text-lg font-extrabold text-brand-600 dark:text-brand-400">Rp. 0</span>
            </div>
            <button onclick="checkoutCart()"
                class="w-full py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm transition-colors">
                Checkout Sekarang
            </button>
        </div>
    </div>

    <script>
        // Data Produk sesuai dengan DigiCodein.com
        const products = [{
                id: 1,
                title: 'WordNic - Admin Dashboard Template',
                price: 'Rp. 120.000',
                priceNum: 120000,
                category: 'Bootstrap',
                badge: 'Admin Template',
                rating: '4.9',
                sales: '140+',
                img: 'https://placehold.co/640x400/4f46e5/ffffff?text=WordNic+Dashboard',
            },
            {
                id: 2,
                title: 'CRM - Bootstrap Admin Dashboard Template',
                price: 'Rp. 80.000',
                priceNum: 80000,
                category: 'Bootstrap',
                badge: 'Bootstrap',
                rating: '4.8',
                sales: '210+',
                img: 'https://placehold.co/640x400/0f172a/ffffff?text=CRM+Bootstrap',
            },
            {
                id: 3,
                title: 'Mirbal - NodeJS Admin Dashboard Template',
                price: 'Rp. 180.000',
                priceNum: 180000,
                category: 'NodeJS',
                badge: 'NodeJS',
                rating: '4.9',
                sales: '95+',
                img: 'https://placehold.co/640x400/059669/ffffff?text=Mirbal+NodeJS',
            },
            {
                id: 4,
                title: 'Tailwind CSS Payment Admin Dashboard Template',
                price: 'Rp. 150.000',
                priceNum: 150000,
                category: 'Tailwind',
                badge: 'Tailwind CSS',
                rating: '5.0',
                sales: '185+',
                img: 'https://placehold.co/640x400/0284c7/ffffff?text=Tailwind+Payment',
            },
            {
                id: 5,
                title: 'React Redux Hotel Admin Dashboard',
                price: 'Rp. 100.000',
                priceNum: 100000,
                category: 'React',
                badge: 'React Redux',
                rating: '4.8',
                sales: '120+',
                img: 'https://placehold.co/640x400/7c3aed/ffffff?text=React+Hotel+Admin',
            },
            {
                id: 6,
                title: 'WowDash - React JS - Admin Dashboard Template',
                price: 'Rp. 200.000',
                priceNum: 200000,
                category: 'React',
                badge: 'React JS',
                rating: '4.9',
                sales: '260+',
                img: 'https://placehold.co/640x400/e11d48/ffffff?text=WowDash+React',
            },
        ];

        let activeFilter = 'All';
        let searchQuery = '';
        let cart = [];

        function formatRupiah(num) {
            return 'Rp. ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        // Render Produk
        function renderProducts() {
            const grid = document.getElementById('products-grid');
            const emptyState = document.getElementById('empty-state');

            const filtered = products.filter((item) => {
                const matchCategory = activeFilter === 'All' || item.category === activeFilter;
                const matchSearch = item.title.toLowerCase().includes(searchQuery.toLowerCase());
                return matchCategory && matchSearch;
            });

            if (filtered.length === 0) {
                grid.innerHTML = '';
                emptyState.classList.remove('hidden');
                return;
            }

            emptyState.classList.add('hidden');
            grid.innerHTML = filtered
                .map(
                    (item) => `
        <article class="group flex flex-col rounded-3xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-brand-600/10 hover:-translate-y-1.5 transition-all duration-300">
          <div class="relative aspect-[16/10] overflow-hidden bg-slate-100 dark:bg-slate-800 cursor-pointer" onclick="openDetailModal(${item.id})">
            <img
              src="${item.img}"
              alt="${item.title}"
              loading="lazy"
              onerror="this.src='https://placehold.co/640x400/334155/ffffff?text=DigiCodein'"
              class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <span class="absolute top-3 left-3 px-3 py-1 rounded-xl text-[11px] font-bold bg-white/95 dark:bg-slate-900/95 text-slate-800 dark:text-slate-100 backdrop-blur-md shadow-sm">
              ${item.badge}
            </span>
          </div>

          <div class="flex flex-col flex-1 p-5 space-y-3">
            <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
              <span class="inline-flex items-center gap-1 font-semibold text-amber-500">
                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                ${item.rating}
              </span>
              <span>${item.sales} terjual</span>
            </div>

            <h3 onclick="openDetailModal(${item.id})" class="cursor-pointer text-base font-bold text-slate-900 dark:text-white leading-snug line-clamp-2 group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">
              ${item.title}
            </h3>

            <div class="mt-auto pt-4 flex items-center justify-between gap-2 border-t border-slate-100 dark:border-slate-800">
              <span class="text-lg font-extrabold text-brand-600 dark:text-brand-400">
                ${item.price}
              </span>
              <div class="flex items-center gap-1.5">
                <button
                  onclick="addToCart(${item.id})"
                  aria-label="Tambah ke keranjang"
                  class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-brand-50 dark:hover:bg-brand-900/30 hover:text-brand-600 hover:border-brand-300 transition-colors"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                </button>
                <button
                  onclick="openDetailModal(${item.id})"
                  class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-900 dark:bg-brand-600 text-white hover:bg-brand-600 dark:hover:bg-brand-500 transition-colors"
                >
                  Detail
                </button>
              </div>
            </div>
          </div>
        </article>
      `
                )
                .join('');
        }

        // Filter Pills
        document.querySelectorAll('.filter-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                activeFilter = btn.dataset.filter;
                document.querySelectorAll('.filter-btn').forEach((b) => {
                    b.className =
                        'filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-medium bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-800 hover:border-brand-500 transition-colors';
                });
                btn.className =
                    'filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-brand-600 text-white shadow-sm transition-colors';
                renderProducts();
            });
        });

        // Search Input (Desktop & Mobile) + ESC shortcut
        const searchInput = document.getElementById('search-input');
        const searchInputMobile = document.getElementById('search-input-mobile');

        function handleSearch(val) {
            searchQuery = val;
            if (searchInput) searchInput.value = val;
            if (searchInputMobile) searchInputMobile.value = val;
            renderProducts();
        }

        searchInput?.addEventListener('input', (e) => handleSearch(e.target.value));
        searchInputMobile?.addEventListener('input', (e) => handleSearch(e.target.value));

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                handleSearch('');
                closeAuthModal();
                closeDetailModal();
                closeCartModal();
            }
        });

        function resetFilters() {
            activeFilter = 'All';
            handleSearch('');
            document.querySelector('[data-filter="All"]')?.click();
        }

        // Carousel Logic
        let currentSlide = 0;
        const totalSlides = 2;
        const track = document.getElementById('carousel-track');
        const dots = document.querySelectorAll('.carousel-dot');

        function updateCarousel() {
            track.style.transform = `translateX(-${currentSlide * 100}%)`;
            dots.forEach((dot, idx) => {
                dot.className = idx === currentSlide ?
                    'carousel-dot w-6 h-2 rounded-full bg-white transition-all' :
                    'carousel-dot w-2 h-2 rounded-full bg-white/50 hover:bg-white/80 transition-all';
            });
        }

        document.getElementById('next-slide').addEventListener('click', () => {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateCarousel();
        });

        document.getElementById('prev-slide').addEventListener('click', () => {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateCarousel();
        });

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                currentSlide = Number(dot.dataset.slide);
                updateCarousel();
            });
        });

        // Dark Mode Toggle
        document.getElementById('theme-toggle').addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');
        });

        // Mobile Menu Toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Auth Modal
        const authModal = document.getElementById('auth-modal');
        const authModalTitle = document.getElementById('auth-modal-title');

        function openAuthModal(mode) {
            authModalTitle.textContent = mode;
            authModal.classList.remove('hidden');
            authModal.classList.add('flex');
        }

        function closeAuthModal() {
            authModal.classList.add('hidden');
            authModal.classList.remove('flex');
        }

        document.getElementById('auth-form')?.addEventListener('submit', (e) => {
            e.preventDefault();
            closeAuthModal();
            showToast(`${authModalTitle.textContent} berhasil!`);
        });

        // Toast Notification
        let toastTimeout;

        function showToast(message) {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toast-message');
            if (!toast || !toastMessage) return;

            toastMessage.textContent = message;
            toast.classList.remove('hidden');
            requestAnimationFrame(() => {
                toast.classList.remove('translate-y-4', 'opacity-0');
            });

            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.add('translate-y-4', 'opacity-0');
                setTimeout(() => toast.classList.add('hidden'), 300);
            }, 2800);
        }

        // Detail Modal
        const detailModal = document.getElementById('detail-modal');

        function openDetailModal(id) {
            const item = products.find((p) => p.id === id);
            if (!item) return;
            document.getElementById('detail-img').src = item.img;
            document.getElementById('detail-img').alt = item.title;
            document.getElementById('detail-badge').textContent = item.badge;
            document.getElementById('detail-title').textContent = item.title;
            document.getElementById('detail-price').textContent = item.price;
            document.getElementById('detail-add-cart').onclick = () => {
                addToCart(id);
                closeDetailModal();
            };
            detailModal.classList.remove('hidden');
            detailModal.classList.add('flex');
        }

        function closeDetailModal() {
            detailModal.classList.add('hidden');
            detailModal.classList.remove('flex');
        }

        // Cart Logic
        const cartModal = document.getElementById('cart-modal');

        function addToCart(id) {
            const item = products.find((p) => p.id === id);
            if (!item) return;
            if (!cart.find((c) => c.id === id)) {
                cart.push(item);
                updateCartBadge();
                showToast(`${item.title} ditambahkan ke keranjang`);
            } else {
                showToast('Produk sudah ada di keranjang');
            }
        }

        function removeFromCart(id) {
            cart = cart.filter((c) => c.id !== id);
            updateCartBadge();
            renderCartItems();
        }

        function updateCartBadge() {
            const badge = document.getElementById('cart-badge');
            badge.textContent = cart.length;
            badge.classList.toggle('hidden', cart.length === 0);
        }

        function renderCartItems() {
            const container = document.getElementById('cart-items');
            const totalEl = document.getElementById('cart-total');
            if (cart.length === 0) {
                container.innerHTML = '<p class="text-sm text-center text-slate-500 py-6">Keranjang Anda masih kosong.</p>';
                totalEl.textContent = 'Rp. 0';
                return;
            }
            container.innerHTML = cart
                .map(
                    (item) => `
        <div class="flex items-center gap-3 p-2.5 rounded-2xl bg-slate-50 dark:bg-slate-800/70">
          <img src="${item.img}" alt="${item.title}" class="w-16 h-11 rounded-lg object-cover shrink-0" />
          <div class="flex-1 min-w-0">
            <p class="text-xs font-bold text-slate-900 dark:text-white truncate">${item.title}</p>
            <p class="text-xs font-semibold text-brand-600 dark:text-brand-400">${item.price}</p>
          </div>
          <button onclick="removeFromCart(${item.id})" class="p-1.5 text-slate-400 hover:text-rose-500 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      `
                )
                .join('');
            const total = cart.reduce((sum, item) => sum + item.priceNum, 0);
            totalEl.textContent = formatRupiah(total);
        }

        function openCartModal() {
            renderCartItems();
            cartModal.classList.remove('hidden');
            cartModal.classList.add('flex');
        }

        function closeCartModal() {
            cartModal.classList.add('hidden');
            cartModal.classList.remove('flex');
        }

        function checkoutCart() {
            if (cart.length === 0) {
                showToast('Tambahkan produk terlebih dahulu');
                return;
            }
            cart = [];
            updateCartBadge();
            closeCartModal();
            showToast('Checkout berhasil! Terima kasih telah berbelanja.');
        }

        // Inisialisasi awal
        renderProducts();
    </script>

    @yield('js')
</body>

</html>
