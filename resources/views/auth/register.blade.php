
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - Web AIPLE</title>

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

        .role-tab {
            color: #8b7969;
            background: transparent;
            transition: all .25s ease;
        }

        .role-tab:hover {
            color: var(--coffee-dark);
            background: #faf6f1;
        }

        .role-tab.active {
            color: #fff;
            background: linear-gradient(115deg, #795238, #a77b58);
            box-shadow: 0 5px 14px rgba(121, 82, 56, .18);
        }

        .role-badge {
            background: #f5eee7;
            border: 1px solid #eadbcd;
            color: #795238;
        }

        .role-dot {
            background: #8c9a78;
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

<body class="min-h-screen flex items-center justify-center relative overflow-x-hidden p-4 sm:p-6 py-8 selection:bg-amber-100 selection:text-amber-950">

    <!-- BACKGROUND IVORY DAN COKELAT -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">

        <div class="absolute inset-0 bg-tech-grid opacity-90"></div>
        <div class="absolute inset-0 bg-paper-dots opacity-35"></div>

        <div class="absolute inset-x-0 h-40 bg-gradient-to-b from-transparent via-amber-800/[0.04] to-transparent animate-scan"></div>

        <!-- Ambient background -->
        <div class="absolute top-[15%] left-1/2 -translate-x-1/2 w-[600px] h-[350px] bg-gradient-to-tr from-amber-200/40 via-orange-100/35 to-stone-200/35 blur-[100px] rounded-full animate-orb-1"></div>

        <div class="absolute bottom-0 left-0 w-[330px] h-[330px] bg-amber-200/25 blur-[110px] rounded-full animate-orb-2"></div>

        <div class="absolute top-0 right-0 w-[360px] h-[360px] bg-stone-300/25 blur-[120px] rounded-full animate-orb-1"></div>

        <!-- Kartu kode C++ kiri -->
        <div class="hidden xl:block absolute left-[4%] top-1/2 -translate-y-1/2 w-80 bg-white/85 border border-[#e7d9ca] rounded-2xl p-4 backdrop-blur-md shadow-xl animate-float-1 font-code text-xs text-[#78685c]">

            <div class="flex items-center space-x-2 mb-3 border-b border-[#eee4da] pb-2">
                <span class="w-2.5 h-2.5 rounded-full bg-[#b08968]"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-[#d7b98e]"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-[#8c9a78]"></span>
                <span class="text-xs text-[#9a897a] ml-2">register_account.cpp</span>
            </div>

            <p class="leading-relaxed">
                <span class="text-[#9a6c8a]">#include</span>
                <span class="text-[#71845e]">&lt;iostream&gt;</span>
            </p>

            <p class="leading-relaxed">
                <span class="text-[#8a6a9b]">void</span>
                <span class="text-[#9a6a3f]">createAccount</span>() {
            </p>

            <p class="pl-4 leading-relaxed text-[#9a897a]">
                // System Role: Student / Teacher
            </p>

            <p class="pl-4 leading-relaxed">
                std::cout &lt;&lt;
                <span class="text-[#71845e]">"Selamat Belajar!"</span>;
            </p>

            <p class="leading-relaxed">}</p>
        </div>

        <!-- Kartu AI Scaffolding kanan -->
        <div class="hidden xl:block absolute right-[4%] top-1/2 -translate-y-1/2 w-72 bg-white/85 border border-[#e7d9ca] rounded-2xl p-4 backdrop-blur-md shadow-xl animate-float-2 font-code text-xs">

            <div class="flex items-center justify-between mb-3 border-b border-[#eee4da] pb-2">
                <span class="text-xs font-bold text-[#795238] uppercase tracking-wider">
                    🤖 AI Scaffolding
                </span>

                <span class="text-[10px] bg-[#edf1e8] text-[#637650] px-2 py-0.5 rounded font-bold">
                    Ready
                </span>
            </div>

            <p class="text-[#78685c] leading-relaxed mb-1">
                Mode Bimbingan:
                <span class="text-[#71845e] font-semibold">Adaptive</span>
            </p>

            <p class="text-[#78685c] leading-relaxed">
                Fading Logika:
                <span class="text-[#9a6a3f] font-semibold">Otomatis</span>
            </p>
        </div>
    </div>

    <!-- KARTU FORM REGISTER -->
    <main class="w-full max-w-lg bg-white/95 border border-[#e7d9ca] p-7 sm:p-9 rounded-[28px] shadow-[0_24px_80px_rgba(73,56,44,0.12)] backdrop-blur-xl relative z-10 animate-fade-up">

        <!-- HEADER DAN LOGO -->
        <div class="text-center mb-6">

            <a href="{{ route('home') }}" class="inline-flex items-center space-x-3 mb-4 group">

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

            <div id="role-badge" class="role-badge inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold mb-3 transition-all duration-300">
                <span class="role-dot w-2 h-2 rounded-full animate-pulse"></span>
                <span id="role-badge-text">Pendaftaran Siswa Baru</span>
            </div>

            <h1 id="role-heading" class="text-2xl sm:text-3xl font-extrabold text-[#49382c] tracking-tight">
                Buat Akun Siswa 🚀
            </h1>

            <p id="role-subtitle" class="text-sm text-[#78685c] mt-2 leading-relaxed">
                Daftar sekarang untuk mulai belajar koding C++ dengan bimbingan AI.
            </p>
        </div>

        <!-- TAB PILIHAN SISWA / GURU -->
        <div class="grid grid-cols-2 p-1.5 bg-[#f7f2ec] border border-[#eadfd4] rounded-2xl mb-6 shadow-inner gap-1">

            <button
                type="button"
                id="tab-siswa"
                onclick="switchRole('siswa')"
                aria-pressed="true"
                class="role-tab active py-2.5 px-3 rounded-xl text-xs font-extrabold transition-all duration-300 flex items-center justify-center gap-2"
            >
                <span>🎓</span>
                <span>Siswa</span>
            </button>

            <button
                type="button"
                id="tab-guru"
                onclick="switchRole('guru')"
                aria-pressed="false"
                class="role-tab py-2.5 px-3 rounded-xl text-xs font-extrabold transition-all duration-300 flex items-center justify-center gap-2"
            >
                <span>👨‍🏫</span>
                <span>Guru / Pengajar</span>
            </button>
        </div>

        <!-- PESAN ERROR VALIDASI -->
        @if ($errors->any())
            <div class="bg-[#fff1ed] border border-[#f0d2c9] text-[#a34e3d] px-4 py-3.5 rounded-2xl text-sm mb-6">

                <div class="font-bold mb-1.5 flex items-center gap-2 text-[#963f31]">
                    <span>⚠️</span>
                    Terjadi kesalahan saat pendaftaran:
                </div>

                <ul class="list-disc list-inside space-y-1 text-[#a34e3d] leading-relaxed text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM REGISTER -->
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- ROLE -->
            <input type="hidden" name="role" id="role-input" value="{{ old('role', 'siswa') }}">

            <!-- NAMA LENGKAP -->
            <div>
                <label for="name" id="label-name" class="block text-xs font-bold text-[#624a38] mb-2">
                    Nama Lengkap Siswa
                </label>

                <div class="relative">

                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#a18c79]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Contoh: Ahmad Rizky"
                        class="form-input"
                    >
                </div>
            </div>

            <!-- EMAIL -->
            <div>
                <label for="email" class="block text-xs font-bold text-[#624a38] mb-2">
                    Alamat Email
                </label>

                <div class="relative">

                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#a18c79]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                        </svg>
                    </div>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="nama@siswa.smk.sch.id"
                        class="form-input"
                    >
                </div>
            </div>

            <!-- PASSWORD -->
            <div>
                <label for="password" class="block text-xs font-bold text-[#624a38] mb-2">
                    Password
                </label>

                <div class="relative">

                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#a18c79]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="form-input"
                    >
                </div>
            </div>

            <!-- KONFIRMASI PASSWORD -->
            <div>
                <label for="password_confirmation" class="block text-xs font-bold text-[#624a38] mb-2">
                    Konfirmasi Password
                </label>

                <div class="relative">

                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#a18c79]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi password di atas"
                        class="form-input"
                    >
                </div>
            </div>

            <!-- TOMBOL DAFTAR -->
            <button
                type="submit"
                id="btn-submit"
                class="coffee-button w-full text-white font-bold py-3.5 rounded-xl text-xs tracking-wide transition-all duration-300 flex items-center justify-center gap-2 group mt-2"
            >
                <span id="submit-text">Daftar Akun Siswa</span>
                <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">→</span>
            </button>
        </form>

        <!-- PEMBATAS -->
        <div class="relative my-5">

            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-[#eadfd4]"></div>
            </div>

            <div class="relative flex justify-center text-[10px] uppercase">
                <span class="bg-white px-3 text-[#a18c79] font-bold tracking-widest">
                    Atau
                </span>
            </div>
        </div>

        @if(false)
        <!-- GOOGLE SINGLE SIGN-ON -->
        <a
            id="google-sso-btn"
            href="{{ route('auth.google', ['role' => old('role', 'siswa')]) }}"
            class="w-full bg-white hover:bg-[#faf6f1] border border-[#e3d4c5] hover:border-[#c8ad95] text-[#624a38] font-bold py-3.5 rounded-xl text-xs transition-all duration-200 flex items-center justify-center gap-3 shadow-sm group"
        >
            <svg class="w-4 h-4 group-hover:scale-110 transition-transform" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
            </svg>

            <span id="google-text">Daftar Siswa dengan Google</span>
        </a>
        @endif

        <!-- FOOTER -->
        <div class="mt-6 pt-5 border-t border-[#eee4da] text-center text-xs text-[#8b7969] space-y-3">

            <p>
                Sudah memiliki akun?

                <a
                    href="{{ route('login') }}"
                    class="text-[#795238] font-extrabold hover:text-[#a77b58] transition underline underline-offset-4"
                >
                    Masuk Sekarang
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

    <!-- SCRIPT TAB SISWA / GURU -->
    <script>
        const googleBaseUrl = @json(route('auth.google'));

        function switchRole(role) {
            const tabSiswa = document.getElementById('tab-siswa');
            const tabGuru = document.getElementById('tab-guru');

            const roleInput = document.getElementById('role-input');
            const googleBtn = document.getElementById('google-sso-btn');

            const roleBadge = document.getElementById('role-badge');
            const roleBadgeText = document.getElementById('role-badge-text');

            const roleHeading = document.getElementById('role-heading');
            const roleSubtitle = document.getElementById('role-subtitle');
            const labelName = document.getElementById('label-name');

            const emailInput = document.getElementById('email');
            const submitText = document.getElementById('submit-text');
            const googleText = document.getElementById('google-text');

            const isGuru = role === 'guru';

            // Update role yang akan dikirim ke Laravel.
            roleInput.value = isGuru ? 'guru' : 'siswa';

            // Update tab aktif.
            tabSiswa.classList.toggle('active', !isGuru);
            tabGuru.classList.toggle('active', isGuru);

            tabSiswa.setAttribute('aria-pressed', String(!isGuru));
            tabGuru.setAttribute('aria-pressed', String(isGuru));

            // Update informasi formulir.
            if (isGuru) {
                roleBadgeText.textContent = 'Pendaftaran Guru / Pengajar';
                roleHeading.textContent = 'Buat Akun Guru 👨‍🏫';

                roleSubtitle.textContent =
                    'Daftar sebagai guru untuk membuat dan mengelola modul praktikum C++.';

                labelName.textContent = 'Nama Lengkap Guru';
                emailInput.placeholder = 'guru@smk.sch.id atau email pribadi';

                submitText.textContent = 'Daftar Akun Guru';
                googleText.textContent = 'Daftar Guru dengan Google';
            } else {
                roleBadgeText.textContent = 'Pendaftaran Siswa Baru';
                roleHeading.textContent = 'Buat Akun Siswa 🚀';

                roleSubtitle.textContent =
                    'Daftar sekarang untuk mulai belajar koding C++ dengan bimbingan AI.';

                labelName.textContent = 'Nama Lengkap Siswa';
                emailInput.placeholder = 'nama@siswa.smk.sch.id';

                submitText.textContent = 'Daftar Akun Siswa';
                googleText.textContent = 'Daftar Siswa dengan Google';
            }

            // Google SSO mengikuti role yang dipilih.
            const googleUrl = new URL(googleBaseUrl, window.location.origin);
            googleUrl.searchParams.set('role', role);

            googleBtn.href = googleUrl.toString();

            // Pertahankan tampilan badge bernuansa cokelat.
            roleBadge.className =
                'role-badge inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold mb-3 transition-all duration-300';
        }

        // Pulihkan role jika validasi Laravel mengembalikan halaman.
        document.addEventListener('DOMContentLoaded', function () {
            const oldRole = document.getElementById('role-input').value;

            switchRole(oldRole === 'guru' ? 'guru' : 'siswa');
        });
    </script>

</body>
</html>
