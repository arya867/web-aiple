<?php

namespace App\Services;

use App\Models\Exercise;

class CppCompilerService
{
    /**
     * Mengompilasi, menjalankan, dan memeriksa kode C++.
     */
    public function compileAndRun(
        Exercise $exercise,
        string $sourceCode
    ): array {
        $tempDir = storage_path(
            'app/cpp_runner/' . uniqid('cpp_', true)
        );

        if (
            !mkdir($tempDir, 0777, true) &&
            !is_dir($tempDir)
        ) {
            return [
                'status' => 'error',
                'output' => 'Gagal membuat folder sementara.',
            ];
        }

        try {
            $cppFile = $tempDir . DIRECTORY_SEPARATOR . 'main.cpp';
            $exeFile = $tempDir . DIRECTORY_SEPARATOR . 'main.exe';

            // 1. Simpan kode sumber
            if (file_put_contents($cppFile, $sourceCode) === false) {
                return [
                    'status' => 'error',
                    'output' => 'Gagal menyimpan file kode C++.',
                ];
            }

            // 2. Kompilasi kode C++
            $compilerPath = (string) config(
                'services.cpp.compiler_path',
                'C:\\mingw64\\bin\\g++.exe'
            );
            $compileTimeout = max(1, (int) config('services.cpp.compile_timeout', 15));
            $execTimeout = max(1, (int) config('services.cpp.timeout', 5));

            if (!file_exists($compilerPath)) {
                return [
                    'status' => 'error',
                    'output' => 'Compiler g++ tidak ditemukan: '
                        . $compilerPath,
                ];
            }

            $compile = $this->runProcess(
                [$compilerPath, $cppFile, '-o', $exeFile],
                '',
                $tempDir,
                $compileTimeout
            );

            if ($compile['timed_out'] ?? false) {
                return [
                    'status' => 'compile_error',
                    'output' => 'Proses kompilasi melebihi batas waktu (' . $compileTimeout . ' detik).',
                ];
            }

            if (
                ($compile['exit_code'] ?? 1) !== 0 ||
                !file_exists($exeFile)
            ) {
                return [
                    'status' => 'compile_error',
                    'output' => $compile['output']
                        ?: 'Kompilasi kode C++ gagal.',
                ];
            }

            // 3. Jalankan program (multi test case jika tersedia)
            $testCases = is_array($exercise->test_cases) ? $exercise->test_cases : [];
            if (count($testCases) > 0) {
                return $this->runTestCases($exeFile, $tempDir, $execTimeout, $testCases);
            }

            $stdin = (string) ($exercise->test_input ?? '');
            $execution = $this->runProcess(
                [$exeFile],
                $stdin,
                $tempDir,
                $execTimeout
            );

            if ($execution['timed_out'] ?? false) {
                return [
                    'status' => 'runtime_error',
                    'output' => 'Waktu eksekusi program melebihi batas (' . $execTimeout . ' detik). Periksa apakah ada infinite loop.',
                ];
            }

            if (($execution['exit_code'] ?? 1) !== 0) {
                return [
                    'status' => 'runtime_error',
                    'output' => $execution['output']
                        ?: 'Program gagal dijalankan.',
                ];
            }

            // 4. Ambil output aktual dan target output
            $actualOutput = trim($execution['output']);
            $expectedOutput = trim(
                (string) ($exercise->expected_output ?? '')
            );

            // 5. Pastikan target output tersedia
            if ($expectedOutput === '') {
                return [
                    'status' => 'unconfigured',
                    'output' => ($actualOutput !== ''
                        ? $actualOutput
                        : '(Program tidak menghasilkan output.)')
                        . "\n\nTarget output belum dikonfigurasi.",
                ];
            }

            // 6. Bandingkan output aktual dengan target
            $passed = ($actualOutput === $expectedOutput);

            return [
                'status' => $passed ? 'success' : 'failed',
                'output' => ($actualOutput !== ''
                    ? $actualOutput
                    : '(Program tidak menghasilkan output.)')
                    . "\n\n"
                    . ($passed
                        ? 'Jawaban benar! Output sesuai dengan target.'
                        : 'Jawaban belum tepat. Output berbeda dari target.')
                    . "\nTarget output: " . $expectedOutput,
            ];
        } finally {
            $this->cleanDir($tempDir);
        }
    }

    /**
     * Menjalankan beberapa test case (input & expected_output) secara berurutan.
     */
    private function runTestCases(
        string $exeFile,
        string $tempDir,
        int $execTimeout,
        array $testCases
    ): array {
        $passedCount = 0;
        $total = count($testCases);
        $details = [];

        foreach ($testCases as $index => $case) {
            $num = $index + 1;
            $input = (string) ($case['input'] ?? '');
            $expected = trim((string) ($case['expected_output'] ?? ''));

            $execution = $this->runProcess([$exeFile], $input, $tempDir, $execTimeout);

            if ($execution['timed_out'] ?? false) {
                return [
                    'status' => 'runtime_error',
                    'output' => "Test Case #{$num}: Waktu eksekusi melebihi batas ({$execTimeout} detik).",
                ];
            }

            if (($execution['exit_code'] ?? 1) !== 0) {
                return [
                    'status' => 'runtime_error',
                    'output' => "Test Case #{$num} Runtime Error:\n" . ($execution['output'] ?: 'Program gagal dijalankan.'),
                ];
            }

            $actual = trim($execution['output']);
            if ($actual === $expected) {
                $passedCount++;
                $details[] = "Test Case #{$num}: LULUS";
            } else {
                $details[] = "Test Case #{$num}: GAGAL (Output: \"{$actual}\", Target: \"{$expected}\")";
            }
        }

        $allPassed = ($passedCount === $total);

        return [
            'status' => $allPassed ? 'success' : 'failed',
            'output' => implode("\n", $details) . "\n\nRingkasan: {$passedCount}/{$total} test case lulus.",
        ];
    }

    /**
     * Menjalankan proses eksternal dengan batas waktu dan mengambil output.
     */
    private function runProcess(
        array $command,
        string $input = '',
        ?string $workingDirectory = null,
        int $timeoutSeconds = 5
    ): array {
        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = proc_open(
            $command,
            $descriptors,
            $pipes,
            $workingDirectory
        );

        if (!is_resource($process)) {
            return [
                'exit_code' => 1,
                'output' => 'Gagal memulai proses.',
                'timed_out' => false,
            ];
        }

        if ($input !== '') {
            fwrite($pipes[0], $input);
        }

        fclose($pipes[0]);

        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);

        $stdout = '';
        $stderr = '';
        $timedOut = false;
        $startTime = microtime(true);

        while (true) {
            $stdout .= stream_get_contents($pipes[1]);
            $stderr .= stream_get_contents($pipes[2]);

            $status = proc_get_status($process);
            if (!$status['running']) {
                break;
            }

            if ((microtime(true) - $startTime) >= $timeoutSeconds) {
                $timedOut = true;
                $pid = $status['pid'] ?? null;

                if (PHP_OS_FAMILY === 'Windows' && is_int($pid) && $pid > 0) {
                    @exec("taskkill /F /T /PID {$pid} 2>NUL");
                } else {
                    proc_terminate($process);
                }
                break;
            }

            usleep(20000); // 20ms
        }

        $stdout .= stream_get_contents($pipes[1]);
        $stderr .= stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = $timedOut ? 124 : proc_close($process);
        if ($timedOut) {
            @proc_close($process);
        }

        $output = trim($stdout);

        if (trim($stderr) !== '') {
            $output .= ($output !== '' ? "\n" : '')
                . trim($stderr);
        }

        return [
            'exit_code' => $exitCode,
            'output' => $output,
            'timed_out' => $timedOut,
        ];
    }

    /**
     * Menghapus file sementara.
     */
    private function cleanDir(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }

        $files = glob($dir . DIRECTORY_SEPARATOR . '*');

        if ($files !== false) {
            foreach ($files as $file) {
                if (is_file($file)) {
                    @unlink($file);
                }
            }
        }

        @rmdir($dir);
    }
}
