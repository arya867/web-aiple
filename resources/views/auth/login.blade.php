
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun - Web AIPLE</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --ivory: #faf8f5;
            --paper: #ffffff;
            --coffee: #795238;
            --coffee-dark: #49382c;
            --latte: #b08968;
            --muted: #78685c;
            --border: #e7d9ca;
            --soft: #f4eee7;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--ivory);
            color: var(--coffee-dark);
        }

        .font-code {
            font-family: 'Fira Code', monospace;
        }

        .bg-tech-grid {
            background-size: 44px 44px;
            background-image:
                linear-gradient(
                    to right,
                    rgba(121, 82, 56, 0.055) 1px,
                    transparent 1px
                ),
                linear-gradient(
                    to bottom,
                    rgba(121, 82, 56, 0.055) 1px,
                    transparent 1px
                );
        }

        .bg-paper-dots {
            background-image:
                radial-gradient(
                    rgba(176, 137, 104, 0.22) 1.3px,
                    transparent 1.3px
                );
            background-size: 27px 27px;
        }

        @keyframes scanline {
            0% {
                transform: translateY(-100%);
            }

            100% {
                transform: translateY(900%);
            }
        }

        @keyframes float-slow {
            0%, 100% {
                transform: translateY(0) rotate(-1deg);
            }

            50% {
                transform: translateY(-10px) rotate(1deg);
            }
        }

        @keyframes pulse-orb {
            0%, 100% {
                transform: scale(1);
                opacity: .35;
            }

            50% {
                transform: scale(1.12);
                opacity: .65;
            }
        }

        @keyframes fade-up {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-scan {
            animation: scanline 15s linear infinite;
        }

        .animate-float-1 {
            animation: float-slow 7s ease-in-out infinite;
        }

        .animate-float-2 {
            animation: float-slow 9s ease-in-out infinite 1.3s;
        }

        .animate-orb-1 {
            animation: pulse-orb 9s ease-in-out infinite;
        }

        .animate-orb-2 {
            animation: pulse-orb 11s ease-in-out infinite 2s;
        }

        .animate-fade-up {
            animation: fade-up .7s ease-out both;
        }

        .delay-1 {
            animation-delay: .12s;
        }

        .delay-2 {
            animation-delay: .22s;
        }

        .form-input {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: #fffdfa;
            color: var(--coffee-dark);
            padding: 13px 15px 13px 43px;
            font-size: 12px;
            outline: none;
            transition:
                border-color .2s ease,
                box-shadow .2s ease,
                background .2s ease;
        }

        .form-input::placeholder {
            color: #a89a8d;
        }

        .form-input:focus {
            border-color: var(--latte);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(176, 137, 104, .14);
        }

        .coffee-button {
            background: linear-gradient(
                115deg,
                #795238,
                #a77b58
            );
            box-shadow: 0 10px 22px rgba(121, 82, 56, .18);
        }

        .coffee-button:hover {
            background: linear-gradient(
                115deg,
                #62432f,
                #916847
            );
            box-shadow: 0 12px 25px rgba(121, 82, 56, .24);
            transform: translateY(-1px);
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center relative overflow-x-hidden p-4 sm:p-6 selection:bg-amber-100 selection:text-amber-950">

    <!-- Latar belakang bernuansa ivory dan cokelat -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">

        <div class="absolute inset-0 bg-tech-grid opacity-90"></div>
        <div class="absolute inset-0 bg-paper-dots opacity-35"></div>

        <div class="absolute inset-x-0 h-40 bg-gradient-to-b from-transparent via-amber-800/[0.04] to-transparent animate-scan"></div>

        <!-- Ambient background -->
        <div class="absolute top-[15%] left-1/2 -translate-x-1/2 w-[600px] h-[350px] bg-gradient-to-tr from-amber-200/40 via-orange-100/35 to-stone-200/35 blur-[100px] rounded-full animate-orb-1"></div>

        <div class="absolute bottom-0 left-0 w-[330px] h-[330px] bg-amber-200/25 blur-[110px] rounded-full animate-orb-2"></div>

        <div class="absolute top-0 right-0 w-[360px] h-[360px] bg-stone-300/25 blur-[120px] rounded-full animate-orb-1"></div>

        <!-- Kartu kode dekoratif kiri -->
        <div class="hidden xl:block absolute left-[5%] top-1/2 -translate-y-1/2 w-80 bg-white/85 border border-[#e7d9ca] rounded-2xl p-4 backdrop-blur-md shadow-xl animate-float-1 font-code text-xs text-[#78685c]">

            <div class="flex items-center space-x-2 mb-3 border-b border-[#eee4da] pb-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#b08968]"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-[#d7b98e]"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-[#8c9a78]"></span>
                <span class="text-xs text-[#9a897a] ml-2">auth_check.cpp</span>
            </div>

            <p class="leading-relaxed">
                <span class="text-[#9a6c8a]">#include</span>
                <span class="text-[#71845e]">&lt;iostream&gt;</span>
            </p>

            <p class="leading-relaxed">
                <span class="text-[#8a6a9b]">bool</span>
                <span class="text-[#9a6a3f]">loginUser</span>() {
            </p>

            <p class="pl-4 leading-relaxed text-[#9a897a]">
                // Autentikasi Siswa &amp; Guru
            </p>

            <p class="pl-4 leading-relaxed">
                <span class="text-[#9a6c8a]">return</span>
                <span class="text-[#71845e]">true</span>;
            </p>

            <p class="leading-relaxed">}</p>
        </div>

        <!-- Kartu keamanan dekoratif kanan -->
        <div class="hidden xl:block absolute right-[5%] top-1/2 -translate-y-1/2 w-72 bg-white/85 border border-[#e7d9ca] rounded-2xl p-4 backdrop-blur-md shadow-xl animate-float-2 font-code text-xs">

            <div class="flex items-center justify-between mb-3 border-b border-[#eee4da] pb-2">
                <span class="text-xs font-bold text-[#71845e] uppercase tracking-wider">
                    ● Security_SSL
                </span>

                <span class="text-[10px] bg-[#edf1e8] text-[#637650] px-2 py-0.5 rounded font-bold">
                    AES-256
                </span>
            </div>

            <p class="text-[#78685c] leading-relaxed mb-1">
                Sesi Akun:
                <span class="text-[#71845e] font-semibold">Encrypted</span>
            </p>

            <p class="text-[#78685c] leading-relaxed">
                AI Guardrail:
                <span class="text-[#9a6a3f] font-semibold">Ready</span>
            </p>
        </div>
    </div>

    <!-- Kartu formulir masuk -->
    <main class="w-full max-w-lg bg-white/95 border border-[#e7d9ca] p-7 sm:p-10 rounded-[28px] shadow-[0_24px_80px_rgba(73,56,44,0.12)] backdrop-blur-xl relative z-10 animate-fade-up">

        <!-- Logo dan judul -->
        <div class="text-center mb-8">

            <a href="{{ route('home') }}" class="inline-flex items-center space-x-3 mb-5 group">

                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#795238] to-[#b08968] flex items-center justify-center font-black text-2xl text-white shadow-lg shadow-amber-900/15 group-hover:scale-105 transition-transform duration-300">
                    A
                </div>

                <div class="text-left">
                    <span class="text-2xl font-extrabold tracking-tight text-[#49382c] block leading-none">
                        Web <span class="text-[#9a6b47]">AIPLE</span>
                    </span>

                    <span class="text-xs text-[#9a897a] font-semibold tracking-wider uppercase mt-1 block">
                        SMK TKJ Learning Hub
                    </span>
                </div>
            </a>

            <div class="inline-flex items-center gap-2 bg-[#f5eee7] border border-[#eadbcd] px-3.5 py-1.5 rounded-full text-xs font-semibold text-[#795238] mb-4">
                <span class="w-2 h-2 rounded-full bg-[#8c9a78] animate-pulse"></span>
                Portal Akses Siswa &amp; Guru
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#49382c] tracking-tight">
                Selamat Datang Kembali! 👋
            </h1>

            <p class="text-sm text-[#78685c] mt-2 leading-relaxed">
                Masuk ke akun Anda untuk mengakses workspace praktikum atau panel kelola soal.
            </p>
        </div>

        <!-- Pesan status -->
        @if (session('status'))
            <div class="bg-[#f0f4eb] border border-[#d8e2ce] text-[#526846] px-4 py-3 rounded-2xl text-xs mb-6">
                {{ session('status') }}
            </div>
        @endif

        <!-- Pesan error session -->
        @if (session('error'))
            <div class="bg-[#fff1ed] border border-[#f0d2c9] text-[#a34e3d] px-4 py-3 rounded-2xl text-xs mb-6">
                {{ session('error') }}
            </div>
        @endif

        <!-- Validasi error Laravel -->
        @if ($errors->any())
            <div class="bg-[#fff1ed] border border-[#f0d2c9] text-[#a34e3d] px-4 py-3.5 rounded-2xl text-xs mb-6">

                <div class="font-bold mb-1.5 flex items-center gap-2 text-[#963f31]">
                    <span>⚠️</span>
                    Terjadi kesalahan saat masuk:
                </div>

                <ul class="list-disc list-inside space-y-1 text-[#a34e3d] leading-relaxed">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        <!-- Form login -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Input email -->
            <div>
                <label for="email" class="block text-xs font-bold text-[#624a38] mb-2">
                    Alamat Email (Siswa / Guru)
                </label>

                <div class="relative">

                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#a18c79]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                        </svg>
                    </div>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="nama@smk.sch.id atau email terdaftar"
                        class="form-input"
                    >
                </div>
            </div>

            <!-- Input password -->
            <div>
                <label for="password" class="block text-xs font-bold text-[#624a38] mb-2">
                    Password
                </label>

                <div class="relative">

                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#a18c79]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="form-input"
                    >
                </div>
            </div>

            <!-- Ingat saya -->
            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center cursor-pointer group">

                    <input
                        type="checkbox"
                        name="remember"
                        class="rounded border-[#d9c8b8] text-[#795238] focus:ring-[#b08968] w-4 h-4 transition"
                    >

                    <span class="ml-2.5 text-xs text-[#78685c] group-hover:text-[#49382c] transition">
                        Ingat Saya di Perangkat Ini
                    </span>

                </label>
            </div>

            <!-- Tombol login -->
            <button
                type="submit"
                class="coffee-button w-full text-white font-bold py-3.5 rounded-xl text-xs tracking-wide transition-all duration-300 flex items-center justify-center gap-2 group"
            >
                <span>Masuk ke Sistem</span>
                <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">→</span>
            </button>

        </form>

        <!-- Pemisah login -->
        <div class="relative my-6">

            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-[#eadfd4]"></div>
            </div>

            <div class="relative flex justify-center text-[10px] uppercase">
                <span class="bg-white px-3 text-[#a18c79] font-bold tracking-widest">
                    Atau masuk dengan
                </span>
            </div>

        </div>

        @if(false)
        <!-- Google Single Sign-On -->
        <a
            href="{{ route('auth.google') }}"
            class="w-full bg-white hover:bg-[#faf6f1] border border-[#e3d4c5] hover:border-[#c8ad95] text-[#624a38] font-bold py-3.5 rounded-xl text-xs transition-all duration-200 flex items-center justify-center gap-3 shadow-sm group"
        >

            <svg class="w-4 h-4 group-hover:scale-110 transition-transform" viewBox="0 0 24 24" aria-hidden="true">

                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>

                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>

                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>

                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>

            </svg>

            <span>Lanjutkan dengan Google SSO</span>

        </a>
        @endif

        <!-- Footer kartu -->
        <div class="mt-8 pt-6 border-t border-[#eee4da] text-center text-xs text-[#8b7969] space-y-3">

            <p>
                Belum memiliki akun?

                <a
                    href="{{ route('register') }}"
                    class="text-[#795238] font-extrabold hover:text-[#a77b58] transition underline underline-offset-4"
                >
                    Daftar Akun Baru (Siswa / Guru)
                </a>
            </p>

            <div>
                <a
                    href="{{ route('home') }}"
                    class="text-[#9a897a] hover:text-[#624a38] transition inline-flex items-center gap-1 text-[11px] font-semibold"
                >
                    ← Kembali ke Halaman Utama
                </a>
            </div>

        </div>

    </main>
</body>
</html>
