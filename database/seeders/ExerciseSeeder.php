<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\Module;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        // Modul 1
        $module1 = Module::create([
            'title' => 'Modul 1: Sintaks Dasar & Output C++',
            'description' => 'Mempelajari struktur dasar program C++, fungsi main(), header iostream, dan mencetak teks ke layar.',
            'tkj_category' => 'Pemrograman Dasar',
        ]);

        Exercise::create([
            'module_id' => $module1->id,
            'title' => 'Hello World SMK TKJ',
            'problem_statement' => 'Buatlah program C++ yang mencetak kalimat "Selamat Datang di Web AIPLE TKJ" ke layar menggunakan std::cout.',
            'starter_code' => "#include <iostream>\n\nint main() {\n    // Tulis kode Anda di sini\n    \n    return 0;\n}",
            'expected_output' => 'Selamat Datang di Web AIPLE TKJ',
        ]);

        Exercise::create([
            'module_id' => $module1->id,
            'title' => 'Variabel & Tipe Data Angka',
            'problem_statement' => 'Deklarasikan variabel integer bernama `port` dengan nilai `8080`, lalu cetak nilai variabel tersebut ke layar.',
            'starter_code' => "#include <iostream>\n\nint main() {\n    // Deklarasikan variabel port dan cetak\n    \n    return 0;\n}",
            'expected_output' => '8080',
        ]);

        // Modul 2
        $module2 = Module::create([
            'title' => 'Modul 2: Logika Percabangan (If-Else Jaringan)',
            'description' => 'Penerapan kondisi logika dalam pemeriksaan status perangkat dan port jaringan.',
            'tkj_category' => 'Administrasi Infrastruktur Jaringan',
        ]);

        Exercise::create([
            'module_id' => $module2->id,
            'title' => 'Pemeriksaan Status IP Ping',
            'problem_statement' => 'Buat kondisi if-else: jika variabel integer `latency` kurang dari atau sama dengan 50, cetak "Koneksi Bagus". Jika lebih dari 50, cetak "Koneksi Lambat". Asumsikan latency = 30.',
            'starter_code' => "#include <iostream>\n\nint main() {\n    int latency = 30;\n    // Buat logika if-else di sini\n    \n    return 0;\n}",
            'expected_output' => 'Koneksi Bagus',
        ]);
    }
}