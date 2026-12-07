```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel Kelola Soal - Web AIPLE Guru</title>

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

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #FAF8F5;
        }

        .font-code {
            font-family: 'Fira Code', monospace;
        }

        .soft-shadow {
            box-shadow: 0 8px 30px rgba(73, 56, 44, 0.06);
        }

        .btn-primary {
            background: #795238;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: #60412D;
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(121, 82, 56, 0.16);
        }

        .btn-secondary {
            background: #F4EEE7;
            color: #60412D;
            border: 1px solid #E7D9CA;
            transition: all 0.2s ease;
        }

        .btn-secondary:hover {
            background: #EDE2D6;
        }

        .table-row {
            transition: background 0.2s ease;
        }

        .table-row:hover {
            background: #FCF9F5;
        }
    </style>
</head>

<body class="min-h-screen text-coffee-dark selection:bg-latte selection:text-white">

    <!-- Navbar Panel Guru -->
    <header class="sticky top-0 z-50 border-b border-line bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-5 sm:px-8">

            <div class="flex min-w-0 items-center gap-3">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-coffee text-xl font-extrabold text-white shadow-md">
                    G
                </div>

                <div class="min-w-0">
                    <span class="block text-base font-extrabold leading-tight text-coffee-dark sm:text-lg">
                        Panel Guru
                        <span class="text-coffee">Web AIPLE</span>
                    </span>

                    <span class="mt-1 block text-[10px] font-semibold uppercase tracking-[0.15em] text-muted">
                        Manajemen Praktikum C++
                    </span>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">

                <a href="{{ route('guru.modules.index') }}"
                   class="btn-secondary hidden items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold sm:inline-flex">
                    <span>📚</span>
                    <span>Kelola Modul</span>
                </a>

                <a href="{{ route('guru.students.index') }}"
                   class="btn-secondary hidden items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold sm:inline-flex">
                    <span>👥</span>
                    <span>Monitoring Siswa</span>
                </a>

                <div class="hidden items-center gap-2 rounded-xl border border-line bg-ivory px-3 py-2 sm:flex">
                    <span class="text-sm">👨‍🏫</span>

                    <span class="max-w-36 truncate text-xs font-semibold text-coffee-dark">
                        {{ auth()->user()->name }}
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-bold text-red-700 transition hover:bg-red-100">
                        Keluar
                    </button>
                </form>

            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl space-y-6 px-5 py-8 sm:px-8 sm:py-10">

        <!-- Page Heading -->
        <section class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

            <div>
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-line bg-white px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-coffee">
                    <span class="h-2 w-2 rounded-full bg-latte"></span>
                    Area Pengajar
                </div>

                <h1 class="text-2xl font-extrabold tracking-tight text-coffee-dark sm:text-3xl">
                    Daftar Soal Praktikum
                    <span class="text-coffee">C++</span>
                    <span>📝</span>
                </h1>

                <p class="mt-2 max-w-2xl text-xs leading-6 text-muted sm:text-sm">
                    Kelola bank soal yang akan ditampilkan pada workspace IDE latihan siswa.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">

                <a href="{{ route('guru.modules.index') }}"
                   class="btn-secondary inline-flex items-center gap-2 rounded-xl px-4 py-3 text-xs font-bold sm:hidden">
                    📚 Modul
                </a>

                <a href="{{ route('guru.exercises.create') }}"
                   class="btn-primary inline-flex items-center gap-2 rounded-xl px-5 py-3 text-xs font-bold text-white">
                    <span class="text-base">+</span>
                    <span>Tambah Soal Baru</span>
                </a>

            </div>
        </section>

        <!-- Success Alert -->
        @if (session('success'))
            <div class="flex items-start gap-3 rounded-2xl border border-green-200 bg-green-50 px-4 py-4 text-sm text-green-800">
                <span class="mt-0.5">✅</span>

                <div>
                    <p class="font-bold">Berhasil</p>
                    <p class="mt-1 text-xs leading-5">
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        @endif

        <!-- Error Alert -->
        @if (session('error'))
            <div class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-4 text-sm text-red-800">
                <span class="mt-0.5">⚠️</span>

                <div>
                    <p class="font-bold">Terjadi Kesalahan</p>
                    <p class="mt-1 text-xs leading-5">
                        {{ session('error') }}
                    </p>
                </div>
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-4 text-sm text-red-800">
                <p class="font-bold">Terdapat kesalahan:</p>

                <ul class="mt-2 list-inside list-disc space-y-1 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Table Card -->
        <section class="overflow-hidden rounded-2xl border border-line bg-white soft-shadow">

            <!-- Table Header -->
            <div class="flex flex-col justify-between gap-2 border-b border-line bg-white px-5 py-5 sm:flex-row sm:items-center sm:px-6">

                <div>
                    <h2 class="text-sm font-extrabold text-coffee-dark sm:text-base">
                        Bank Soal Praktikum
                    </h2>

                    <p class="mt-1 text-xs text-muted">
                        Daftar soal yang tersedia untuk kegiatan latihan siswa.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center gap-2 rounded-xl bg-cream px-3 py-2 text-xs font-semibold text-coffee">
                    <span>📋</span>
                    <span>{{ $exercises->count() }} soal tersedia</span>
                </div>

            </div>

            <!-- Table Content -->
            <div class="overflow-x-auto">

                <table class="w-full min-w-[760px] text-left">

                    <thead class="border-b border-line bg-ivory">
                        <tr class="text-[10px] font-extrabold uppercase tracking-wider text-muted">

                            <th class="px-5 py-4 sm:px-6">
                                No.
                            </th>

                            <th class="px-5 py-4">
                                Modul Praktikum
                            </th>

                            <th class="px-5 py-4">
                                Judul Soal
                            </th>

                            <th class="px-5 py-4">
                                Target Output
                            </th>

                            <th class="px-5 py-4 text-center">
                                Aksi
                            </th>

                        </tr>
                    </thead>

                    <tbody class="divide-y divide-line">

                        @forelse ($exercises as $exercise)

                            <tr class="table-row">

                                <!-- Nomor -->
                                <td class="px-5 py-5 sm:px-6">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-cream text-xs font-extrabold text-coffee">
                                        {{ $loop->iteration }}
                                    </span>
                                </td>

                                <!-- Modul -->
                                <td class="px-5 py-5">
                                    <span class="inline-flex max-w-48 items-center rounded-lg border border-line bg-cream px-3 py-2 text-[11px] font-bold leading-4 text-coffee">
                                        {{ $exercise->module->title ?? 'Tanpa Modul' }}
                                    </span>
                                </td>

                                <!-- Judul Soal -->
                                <td class="px-5 py-5">
                                    <p class="max-w-64 text-sm font-bold leading-6 text-coffee-dark">
                                        {{ $exercise->title }}
                                    </p>

                                    <p class="mt-1 text-[10px] text-muted">
                                        Soal praktikum C++
                                    </p>
                                </td>

                                <!-- Target Output -->
                                <td class="px-5 py-5">
                                    <span class="inline-block max-w-48 break-words rounded-lg border border-green-100 bg-green-50 px-3 py-2 font-code text-[11px] leading-5 text-green-800">
                                        {{ \Illuminate\Support\Str::limit($exercise->expected_output ?? '', 30) ?: '-' }}
                                    </span>
                                </td>

                                <!-- Aksi -->
                                <td class="px-5 py-5">
                                    <div class="flex items-center justify-center gap-2">

                                        <!-- Tombol Edit -->
                                        <a href="{{ route('guru.exercises.edit', $exercise->id) }}"
                                           class="btn-secondary inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-bold">
                                            <span>✏️</span>
                                            <span>Edit</span>
                                        </a>

                                        <!-- Tombol Hapus -->
                                        <form method="POST"
                                              action="{{ route('guru.exercises.destroy', $exercise->id) }}"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus soal ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-bold text-red-700 transition hover:bg-red-100">
                                                <span>🗑️</span>
                                                <span>Hapus</span>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <!-- Empty State -->
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-cream text-3xl">
                                        📝
                                    </div>

                                    <h3 class="mt-4 text-sm font-extrabold text-coffee-dark">
                                        Belum Ada Soal Praktikum
                                    </h3>

                                    <p class="mx-auto mt-2 max-w-sm text-xs leading-6 text-muted">
                                        Anda belum membuat soal praktikum. Tambahkan soal pertama untuk mulai menyusun latihan C++ bagi siswa.
                                    </p>

                                    <a href="{{ route('guru.exercises.create') }}"
                                       class="btn-primary mt-5 inline-flex items-center gap-2 rounded-xl px-4 py-3 text-xs font-bold text-white">
                                        <span>+</span>
                                        <span>Buat Soal Pertama</span>
                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

            <!-- Table Footer -->
            @if ($exercises->count() > 0)
                <div class="flex flex-col justify-between gap-2 border-t border-line bg-ivory px-5 py-4 text-xs text-muted sm:flex-row sm:items-center sm:px-6">

                    <p>
                        Menampilkan
                        <span class="font-bold text-coffee-dark">
                            {{ $exercises->count() }}
                        </span>
                        soal praktikum.
                    </p>

                    <p>
                        Web AIPLE · Panel Pengajar
                    </p>

                </div>
            @endif

        </section>

        <!-- Info Card -->
        <div class="flex items-start gap-3 rounded-2xl border border-line bg-white p-4 sm:p-5">

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cream text-lg">
                💡
            </div>

            <div>
                <h3 class="text-xs font-extrabold text-coffee-dark">
                    Tips Pengelolaan Soal
                </h3>

                <p class="mt-1 text-xs leading-6 text-muted">
                    Pastikan setiap soal memiliki instruksi yang jelas dan target output yang sesuai. Gunakan tombol Edit untuk memperbarui soal atau Hapus jika soal sudah tidak diperlukan.
                </p>
            </div>

        </div>

    </main>

</body>
</html>
```