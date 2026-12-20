{{-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/x-icon" href="{{ asset('logo/favicon.jpg') }}">
    <title>@yield('title')</title>
    <link href="{{ asset('/') }}assets/css/vendor.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/') }}assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />
    <link href="{{ asset('/') }}assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <script src="{{ asset('/') }}assets/js/config.js"></script>
    <link href="{{ asset('/') }}assets/vendor/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #2845D6 0%, #1A2CA3 100%);
            --success-gradient: linear-gradient(135deg, #6FCF97 0%, #2FA084 100%);
            --danger-gradient: linear-gradient(135deg, #FF8383 0%, #AE2448 100%);
            --warning-gradient: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
            --purple-gradient: linear-gradient(135deg, #E491C9 0%, #982598 100%);
            --glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            --soft-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            --deep-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* blue */
        .btn-blue {
            background-image: var(--primary-gradient);
            box-shadow: 0 10px 20px -10px #667eea;
            color: white;
        }
        .btn-blue:active {
            transform: translateY(2px);
            box-shadow: var(--deep-shadow);
        }
        .btn-blue:hover {
            color: white;
        }
        .badge-blue {
            background-image: var(--primary-gradient);
            box-shadow: 0 4px 10px #667eea;;
        }

        /* purple */
        .btn-purple {
            background-image: var(--purple-gradient);
            box-shadow: 0 10px 20px -10px #982598;
            color: white;
        }
        .btn-purple:active {
            transform: translateY(2px);
            box-shadow: var(--deep-shadow);
        }
        .btn-purple:hover {
            color: white;
        }
        .badge-purple {
            background-image: var(--purple-gradient);
            box-shadow: 0 4px 10px #667eea;;
        }

        /* green */
        .btn-green {
            background-image: var(--success-gradient);
            box-shadow: 0 10px 20px -10px #6FCF97;
            color: white;
        }
        .btn-green:active {
            transform: translateY(2px);
            box-shadow: var(--deep-shadow);
        }
        .btn-green:hover {
            color: white;
        }
        .badge-green {
            background-image: var(--success-gradient);
            box-shadow: 0 4px 10px #6FCF97;;
        }

        /* yellow */
        .btn-yellow {
            background-image: var(--warning-gradient);
            box-shadow: 0 10px 20px -10px #fda085;
            color: white;
        }
        .btn-yellow:active {
            transform: translateY(2px);
            box-shadow: var(--deep-shadow);
        }
        .btn-yellow:hover {
            color: white;
        }
        .badge-yellow {
            background-image: var(--warning-gradient);
            box-shadow: 0 4px 10px #fda085;;
        }

        /* red */
        .btn-red {
            background-image: var(--danger-gradient);
            box-shadow: 0 10px 20px -10px #f5576c;
            color: white;
        }
        .btn-red:active {
            transform: translateY(2px);
            box-shadow: 0 5px 10px -5px #f5576c;
        }
        .btn-red:hover {
            color: white;
        }
        .badge-red {
            background-image: var(--danger-gradient);
            box-shadow: 0 4px 10px #f5576c;;
        }
    </style>
    @yield('css')
</head>

<body>
    <div class="wrapper">
        @include('layouts.admin.topbar')
        @include('layouts.admin.sidebar')

        <div class="page-content">
            <div class="page-container">
                @yield('content')
            </div>
            @include('layouts.admin.footer')
        </div>
    </div>

    <script src="{{ asset('/') }}assets/js/vendor.min.js"></script>
    <script src="{{ asset('/') }}assets/js/app.js"></script>
    <script src="{{ asset('/') }}assets/vendor/sweetalert2/sweetalert2.min.js"></script>
    @yield('js')
</body>

</html> --}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/x-icon" href="https://devdigi.plesiranindonesia.com/logo/favicon.jpg">
    <title>@yield('title')</title>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            500: '#3b5bfd',
                            600: '#2845D6',
                            700: '#1A2CA3',
                        }
                    },
                    boxShadow: {
                        'card': '0 1px 2px 0 rgb(15 23 42 / 0.04), 0 8px 24px -6px rgb(15 23 42 / 0.06)',
                        'float': '0 20px 40px -15px rgb(15 23 42 / 0.16)',
                    }
                }
            }
        };
    </script>

    <style type="text/tailwindcss">
        @layer components {
            .nav-item {
                @apply flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl text-[13.5px] font-medium text-slate-600 dark:text-slate-400 hover:bg-slate-100/90 dark:hover:bg-slate-800/70 hover:text-slate-900 dark:hover:text-white transition-all duration-150;
            }

            .nav-item.is-active {
                @apply bg-gradient-to-r from-brand-600 to-brand-700 text-white shadow-md shadow-brand-600/25 hover:text-white;
            }

            .nav-section {
                @apply px-3.5 pt-5 pb-1.5 text-[11px] font-bold uppercase tracking-[0.08em] text-slate-400 dark:text-slate-500;
            }

            .panel {
                @apply rounded-2xl bg-white dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-800 shadow-card;
            }

            .icon-btn {
                @apply relative inline-flex items-center justify-center h-10 w-10 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors;
            }

            .dropdown-panel {
                @apply hidden absolute right-0 mt-2.5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 shadow-float z-50 overflow-hidden;
            }
        }
    </style>
    @yield('css')
</head>

<body
    class="bg-[#f4f6fb] dark:bg-slate-950 text-slate-800 dark:text-slate-100 font-sans antialiased selection:bg-brand-600/15 selection:text-brand-600">
    <!-- Backdrop Mobile -->
    <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-950/40 backdrop-blur-xs z-40 hidden lg:hidden"></div>
    <!-- Unified App Shell -->
    <div class="min-h-screen flex">
        <!-- Sidebar (penuh dari atas ke bawah, menyatu dengan brand header) -->
        @include('layouts.admin.sidebar')
        <!-- Right Workspace (Header + Main + Footer menyatu di sebelah sidebar) -->
        <div class="flex-1 min-w-0 flex flex-col">
            <!-- Header -->
            @include('layouts.admin.topbar')
            <!-- Main Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">
                @yield('content')
            </main>
            <!-- Footer -->
            @include('layouts.admin.footer')
        </div>
    </div>

    <!-- Search Modal -->
    <div id="search-modal"
        class="fixed inset-0 z-50 hidden items-start justify-center pt-20 px-4 bg-slate-950/50 backdrop-blur-xs">
        <div
            class="w-full max-w-xl rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-float overflow-hidden">
            <form class="flex items-center gap-3 px-4 py-3.5">
                <i class="ri-search-2-line text-xl text-slate-400"></i>
                <input id="search-modal-input" type="search" placeholder="Ketik kata kunci..."
                    class="flex-1 bg-transparent text-sm outline-none">
                <button type="button" id="close-search-modal"
                    class="text-xs font-semibold px-2 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-500">ESC</button>
            </form>
        </div>
    </div>

    <script>
        (() => {
            document.getElementById('footer-year').textContent = new Date().getFullYear();

            // Sidebar
            const sidenav = document.getElementById('sidenav');
            const backdrop = document.getElementById('sidebar-backdrop');
            const setSidebar = (open) => {
                sidenav.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
            };
            document.getElementById('sidebar-toggle')?.addEventListener('click', () =>
                setSidebar(sidenav.classList.contains('-translate-x-full'))
            );
            document.getElementById('sidebar-close')?.addEventListener('click', () => setSidebar(false));
            backdrop?.addEventListener('click', () => setSidebar(false));

            // Dropdowns
            document.querySelectorAll('[data-dropdown]').forEach((dd) => {
                const btn = dd.querySelector('[data-dropdown-toggle]');
                const menu = dd.querySelector('[data-dropdown-menu]');
                btn?.addEventListener('click', (e) => {
                    e.stopPropagation();
                    document.querySelectorAll('[data-dropdown-menu]').forEach((m) => m !== menu && m
                        .classList.add('hidden'));
                    menu?.classList.toggle('hidden');
                });
            });
            document.addEventListener('click', () =>
                document.querySelectorAll('[data-dropdown-menu]').forEach((m) => m.classList.add('hidden'))
            );

            // Theme
            const root = document.documentElement;
            const icon = document.getElementById('theme-icon');
            const setTheme = (dark) => {
                root.classList.toggle('dark', dark);
                if (icon) icon.className = dark ? 'ri-sun-line text-xl' : 'ri-moon-line text-xl';
                localStorage.setItem('theme', dark ? 'dark' : 'light');
            };
            setTheme(localStorage.getItem('theme') === 'dark');
            document.getElementById('theme-toggle')?.addEventListener('click', () => setTheme(!root.classList.contains(
                'dark')));

            // Language flag
            const flag = document.getElementById('selected-language-image');
            document.querySelectorAll('[data-flag]').forEach((el) =>
                el.addEventListener('click', () => flag && (flag.src = el.dataset.flag))
            );

            // Notifications
            const badge = document.getElementById('noti-badge');
            const counter = document.getElementById('noti-count');
            const list = document.getElementById('notification-list');
            const syncNoti = () => {
                const n = document.querySelectorAll('[data-notif-item]').length;
                badge?.classList.toggle('hidden', n === 0);
                if (counter) counter.textContent = String(n);
            };
            document.querySelectorAll('[data-dismiss-notif]').forEach((btn) =>
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    btn.closest('[data-notif-item]')?.remove();
                    syncNoti();
                })
            );
            document.getElementById('clear-notifications')?.addEventListener('click', (e) => {
                e.stopPropagation();
                if (list) list.innerHTML =
                    '<div class="py-8 text-center text-xs text-slate-400">Tidak ada notifikasi</div>';
                syncNoti();
            });

            // Search modal
            const modal = document.getElementById('search-modal');
            const input = document.getElementById('search-modal-input');
            const openModal = () => {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                setTimeout(() => input?.focus(), 40);
            };
            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };
            document.querySelectorAll('[data-open-search]').forEach((el) => el.addEventListener('click', openModal));
            document.getElementById('close-search-modal')?.addEventListener('click', closeModal);
            modal?.addEventListener('click', (e) => e.target === modal && closeModal());
            document.addEventListener('keydown', (e) => {
                if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    openModal();
                } else if (e.key === 'Escape') {
                    closeModal();
                    setSidebar(false);
                }
            });
        })();
    </script>

    @yield('js')
</body>

</html>
