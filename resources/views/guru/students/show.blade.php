<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa: {{ $student->name }} - Web AIPLE Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fira+Code:wght@400;500&display=swap"
        rel="stylesheet"
    >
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
                        line: '#E7D9CA',
                        muted: '#78685C'
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        code: ['Fira Code', 'monospace']
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-ivory text-coffee-dark min-h-screen">
    <header class="bg-paper border-b border-line sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('guru.exercises.index') }}" class="text-lg font-extrabold tracking-tight text-coffee-dark">
                    Web AIPLE <span class="text-coffee font-semibold text-sm">Guru</span>
                </a>
                <nav class="hidden md:flex items-center gap-2 text-sm font-medium">
                    <a href="{{ route('guru.exercises.index') }}" class="px-3 py-2 rounded-lg text-muted hover:text-coffee-dark hover:bg-cream transition">
                        Kelola Soal
                    </a>
                    <a href="{{ route('guru.modules.index') }}" class="px-3 py-2 rounded-lg text-muted hover:text-coffee-dark hover:bg-cream transition">
                        Kelola Modul
                    </a>
                    <a href="{{ route('guru.students.index') }}" class="px-3 py-2 rounded-lg bg-cream text-coffee font-semibold">
                        Monitoring Siswa
                    </a>
                </nav>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs sm:text-sm text-muted hidden sm:inline">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 text-xs sm:text-sm font-semibold rounded-lg border border-line text-coffee-dark hover:bg-cream transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('guru.students.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-coffee hover:underline mb-2">
                    &larr; Kembali ke Monitoring Siswa
                </a>
                <h1 class="text-2xl font-extrabold text-coffee-dark">{{ $student->name }}</h1>
                <p class="text-sm text-muted">{{ $student->email }}</p>
            </div>

            <div class="flex flex-wrap gap-3">
                <div class="bg-paper border border-line rounded-xl px-4 py-2.5">
                    <p class="text-[11px] font-semibold text-muted uppercase">Level AI Fading</p>
                    <p class="text-sm font-extrabold uppercase text-coffee">{{ $student->current_support_level ?? 'high' }}</p>
                </div>
                <div class="bg-paper border border-line rounded-xl px-4 py-2.5">
                    <p class="text-[11px] font-semibold text-muted uppercase">Streak</p>
                    <p class="text-sm font-bold">
                        <span class="text-emerald-700">{{ $student->ai_success_streak ?? 0 }}x benar</span>
                        <span class="text-muted mx-1">/</span>
                        <span class="text-rose-700">{{ $student->ai_failure_streak ?? 0 }}x gagal</span>
                    </p>
                </div>
                <div class="bg-paper border border-line rounded-xl px-4 py-2.5">
                    <p class="text-[11px] font-semibold text-muted uppercase">Soal Selesai</p>
                    <p class="text-sm font-extrabold text-coffee-dark">{{ $completedCount }} / {{ $exerciseProgress->count() }}</p>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            @forelse ($exerciseProgress as $item)
                @php
                    $exercise = $item['exercise'];
                    $latest = $item['latest'];
                @endphp
                <div class="bg-paper border border-line rounded-2xl p-5">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <span class="text-xs font-semibold text-latte uppercase">
                                {{ $exercise->module->title ?? 'Modul' }}
                            </span>
                            <h2 class="text-base font-bold text-coffee-dark">{{ $exercise->title }}</h2>
                        </div>
                        <div class="flex items-center gap-2">
                            @if ($item['passed'])
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    Selesai
                                </span>
                            @elseif ($item['attempts'] > 0)
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                    Belum Selesai ({{ $item['attempts'] }}x coba)
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-stone-100 text-stone-600 border border-stone-200">
                                    Belum Dicoba
                                </span>
                            @endif
                        </div>
                    </div>

                    @if ($latest)
                        <div class="mt-4 pt-4 border-t border-line space-y-3">
                            <div class="flex flex-wrap items-center gap-4 text-xs text-muted">
                                <span>Status terakhir: <strong class="text-coffee-dark uppercase">{{ $latest->status }}</strong></span>
                                <span>Level AI digunakan: <strong class="text-coffee-dark uppercase">{{ $latest->support_level_used ?? '-' }}</strong></span>
                                <span>Waktu: {{ $latest->created_at?->diffForHumans() }}</span>
                            </div>

                            <details class="group">
                                <summary class="cursor-pointer text-xs font-bold text-coffee hover:underline select-none">
                                    Lihat Kode C++ & Output Terakhir
                                </summary>
                                <div class="mt-3 grid grid-cols-1 lg:grid-cols-2 gap-3">
                                    <div>
                                        <p class="text-[11px] font-bold uppercase text-muted mb-1">Kode C++ Siswa</p>
                                        <pre class="bg-stone-900 text-stone-100 p-3 rounded-xl text-xs font-code overflow-x-auto max-h-64">{{ $latest->submitted_code }}</pre>
                                    </div>
                                    <div>
                                        <p class="text-[11px] font-bold uppercase text-muted mb-1">Output</p>
                                        <pre class="bg-cream text-coffee-dark p-3 rounded-xl text-xs font-code overflow-x-auto max-h-64 border border-line">{{ $latest->output ?: '(Tidak ada output)' }}</pre>
                                    </div>
                                </div>
                            </details>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-paper border border-line rounded-2xl p-8 text-center text-muted text-sm">
                    Belum ada soal yang terdaftar.
                </div>
            @endforelse
        </div>
    </main>
</body>
</html>
