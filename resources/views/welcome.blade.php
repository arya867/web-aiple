<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web AIPLE - Platform Pembelajaran C++ Berbasis AI</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fira+Code:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --ivory: #faf8f5;
            --white: #ffffff;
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
            overflow-x: hidden;
        }

        .font-code {
            font-family: 'Fira Code', monospace;
        }

        ::selection {
            background: #d8c1aa;
            color: var(--coffee-dark);
        }

        /* BACKGROUND */

        .bg-tech-grid {
            background-image:
                linear-gradient(to right, rgba(121,82,56,.035) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(121,82,56,.035) 1px, transparent 1px);
            background-size: 48px 48px;
        }

        .bg-cyber-dots {
            background-image:
                radial-gradient(rgba(176,137,104,.15) 1px, transparent 1px);
            background-size: 30px 30px;
        }

        .ambient {
            background: radial-gradient(
                ellipse,
                rgba(176,137,104,.16),
                transparent 70%
            );
            filter: blur(25px);
        }

        /* ANIMATIONS */

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-12px);
            }
        }

        @keyframes float-card {
            0%, 100% {
                transform: translateY(0) rotate(-1deg);
            }
            50% {
                transform: translateY(-12px) rotate(1deg);
            }
        }

        @keyframes rotate-ring {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes scanline {
            from { transform: translateY(-100%); }
            to { transform: translateY(700%); }
        }

        @keyframes pulse-soft {
            0%, 100% {
                opacity: .55;
                transform: scale(1);
            }
            50% {
                opacity: 1;
                transform: scale(1.08);
            }
        }

        @keyframes wave {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(-20deg); }
        }

        @keyframes fade-up {
            from {
                opacity: 0;
                transform: translateY(22px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-float {
            animation: float 5s ease-in-out infinite;
        }

        .animate-float-card {
            animation: float-card 8s ease-in-out infinite;
        }

        .animate-ring {
            animation: rotate-ring 45s linear infinite;
        }

        .animate-scan {
            animation: scanline 12s linear infinite;
        }

        .animate-pulse-soft {
            animation: pulse-soft 3s ease-in-out infinite;
        }

        .animate-wave {
            animation: wave 2s ease-in-out infinite;
            transform-origin: 145px 125px;
        }

        .fade-up {
            animation: fade-up .8s ease both;
        }

        .delay-1 { animation-delay: .12s; }
        .delay-2 { animation-delay: .24s; }
        .delay-3 { animation-delay: .36s; }

        /* NAVBAR */

        .navbar {
            background: rgba(250,248,245,.88);
            border-bottom: 1px solid rgba(231,217,202,.9);
            box-shadow: 0 8px 30px rgba(73,56,44,.04);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .logo-box {
            background: linear-gradient(135deg, var(--coffee), var(--latte));
            box-shadow: 0 8px 20px rgba(121,82,56,.2);
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .logo-link:hover .logo-box {
            transform: rotate(-5deg) scale(1.06);
            box-shadow: 0 12px 26px rgba(121,82,56,.25);
        }

        /* BUTTONS */

        .btn-primary {
            background: linear-gradient(135deg, var(--coffee), #90694a);
            color: white;
            box-shadow: 0 8px 22px rgba(121,82,56,.18);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 28px rgba(121,82,56,.25);
        }

        .btn-secondary {
            background: rgba(255,255,255,.85);
            border: 1px solid var(--border);
            color: var(--coffee-dark);
            transition: all .25s ease;
        }

        .btn-secondary:hover {
            background: var(--soft);
            border-color: var(--latte);
            transform: translateY(-2px);
        }

        /* HERO */

        .hero-title {
            letter-spacing: -.045em;
            line-height: 1.15;
        }

        .text-coffee-gradient {
            background: linear-gradient(
                110deg,
                #795238 0%,
                #a47148 50%,
                #b08968 100%
            );
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-badge {
            background: rgba(255,255,255,.82);
            border: 1px solid var(--border);
            box-shadow: 0 5px 20px rgba(73,56,44,.04);
        }

        /* ROBOT */

        .robot-card {
            background: rgba(255,255,255,.78);
            border: 1px solid var(--border);
            box-shadow: 0 25px 65px rgba(73,56,44,.10);
            backdrop-filter: blur(15px);
        }

        .robot-message {
            background: white;
            border: 1px solid var(--border);
            box-shadow: 0 12px 30px rgba(73,56,44,.08);
        }

        /* CODE CARDS */

        .code-card {
            background: rgba(255,255,255,.92);
            border: 1px solid var(--border);
            box-shadow: 0 15px 35px rgba(73,56,44,.08);
            backdrop-filter: blur(12px);
        }

        /* FEATURE CARDS */

        .feature-card {
            position: relative;
            overflow: hidden;
            background: rgba(255,255,255,.9);
            border: 1px solid var(--border);
            box-shadow: 0 12px 32px rgba(73,56,44,.045);
            transition:
                transform .3s ease,
                box-shadow .3s ease,
                border-color .3s ease;
        }

        .feature-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--coffee), var(--latte));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .35s ease;
        }

        .feature-card:hover {
            transform: translateY(-7px);
            border-color: #cdb49a;
            box-shadow: 0 22px 45px rgba(73,56,44,.10);
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            border-radius: 18px;
            background: var(--soft);
            border: 1px solid var(--border);
            font-size: 27px;
            transition: transform .3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.08) rotate(-4deg);
        }

        /* SUPPORT LEVEL CARDS */

        .level-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(73,56,44,.04);
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .level-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 35px rgba(73,56,44,.09);
        }

        /* SECTION */

        .section-label {
            color: var(--coffee);
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: .18em;
            text-transform: uppercase;
        }

        .section-title {
            color: var(--coffee-dark);
            letter-spacing: -.035em;
        }

        /* FOOTER */

        .footer-link {
            color: var(--muted);
            transition: color .2s ease;
        }

        .footer-link:hover {
            color: var(--coffee);
        }

        @media (max-width: 1279px) {
            .floating-decoration {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .robot-card {
                max-width: 310px;
            }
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

<body class="min-h-screen flex flex-col relative">

    <!-- BACKGROUND DECORATION -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute inset-0 bg-tech-grid"></div>
        <div class="absolute inset-0 bg-cyber-dots opacity-40"></div>

        <div class="ambient absolute -top-40 left-1/4 w-[600px] h-[500px] rounded-full"></div>
        <div class="ambient absolute top-1/3 -right-48 w-[500px] h-[500px] rounded-full"></div>
        <div class="ambient absolute bottom-0 -left-40 w-[450px] h-[400px] rounded-full"></div>

        <div class="absolute top-0 inset-x-0 h-40 bg-gradient-to-b from-[#b08968]/10 to-transparent animate-scan"></div>

        <div class="absolute top-20 left-1/2 -translate-x-1/2 w-[620px] h-[620px] opacity-20 animate-ring">
            <svg viewBox="0 0 200 200" class="w-full h-full" fill="none">
                <circle cx="100" cy="100" r="90" stroke="#b08968" stroke-width=".7" stroke-dasharray="8 10"/>
                <circle cx="100" cy="100" r="72" stroke="#795238" stroke-width=".5" stroke-dasharray="3 12"/>
            </svg>
        </div>

        <!-- Dekorasi kode C++ -->
        <div class="floating-decoration code-card animate-float-card absolute top-36 left-[3%] w-72 rounded-2xl p-4 font-code text-xs text-[#5f5045]">
            <div class="flex items-center gap-2 border-b border-[#e7d9ca] pb-3 mb-3">
                <span class="w-2.5 h-2.5 rounded-full bg-[#c98d79]"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-[#d8b36a]"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-[#91a786]"></span>
                <span class="ml-2 text-[#8b7b6e] text-[10px]">main.cpp</span>
            </div>
            <p><span class="text-[#90694a]">#include</span> &lt;iostream&gt;</p>
            <p><span class="text-[#90694a]">using namespace</span> std;</p>
            <p class="mt-2"><span class="text-[#795238]">int</span> main() {</p>
            <p class="pl-4 text-[#8b7b6e]">// Belajar C++</p>
            <p class="pl-4">cout &lt;&lt; <span class="text-[#8a6d45]">"Web AIPLE"</span>;</p>
            <p class="pl-4"><span class="text-[#795238]">return</span> 0;</p>
            <p>}</p>
        </div>

        <!-- Dekorasi jaringan -->
        <div class="floating-decoration code-card animate-float absolute top-44 right-[3%] w-64 rounded-2xl p-4 font-code text-[11px]">
            <div class="flex justify-between items-center border-b border-[#e7d9ca] pb-2 mb-3">
                <span class="font-bold text-[#795238]">● Network_Config</span>
                <span class="bg-[#f4eee7] text-[#795238] px-2 py-1 rounded">IPv4</span>
            </div>
            <p class="text-[#78685c]">Host: <span class="text-[#49382c]">192.168.1.100</span></p>
            <p class="text-[#78685c]">Subnet: <span class="text-[#49382c]">255.255.255.0</span></p>
            <p class="text-[#78685c]">Gateway: <span class="text-[#795238]">192.168.1.1</span></p>
            <div class="mt-3 bg-[#f4eee7] p-2 rounded-lg text-[#795238]">
                &gt; Network Connected
            </div>
        </div>

        <div class="floating-decoration code-card animate-float absolute bottom-24 left-[4%] rounded-2xl p-4 font-code text-[11px] w-60">
            <p class="font-bold text-[#795238] mb-2">🤖 AI Scaffolding Mode</p>
            <p class="text-[#78685c]">Level: <span class="font-bold text-[#795238]">HIGH SUPPORT</span></p>
            <div class="w-full bg-[#eee5dc] h-1.5 rounded-full mt-3 overflow-hidden">
                <div class="h-full w-[85%] rounded-full bg-gradient-to-r from-[#795238] to-[#b08968]"></div>
            </div>
        </div>
    </div>

    <!-- NAVBAR -->
    <header class="navbar sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">

            <a href="{{ route('home') }}" class="logo-link flex items-center gap-3">
                <div class="logo-box w-11 h-11 rounded-xl flex items-center justify-center text-white text-xl font-black">
                    A
                </div>

                <div>
                    <span class="text-xl font-extrabold tracking-tight text-[#49382c] block leading-none">
                        Web <span class="text-[#795238]">AIPLE</span>
                    </span>
                    <span class="text-[10px] text-[#8b7b6e] font-semibold tracking-wider uppercase">
                        SMK TKJ Learning Hub
                    </span>
                </div>
            </a>

            <div class="flex items-center gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('exercise.show', 1) }}"
                           class="btn-primary inline-flex items-center justify-center font-semibold px-5 py-2.5 rounded-xl text-sm">
                            ⚡ Workspace IDE
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-[#795238] hover:text-[#49382c] font-semibold text-sm px-4 py-2.5">
                            Masuk
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="btn-primary inline-flex items-center justify-center font-semibold px-5 py-2.5 rounded-xl text-sm">
                                Daftar Akun
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <main class="relative z-10 flex-1">
        <section class="relative pt-16 pb-24 md:pt-24 md:pb-32 overflow-hidden">
            <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-12 gap-14 items-center">

                <div class="lg:col-span-7 text-center lg:text-left fade-up">
                    <div class="hero-badge inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold text-[#795238] mb-7">
                        <span class="w-2 h-2 rounded-full bg-[#9baf85] animate-pulse-soft"></span>
                        Asisten Pembelajaran C++ Berbasis AI
                    </div>

                    <h1 class="hero-title text-4xl sm:text-6xl font-extrabold mb-7 text-[#49382c]">
                        Kuasai Pemrograman C++
                        <br class="hidden sm:block">
                        <span class="text-coffee-gradient">
                            Sesuai Kemampuan Logikamu
                        </span>
                    </h1>

                    <p class="text-[#78685c] text-base sm:text-lg leading-relaxed mb-9 max-w-2xl mx-auto lg:mx-0">
                        Platform koding interaktif SMK TKJ. Kamu akan dibimbing oleh
                        <strong class="text-[#795238]">AI Guardrail Tutor</strong>
                        yang siap memberi saran cerdas tanpa langsung memberi bocoran jawaban!
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                        @auth
                            <a href="{{ route('exercise.show', 1) }}"
                               class="btn-primary w-full sm:w-auto px-8 py-4 rounded-xl font-bold flex items-center justify-center gap-2">
                                🚀 Masuk Ke Workspace
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                               class="btn-primary w-full sm:w-auto px-8 py-4 rounded-xl font-bold flex items-center justify-center gap-2">
                                Mulai Belajar Sekarang
                                <span aria-hidden="true">→</span>
                            </a>

                            <a href="{{ route('login') }}"
                               class="btn-secondary w-full sm:w-auto px-8 py-4 rounded-xl font-semibold text-center">
                                Sudah Memiliki Akun?
                            </a>
                        @endauth
                    </div>

                    <div class="mt-9 flex flex-wrap items-center justify-center lg:justify-start gap-x-6 gap-y-3 text-sm text-[#78685c]">
                        <span class="flex items-center gap-2">
                            <span class="text-[#795238]">✓</span> Belajar interaktif
                        </span>
                        <span class="flex items-center gap-2">
                            <span class="text-[#795238]">✓</span> Bimbingan bertahap
                        </span>
                        <span class="flex items-center gap-2">
                            <span class="text-[#795238]">✓</span> Latihan C++
                        </span>
                    </div>
                </div>

                <!-- ROBOT AI -->
                <div class="lg:col-span-5 flex flex-col items-center justify-center fade-up delay-2">

                    <div class="robot-message relative z-10 mb-5 px-6 py-4 rounded-2xl text-center max-w-sm">
                        <span class="text-[11px] font-extrabold text-[#795238] uppercase tracking-widest block mb-2">
                            🤖 Tutor AI AIPLE
                        </span>
                        <p id="robotGreeting" class="text-sm font-bold text-[#49382c] transition-opacity duration-300">
                            Halo! Selamat Datang di Web AIPLE! 👋
                        </p>
                        <div class="absolute left-1/2 -bottom-2 -translate-x-1/2 w-4 h-4 bg-white border-r border-b border-[#e7d9ca] rotate-45"></div>
                    </div>

                    <div class="robot-card animate-float relative w-full max-w-[360px] aspect-square rounded-3xl p-6 flex items-center justify-center">
                        <div class="absolute inset-5 rounded-2xl border border-[#e7d9ca]/70"></div>

                        <div class="absolute top-5 right-5 flex items-center gap-2 text-[10px] font-bold text-[#8b7b6e]">
                            <span class="w-2 h-2 rounded-full bg-[#91a786]"></span>
                            AI ONLINE
                        </div>

                        <svg class="relative w-full max-h-[300px]" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <ellipse cx="100" cy="185" rx="45" ry="7" fill="#795238" opacity=".12"/>

                            <line x1="100" y1="45" x2="100" y2="25" stroke="#795238" stroke-width="4" stroke-linecap="round"/>
                            <circle cx="100" cy="20" r="7" fill="#b08968" class="animate-pulse-soft"/>
                            <circle cx="100" cy="20" r="4" fill="#795238"/>

                            <rect x="36" y="65" width="10" height="20" rx="4" fill="#b08968"/>
                            <rect x="154" y="65" width="10" height="20" rx="4" fill="#b08968"/>

                            <rect x="44" y="45" width="112" height="65" rx="18" fill="#e8ddd2" stroke="#b08968" stroke-width="3"/>
                            <rect x="54" y="53" width="92" height="49" rx="12" fill="#faf8f5"/>

                            <g class="animate-pulse-soft">
                                <circle cx="78" cy="75" r="9" fill="#b08968"/>
                                <circle cx="78" cy="75" r="4" fill="#ffffff"/>
                                <circle cx="122" cy="75" r="9" fill="#b08968"/>
                                <circle cx="122" cy="75" r="4" fill="#ffffff"/>
                            </g>

                            <path d="M85 88 Q100 96 115 88" stroke="#795238" stroke-width="3" stroke-linecap="round" fill="none"/>

                            <g class="animate-wave">
                                <path d="M145 125 C165 115 175 95 170 80" stroke="#795238" stroke-width="6" stroke-linecap="round" fill="none"/>
                                <circle cx="170" cy="80" r="8" fill="#b08968"/>
                            </g>

                            <path d="M55 125 C35 130 25 145 30 155" stroke="#795238" stroke-width="6" stroke-linecap="round" fill="none"/>
                            <circle cx="30" cy="155" r="8" fill="#b08968"/>

                            <rect x="58" y="115" width="84" height="55" rx="14" fill="#e8ddd2" stroke="#b08968" stroke-width="3"/>
                            <rect x="68" y="125" width="64" height="35" rx="8" fill="#faf8f5"/>
                            <text x="100" y="147" font-family="sans-serif" font-weight="bold" font-size="14" fill="#795238" text-anchor="middle">C++</text>
                        </svg>
                    </div>

                    <p class="text-xs text-[#8b7b6e] mt-5 text-center">
                        Teman belajarmu untuk memahami logika pemrograman.
                    </p>
                </div>

            </div>
        </section>

        <!-- FITUR UTAMA -->
        <section id="fitur" class="py-20 bg-[#f4eee7]/75 border-y border-[#e7d9ca]">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center max-w-2xl mx-auto mb-14 fade-up">
                    <span class="section-label">Fitur Utama</span>
                    <h2 class="section-title text-3xl sm:text-4xl font-extrabold mt-4">
                        Dirancang Khusus untuk Pembelajaran Praktis
                    </h2>
                    <p class="text-[#78685c] mt-4 leading-relaxed">
                        Lingkungan belajar yang membantu siswa memahami konsep, berlatih, dan memperbaiki kode secara bertahap.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-7">
                    <div class="feature-card rounded-2xl p-8 fade-up">
                        <div class="feature-icon mb-5">🤖</div>
                        <h3 class="text-xl font-extrabold text-[#49382c] mb-3">
                            AI Guardrail Tutor
                        </h3>
                        <p class="text-[#78685c] text-sm leading-relaxed">
                            Membimbing logika koding secara bertahap tanpa langsung memberikan jawaban jadi.
                        </p>
                    </div>

                    <div class="feature-card rounded-2xl p-8 fade-up delay-1">
                        <div class="feature-icon mb-5">💻</div>
                        <h3 class="text-xl font-extrabold text-[#49382c] mb-3">
                            Monaco Code Editor
                        </h3>
                        <p class="text-[#78685c] text-sm leading-relaxed">
                            Lingkungan koding profesional standar industri langsung di dalam browser Anda.
                        </p>
                    </div>

                    <div class="feature-card rounded-2xl p-8 fade-up delay-2">
                        <div class="feature-icon mb-5">⚡</div>
                        <h3 class="text-xl font-extrabold text-[#49382c] mb-3">
                            Kompilasi Otomatis
                        </h3>
                        <p class="text-[#78685c] text-sm leading-relaxed">
                            Pengujian program otomatis dengan test cases untuk memastikan kode berjalan benar.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- METODE SCAFFOLDING -->
        <section id="metode" class="py-20">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center max-w-2xl mx-auto mb-14 fade-up">
                    <span class="section-label">Metode Fading &amp; Scaffolding</span>
                    <h2 class="section-title text-3xl sm:text-4xl font-extrabold mt-4">
                        3 Tingkat Dukungan Bimbingan AI
                    </h2>
                    <p class="text-[#78685c] mt-4 leading-relaxed">
                        Dukungan pembelajaran disesuaikan dengan tingkat kemandirian siswa.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    <div class="level-card p-7 fade-up">
                        <span class="inline-block bg-[#f4eee7] text-[#795238] text-xs font-extrabold px-3 py-1.5 rounded-lg mb-5 border border-[#e7d9ca]">
                            LEVEL 1
                        </span>
                        <h3 class="text-lg font-extrabold text-[#49382c] mb-3">
                            High Support
                        </h3>
                        <p class="text-[#78685c] text-sm leading-relaxed">
                            Memberikan petunjuk alur logika secara terstruktur dan membantu mengidentifikasi sintaks C++ yang belum tepat.
                        </p>
                    </div>

                    <div class="level-card p-7 fade-up delay-1">
                        <span class="inline-block bg-[#f4eee7] text-[#795238] text-xs font-extrabold px-3 py-1.5 rounded-lg mb-5 border border-[#e7d9ca]">
                            LEVEL 2
                        </span>
                        <h3 class="text-lg font-extrabold text-[#49382c] mb-3">
                            Medium Support
                        </h3>
                        <p class="text-[#78685c] text-sm leading-relaxed">
                            Menggunakan pertanyaan pemancing (metode Sokratik) agar siswa menemukan sendiri letak kesalahan logikanya.
                        </p>
                    </div>

                    <div class="level-card p-7 fade-up delay-2">
                        <span class="inline-block bg-[#f4eee7] text-[#795238] text-xs font-extrabold px-3 py-1.5 rounded-lg mb-5 border border-[#e7d9ca]">
                            LEVEL 3
                        </span>
                        <h3 class="text-lg font-extrabold text-[#49382c] mb-3">
                            Zero Support
                        </h3>
                        <p class="text-[#78685c] text-sm leading-relaxed">
                            Hanya memberikan diagnosis ringkas error kompilasi dan mendorong siswa melakukan pemecahan masalah mandiri.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="mt-auto bg-white border-t border-[#e7d9ca] py-8 relative z-10">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4 text-xs">
            <div class="text-[#8b7b6e] text-center md:text-left">
                &copy; {{ date('Y') }}
                <strong class="text-[#49382c]">Web AIPLE</strong>.
                Platform Pembelajaran C++ SMK TKJ.
            </div>

            <div class="flex items-center gap-6">
                <a href="{{ route('login') }}" class="footer-link">Masuk Akun</a>
                <a href="{{ route('register') }}" class="footer-link">Daftar Akun</a>
            </div>
        </div>
    </footer>

    <!-- JAVASCRIPT SAMBUTAN ROBOT -->
    <script>
        const greetings = [
            'Halo! Selamat Datang di Web AIPLE! 👋',
            'Siap belajar koding C++ hari ini? 💻',
            'Aku AI Tutor yang siap membimbingmu! 🤖',
            'Ayo daftar akun dan mulai latihan! 🚀'
        ];

        let index = 0;

        setInterval(() => {
            index = (index + 1) % greetings.length;

            const element = document.getElementById('robotGreeting');

            if (element) {
                element.style.opacity = '0';

                setTimeout(() => {
                    element.textContent = greetings[index];
                    element.style.opacity = '1';
                }, 300);
            }
        }, 3500);
    </script>

</body>
</html>