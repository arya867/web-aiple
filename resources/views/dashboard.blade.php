<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Web AIPLE</title>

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
                linear-gradient(to right, rgba(121, 82, 56, .045) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(121, 82, 56, .045) 1px, transparent 1px);
        }

        .dashboard-card {
            background: rgba(255, 255, 255, .94);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(73, 56, 44, .045);
        }

        .coffee-button {
            background: linear-gradient(115deg, #795238, #a77b58);
            color: white;
            transition: all .2s ease;
        }

        .coffee-button:hover {
            background: linear-gradient(115deg, #62432f, #916847);
            transform: translateY(-1px);
        }

        .exercise-card {
            transition: border-color .2s ease, transform .2s ease, box-shadow .2s ease;
        }

        .exercise-card:hover {
            border-color: #c6a78d;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(73, 56, 44, .07);
        }

        .status-completed {
            color: #18794e;
            background: #e9f8ef;
            border: 1px solid #c8ecd6;
        }

        .status-available {
            color: #8a5b18;
            background: #fff6df;
            border: 1px solid #f3e2b3;
        }

        .progress-track {
            height: 8px;
            border-radius: 999px;
            overflow: hidden;
            background: #eee5dc;
        }

        .progress-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #795238, #b08968);
            transition: width .4s ease;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">

    @php
        $student = auth()->user();

        /*
         * Level AI yang digunakan:
         * high   = bantuan AI intensif
         * medium = bantuan AI menengah
         * zero   = mode ujian mandiri
         */
        $aiLevel = strtolower(trim(
            (string) ($student->current_support_level ?? '')
        ));

        $aiLevels = [
            'high' => [
                'label' => 'High',
                'description' => 'Bantuan AI intensif untuk membimbing proses belajar dan membantu memahami kesalahan kode.',
                'style' => 'bg-green-50 text-green-800 border-green-200',
                'icon' => '🚀',
            ],

            'medium' => [
                'label' => 'Medium',
                'description' => 'Bantuan AI melalui petunjuk dan arahan agar kamu dapat menemukan solusi secara mandiri.',
                'style' => 'bg-blue-50 text-blue-800 border-blue-200',
                'icon' => '💡',
            ],

            'zero' => [
                'label' => 'Zero',
                'description' => 'Mode ujian mandiri. Fitur bantuan AI Tutor dinonaktifkan pada level ini.',
                'style' => 'bg-red-50 text-red-800 border-red-200',
                'icon' => '🔒',
            ],
        ];

        $aiInfo = $aiLevels[$aiLevel] ?? [
            'label' => 'Belum diatur',
            'description' => 'Level bantuan AI belum dikenali. Silakan hubungi guru.',
            'style' => 'bg-gray-50 text-gray-700 border-gray-200',
            'icon' => '⚙️',
        ];

        $modules = $modules ?? collect();

        $totalExercises = $totalExercises ?? $modules->sum(function ($module) {
            return $module->exercises->count();
        });

        $completedExerciseIds = collect($completedExerciseIds ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        $completedExercisesCount = $completedExercisesCount
            ?? count($completedExerciseIds);

        $completionPercentage = $totalExercises > 0
            ? min(100, round(
                ($completedExercisesCount / $totalExercises) * 100
            ))
            : 0;
    @endphp

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-xl border-b border-[#e7d9ca]">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 h-[76px] flex items-center justify-between">

            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl coffee-button flex items-center justify-center font-black text-xl shadow-md">
                    A
                </div>

                <div>
                    <div class="font-extrabold text-lg leading-tight">
                        Web <span class="text-[#a77b58]">AIPLE</span>
                    </div>

                    <div class="text-[10px] tracking-[.16em] uppercase text-[#8b7b6e]">
                        C++ Learning Platform
                    </div>
                </div>
            </a>

            <div class="flex items-center gap-3">
                <div class="hidden sm:block text-right">
                    <p class="text-xs text-[#8b7b6e]">Selamat belajar,</p>
                    <p class="text-sm font-bold">
                        {{ $student->name ?? 'Siswa' }}
                    </p>
                </div>

                <div class="w-10 h-10 rounded-full bg-[#f4eee7] border border-[#e7d9ca] flex items-center justify-center font-bold text-[#795238]">
                    {{ strtoupper(substr($student->name ?? 'S', 0, 1)) }}
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                        class="inline-flex px-3 py-2 sm:px-4 sm:py-2.5 rounded-xl border border-[#e7d9ca] text-xs font-bold text-[#795238] hover:bg-[#f4eee7] transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Background -->
    <div class="fixed inset-0 bg-tech-grid pointer-events-none z-0"></div>

    <div class="fixed top-0 right-0 w-96 h-96 bg-amber-100/40 blur-[100px] rounded-full pointer-events-none"></div>

    <main class="relative z-10 flex-1 w-full max-w-7xl mx-auto px-5 sm:px-6 py-8 sm:py-10">

        <!-- Welcome Section -->
        <section class="dashboard-card overflow-hidden mb-8">
            <div class="grid lg:grid-cols-12 gap-6 items-center p-6 sm:p-9">

                <div class="lg:col-span-8">

                    <span class="inline-flex items-center gap-2 rounded-full bg-[#f4eee7] border border-[#e7d9ca] px-3 py-1.5 text-[11px] font-bold text-[#795238] mb-5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        DASHBOARD PEMBELAJARAN
                    </span>

                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight mb-4">
                        Halo, {{ $student->name ?? 'Siswa' }}!
                        <br>
                        <span class="text-[#a77b58]">Siap belajar C++ hari ini?</span>
                    </h1>

                    <p class="text-sm sm:text-base leading-relaxed text-[#78685c] max-w-2xl mb-6">
                        Lanjutkan perjalanan belajarmu melalui latihan pemrograman C++.
                        Kerjakan soal satu per satu dan gunakan AI Tutor sebagai pendamping
                        ketika kamu membutuhkan bantuan sesuai tingkat bantuan AI yang ditetapkan.
                    </p>

                    <a href="#daftar-modul"
                       class="inline-flex items-center justify-center gap-2 coffee-button font-bold text-sm px-6 py-3.5 rounded-xl shadow-md">
                        Lihat Daftar Modul
                        <span aria-hidden="true">↓</span>
                    </a>
                </div>

                <div class="lg:col-span-4">
                    <div class="rounded-2xl bg-gradient-to-br from-[#f4eee7] to-[#fffaf5] border border-[#e7d9ca] p-6">

                        <div class="w-14 h-14 rounded-2xl bg-white border border-[#e7d9ca] flex items-center justify-center text-3xl mb-4">
                            💻
                        </div>

                        <h2 class="font-extrabold text-lg mb-2">
                            Belajar dengan praktik
                        </h2>

                        <p class="text-sm text-[#78685c] leading-relaxed">
                            Tulis kode, jalankan program, periksa output, dan selesaikan
                            setiap tantangan secara mandiri.
                        </p>

                        <div class="mt-5 flex items-center gap-2 text-xs font-semibold text-[#795238]">
                            <span>⌘</span>
                            <span>Workspace C++ interaktif</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- AI Support Level -->
        <section class="dashboard-card p-5 sm:p-6 mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">

                <div class="flex items-start gap-4">

                    <div class="w-12 h-12 shrink-0 rounded-xl bg-[#f4eee7] border border-[#e7d9ca] flex items-center justify-center text-2xl">
                        🤖
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-[.16em] font-bold text-[#a77b58] mb-1">
                            AI Fading
                        </p>

                        <h2 class="text-lg font-extrabold">
                            Tingkat Bantuan AI Tutor
                        </h2>

                        <p class="text-sm text-[#78685c] mt-2 leading-relaxed max-w-2xl">
                            {{ $aiInfo['description'] }}
                        </p>
                    </div>
                </div>

                <div class="shrink-0">
                    <span class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-extrabold {{ $aiInfo['style'] }}">
                        <span>{{ $aiInfo['icon'] }}</span>
                        Level {{ $aiInfo['label'] }}
                    </span>
                </div>

            </div>

            <div class="mt-5 pt-4 border-t border-[#eee4da]">
                <p class="text-xs text-[#8b7b6e]">
                    Tingkat bantuan AI mengikuti pengaturan pada akunmu.
                    Hubungi guru jika level yang ditampilkan tidak sesuai.
                </p>
            </div>
        </section>

        <!-- Statistics -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-10">

            <!-- Total Modul -->
            <div class="dashboard-card p-5">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-semibold text-[#78685c]">Total Modul</span>

                    <span class="w-10 h-10 rounded-xl bg-[#f4eee7] flex items-center justify-center text-xl">
                        📚
                    </span>
                </div>

                <p class="text-3xl font-extrabold">
                    {{ $modules->count() }}
                </p>

                <p class="text-xs text-[#8b7b6e] mt-2">
                    Modul pembelajaran tersedia
                </p>
            </div>

            <!-- Total Soal -->
            <div class="dashboard-card p-5">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-semibold text-[#78685c]">Total Soal C++</span>

                    <span class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-xl">
                        💻
                    </span>
                </div>

                <p class="text-3xl font-extrabold">
                    {{ $totalExercises }}
                </p>

                <p class="text-xs text-[#8b7b6e] mt-2">
                    Seluruh latihan yang tersedia
                </p>
            </div>

            <!-- Soal Selesai -->
            <div class="dashboard-card p-5">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-semibold text-[#78685c]">Soal Selesai</span>

                    <span class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-xl">
                        ✅
                    </span>
                </div>

                <p class="text-3xl font-extrabold text-green-700">
                    {{ $completedExercisesCount }}
                </p>

                <p class="text-xs text-[#8b7b6e] mt-2">
                    Soal berhasil dikerjakan
                </p>
            </div>

            <!-- Progres Belajar -->
            <div class="dashboard-card p-5">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-xs font-semibold text-[#78685c]">Progres Belajar</span>

                    <span class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-xl">
                        📈
                    </span>
                </div>

                <p class="text-3xl font-extrabold">
                    {{ $completionPercentage }}%
                </p>

                <div class="progress-track mt-3">
                    <div class="progress-fill" style="width: {{ $completionPercentage }}%"></div>
                </div>

                <p class="text-xs text-[#8b7b6e] mt-2">
                    Progres penyelesaian seluruh soal
                </p>
            </div>

        </section>

        <!-- Module List -->
        <section id="daftar-modul" class="scroll-mt-24">

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">

                <div>
                    <p class="text-xs uppercase tracking-[.18em] font-bold text-[#a77b58] mb-2">
                        Learning Catalog
                    </p>

                    <h2 class="text-2xl sm:text-3xl font-extrabold">
                        Daftar Modul Pembelajaran
                    </h2>

                    <p class="text-sm text-[#78685c] mt-2">
                        Pilih modul dan lanjutkan latihan yang belum selesai.
                    </p>
                </div>

                <div class="text-xs text-[#78685c]">
                    {{ $completedExercisesCount }} dari {{ $totalExercises }} soal selesai
                </div>
            </div>

            @if ($modules->isEmpty())

                <div class="dashboard-card p-10 text-center">

                    <div class="text-5xl mb-4">📚</div>

                    <h3 class="text-lg font-extrabold mb-2">
                        Belum Ada Modul
                    </h3>

                    <p class="text-sm text-[#78685c]">
                        Modul pembelajaran belum tersedia. Silakan kembali lagi nanti.
                    </p>

                </div>

            @else

                <div class="space-y-6">

                    @foreach ($modules as $module)

                        @php
                            $moduleExercises = $module->exercises ?? collect();

                            $moduleExerciseIds = $moduleExercises
                                ->pluck('id')
                                ->map(fn ($id) => (int) $id)
                                ->toArray();

                            $moduleCompletedCount = count(
                                array_intersect(
                                    $moduleExerciseIds,
                                    $completedExerciseIds
                                )
                            );

                            $moduleTotalExercises = $moduleExercises->count();

                            $moduleProgress = $moduleTotalExercises > 0
                                ? round(
                                    ($moduleCompletedCount / $moduleTotalExercises) * 100
                                )
                                : 0;
                        @endphp

                        <article class="dashboard-card overflow-hidden">

                            <!-- Module Header -->
                            <div class="p-5 sm:p-6 border-b border-[#eee4da] bg-gradient-to-r from-white to-[#fdf9f5]">

                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">

                                    <div class="flex items-start gap-4">

                                        <div class="w-12 h-12 shrink-0 rounded-xl bg-[#f4eee7] border border-[#e7d9ca] flex items-center justify-center text-2xl">
                                            📘
                                        </div>

                                        <div>

                                            <h3 class="text-lg sm:text-xl font-extrabold">
                                                {{ $module->title ?? $module->name ?? 'Modul Pembelajaran' }}
                                            </h3>

                                            @if (!empty($module->description))

                                                <p class="text-sm text-[#78685c] mt-2 max-w-2xl leading-relaxed">
                                                    {{ $module->description }}
                                                </p>

                                            @else

                                                <p class="text-sm text-[#78685c] mt-2">
                                                    Pelajari materi dan selesaikan latihan dalam modul ini.
                                                </p>

                                            @endif

                                            <p class="text-xs text-[#8b7b6e] mt-3">
                                                {{ $moduleTotalExercises }} soal latihan
                                            </p>

                                        </div>
                                    </div>

                                    <div class="w-full md:w-52 shrink-0">

                                        <div class="flex items-center justify-between text-xs mb-2">
                                            <span class="font-semibold text-[#78685c]">Progres modul</span>

                                            <span class="font-extrabold">
                                                {{ $moduleProgress }}%
                                            </span>
                                        </div>

                                        <div class="progress-track">
                                            <div class="progress-fill" style="width: {{ $moduleProgress }}%"></div>
                                        </div>

                                        <p class="text-[11px] text-[#8b7b6e] mt-2">
                                            {{ $moduleCompletedCount }} dari {{ $moduleTotalExercises }} soal selesai
                                        </p>

                                    </div>
                                </div>
                            </div>

                            <!-- Exercise List -->
                            <div class="p-4 sm:p-6">

                                @if ($moduleExercises->isEmpty())

                                    <div class="rounded-xl border border-dashed border-[#e7d9ca] p-6 text-center">
                                        <p class="text-sm text-[#78685c]">
                                            Belum ada soal pada modul ini.
                                        </p>
                                    </div>

                                @else

                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

                                        @foreach ($moduleExercises as $exercise)

                                            @php
                                                $isExerciseCompleted = in_array(
                                                    (int) $exercise->id,
                                                    $completedExerciseIds,
                                                    true
                                                );
                                            @endphp

                                            <div class="exercise-card rounded-2xl border border-[#e7d9ca] bg-white p-5">

                                                <div class="flex items-start justify-between gap-3 mb-4">

                                                    <div class="flex items-start gap-3 min-w-0">

                                                        <div class="w-10 h-10 shrink-0 rounded-xl flex items-center justify-center font-code text-sm font-bold {{ $isExerciseCompleted ? 'bg-green-50 text-green-700' : 'bg-[#f4eee7] text-[#795238]' }}">
                                                            {{ $isExerciseCompleted ? '✓' : 'C++' }}
                                                        </div>

                                                        <div class="min-w-0">

                                                            <h4 class="font-extrabold text-sm sm:text-base leading-relaxed">
                                                                {{ $exercise->title ?? $exercise->name ?? 'Latihan C++' }}
                                                            </h4>

                                                            <p class="text-xs text-[#8b7b6e] mt-1">
                                                                Soal #{{ $loop->iteration }}
                                                            </p>

                                                        </div>
                                                    </div>

                                                    @if ($isExerciseCompleted)

                                                        <span class="status-completed inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[10px] sm:text-xs font-bold shrink-0">
                                                            <span>✓</span>
                                                            Sudah Dikerjakan
                                                        </span>

                                                    @else

                                                        <span class="status-available inline-flex items-center rounded-full px-3 py-1.5 text-[10px] sm:text-xs font-bold shrink-0">
                                                            Tersedia
                                                        </span>

                                                    @endif

                                                </div>

                                                <p class="text-sm text-[#78685c] leading-relaxed mb-5">

                                                    @if (!empty($exercise->description))

                                                        {{ \Illuminate\Support\Str::limit($exercise->description, 120) }}

                                                    @else

                                                        Selesaikan tantangan pemrograman C++ ini dan periksa hasil programmu.

                                                    @endif

                                                </p>

                                                <div class="flex items-center justify-between gap-3 pt-4 border-t border-[#f0e8df]">

                                                    <span class="text-[11px] text-[#8b7b6e]">

                                                        @if ($isExerciseCompleted)

                                                            <span class="text-green-700 font-semibold">
                                                                ✓ Berhasil diselesaikan
                                                            </span>

                                                        @else

                                                            Latihan pemrograman

                                                        @endif

                                                    </span>

                                                    <a href="{{ route('exercise.show', $exercise->id) }}"
                                                       class="inline-flex items-center justify-center gap-2 rounded-xl px-4 py-3 text-xs font-bold text-white transition {{ $isExerciseCompleted ? 'bg-green-700 hover:bg-green-800' : 'coffee-button' }}">

                                                        @if ($isExerciseCompleted)

                                                            Lihat Hasil
                                                            <span aria-hidden="true">↗</span>

                                                        @else

                                                            Mulai Kerjakan
                                                            <span aria-hidden="true">→</span>

                                                        @endif

                                                    </a>

                                                </div>
                                            </div>

                                        @endforeach

                                    </div>

                                @endif

                            </div>
                        </article>

                    @endforeach

                </div>

            @endif

        </section>

        <!-- Learning Reminder -->
        <section class="mt-8 rounded-2xl bg-[#49382c] text-white p-6 sm:p-8">

            <div class="flex flex-col sm:flex-row sm:items-center gap-5">

                <div class="w-14 h-14 shrink-0 rounded-2xl bg-white/10 flex items-center justify-center text-3xl">
                    🤖
                </div>

                <div class="flex-1">

                    <h2 class="text-lg font-extrabold mb-2">
                        Butuh bantuan saat belajar?
                    </h2>

                    <p class="text-sm text-white/75 leading-relaxed">
                        @if ($aiLevel === 'zero')

                            Kamu sedang berada pada mode ujian mandiri.
                            AI Tutor dinonaktifkan agar kamu dapat mengerjakan soal secara mandiri.

                        @elseif ($aiLevel === 'high' || $aiLevel === 'medium')

                            Gunakan AI Tutor sesuai tingkat bantuan yang ditetapkan.
                            Cobalah memahami masalah dan memperbaiki kode secara mandiri sebelum meminta bantuan.

                        @else

                            Tingkat bantuan AI belum dikenali. Hubungi guru untuk memastikan pengaturan akunmu.

                        @endif
                    </p>

                </div>

                <div class="text-xs font-semibold text-amber-200">
                    Learn · Practice · Improve
                </div>

            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="relative z-10 mt-auto bg-white border-t border-[#e7d9ca]">

        <div class="max-w-7xl mx-auto px-5 sm:px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-3">

            <p class="text-xs text-[#8b7b6e]">
                &copy; {{ date('Y') }}
                <strong class="text-[#5f5045]">Web AIPLE</strong>.
                Platform Pembelajaran C++ SMK TKJ.
            </p>

            <p class="text-xs text-[#8b7b6e]">
                Belajar mandiri dengan dukungan AI
            </p>

        </div>
    </footer>

</body>
</html>
```