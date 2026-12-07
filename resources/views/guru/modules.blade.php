
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Modul Praktikum - Web AIPLE Guru</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #FAF8F5;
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
            box-shadow: 0 7px 18px rgba(121, 82, 56, 0.15);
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

        .form-input {
            width: 100%;
            border: 1px solid #E7D9CA;
            border-radius: 12px;
            background: #FAF8F5;
            padding: 12px 14px;
            color: #49382C;
            font-size: 12px;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-input::placeholder {
            color: #A49689;
        }

        .form-input:focus {
            border-color: #B08968;
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(176, 137, 104, 0.12);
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

    <main class="mx-auto max-w-6xl space-y-6 px-5 py-7 sm:px-8 sm:py-10">

        <!-- Header Page -->
        <header class="flex flex-col gap-4 border-b border-line pb-6 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <a href="{{ route('guru.exercises.index') }}"
                   class="mb-4 inline-flex items-center gap-2 text-xs font-semibold text-muted transition hover:text-coffee">
                    <span>←</span>
                    <span>Kembali ke Daftar Soal</span>
                </a>

                <div class="mb-3 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-latte"></span>
                    <span class="text-[10px] font-bold uppercase tracking-[0.15em] text-coffee">
                        Area Pengajar
                    </span>
                </div>

                <h1 class="text-2xl font-extrabold tracking-tight text-coffee-dark sm:text-3xl">
                    Kelola Modul Praktikum
                    <span class="text-coffee">📚</span>
                </h1>

                <p class="mt-2 max-w-2xl text-xs leading-6 text-muted sm:text-sm">
                    Buat dan atur modul praktikum C++ untuk mengelompokkan soal latihan siswa TKJ.
                </p>
            </div>

            <div class="flex h-fit items-center gap-3 rounded-2xl border border-line bg-white p-4 soft-shadow">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-cream text-xl">
                    📖
                </div>
                <div>
                    <p class="text-xs font-bold text-coffee-dark">Manajemen Modul</p>
                    <p class="mt-1 text-[10px] text-muted">Web AIPLE Guru</p>
                </div>
            </div>
        </header>

        <!-- Alert Success -->
        @if(session('success'))
            <div class="flex items-start gap-3 rounded-2xl border border-green-200 bg-green-50 px-4 py-4 text-sm text-green-800">
                <span class="mt-0.5">✅</span>
                <div>
                    <p class="font-bold">Berhasil</p>
                    <p class="mt-1 text-xs leading-5">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Alert Error -->
        @if(session('error'))
            <div class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-4 text-sm text-red-800">
                <span class="mt-0.5">⚠️</span>
                <div>
                    <p class="font-bold">Terjadi Kesalahan</p>
                    <p class="mt-1 text-xs leading-5">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-4 text-red-800">
                <p class="text-xs font-bold">Periksa kembali data yang dimasukkan:</p>
                <ul class="mt-2 list-inside list-disc space-y-1 text-xs leading-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Tambah Modul -->
        <section class="overflow-hidden rounded-2xl border border-line bg-white soft-shadow">

            <div class="flex items-center gap-3 border-b border-line px-5 py-5 sm:px-6">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cream text-lg">
                    ➕
                </div>
                <div>
                    <h2 class="text-sm font-extrabold text-coffee-dark sm:text-base">
                        Tambah Modul Baru
                    </h2>
                    <p class="mt-1 text-xs text-muted">
                        Lengkapi informasi untuk membuat modul praktikum.
                    </p>
                </div>
            </div>

            <form action="{{ route('guru.modules.store') }}"
                  method="POST"
                  class="p-5 sm:p-6">
                @csrf

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                    <!-- Judul Modul -->
                    <div>
                        <label for="title" class="mb-2 block text-xs font-bold text-coffee-dark">
                            Judul Modul
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            maxlength="255"
                            placeholder="Contoh: Dasar C++ dan Algoritma"
                            class="form-input"
                        >

                        <p class="mt-2 text-[10px] leading-5 text-muted">
                            Gunakan judul yang singkat dan mudah dipahami.
                        </p>
                    </div>

                    <!-- Kategori TKJ -->
                    <div>
                        <label for="tkj_category" class="mb-2 block text-xs font-bold text-coffee-dark">
                            Kategori TKJ
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="tkj_category"
                            name="tkj_category"
                            value="{{ old('tkj_category') }}"
                            required
                            maxlength="255"
                            placeholder="Contoh: Dasar Pemrograman"
                            class="form-input"
                        >

                        <p class="mt-2 text-[10px] leading-5 text-muted">
                            Masukkan kategori atau topik pembelajaran.
                        </p>
                    </div>

                    <!-- Deskripsi -->
                    <div class="sm:col-span-2 lg:col-span-1">
                        <label for="description" class="mb-2 block text-xs font-bold text-coffee-dark">
                            Deskripsi Singkat
                            <span class="font-medium text-muted">(Opsional)</span>
                        </label>

                        <input
                            type="text"
                            id="description"
                            name="description"
                            value="{{ old('description') }}"
                            maxlength="1000"
                            placeholder="Penjelasan singkat tentang modul..."
                            class="form-input"
                        >

                        <p class="mt-2 text-[10px] leading-5 text-muted">
                            Jelaskan materi yang akan dipelajari siswa.
                        </p>
                    </div>
                </div>

                <!-- Submit -->
                <div class="mt-6 flex flex-col gap-3 border-t border-line pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-[10px] leading-5 text-muted">
                        <span class="text-red-500">*</span>
                        Wajib diisi sebelum menyimpan modul.
                    </p>

                    <button type="submit"
                            class="btn-primary inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 text-xs font-bold text-white">
                        <span>+</span>
                        <span>Simpan Modul</span>
                    </button>
                </div>
            </form>
        </section>

        <!-- Tabel Daftar Modul -->
        <section class="overflow-hidden rounded-2xl border border-line bg-white soft-shadow">

            <!-- Table Heading -->
            <div class="flex flex-col justify-between gap-3 border-b border-line px-5 py-5 sm:flex-row sm:items-center sm:px-6">
                <div>
                    <h2 class="text-sm font-extrabold text-coffee-dark sm:text-base">
                        Daftar Modul Praktikum
                    </h2>
                    <p class="mt-1 text-xs text-muted">
                        Kelola modul dan pantau jumlah soal pada setiap modul.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center gap-2 rounded-xl bg-cream px-3 py-2 text-xs font-bold text-coffee">
                    <span>📚</span>
                    <span>{{ $modules->count() }} modul tersedia</span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left">

                    <thead class="border-b border-line bg-ivory">
                        <tr class="text-[10px] font-extrabold uppercase tracking-wider text-muted">
                            <th class="px-5 py-4 sm:px-6">No.</th>
                            <th class="px-5 py-4">Judul Modul</th>
                            <th class="px-5 py-4">Kategori TKJ</th>
                            <th class="px-5 py-4">Jumlah Soal</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-line">
                        @forelse($modules as $module)
                            <tr class="table-row">

                                <!-- Nomor -->
                                <td class="px-5 py-5 sm:px-6">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-cream text-xs font-extrabold text-coffee">
                                        {{ $loop->iteration }}
                                    </span>
                                </td>

                                <!-- Judul -->
                                <td class="px-5 py-5">
                                    <p class="max-w-64 text-sm font-bold leading-6 text-coffee-dark">
                                        {{ $module->title }}
                                    </p>

                                    @if($module->description)
                                        <p class="mt-1 max-w-64 text-xs leading-5 text-muted">
                                            {{ Str::limit($module->description, 75) }}
                                        </p>
                                    @else
                                        <p class="mt-1 text-[10px] text-muted">
                                            Modul praktikum C++
                                        </p>
                                    @endif
                                </td>

                                <!-- Kategori -->
                                <td class="px-5 py-5">
                                    <span class="inline-block max-w-48 rounded-lg border border-line bg-cream px-3 py-2 text-[11px] font-bold leading-5 text-coffee">
                                        {{ $module->tkj_category }}
                                    </span>
                                </td>

                                <!-- Jumlah Soal -->
                                <td class="px-5 py-5">
                                    <span class="inline-flex items-center gap-2 rounded-lg border border-line bg-white px-3 py-2 text-xs font-bold text-coffee-dark">
                                        <span>📝</span>
                                        <span>{{ $module->exercises_count }} Soal</span>
                                    </span>
                                </td>

                                <!-- Aksi -->
                                <td class="px-5 py-5 text-center">
                                    <form
                                        action="{{ route('guru.modules.destroy', $module->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Menghapus modul ini juga akan menghapus soal di dalamnya. Lanjutkan?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-bold text-red-700 transition hover:bg-red-100"
                                        >
                                            <span>🗑️</span>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-cream text-3xl">
                                        📚
                                    </div>

                                    <h3 class="mt-4 text-sm font-extrabold text-coffee-dark">
                                        Belum Ada Modul Praktikum
                                    </h3>

                                    <p class="mx-auto mt-2 max-w-sm text-xs leading-6 text-muted">
                                        Anda belum membuat modul praktikum. Gunakan formulir di atas untuk menambahkan modul pertama.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Table Footer -->
            @if($modules->count() > 0)
                <div class="flex flex-col justify-between gap-2 border-t border-line bg-ivory px-5 py-4 text-xs text-muted sm:flex-row sm:items-center sm:px-6">
                    <p>
                        Menampilkan
                        <span class="font-bold text-coffee-dark">{{ $modules->count() }}</span>
                        modul praktikum.
                    </p>
                    <p>Web AIPLE · Panel Pengajar</p>
                </div>
            @endif
        </section>

        <!-- Information Card -->
        <div class="flex items-start gap-3 rounded-2xl border border-line bg-white p-4 sm:p-5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-cream text-lg">
                💡
            </div>

            <div>
                <h3 class="text-xs font-extrabold text-coffee-dark">
                    Informasi Pengelolaan Modul
                </h3>
                <p class="mt-1 text-xs leading-6 text-muted">
                    Modul digunakan untuk mengelompokkan soal berdasarkan topik pembelajaran. Periksa kembali modul sebelum menghapusnya karena tindakan tersebut dapat menghapus soal yang berada di dalam modul.
                </p>
            </div>
        </div>

    </main>

</body>
</html>
