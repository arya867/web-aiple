
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Soal C++ - Web AIPLE Guru</title>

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
            box-shadow: 0 10px 35px rgba(73, 56, 44, 0.07);
        }

        .form-input {
            width: 100%;
            border: 1px solid #E7D9CA;
            border-radius: 12px;
            background: #FAF8F5;
            padding: 13px 14px;
            color: #49382C;
            font-size: 12px;
            line-height: 1.7;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-input::placeholder {
            color: #A49689;
        }

        .form-input:focus {
            border-color: #B08968;
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(176, 137, 104, 0.13);
        }

        textarea.form-input {
            resize: vertical;
            min-height: 110px;
        }

        textarea.code-input {
            background: #F8F4EF;
            color: #49382C;
            tab-size: 4;
        }

        .btn-primary {
            background: #795238;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: #60412D;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(121, 82, 56, 0.18);
        }

        .btn-secondary {
            border: 1px solid #E7D9CA;
            background: #FFFFFF;
            color: #78685C;
            transition: all 0.2s ease;
        }

        .btn-secondary:hover {
            background: #F4EEE7;
            color: #49382C;
        }

        .field-label {
            display: block;
            margin-bottom: 8px;
            color: #49382C;
            font-size: 12px;
            font-weight: 700;
        }
    </style>
</head>

<body class="min-h-screen px-4 py-6 text-coffee-dark selection:bg-latte selection:text-white">

    <main class="mx-auto max-w-3xl">

        <!-- Kembali -->
        <a href="{{ route('guru.exercises.index') }}"
           class="mb-5 inline-flex items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold text-muted transition hover:bg-white hover:text-coffee">
            <span>←</span>
            <span>Kembali ke Daftar Soal</span>
        </a>

        <!-- Main Card -->
        <div class="overflow-hidden rounded-3xl border border-line bg-white soft-shadow">

            <!-- Header -->
            <div class="border-b border-line bg-white px-6 py-7 sm:px-8 sm:py-8">

                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-cream text-2xl">
                    ✏️
                </div>

                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-line bg-ivory px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-coffee">
                    <span class="h-2 w-2 rounded-full bg-latte"></span>
                    Panel Pengajar
                </div>

                <h1 class="text-2xl font-extrabold tracking-tight text-coffee-dark sm:text-3xl">
                    Edit Soal Praktikum
                </h1>

                <p class="mt-2 text-sm font-semibold text-coffee">
                    {{ $exercise->title }}
                </p>

                <p class="mt-2 max-w-xl text-xs leading-6 text-muted sm:text-sm">
                    Perbarui informasi soal, instruksi latihan, starter code C++, atau target output sesuai kebutuhan pembelajaran.
                </p>
            </div>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mx-6 mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 sm:mx-8">
                    <div class="mb-2 flex items-center gap-2 text-xs font-extrabold text-red-800">
                        <span>⚠️</span>
                        <span>Terdapat kesalahan input</span>
                    </div>

                    <ul class="list-inside list-disc space-y-1 text-xs leading-5 text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Edit Soal -->
            <form
                method="POST"
                action="{{ route('guru.exercises.update', $exercise->id) }}"
                class="space-y-6 px-6 py-7 sm:px-8 sm:py-8"
            >
                @csrf
                @method('PUT')

                <!-- Section: Informasi Soal -->
                <section class="space-y-5">

                    <div class="flex items-center gap-3 border-b border-line pb-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-cream text-base">
                            📋
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-coffee-dark">
                                Informasi Soal
                            </h2>
                            <p class="mt-1 text-[10px] text-muted">
                                Atur modul dan judul latihan.
                            </p>
                        </div>
                    </div>

                    <!-- Pilih Modul -->
                    <div>
                        <label for="module_id" class="field-label">
                            Pilih Modul Praktikum
                            <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="module_id"
                            name="module_id"
                            required
                            class="form-input"
                        >
                            @forelse($modules as $module)
                                <option
                                    value="{{ $module->id }}"
                                    {{ old('module_id', $exercise->module_id) == $module->id ? 'selected' : '' }}
                                >
                                    {{ $module->title }} ({{ $module->tkj_category }})
                                </option>
                            @empty
                                <option value="" selected disabled>
                                    Belum ada modul praktikum
                                </option>
                            @endforelse
                        </select>

                        @if($modules->isEmpty())
                            <p class="mt-2 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs leading-5 text-amber-800">
                                Belum ada modul yang tersedia. Buat modul terlebih dahulu sebelum memindahkan soal ke modul lain.
                            </p>
                        @else
                            <p class="mt-2 text-[10px] leading-5 text-muted">
                                Pilih modul yang sesuai dengan topik latihan.
                            </p>
                        @endif
                    </div>

                    <!-- Judul Soal -->
                    <div>
                        <label for="title" class="field-label">
                            Judul Soal
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title', $exercise->title) }}"
                            required
                            maxlength="255"
                            placeholder="Contoh: Menghitung Latency Ping C++"
                            class="form-input"
                        >

                        <p class="mt-2 text-[10px] leading-5 text-muted">
                            Gunakan judul yang singkat dan menggambarkan tujuan latihan.
                        </p>
                    </div>

                    <!-- Deskripsi dan Instruksi -->
                    <div>
                        <label for="problem_statement" class="field-label">
                            Deskripsi dan Instruksi Soal
                            <span class="text-red-500">*</span>
                        </label>

                        <textarea
                            id="problem_statement"
                            name="problem_statement"
                            rows="5"
                            required
                            placeholder="Tuliskan petunjuk pengerjaan soal..."
                            class="form-input"
                        >{{ old('problem_statement', $exercise->problem_statement) }}</textarea>

                        <p class="mt-2 text-[10px] leading-5 text-muted">
                            Jelaskan tugas yang harus dikerjakan siswa dengan bahasa yang mudah dipahami.
                        </p>
                    </div>

                </section>

                <!-- Section: Starter Code -->
                <section class="space-y-4">

                    <div class="flex items-center gap-3 border-b border-line pb-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-cream text-base">
                            💻
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-coffee-dark">
                                Starter Code C++
                            </h2>
                            <p class="mt-1 text-[10px] text-muted">
                                Kode awal yang diberikan kepada siswa.
                            </p>
                        </div>
                    </div>

                    <div>
                        <label for="starter_code" class="field-label">
                            Kode Awal Siswa
                        </label>

                        <div class="overflow-hidden rounded-2xl border border-line">
                            <div class="flex items-center justify-between border-b border-line bg-cream px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full bg-[#B76E5B]"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-[#D8AD69]"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-[#8C9B72]"></span>
                                </div>
                                <span class="font-code text-[10px] font-medium text-muted">
                                    main.cpp
                                </span>
                            </div>

                            <textarea
                                id="starter_code"
                                name="starter_code"
                                rows="9"
                                spellcheck="false"
                                placeholder="#include <iostream>&#10;&#10;int main() {&#10;    // Tulis kode di sini&#10;    return 0;&#10;}"
                                class="form-input code-input font-code rounded-none border-0 text-[11px] focus:ring-0"
                            >{{ old('starter_code', $exercise->starter_code) }}</textarea>
                        </div>

                        <p class="mt-2 text-[10px] leading-5 text-muted">
                            Periksa kode awal agar sesuai dengan instruksi soal dan dapat digunakan siswa untuk memulai latihan.
                        </p>
                    </div>

                </section>

                <!-- Section: Target Output -->
                <section class="space-y-4">

                    <div class="flex items-center gap-3 border-b border-line pb-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-cream text-base">
                            🎯
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-coffee-dark">
                                Target Output
                            </h2>
                            <p class="mt-1 text-[10px] text-muted">
                                Hasil yang diharapkan dari program.
                            </p>
                        </div>
                    </div>

                    <div>
                        <label for="expected_output" class="field-label">
                            Target Output yang Diharapkan
                        </label>

                        <input
                            type="text"
                            id="expected_output"
                            name="expected_output"
                            value="{{ old('expected_output', $exercise->expected_output) }}"
                            placeholder="Contoh: Koneksi Bagus"
                            class="form-input font-code"
                        >

                        <p class="mt-2 text-[10px] leading-5 text-muted">
                            Sesuaikan target output dengan hasil yang diminta pada instruksi soal.
                        </p>
                    </div>

                </section>

                <!-- Form Actions -->
                <div class="border-t border-line pt-6">

                    <div class="mb-5 rounded-xl border border-line bg-ivory p-4">
                        <p class="text-xs font-bold text-coffee-dark">
                            <span class="text-coffee">ⓘ</span>
                            Periksa perubahan sebelum disimpan.
                        </p>
                        <p class="mt-1 text-[10px] leading-5 text-muted">
                            Perubahan akan memperbarui data soal yang sudah ada.
                        </p>
                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                        <a
                            href="{{ route('guru.exercises.index') }}"
                            class="btn-secondary inline-flex items-center justify-center rounded-xl px-5 py-3 text-xs font-bold"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            @if($modules->isEmpty()) disabled @endif
                            class="btn-primary inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 text-xs font-bold text-white disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            <span>✓</span>
                            <span>Simpan Perubahan Soal</span>
                        </button>

                    </div>
                </div>

            </form>
        </div>

        <!-- Footer -->
        <p class="py-4 text-center text-[10px] text-muted">
            Web AIPLE · Panel Pengajar · Praktikum C++
        </p>

    </main>

</body>
</html>
