
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Soal C++ - Web AIPLE Guru</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">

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
        }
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

        .form-input {
            width: 100%;
            border: 1px solid #E7D9CA;
            border-radius: 12px;
            background: #FAF8F5;
            padding: 13px 14px;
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

        .btn-primary {
            background: #795238;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: #60412D;
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(121, 82, 56, 0.15);
        }

        .section-number {
            display: flex;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #F4EEE7;
            color: #795238;
            font-size: 14px;
            font-weight: 800;
        }
    </style>
</head>

<body class="min-h-screen px-4 py-6 text-coffee-dark selection:bg-latte selection:text-white sm:px-8 sm:py-10">

    <main class="mx-auto max-w-3xl">

        <!-- Back Navigation -->
        <a href="{{ route('guru.exercises.index') }}"
           class="mb-5 inline-flex items-center gap-2 rounded-xl px-2 py-2 text-xs font-semibold text-muted transition hover:bg-white hover:text-coffee">
            <span class="text-base">←</span>
            <span>Kembali ke Daftar Soal</span>
        </a>

        <!-- Main Card -->
        <div class="overflow-hidden rounded-3xl border border-line bg-white soft-shadow">

            <!-- Header -->
            <div class="border-b border-line bg-white px-5 py-6 sm:px-8 sm:py-8">
                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-line bg-ivory px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.14em] text-coffee">
                    <span class="h-2 w-2 rounded-full bg-latte"></span>
                    Panel Pengajar
                </div>

                <div class="flex items-start gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-cream text-2xl">
                        📝
                    </div>

                    <div>
                        <h1 class="text-xl font-extrabold tracking-tight text-coffee-dark sm:text-2xl">
                            Tambah Soal Praktikum
                        </h1>
                        <p class="mt-1 text-sm font-bold text-coffee">
                            C++
                        </p>
                        <p class="mt-2 max-w-lg text-xs leading-6 text-muted">
                            Buat instruksi latihan, kode awal C++, dan target output sebagai panduan pengerjaan bagi siswa.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mx-5 mt-5 rounded-2xl border border-red-200 bg-red-50 p-4 text-xs text-red-800 sm:mx-8">
                    <div class="mb-2 flex items-center gap-2 font-bold">
                        <span>⚠️</span>
                        <span>Terdapat kesalahan input</span>
                    </div>

                    <ul class="list-inside list-disc space-y-1 leading-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <form method="POST"
                  action="{{ route('guru.exercises.store') }}"
                  class="space-y-7 px-5 py-6 sm:px-8 sm:py-8">

                @csrf

                <!-- Section 1: Basic Information -->
                <section class="space-y-5">

                    <div class="flex items-center gap-3">
                        <div class="section-number">01</div>
                        <div>
                            <h2 class="text-sm font-extrabold text-coffee-dark">
                                Informasi Soal
                            </h2>
                            <p class="mt-1 text-[10px] text-muted">
                                Tentukan modul dan judul soal.
                            </p>
                        </div>
                    </div>

                    <!-- Module -->
                    <div>
                        <label for="module_id" class="mb-2 block text-xs font-bold text-coffee-dark">
                            Modul Praktikum
                            <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="module_id"
                            name="module_id"
                            required
                            class="form-input"
                        >
                            <option value="" disabled {{ old('module_id') ? '' : 'selected' }}>
                                -- Pilih Modul Praktikum --
                            </option>

                            @foreach($modules as $module)
                                <option
                                    value="{{ $module->id }}"
                                    {{ old('module_id') == $module->id ? 'selected' : '' }}
                                >
                                    {{ $module->title }} ({{ $module->tkj_category }})
                                </option>
                            @endforeach
                        </select>

                        @if($modules->isEmpty())
                            <p class="mt-2 text-xs leading-5 text-amber-700">
                                Belum ada modul praktikum. Buat modul terlebih dahulu sebelum menambahkan soal.
                            </p>
                        @else
                            <p class="mt-2 text-[10px] leading-5 text-muted">
                                Pilih modul yang sesuai dengan materi soal.
                            </p>
                        @endif
                    </div>

                    <!-- Title -->
                    <div>
                        <label for="title" class="mb-2 block text-xs font-bold text-coffee-dark">
                            Judul Soal
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            maxlength="255"
                            placeholder="Contoh: Menghitung Latency Ping C++"
                            class="form-input"
                        >

                        <p class="mt-2 text-[10px] leading-5 text-muted">
                            Gunakan judul yang singkat, jelas, dan sesuai tujuan latihan.
                        </p>
                    </div>

                </section>

                <div class="border-t border-line"></div>

                <!-- Section 2: Problem Statement -->
                <section class="space-y-4">

                    <div class="flex items-center gap-3">
                        <div class="section-number">02</div>
                        <div>
                            <h2 class="text-sm font-extrabold text-coffee-dark">
                                Deskripsi dan Instruksi
                            </h2>
                            <p class="mt-1 text-[10px] text-muted">
                                Jelaskan tugas yang harus diselesaikan siswa.
                            </p>
                        </div>
                    </div>

                    <div>
                        <label for="problem_statement" class="mb-2 block text-xs font-bold text-coffee-dark">
                            Deskripsi Soal
                            <span class="text-red-500">*</span>
                        </label>

                        <textarea
                            id="problem_statement"
                            name="problem_statement"
                            rows="5"
                            required
                            placeholder="Tuliskan deskripsi masalah, langkah pengerjaan, dan instruksi yang harus diikuti siswa..."
                            class="form-input resize-y leading-6"
                        >{{ old('problem_statement') }}</textarea>

                        <p class="mt-2 text-[10px] leading-5 text-muted">
                            Tuliskan instruksi secara bertahap agar mudah dipahami oleh siswa pemula.
                        </p>
                    </div>

                </section>

                <div class="border-t border-line"></div>

                <!-- Section 3: Starter Code -->
                <section class="space-y-4">

                    <div class="flex items-center gap-3">
                        <div class="section-number">03</div>
                        <div>
                            <h2 class="text-sm font-extrabold text-coffee-dark">
                                Starter Code C++
                            </h2>
                            <p class="mt-1 text-[10px] text-muted">
                                Siapkan kode awal untuk workspace siswa.
                            </p>
                        </div>
                    </div>

                    <div>
                        <label for="starter_code" class="mb-2 block text-xs font-bold text-coffee-dark">
                            Kode Awal Siswa
                        </label>

                        <div class="overflow-hidden rounded-2xl border border-line">
                            <div class="flex items-center justify-between border-b border-line bg-cream px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full bg-latte"></span>
                                    <span class="text-[10px] font-bold text-coffee">
                                        main.cpp
                                    </span>
                                </div>
                                <span class="font-code text-[10px] text-muted">C++</span>
                            </div>

                            <textarea
                                id="starter_code"
                                name="starter_code"
                                rows="9"
                                spellcheck="false"
                                placeholder="#include <iostream>&#10;&#10;int main() {&#10;    // Tulis kode di sini&#10;    return 0;&#10;}"
                                class="form-input rounded-none border-0 bg-[#FCFAF7] font-code text-[11px] leading-6 focus:bg-white focus:ring-0"
                            >{{ old('starter_code', "#include <iostream>\n\nint main() {\n    // Tulis kode C++ Anda di sini\n    return 0;\n}") }}</textarea>
                        </div>

                        <p class="mt-2 text-[10px] leading-5 text-muted">
                            Starter code bersifat opsional. Anda dapat menyediakan kerangka kode atau membiarkannya kosong.
                        </p>
                    </div>

                </section>

                <div class="border-t border-line"></div>

                <!-- Section 4: Expected Output -->
                <section class="space-y-4">

                    <div class="flex items-center gap-3">
                        <div class="section-number">04</div>
                        <div>
                            <h2 class="text-sm font-extrabold text-coffee-dark">
                                Target Output
                            </h2>
                            <p class="mt-1 text-[10px] text-muted">
                                Tentukan hasil keluaran yang diharapkan.
                            </p>
                        </div>
                    </div>

                    <div>
                        <label for="expected_output" class="mb-2 block text-xs font-bold text-coffee-dark">
                            Output yang Diharapkan
                        </label>

                        <input
                            type="text"
                            id="expected_output"
                            name="expected_output"
                            value="{{ old('expected_output') }}"
                            placeholder="Contoh: Koneksi Bagus"
                            class="form-input font-code"
                        >

                        <p class="mt-2 text-[10px] leading-5 text-muted">
                            Isi dengan keluaran yang menjadi acuan jawaban siswa, jika diperlukan.
                        </p>
                    </div>

                </section>

                <!-- Submit -->
                <div class="border-t border-line pt-6">
                    <button
                        type="submit"
                        @if($modules->isEmpty()) disabled @endif
                        class="btn-primary flex w-full items-center justify-center gap-2 rounded-xl px-5 py-4 text-xs font-extrabold text-white disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <span>＋</span>
                        <span>Simpan Soal Baru</span>
                    </button>

                    <p class="mt-3 text-center text-[10px] leading-5 text-muted">
                        Periksa kembali informasi soal sebelum menyimpannya.
                    </p>

                    <a
                        href="{{ route('guru.exercises.index') }}"
                        class="mt-3 flex w-full items-center justify-center rounded-xl border border-line bg-white px-5 py-3 text-xs font-bold text-coffee transition hover:bg-ivory"
                    >
                        Batal
                    </a>
                </div>

            </form>
        </div>

        <!-- Bottom Info -->
        <div class="flex items-start gap-3 rounded-2xl border border-line bg-white p-4">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-cream">
                💡
            </div>
            <div>
                <h3 class="text-xs font-extrabold text-coffee-dark">
                    Tips Membuat Soal
                </h3>
                <p class="mt-1 text-xs leading-6 text-muted">
                    Pastikan instruksi mudah dipahami, starter code dapat dijalankan jika disediakan, dan target output sesuai dengan hasil yang diharapkan.
                </p>
            </div>
        </div>

    </main>

</body>
</html>
