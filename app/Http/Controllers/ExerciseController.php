<?php

namespace App\Http\Controllers;

use App\Models\AiChat;
use App\Models\Exercise;
use App\Models\Module;
use App\Models\Submission;
use App\Services\CppCompilerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExerciseController extends Controller
{
    /**
     * Menampilkan dashboard siswa.
     */
    public function index()
    {
        $user = auth()->user();

        $modules = Module::with('exercises')->get();

        // Mengambil ID soal yang sudah berhasil dikerjakan siswa.
        $completedExerciseIds = Submission::where('user_id', $user->id)
            ->where('status', 'success')
            ->select('exercise_id')
            ->distinct()
            ->pluck('exercise_id')
            ->toArray();

        $totalExercises = $modules->sum(function ($module) {
            return $module->exercises->count();
        });

        $allExerciseIds = $modules
            ->flatMap(function ($module) {
                return $module->exercises->pluck('id');
            })
            ->unique()
            ->toArray();

        $completedExercisesCount = count(
            array_intersect($completedExerciseIds, $allExerciseIds)
        );

        return view('dashboard', compact(
            'modules',
            'completedExerciseIds',
            'totalExercises',
            'completedExercisesCount'
        ));
    }

    /**
     * Menampilkan halaman soal.
     */
    public function show($id)
    {
        $exercise = Exercise::with('module')->findOrFail($id);

        $user = auth()->user();

        // Periksa apakah siswa pernah berhasil mengerjakan soal ini.
        $completedSubmission = Submission::where('user_id', $user->id)
            ->where('exercise_id', $exercise->id)
            ->where('status', 'success')
            ->latest('id')
            ->first();

        $isCompleted = $completedSubmission !== null;

        $chatHistory = AiChat::where('user_id', $user->id)
            ->where('exercise_id', $exercise->id)
            ->orderBy('id')
            ->get();

        return view('exercises.show', compact(
            'exercise',
            'isCompleted',
            'completedSubmission',
            'chatHistory'
        ));
    }

    /**
     * Menjalankan kode C++ siswa.
     */
    public function runCode(
        Request $request,
        $id,
        CppCompilerService $compiler
    ) {
        $validated = $request->validate([
            'code' => 'required|string',
        ]);

        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'output' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $exercise = Exercise::findOrFail($id);

        // Jika sudah pernah berhasil, jangan izinkan pengerjaan ulang.
        $completedSubmission = Submission::where('user_id', $user->id)
            ->where('exercise_id', $exercise->id)
            ->where('status', 'success')
            ->latest('id')
            ->first();

        if ($completedSubmission) {
            return response()->json([
                'status' => 'success',
                'output' => $completedSubmission->output,
                'completed' => true,
                'message' => 'Soal sudah dikerjakan dengan benar.',
                'redirect_url' => route('dashboard'),
            ]);
        }

        // Kompilasi dan jalankan kode.
        $result = $compiler->compileAndRun(
            $exercise,
            $validated['code']
        );

        $previousLevel = strtolower(
            $user->current_support_level ?? 'high'
        );

        // Simpan submission sekaligus memperbarui tingkat bantuan AI.
        $newLevel = DB::transaction(function () use (
            $user,
            $exercise,
            $validated,
            $result
        ) {
            $student = $user->newQuery()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $currentLevel = strtolower(
                $student->current_support_level ?? 'high'
            );

            Submission::create([
                'user_id' => $student->id,
                'exercise_id' => $exercise->id,
                'submitted_code' => $validated['code'],
                'status' => $result['status'] ?? 'error',
                'support_level_used' => $currentLevel,
                'output' => $result['output'] ?? '',
                'attempt_count' => 1,
            ]);

            // Level zero dan none tidak diubah otomatis.
            if (in_array($currentLevel, ['zero', 'none'], true)) {
                return $currentLevel;
            }

            $levels = ['high', 'medium', 'low'];

            if (!in_array($currentLevel, $levels, true)) {
                $student->current_support_level = 'high';
                $student->ai_success_streak = 0;
                $student->ai_failure_streak = 0;
                $student->save();

                return 'high';
            }

            $success = ($result['status'] ?? null) === 'success';

            if ($success) {
                $student->ai_success_streak =
                    ($student->ai_success_streak ?? 0) + 1;

                $student->ai_failure_streak = 0;

                // Turunkan bantuan setelah 3 keberhasilan berturut-turut.
                if ($student->ai_success_streak >= 3) {
                    $currentIndex = array_search(
                        $currentLevel,
                        $levels,
                        true
                    );

                    if ($currentIndex < count($levels) - 1) {
                        $student->current_support_level =
                            $levels[$currentIndex + 1];
                    }

                    $student->ai_success_streak = 0;
                }
            } else {
                $student->ai_failure_streak =
                    ($student->ai_failure_streak ?? 0) + 1;

                $student->ai_success_streak = 0;

                // Tingkatkan bantuan setelah 2 kegagalan berturut-turut.
                if ($student->ai_failure_streak >= 2) {
                    $currentIndex = array_search(
                        $currentLevel,
                        $levels,
                        true
                    );

                    if ($currentIndex > 0) {
                        $student->current_support_level =
                            $levels[$currentIndex - 1];
                    }

                    $student->ai_failure_streak = 0;
                }
            }

            $student->save();

            return $student->current_support_level;
        });

        $success = ($result['status'] ?? null) === 'success';

        $result['completed'] = $success;

        $result['message'] = $success
            ? 'Selamat! Soal berhasil dikerjakan.'
            : 'Jawaban belum benar. Silakan perbaiki kode.';

        $result['redirect_url'] = $success
            ? route('dashboard')
            : null;

        $result['ai_fading'] = [
            'previous_level' => $previousLevel,
            'current_level' => $newLevel,
        ];

        return response()->json($result);
    }
}
