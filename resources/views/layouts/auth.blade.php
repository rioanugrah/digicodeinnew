{{-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <link href="{{ asset('/') }}assets/css/vendor.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/') }}assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />
    <link href="{{ asset('/') }}assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <script src="{{ asset('/') }}assets/js/config.js"></script>
    @yield('css')
</head>
<body>
    @yield('content')

    <script src="{{ asset('/') }}assets/js/vendor.min.js"></script>
    <script src="{{ asset('/') }}assets/js/app.js"></script>
    @yield('js')

</body>
</html> --}}
<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Digicodein</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind Config for Custom Animations & Fonts -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'blob': 'blob 7s infinite',
                        'fade-in': 'fadeIn 0.4s ease-out forwards',
                    },
                    keyframes: {
                        blob: {
                            '0%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                            '100%': { transform: 'translate(0px, 0px) scale(1)' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #020617;
            background-image:
                linear-gradient(to right, rgba(30, 41, 59, 0.3) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(30, 41, 59, 0.3) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .glass-card {
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(56, 189, 248, 0.15);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 25px rgba(6, 182, 212, 0.1);
        }

        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }
    </style>
</head>

<body class="text-slate-100 min-h-screen flex items-center justify-center p-4 relative overflow-x-hidden antialiased selection:bg-cyan-500 selection:text-white">

    <!-- Dekorasi Latar Belakang (Digital Glow Blobs) -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute top-[-10%] left-[-10%] w-72 h-72 md:w-96 md:h-96 bg-cyan-600/30 rounded-full mix-blend-screen filter blur-[100px] animate-blob"></div>
        <div class="absolute top-[20%] right-[-10%] w-72 h-72 md:w-96 md:h-96 bg-indigo-600/30 rounded-full mix-blend-screen filter blur-[100px] animate-blob animation-delay-2000"></div>
        <div class="absolute bottom-[-10%] left-[20%] w-72 h-72 md:w-96 md:h-96 bg-purple-600/20 rounded-full mix-blend-screen filter blur-[100px] animate-blob animation-delay-4000"></div>
    </div>

    <!-- Container Utama -->
    <main class="w-full max-w-md relative z-10">

        <!-- Logo & Header Digital -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-tr from-cyan-500 to-indigo-600 p-[2px] shadow-lg shadow-cyan-500/25 mb-4">
                <div class="w-full h-full bg-slate-950 rounded-2xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4">
                        </path>
                    </svg>
                </div>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight bg-gradient-to-r from-white via-cyan-100 to-slate-400 bg-clip-text text-transparent">
                Digicodein
            </h1>
            <p id="header-subtitle" class="text-slate-400 text-sm mt-1">Masuk ke ekosistem digital Anda</p>
        </div>

        <!-- Menampilkan Pesan Error Validasi dari Laravel -->
        @if ($errors->any())
            <div class="mb-5 p-3.5 rounded-xl text-xs sm:text-sm flex items-start gap-2.5 animate-fade-in border bg-rose-500/10 border-rose-500/30 text-rose-300">
                <svg class="w-4 h-4 text-rose-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Notifikasi / Message Box Dinamis (Pengganti alert) -->
        <div id="message-box" class="hidden mb-5 p-3.5 rounded-xl text-sm flex items-start gap-3 animate-fade-in">
            <span id="message-icon" class="mt-0.5 shrink-0"></span>
            <span id="message-text" class="leading-relaxed"></span>
        </div>

        <!-- ================= HALAMAN LOGIN ================= -->
        <section id="view-login" class="glass-card rounded-3xl p-6 sm:p-8 animate-fade-in">
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-white">Selamat Datang Kembali</h2>
                <p class="text-xs text-slate-400 mt-1">Masukkan kredensial Anda untuk melanjutkan</p>
            </div>

            <form id="form-login" action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <!-- Email Input (Diperbaiki: name="email") -->
                <div>
                    <label for="login-email" class="block text-xs font-medium text-slate-300 mb-1.5 ml-1">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207">
                                </path>
                            </svg>
                        </div>
                        <input type="email" name="email" id="login-email" value="{{ old('email') }}" required placeholder="Email Anda"
                            class="w-full pl-11 pr-4 py-3 bg-slate-900/60 border border-slate-700/70 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all">
                    </div>
                </div>

                <!-- Password Input -->
                <div>
                    <div class="flex items-center justify-between mb-1.5 mx-1">
                        <label for="login-password" class="block text-xs font-medium text-slate-300">Kata Sandi</label>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                        </div>
                        <input type="password" name="password" id="login-password" required placeholder="••••••••"
                            class="w-full pl-11 pr-11 py-3 bg-slate-900/60 border border-slate-700/70 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all">
                        <button type="button" onclick="togglePassword('login-password', this)"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-500 hover:text-cyan-400 transition-colors"
                            aria-label="Tampilkan sandi">
                            <svg class="w-5 h-5 eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Ingat Saya (Diperbaiki: name="remember") -->
                <div class="flex items-center ml-1 pt-1">
                    <input id="remember-me" name="remember" type="checkbox"
                        class="w-4 h-4 rounded bg-slate-900 border-slate-700 text-cyan-500 focus:ring-cyan-500/30 focus:ring-offset-0">
                    <label for="remember-me" class="ml-2 text-xs text-slate-400 cursor-pointer select-none">Ingat sesi perangkat ini</label>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full py-3 px-4 mt-2 rounded-xl font-semibold text-sm text-white bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 shadow-lg shadow-cyan-500/25 transform active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                    <span>Masuk Sekarang</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>
            </form>

            <!-- Tautan ke Halaman Register -->
            <p class="text-center text-xs text-slate-400 mt-6 pt-5 border-t border-slate-800/80">
                Belum memiliki akun digital?
                <button type="button" onclick="navigateTo('register')"
                    class="text-cyan-400 font-semibold hover:text-cyan-300 transition-colors ml-1">
                    Daftar di sini
                </button>
            </p>
        </section>

        <!-- ================= HALAMAN REGISTER ================= -->
        <section id="view-register" class="glass-card rounded-3xl p-6 sm:p-8 hidden animate-fade-in">
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-white">Buat Akun Baru</h2>
                <p class="text-xs text-slate-400 mt-1">Lengkapi data di bawah untuk bergabung</p>
            </div>

            <!-- Diperbaiki: terhubung ke route('register') Laravel dengan method POST & @csrf -->
            <form id="form-register" action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                <!-- Nama Lengkap -->
                <div>
                    <label for="reg-name" class="block text-xs font-medium text-slate-300 mb-1.5 ml-1">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <input type="text" name="name" id="reg-name" value="{{ old('name') }}" required placeholder="John Doe"
                            class="w-full pl-11 pr-4 py-3 bg-slate-900/60 border border-slate-700/70 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all">
                    </div>
                </div>

                <!-- Email Input -->
                <div>
                    <label for="reg-email" class="block text-xs font-medium text-slate-300 mb-1.5 ml-1">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207">
                                </path>
                            </svg>
                        </div>
                        <input type="email" name="email" id="reg-email" value="{{ old('email') }}" required placeholder="nama@domain.com"
                            class="w-full pl-11 pr-4 py-3 bg-slate-900/60 border border-slate-700/70 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all">
                    </div>
                </div>

                <!-- Password Input -->
                <div>
                    <label for="reg-password" class="block text-xs font-medium text-slate-300 mb-1.5 ml-1">Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                        </div>
                        <input type="password" name="password" id="reg-password" required minlength="6" placeholder="Min. 6 karakter"
                            class="w-full pl-11 pr-11 py-3 bg-slate-900/60 border border-slate-700/70 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all">
                        <button type="button" onclick="togglePassword('reg-password', this)"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-500 hover:text-cyan-400 transition-colors"
                            aria-label="Tampilkan sandi">
                            <svg class="w-5 h-5 eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi Kata Sandi (Wajib untuk validasi 'confirmed' di Laravel) -->
                <div>
                    <label for="reg-password-confirmation" class="block text-xs font-medium text-slate-300 mb-1.5 ml-1">Konfirmasi Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                </path>
                            </svg>
                        </div>
                        <input type="password" name="password_confirmation" id="reg-password-confirmation" required minlength="6" placeholder="Ulangi kata sandi"
                            class="w-full pl-11 pr-4 py-3 bg-slate-900/60 border border-slate-700/70 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all">
                    </div>
                </div>

                <!-- Syarat & Ketentuan -->
                <div class="flex items-start ml-1 pt-1">
                    <input id="terms" type="checkbox" required
                        class="w-4 h-4 mt-0.5 rounded bg-slate-900 border-slate-700 text-cyan-500 focus:ring-cyan-500/30 focus:ring-offset-0">
                    <label for="terms" class="ml-2 text-xs text-slate-400 leading-snug cursor-pointer select-none">
                        Saya menyetujui <a href="#" onclick="event.preventDefault(); showMessage('info', 'Syarat & Ketentuan Digicodein berlaku untuk semua akun.')" class="text-cyan-400 hover:underline">Syarat & Ketentuan</a> serta <a href="#" onclick="event.preventDefault(); showMessage('info', 'Data Anda dienkripsi secara end-to-end.')" class="text-cyan-400 hover:underline">Kebijakan Privasi</a>.
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full py-3 px-4 mt-2 rounded-xl font-semibold text-sm text-white bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/50 shadow-lg shadow-cyan-500/25 transform active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                    <span>Buat Akun Digital</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                </button>
            </form>

            <!-- Tautan ke Halaman Login -->
            <p class="text-center text-xs text-slate-400 mt-6 pt-5 border-t border-slate-800/80">
                Sudah memiliki akun?
                <button type="button" onclick="navigateTo('login')"
                    class="text-cyan-400 font-semibold hover:text-cyan-300 transition-colors ml-1">
                    Masuk sekarang
                </button>
            </p>
        </section>

        <!-- Footer -->
        <p class="text-center text-xs text-slate-500 mt-6">
            &copy; 2026 Digicodein
        </p>
    </main>

    <!-- Logika Interaktif JavaScript -->
    <script>
        function navigateTo(view) {
            const viewLogin = document.getElementById('view-login');
            const viewRegister = document.getElementById('view-register');
            const subtitle = document.getElementById('header-subtitle');
            const messageBox = document.getElementById('message-box');

            messageBox.classList.add('hidden');

            if (view === 'login') {
                viewRegister.classList.add('hidden');
                viewLogin.classList.remove('hidden');
                subtitle.textContent = 'Masuk ke ekosistem digital Anda';
            } else {
                viewLogin.classList.add('hidden');
                viewRegister.classList.remove('hidden');
                subtitle.textContent = 'Daftar untuk memulai akses digital';
            }
        }

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            btn.innerHTML = isPassword
                ? `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>`
                : `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>`;
        }

        function showMessage(type, text) {
            const box = document.getElementById('message-box');
            const icon = document.getElementById('message-icon');
            const textEl = document.getElementById('message-text');

            box.className = 'mb-5 p-3.5 rounded-xl text-xs sm:text-sm flex items-start gap-2.5 animate-fade-in border';

            if (type === 'success') {
                box.classList.add('bg-emerald-500/10', 'border-emerald-500/30', 'text-emerald-300');
                icon.innerHTML = `<svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>`;
            } else if (type === 'error') {
                box.classList.add('bg-rose-500/10', 'border-rose-500/30', 'text-rose-300');
                icon.innerHTML = `<svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
            } else {
                box.classList.add('bg-cyan-500/10', 'border-cyan-500/30', 'text-cyan-300');
                icon.innerHTML = `<svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
            }

            textEl.textContent = text;
            box.classList.remove('hidden');
        }
    </script>
</body>

</html>
