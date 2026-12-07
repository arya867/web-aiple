<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Siswa - Web AIPLE Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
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
                        sans: ['Plus Jakarta Sans', 'sans-serif']
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-ivory text-coffee-dark min-h-screen">
    {{-- Header / Navbar Guru --}}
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
        {{-- Judul Halaman --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-coffee-dark">Monitoring Progres & AI Fading Siswa</h1>
                <p class="text-sm text-muted mt-1">
                    Pantau penyelesaian soal C++ dan tingkat bantuan AI Fading setiap siswa secara real-time.
                </p>
            </div>
            <a href="{{ route('guru.students.export') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-coffee text-white text-sm font-semibold hover:bg-coffee-dark transition shrink-0">
                Export CSV
            </a>
        </div>

        {{-- Kartu Ringkasan --}}
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div class="bg-paper border border-line rounded-2xl p-4">
                <p class="text-xs font-semibold text-muted uppercase">Total Siswa</p>
                <p class="text-2xl font-extrabold text-coffee-dark mt-1">{{ $summary['total_students'] }}</p>
            </div>
            <div class="bg-paper border border-line rounded-2xl p-4">
                <p class="text-xs font-semibold text-amber-700 uppercase">High Support</p>
                <p class="text-2xl font-extrabold text-amber-700 mt-1">{{ $summary['high'] }}</p>
            </div>
            <div class="bg-paper border border-line rounded-2xl p-4">
                <p class="text-xs font-semibold text-sky-700 uppercase">Medium Support</p>
                <p class="text-2xl font-extrabold text-sky-700 mt-1">{{ $summary['medium'] }}</p>
            </div>
            <div class="bg-paper border border-line rounded-2xl p-4">
                <p class="text-xs font-semibold text-emerald-700 uppercase">Low Support</p>
                <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $summary['low'] }}</p>
            </div>
            <div class="bg-paper border border-line rounded-2xl p-4 col-span-2 md:col-span-1">
                <p class="text-xs font-semibold text-muted uppercase">Total Submit</p>
                <p class="text-2xl font-extrabold text-coffee mt-1">{{ $summary['total_submissions'] }}</p>
            </div>
        </div>

        {{-- Filter & Pencarian --}}
        <form method="GET" action="{{ route('guru.students.index') }}" class="bg-paper border border-line rounded-2xl p-4 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama atau email siswa..."
                class="flex-1 rounded-xl border border-line px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-coffee/30"
            >
            <select name="level" class="rounded-xl border border-line px-4 py-2 text-sm bg-paper focus:outline-none focus:ring-2 focus:ring-coffee/30">
                <option value="">Semua Level AI Fading</option>
                <option value="high" @selected($levelFilter === 'high')>High Support</option>
                <option value="medium" @selected($levelFilter === 'medium')>Medium Support</option>
                <option value="low" @selected($levelFilter === 'low')>Low Support</option>
                <option value="zero" @selected($levelFilter === 'zero')>Zero / Ujian Mandiri</option>
            </select>
            <button type="submit" class="px-5 py-2 rounded-xl bg-coffee text-white text-sm font-semibold hover:bg-coffee-dark transition">
                Filter
            </button>
            @if($search !== '' || $levelFilter)
                <a href="{{ route('guru.students.index') }}" class="px-4 py-2 rounded-xl border border-line text-sm font-semibold text-muted hover:bg-cream text-center transition">
                    Reset
                </a>
            @endif
        </form>

        {{-- Tabel Siswa --}}
        <div class="bg-paper border border-line rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-cream/70 border-b border-line text-xs font-bold uppercase text-muted">
                            <th class="px-5 py-3.5">Siswa</th>
                            <th class="px-5 py-3.5">Level AI Fading</th>
                            <th class="px-5 py-3.5">Streak (Benar / Gagal)</th>
                            <th class="px-5 py-3.5">Progres Soal</th>
                            <th class="px-5 py-3.5">Total Submit</th>
                            <th class="px-5 py-3.5">Aktivitas Terakhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line text-sm">
                        @forelse ($students as $student)
                            @php
                                $level = strtolower($student->current_support_level ?? 'high');
                                $badgeClass = match ($level) {
                                    'high' => 'bg-amber-100 text-amber-800 border-amber-200',
                                    'medium' => 'bg-sky-100 text-sky-800 border-sky-200',
                                    'low' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                    default => 'bg-stone-200 text-stone-800 border-stone-300',
                                };
                                $completed = (int) ($student->completed_exercises_count ?? 0);
                                $percent = $totalExercises > 0 ? min(100, round(($completed / $totalExercises) * 100)) : 0;
                            @endphp
                            <tr class="hover:bg-ivory/70 transition">
                                <td class="px-5 py-4">
                                    <a href="{{ route('guru.students.show', $student->id) }}" class="font-bold text-coffee-dark hover:text-coffee hover:underline">
                                        {{ $student->name }}
                                    </a>
                                    <div class="text-xs text-muted">{{ $student->email }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border uppercase {{ $badgeClass }}">
                                        {{ $level }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="text-emerald-700 font-semibold">{{ $student->ai_success_streak ?? 0 }}x benar</span>
                                    <span class="text-muted mx-1">/</span>
                                    <span class="text-rose-700 font-semibold">{{ $student->ai_failure_streak ?? 0 }}x gagal</span>
                                </td>
                                <td class="px-5 py-4 min-w-[180px]">
                                    <div class="flex items-center justify-between text-xs font-semibold mb-1">
                                        <span>{{ $completed }} / {{ $totalExercises }} soal</span>
                                        <span class="text-muted">{{ $percent }}%</span>
                                    </div>
                                    <div class="w-full h-2 bg-cream rounded-full overflow-hidden">
                                        <div class="h-full bg-coffee rounded-full" style="width: {{ $percent }}%"></div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 font-semibold text-coffee-dark">
                                    {{ $student->submissions_count ?? 0 }}x
                                </td>
                                <td class="px-5 py-4 text-xs text-muted">
                                    @if ($student->submissions_max_created_at)
                                        {{ \Carbon\Carbon::parse($student->submissions_max_created_at)->diffForHumans() }}
                                    @else
                                        Belum ada aktivitas
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-muted">
                                    Belum ada data siswa yang cocok dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
