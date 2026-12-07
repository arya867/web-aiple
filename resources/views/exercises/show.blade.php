<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $exercise->title }} - Web AIPLE IDE</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.39.0/min/vs/loader.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ivory: '#FAF8F5',
                        paper: '#FFFFFF',
                        coffee: '#795238',
                        'coffee-dark': '#49382C',
                        latte: '#B08968',
                        cream: '#F4EEE7',
                        muted: '#78685C',
                        line: '#E7D9CA',
                        sage: '#60784F'
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        code: ['Fira Code', 'monospace']
                    },
                    boxShadow: {
                        soft: '0 10px 30px rgba(73, 56, 44, 0.06)',
                        panel: '0 4px 16px rgba(73, 56, 44, 0.04)'
                    }
                }
            }
        };
    </script>

    <style>
        * { box-sizing: border-box; }

        :root { color-scheme: light; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #FAF8F5;
            color: #49382C;
        }

        .font-code { font-family: 'Fira Code', monospace; }

        .page-pattern {
            background-image: radial-gradient(
                rgba(121, 82, 56, 0.10) 1px,
                transparent 1px
            );
            background-size: 24px 24px;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .coffee-gradient {
            background: linear-gradient(
                135deg,
                #49382C 0%,
                #795238 55%,
                #9A7456 100%
            );
        }

        .soft-gradient {
            background: linear-gradient(135deg, #FFFFFF, #F8F1E9);
        }

        .panel {
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #E7D9CA;
            border-radius: 20px;
            box-shadow: 0 4px 16px rgba(73, 56, 44, 0.035);
        }

        .panel-heading {
            color: #9A8069;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .soft-scrollbar {
            scrollbar-width: thin;
            scrollbar-color: #C7AD95 transparent;
        }

        .soft-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        .soft-scrollbar::-webkit-scrollbar-thumb {
            background: #C7AD95;
            border-radius: 20px;
        }

        .soft-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .action-btn {
            transition:
                transform .2s ease,
                background .2s ease,
                box-shadow .2s ease,
                border-color .2s ease;
        }

        .action-btn:hover { transform: translateY(-1px); }
        .action-btn:active { transform: translateY(0); }

        .chat-bubble {
            max-width: 94%;
            overflow-wrap: anywhere;
            line-height: 1.7;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            display: inline-block;
        }

        #editor {
            min-height: 300px;
            width: 100%;
        }

        .workspace { min-height: 0; }

        .workspace-panel,
        .editor-panel,
        .chat-panel {
            min-width: 0;
        }

        .chat-message-content {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-up { animation: fadeUp .45s ease both; }

        @media (max-width: 1023px) {
            body {
                height: auto;
                min-height: 100vh;
                overflow: auto;
            }

            .workspace {
                grid-template-columns: minmax(0, 1fr);
                overflow: visible;
            }

            .workspace-panel {
                min-height: auto;
                border-right: 0;
                border-bottom: 1px solid #E7D9CA;
                overflow: visible;
            }

            .editor-panel {
                height: 650px;
                min-height: 500px;
                border-right: 0;
                border-bottom: 1px solid #E7D9CA;
            }

            .chat-panel {
                height: 560px;
                min-height: 460px;
            }

            #editor { min-height: 250px; }
        }

        @media (min-width: 1024px) {
            body {
                height: 100dvh;
                overflow: hidden;
            }

            .workspace {
                min-height: 0;
                overflow: hidden;
            }

            .workspace-panel {
                min-height: 0;
                overflow-y: auto;
            }

            .editor-panel,
            .chat-panel {
                min-height: 0;
                overflow: hidden;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body class="flex flex-col overflow-x-hidden selection:bg-[#E7D9CA] selection:text-[#49382C]">

    <!-- BACKGROUND -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-32 h-96 w-96 rounded-full bg-[#E8D7C5]/35 blur-3xl"></div>
        <div class="absolute top-[45%] -left-40 h-80 w-80 rounded-full bg-[#F0E5D9]/60 blur-3xl"></div>
        <div class="absolute inset-0 page-pattern opacity-50"></div>
    </div>

    <!-- HEADER -->
    <header class="relative z-20 shrink-0 border-b border-line/80 glass-nav">
        <div class="flex min-h-[76px] flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6">

            <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                <a href="{{ route('dashboard') }}"
                   class="action-btn inline-flex shrink-0 items-center gap-2 rounded-xl border border-line bg-white px-3 py-2.5 text-xs font-bold text-coffee-dark hover:bg-cream">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span class="hidden sm:inline">Dashboard</span>
                    <span class="sm:hidden">Kembali</span>
                </a>

                <div class="hidden h-10 w-px bg-line sm:block"></div>

                <a href="{{ route('dashboard') }}" class="hidden items-center gap-2.5 sm:flex shrink-0">
                    <div class="coffee-gradient flex h-10 w-10 items-center justify-center rounded-xl text-lg font-extrabold text-white shadow-sm">
                        A
                    </div>
                    <div>
                        <p class="text-sm font-extrabold leading-tight text-coffee-dark">
                            Web <span class="text-coffee">AIPLE</span>
                        </p>
                        <p class="mt-1 text-[9px] font-semibold uppercase tracking-[.13em] text-muted">
                            Learning Workspace
                        </p>
                    </div>
                </a>

                <div class="hidden h-9 w-px bg-line sm:block"></div>

                <div class="min-w-0">
                    <div class="mb-1 flex items-center gap-2">
                        <span class="rounded-md border border-line bg-cream px-2 py-1 text-[9px] font-extrabold uppercase tracking-wider text-coffee">
                            AIPLE IDE
                        </span>
                        <span class="hidden text-[10px] font-medium text-muted sm:inline">
                            C++ Workspace
                        </span>
                    </div>

                    <h1 class="max-w-[170px] truncate text-sm font-extrabold text-coffee-dark sm:max-w-sm sm:text-base">
                        {{ $exercise->title }}
                    </h1>

                    <p class="mt-0.5 max-w-[170px] truncate text-[10px] font-medium text-muted sm:max-w-sm">
                        {{ $exercise->module->title ?? 'Modul C++' }}
                    </p>
                </div>
            </div>

            <!-- TOMBOL JALANKAN HANYA JIKA BELUM SELESAI -->
            @if (!$isCompleted)
                <button id="runBtn"
                        type="button"
                        onclick="runCode()"
                        class="action-btn inline-flex items-center gap-2 rounded-xl bg-[#60784F] px-3.5 py-3 text-xs font-extrabold text-white shadow-sm hover:bg-[#506541] disabled:cursor-not-allowed disabled:opacity-60 sm:px-5">
                    <span id="runIcon" aria-hidden="true">▶</span>
                    <span id="runBtnText">Jalankan Kode</span>
                </button>
            @else
                <span class="inline-flex items-center gap-2 rounded-xl border border-[#D9E5D0] bg-[#F0F5EB] px-4 py-3 text-xs font-extrabold text-[#60784F]">
                    <span>✓</span>
                    Soal Selesai
                </span>
            @endif
        </div>
    </header>

    @if (!$isCompleted)
        <!-- TAB NAVIGASI KHUSUS HP/TABLET -->
        <div id="mobileTabs" class="lg:hidden sticky top-0 z-30 flex border-b border-line bg-white px-2 py-2 gap-1.5 shadow-sm">
            <button type="button" onclick="switchMobileTab('soal')" data-tab="soal"
                class="mobile-tab-btn flex-1 rounded-xl px-3 py-2 text-xs font-bold bg-cream text-coffee transition">
                📖 Soal
            </button>
            <button type="button" onclick="switchMobileTab('editor')" data-tab="editor"
                class="mobile-tab-btn flex-1 rounded-xl px-3 py-2 text-xs font-bold text-muted hover:bg-ivory transition">
                💻 Editor
            </button>
            <button type="button" onclick="switchMobileTab('ai')" data-tab="ai"
                class="mobile-tab-btn flex-1 rounded-xl px-3 py-2 text-xs font-bold text-muted hover:bg-ivory transition">
                🤖 AI Tutor
            </button>
        </div>
    @endif

    @if ($isCompleted)

        <!-- HALAMAN JIKA SOAL SUDAH SELESAI -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-8">
            <div class="mx-auto max-w-3xl">

                <section class="panel p-6 sm:p-8">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-[#D9E5D0] bg-[#F0F5EB] text-3xl text-[#60784F]">
                        ✓
                    </div>

                    <div class="mt-5 text-center">
                        <p class="panel-heading">Web AIPLE · C++ Workspace</p>

                        <h2 class="mt-2 text-2xl font-extrabold text-coffee-dark">
                            Soal Sudah Dikerjakan
                        </h2>

                        <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-muted">
                            Selamat! Kamu sudah berhasil menyelesaikan soal
                            <strong>{{ $exercise->title }}</strong>.
                            Soal ini telah dikunci sehingga kamu dapat melanjutkan
                            pembelajaran ke soal berikutnya.
                        </p>
                    </div>

                    <div class="mt-7 rounded-2xl border border-[#D9E5D0] bg-[#F5F8F1] p-4 sm:p-5">
                        <div class="mb-3 flex items-center gap-2">
                            <span class="text-lg">✓</span>
                            <h3 class="text-sm font-extrabold text-[#506541]">
                                Output Jawaban yang Berhasil
                            </h3>
                        </div>

                        <pre class="soft-scrollbar overflow-x-auto whitespace-pre-wrap break-words rounded-xl border border-[#E0E8D9] bg-white p-4 font-code text-xs leading-6 text-[#60784F]">{{ $completedSubmission->output ?? 'Output tidak tersedia.' }}</pre>
                    </div>

                    <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                        <a href="{{ route('dashboard') }}"
                           class="action-btn inline-flex items-center justify-center gap-2 rounded-xl bg-[#60784F] px-6 py-3 text-sm font-extrabold text-white hover:bg-[#506541]">
                            Kembali ke Daftar Modul
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>

                    <p class="mt-4 text-center text-xs leading-6 text-muted">
                        Editor kode dan AI Tutor untuk soal ini tidak lagi tersedia
                        karena soal telah berhasil diselesaikan.
                    </p>
                </section>

            </div>
        </main>

    @else

        <!-- WORKSPACE NORMAL -->
        <main class="workspace grid flex-1 grid-cols-12 overflow-hidden">

            <!-- KOLOM 1: INSTRUKSI SOAL -->
            <aside class="workspace-panel col-span-12 border-b border-line bg-[#F8F4EF] p-4 sm:p-6 lg:col-span-3 lg:border-b-0 lg:border-r">

                <div class="mb-5 flex items-center justify-between gap-3">
                    <div>
                        <p class="panel-heading">Learning Space</p>
                        <h2 class="mt-1 text-base font-extrabold text-coffee-dark">
                            Instruksi Soal
                        </h2>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl border border-line bg-white text-xl shadow-panel">
                        📘
                    </div>
                </div>

                <section class="panel p-4 sm:p-5">
                    <div class="mb-3 flex items-center gap-2.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-cream">📋</div>
                        <h3 class="text-xs font-extrabold text-coffee-dark">Deskripsi Tugas</h3>
                    </div>

                    <div class="whitespace-pre-line break-words text-xs leading-7 text-muted">{{ $exercise->problem_statement }}</div>
                </section>

                @if ($exercise->expected_output)
                    <section class="mt-4 rounded-2xl border border-[#D9E5D0] bg-[#F5F8F1] p-4 sm:p-5">
                        <div class="mb-3 flex items-center gap-2.5">
                            <div class="flex h-8 w-8 items-center justify-center rounded-xl border border-[#D9E5D0] bg-white text-[#60784F]">✓</div>
                            <h3 class="text-xs font-extrabold text-[#506541]">Target Output</h3>
                        </div>

                        <pre class="soft-scrollbar overflow-x-auto whitespace-pre-wrap break-words rounded-xl border border-[#E0E8D9] bg-white p-4 font-code text-xs leading-6 text-[#60784F]">{{ $exercise->expected_output }}</pre>

                        <p class="mt-3 text-[10px] leading-5 text-muted">
                            Gunakan output ini sebagai acuan untuk memeriksa hasil program.
                        </p>
                    </section>
                @endif

                <section class="panel mt-4 p-4">
                    <div class="mb-4 flex items-center gap-2.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#F8EBDD]">💡</div>
                        <h3 class="text-xs font-extrabold text-coffee-dark">Tips Belajar</h3>
                    </div>

                    <ul class="space-y-4 text-[11px] leading-5 text-muted">
                        <li class="flex gap-3">
                            <span class="font-code text-[10px] font-bold text-latte">01</span>
                            <span>Baca instruksi soal sebelum mulai menulis kode.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="font-code text-[10px] font-bold text-latte">02</span>
                            <span>Jalankan program dan perhatikan pesan terminal.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="font-code text-[10px] font-bold text-latte">03</span>
                            <span>Gunakan AI Tutor untuk memahami konsep dan memperbaiki kesalahan.</span>
                        </li>
                    </ul>
                </section>

                <div class="soft-gradient mt-4 rounded-2xl border border-line p-4">
                    <div class="flex items-start gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-line bg-white">🎯</div>
                        <div>
                            <p class="text-[11px] font-extrabold text-coffee-dark">Fokus pada Proses</p>
                            <p class="mt-1 text-[10px] leading-5 text-muted">
                                Pahami logika program, bukan hanya hasil akhirnya.
                            </p>
                        </div>
                    </div>
                </div>

            </aside>

            <!-- KOLOM 2: EDITOR DAN TERMINAL -->
            <section class="editor-panel col-span-12 flex flex-col border-b border-line bg-white lg:col-span-6 lg:border-b-0 lg:border-r">

                <div class="flex shrink-0 items-center justify-between gap-3 border-b border-line bg-white px-4 py-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex items-center gap-1.5" aria-hidden="true">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#D98B82]"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-[#D9B46D]"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-[#8DA77B]"></span>
                        </div>

                        <div class="h-5 w-px bg-line"></div>

                        <div class="flex items-center gap-2 rounded-lg border border-line bg-ivory px-3 py-2">
                            <span class="text-xs">⌘</span>
                            <span class="text-[11px] font-bold text-coffee-dark">main.cpp</span>
                        </div>
                    </div>

                    <span id="editorStatus" class="shrink-0 text-[10px] font-semibold text-muted">
                        Memuat editor...
                    </span>
                </div>

                <div id="editor" class="min-h-0 flex-1 bg-[#FFFEFC]"></div>

                <!-- TERMINAL -->
                <div class="flex h-56 shrink-0 flex-col border-t border-line bg-[#FAF8F5] sm:h-60 lg:h-56">
                    <div class="flex items-center justify-between border-b border-line bg-white px-4 py-3">
                        <div class="flex items-center gap-2.5">
                            <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-cream">⌘</div>
                            <h3 class="text-[10px] font-extrabold uppercase tracking-widest text-coffee-dark">
                                Terminal Output
                            </h3>
                        </div>

                        <span id="statusBadge" class="rounded-lg border border-line bg-cream px-2.5 py-1 text-[10px] font-bold text-muted">
                            Ready
                        </span>
                    </div>

                    <div class="flex min-h-0 flex-1 flex-col">
                        <div class="flex items-center gap-2 px-4 pt-3 text-[10px] text-muted">
                            <span class="text-sage">➜</span>
                            <span class="font-code">program.cpp</span>
                        </div>

                        <pre id="outputTerminal" aria-live="polite" class="soft-scrollbar min-h-0 flex-1 overflow-auto whitespace-pre-wrap break-words px-4 py-3 font-code text-xs leading-6 text-muted">Klik tombol "Jalankan Kode" untuk menjalankan program C++ Anda...</pre>
                    </div>
                </div>

            </section>

            <!-- KOLOM 3: AI TUTOR -->
            <aside class="chat-panel col-span-12 flex flex-col bg-[#FCFAF7] lg:col-span-3">

                <div class="flex shrink-0 items-center justify-between gap-2 border-b border-line bg-white px-4 py-4">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-line bg-cream text-lg">
                            🤖
                            <span class="absolute -bottom-1 -right-1 h-3 w-3 rounded-full border-2 border-white bg-[#718B5E]"></span>
                        </div>

                        <div class="min-w-0">
                            <h3 class="truncate text-xs font-extrabold text-coffee-dark">AIPLE Gemini Tutor</h3>
                            <p class="mt-1 text-[10px] text-muted">Asisten belajar C++</p>
                        </div>
                    </div>

                    <span class="shrink-0 rounded-lg border border-line bg-cream px-2 py-1 text-[9px] font-extrabold text-coffee">
                        AI TUTOR
                    </span>
                </div>

                <div id="aiWelcomeBanner" class="shrink-0 border-b border-line/80 p-4">
                    <div class="relative rounded-2xl border border-line bg-white p-4">
                        <button type="button"
                                onclick="document.getElementById('aiWelcomeBanner')?.remove()"
                                aria-label="Tutup pesan sambutan"
                                class="absolute right-3 top-3 flex h-6 w-6 items-center justify-center rounded-lg text-xs font-bold text-muted hover:bg-cream hover:text-coffee-dark transition">
                            ✕
                        </button>
                        <div class="mb-2 flex items-center gap-2 pr-6">
                            <span class="text-base">👋</span>
                            <p class="text-xs font-extrabold text-coffee-dark">Halo, selamat belajar!</p>
                        </div>

                        <p class="text-[11px] leading-6 text-muted">
                            Saya siap membantu memahami konsep C++, mencari penyebab error,
                            dan memberikan petunjuk agar kamu bisa menyelesaikan soal secara mandiri.
                        </p>

                        <div class="mt-3 flex items-center gap-2 border-t border-[#F0E7DE] pt-3">
                            <span class="status-dot bg-[#718B5E]"></span>
                            <span class="text-[10px] font-semibold text-muted">
                                Siap mendampingi proses belajarmu
                            </span>
                        </div>
                    </div>
                </div>

                <!-- CHAT -->
                <div id="chatBox" aria-live="polite" class="soft-scrollbar flex-1 space-y-4 overflow-y-auto p-4">
                    <div class="flex items-start gap-2">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border border-line bg-white text-sm">🤖</div>
                        <div class="chat-bubble rounded-2xl rounded-tl-md border border-line bg-white p-3 text-xs text-coffee-dark shadow-panel">
                            <p class="mb-1 text-[10px] font-extrabold text-latte">AI Tutor</p>
                            <div class="chat-message-content">
                                Mulai dengan menulis kode di editor. Jika mengalami kesulitan, tanyakan di sini!
                            </div>
                        </div>
                    </div>
                </div>

                <!-- QUICK PROMPTS -->
                <div class="shrink-0 border-t border-line/80 px-3 pb-3 pt-3">
                    <p class="mb-2 px-1 text-[9px] font-extrabold uppercase tracking-widest text-muted">
                        Pertanyaan Cepat
                    </p>

                    <div class="flex flex-wrap gap-2">
                        <button type="button"
                                onclick="usePrompt('Jelaskan kode C++ saya secara bertahap.')"
                                class="action-btn rounded-lg border border-line bg-white px-2.5 py-2 text-[10px] font-semibold text-coffee hover:border-latte hover:bg-cream">
                            Jelaskan kode
                        </button>

                        <button type="button"
                                onclick="usePrompt('Bantu saya menemukan kesalahan pada kode ini.')"
                                class="action-btn rounded-lg border border-line bg-white px-2.5 py-2 text-[10px] font-semibold text-coffee hover:border-latte hover:bg-cream">
                            Cari error
                        </button>

                        <button type="button"
                                onclick="usePrompt('Berikan petunjuk untuk menyelesaikan soal ini tanpa langsung memberikan jawaban lengkap.')"
                                class="action-btn rounded-lg border border-line bg-white px-2.5 py-2 text-[10px] font-semibold text-coffee hover:border-latte hover:bg-cream">
                            Beri petunjuk
                        </button>
                    </div>
                </div>

                <!-- CHAT INPUT -->
                <form id="chatForm" class="shrink-0 border-t border-line bg-white p-3 sm:p-4">
                    <label for="aiQuery" class="mb-2 block text-[10px] font-extrabold text-coffee-dark">
                        Pesan untuk AI Tutor
                    </label>

                    <div class="rounded-2xl border border-line bg-ivory p-2 transition focus-within:border-latte focus-within:ring-2 focus-within:ring-[#B08968]/10">
                        <textarea id="aiQuery"
                                  rows="2"
                                  maxlength="3000"
                                  placeholder="Tulis pertanyaanmu di sini..."
                                  class="soft-scrollbar block w-full resize-none bg-transparent px-2 py-1.5 text-xs leading-6 text-coffee-dark outline-none placeholder:text-[#B6A697]"></textarea>

                        <div class="mt-2 flex items-center justify-between gap-2 border-t border-line pt-2">
                            <span class="text-[9px] text-muted">Enter untuk mengirim</span>

                            <button id="sendBtn"
                                    type="submit"
                                    class="action-btn flex items-center gap-2 rounded-xl bg-coffee px-4 py-2.5 text-[11px] font-extrabold text-white shadow-sm hover:bg-coffee-dark disabled:cursor-not-allowed disabled:opacity-50">
                                <span id="sendBtnText">Kirim</span>
                                <span aria-hidden="true">➜</span>
                            </button>
                        </div>
                    </div>

                    <p class="mt-2 text-center text-[9px] leading-4 text-muted">
                        Gunakan AI sebagai pendamping belajar, bukan pengganti pemahamanmu.
                    </p>
                </form>

            </aside>
        </main>

        <!-- JAVASCRIPT HANYA DIMUAT KETIKA SOAL BELUM SELESAI -->
        <script>
            let editor = null;
            let isEditorReady = false;
            let isRunning = false;
            let isAskingAI = false;
            let isCompleted = false;

            const defaultCode = {{ Illuminate\Support\Js::from($exercise->starter_code ?? "#include <iostream>\n\nint main() {\n    std::cout << \"Hello World!\";\n    return 0;\n}") }};

            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const exerciseId = {{ (int) $exercise->id }};

            const editorStatus = document.getElementById('editorStatus');
            const outputTerminal = document.getElementById('outputTerminal');
            const statusBadge = document.getElementById('statusBadge');
            const runBtn = document.getElementById('runBtn');
            const runBtnText = document.getElementById('runBtnText');
            const runIcon = document.getElementById('runIcon');
            const chatBox = document.getElementById('chatBox');
            const aiQuery = document.getElementById('aiQuery');
            const sendBtn = document.getElementById('sendBtn');
            const sendBtnText = document.getElementById('sendBtnText');

            // TERMINAL HELPERS
            function setTerminalStatus(label, colorClass) {
                statusBadge.textContent = label;
                statusBadge.className =
                    'rounded-lg border px-2.5 py-1 text-[10px] font-bold ' + colorClass;
            }

            function setTerminalOutput(message, colorClass = 'text-muted') {
                outputTerminal.textContent = message;
                outputTerminal.className =
                    'soft-scrollbar min-h-0 flex-1 overflow-auto whitespace-pre-wrap break-words px-4 py-3 font-code text-xs leading-6 ' +
                    colorClass;
            }

            function scrollChatToBottom() {
                chatBox.scrollTop = chatBox.scrollHeight;
            }

            // CHAT MESSAGE HELPER
            function addChatMessage(role, message, type = 'normal') {
                const row = document.createElement('div');

                row.className = 'flex items-start gap-2 ' +
                    (role === 'user' ? 'justify-end' : '');

                if (role !== 'user') {
                    const avatar = document.createElement('div');

                    avatar.className =
                        'flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border ' +
                        (type === 'error'
                            ? 'border-[#E9C9C5] bg-[#FBEEEC] text-[#A64B42]'
                            : 'border-line bg-white text-sm');

                    avatar.textContent = type === 'error' ? '!' : '🤖';
                    row.appendChild(avatar);
                }

                const bubble = document.createElement('div');

                if (type === 'error') {
                    bubble.className =
                        'chat-bubble rounded-2xl rounded-tl-md border border-[#E9C9C5] bg-[#FBF1EF] p-3 text-xs text-[#8F3F37]';
                } else if (role === 'user') {
                    bubble.className =
                        'chat-bubble rounded-2xl rounded-tr-md border border-[#D9C5B2] bg-[#F1E7DC] p-3 text-xs text-coffee-dark';
                } else {
                    bubble.className =
                        'chat-bubble rounded-2xl rounded-tl-md border border-line bg-white p-3 text-xs text-coffee-dark shadow-panel';
                }

                const label = document.createElement('p');

                label.className = 'mb-1 text-[10px] font-extrabold ' +
                    (type === 'error'
                        ? 'text-[#A64B42]'
                        : role === 'user'
                            ? 'text-coffee'
                            : 'text-latte');

                label.textContent = type === 'error'
                    ? 'Informasi'
                    : role === 'user'
                        ? 'Anda'
                        : 'AI Tutor';

                const content = document.createElement('div');
                content.className = 'chat-message-content';
                content.textContent = message;

                bubble.appendChild(label);
                bubble.appendChild(content);
                row.appendChild(bubble);
                chatBox.appendChild(row);

                scrollChatToBottom();
                return row;
            }

            @if(isset($chatHistory) && $chatHistory->isNotEmpty())
                const initialChatHistory = @json($chatHistory->map(fn ($c) => ['role' => $c->role, 'message' => $c->message])->values());
                initialChatHistory.forEach((item) => addChatMessage(item.role, item.message));
            @endif

            function switchMobileTab(tab) {
                const soalPanel = document.querySelector('.workspace-panel');
                const editorPanel = document.querySelector('.editor-panel');
                const chatPanel = document.querySelector('.chat-panel');
                if (!soalPanel || !editorPanel || !chatPanel) return;

                soalPanel.classList.toggle('hidden', tab !== 'soal');
                soalPanel.classList.add('lg:block');

                editorPanel.classList.toggle('hidden', tab !== 'editor');
                editorPanel.classList.add('lg:flex');

                chatPanel.classList.toggle('hidden', tab !== 'ai');
                chatPanel.classList.add('lg:flex');

                document.querySelectorAll('.mobile-tab-btn').forEach((btn) => {
                    const active = btn.dataset.tab === tab;
                    btn.classList.toggle('bg-cream', active);
                    btn.classList.toggle('text-coffee', active);
                    btn.classList.toggle('text-muted', !active);
                });

                if (tab === 'editor' && typeof editor !== 'undefined' && editor.resize) {
                    setTimeout(() => editor.resize(), 50);
                }
                if (tab === 'ai') {
                    scrollChatToBottom();
                }
            }

            if (window.innerWidth < 1024) {
                switchMobileTab('soal');
            }

            function addLoadingMessage() {
                const row = addChatMessage(
                    'assistant',
                    'AI Tutor sedang menyiapkan jawaban...'
                );

                const content = row.querySelector('.chat-message-content');

                if (content) {
                    content.classList.add('animate-pulse');
                }

                return row;
            }

            async function readJsonResponse(response) {
                const text = await response.text();

                try {
                    return text ? JSON.parse(text) : {};
                } catch {
                    return {
                        message: response.ok
                            ? 'Server mengembalikan respons yang tidak valid.'
                            : 'Server gagal memproses permintaan. Periksa log Laravel.'
                    };
                }
            }

            // MONACO EDITOR
            require.config({
                paths: {
                    vs: 'https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.39.0/min/vs'
                }
            });

            require(['vs/editor/editor.main'], function () {
                monaco.editor.defineTheme('aiple-coffee', {
                    base: 'vs',
                    inherit: true,
                    rules: [
                        { token: 'comment', foreground: '9A8B7D', fontStyle: 'italic' },
                        { token: 'keyword', foreground: '795238', fontStyle: 'bold' },
                        { token: 'keyword.control', foreground: '795238', fontStyle: 'bold' },
                        { token: 'string', foreground: '60784F' },
                        { token: 'number', foreground: 'A36C3F' },
                        { token: 'type', foreground: '80608D' },
                        { token: 'type.identifier', foreground: '80608D' },
                        { token: 'identifier', foreground: '49382C' },
                        { token: 'delimiter', foreground: '8A7766' },
                        { token: 'operators', foreground: '795238' }
                    ],
                    colors: {
                        'editor.background': '#FFFEFC',
                        'editor.foreground': '#49382C',
                        'editorLineNumber.foreground': '#C2B3A5',
                        'editorLineNumber.activeForeground': '#795238',
                        'editorCursor.foreground': '#795238',
                        'editor.selectionBackground': '#E8D7C5',
                        'editor.inactiveSelectionBackground': '#F1E7DC',
                        'editor.lineHighlightBackground': '#F8F3ED',
                        'editorLineNumber.dimmedForeground': '#D6C9BD',
                        'editorGutter.background': '#FFFEFC',
                        'editorIndentGuide.background1': '#EEE5DC',
                        'editorIndentGuide.activeBackground1': '#CDB69F',
                        'editorBracketMatch.background': '#F1E7DC',
                        'editorBracketMatch.border': '#C9AB90',
                        'editorWhitespace.foreground': '#E7DCD0',
                        'editorWidget.background': '#FFFFFF',
                        'editorWidget.border': '#E7D9CA',
                        'editorSuggestWidget.background': '#FFFFFF',
                        'editorSuggestWidget.border': '#E7D9CA',
                        'editorSuggestWidget.selectedBackground': '#F4EEE7',
                        'scrollbarSlider.background': '#D8C7B680',
                        'scrollbarSlider.hoverBackground': '#C7AD95A0',
                        'scrollbarSlider.activeBackground': '#B08968A0'
                    }
                });

                editor = monaco.editor.create(
                    document.getElementById('editor'),
                    {
                        value: defaultCode,
                        language: 'cpp',
                        theme: 'aiple-coffee',
                        automaticLayout: true,
                        fontSize: 13,
                        fontFamily: 'Fira Code, monospace',
                        lineHeight: 23,
                        minimap: { enabled: false },
                        scrollBeyondLastLine: false,
                        roundedSelection: true,
                        padding: { top: 16, bottom: 16 },
                        tabSize: 4,
                        insertSpaces: true,
                        wordWrap: 'on',
                        renderLineHighlight: 'all',
                        cursorBlinking: 'smooth',
                        smoothScrolling: true,
                        bracketPairColorization: { enabled: true },
                        accessibilitySupport: 'auto'
                    }
                );

                isEditorReady = true;
                editorStatus.textContent = 'C++ · Siap';
                editorStatus.className =
                    'shrink-0 text-[10px] font-semibold text-[#60784F]';
            });

            require.onError = function () {
                editorStatus.textContent = 'Editor gagal dimuat';
                editorStatus.className =
                    'shrink-0 text-[10px] font-semibold text-[#A64B42]';

                setTerminalStatus(
                    'Editor Error',
                    'border-[#E9C9C5] bg-[#FBEEEC] text-[#A64B42]'
                );

                setTerminalOutput(
                    'Monaco Editor gagal dimuat. Periksa koneksi internet atau akses CDN.',
                    'text-[#A64B42]'
                );
            };

            // JALANKAN KODE C++
            async function runCode() {
                if (!isEditorReady || !editor) {
                    setTerminalStatus(
                        'Please Wait',
                        'border-[#E8D7B5] bg-[#FBF5E8] text-[#94733D]'
                    );

                    setTerminalOutput(
                        'Editor sedang dimuat. Silakan tunggu sebentar.',
                        'text-[#94733D]'
                    );
                    return;
                }

                if (isRunning || isCompleted) return;

                isRunning = true;
                runBtn.disabled = true;
                runBtnText.textContent = 'Menjalankan...';
                runIcon.textContent = '◌';

                setTerminalStatus(
                    'Processing',
                    'border-[#E8D7B5] bg-[#FBF5E8] text-[#94733D]'
                );

                setTerminalOutput(
                    'Mengirim kode ke server untuk dikompilasi dan dijalankan...',
                    'text-[#94733D]'
                );

                try {
                    const response = await fetch(
                        "{{ route('exercise.run', $exercise->id) }}",
                        {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({
                                code: editor.getValue()
                            })
                        }
                    );

                    const result = await readJsonResponse(response);

                    const output =
                        result.output ??
                        result.error ??
                        result.message ??
                        'Tidak ada output dari server.';

                    if (response.ok && result.status === 'success') {
                        setTerminalOutput(output, 'text-[#60784F]');

                        setTerminalStatus(
                            'Success',
                            'border-[#D9E5D0] bg-[#F0F5EB] text-[#60784F]'
                        );

                        // KUNCI SOAL JIKA SERVER MENYATAKAN SUDAH SELESAI
                        if (result.completed === true) {
                            isCompleted = true;

                            editor.updateOptions({ readOnly: true });

                            setTerminalOutput(
                                output + '\n\nSelamat! Soal berhasil diselesaikan. Kamu akan diarahkan ke daftar modul...',
                                'text-[#60784F]'
                            );

                            runBtn.disabled = true;
                            runBtnText.textContent = 'Soal Selesai';
                            runIcon.textContent = '✓';

                            setTimeout(function () {
                                window.location.href =
                                    result.redirect_url || "{{ route('dashboard') }}";
                            }, 1800);
                        }
                    } else {
                        setTerminalOutput(output, 'text-[#A64B42]');

                        setTerminalStatus(
                            'Failed',
                            'border-[#E9C9C5] bg-[#FBEEEC] text-[#A64B42]'
                        );
                    }
                } catch (error) {
                    setTerminalOutput(
                        'Tidak dapat terhubung ke server Laravel. Periksa koneksi dan server.',
                        'text-[#A64B42]'
                    );

                    setTerminalStatus(
                        'Connection Error',
                        'border-[#E9C9C5] bg-[#FBEEEC] text-[#A64B42]'
                    );
                } finally {
                    isRunning = false;

                    if (!isCompleted) {
                        runBtn.disabled = false;
                        runBtnText.textContent = 'Jalankan Kode';
                        runIcon.textContent = '▶';
                    }
                }
            }

            // Agar onclick="runCode()" dapat memanggil fungsi ini.
            window.runCode = runCode;

            // QUICK PROMPTS
            function usePrompt(prompt) {
                aiQuery.value = prompt;
                aiQuery.focus();
            }

            window.usePrompt = usePrompt;

            // AI TUTOR
            async function askAI() {
                const query = aiQuery.value.trim();

                if (!query || isAskingAI) return;

                isAskingAI = true;
                sendBtn.disabled = true;
                sendBtnText.textContent = 'Mengirim...';

                addChatMessage('user', query);
                aiQuery.value = '';

                const loadingMessage = addLoadingMessage();

                try {
                    const response = await fetch("{{ route('ai.ask') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            exercise_id: exerciseId,
                            user_code: editor ? editor.getValue() : '',
                            prompt: query
                        })
                    });

                    const result = await readJsonResponse(response);

                    loadingMessage.remove();

                    if (response.ok) {
                        const reply =
                            result.reply ??
                            result.response ??
                            result.message;

                        if (typeof reply === 'string' && reply.trim()) {
                            addChatMessage('assistant', reply);
                        } else {
                            addChatMessage(
                                'assistant',
                                'Server berhasil merespons, tetapi tidak ada teks jawaban yang diterima.',
                                'error'
                            );
                        }
                    } else {
                        const errorMessage =
                            result.reply ??
                            result.message ??
                            'Gagal mendapatkan jawaban dari Gemini API.';

                        addChatMessage(
                            'assistant',
                            `Permintaan gagal (HTTP ${response.status}). ${errorMessage}`,
                            'error'
                        );
                    }
                } catch (error) {
                    loadingMessage.remove();

                    addChatMessage(
                        'assistant',
                        'Tidak dapat terhubung ke server Laravel. Periksa koneksi dan coba lagi.',
                        'error'
                    );
                } finally {
                    isAskingAI = false;
                    sendBtn.disabled = false;
                    sendBtnText.textContent = 'Kirim';
                    aiQuery.focus();
                }
            }

            // FORM CHAT
            document.getElementById('chatForm').addEventListener(
                'submit',
                function (event) {
                    event.preventDefault();
                    askAI();
                }
            );

            // ENTER UNTUK MENGIRIM, SHIFT+ENTER UNTUK BARIS BARU
            aiQuery.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' && !event.shiftKey) {
                    event.preventDefault();
                    askAI();
                }
            });
        </script>

    @endif

</body>
</html>
