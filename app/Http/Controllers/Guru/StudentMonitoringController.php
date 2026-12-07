<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;

class StudentMonitoringController extends Controller
{
    /**
     * Menampilkan halaman monitoring progres & AI Fading seluruh siswa.
     */
    public function index(Request $request)
    {
        $totalExercises = Exercise::count();
        $levelFilter = $request->query('level');
        $search = trim((string) $request->query('q', ''));

        $studentsQuery = User::where('role', 'siswa')
            ->withCount('submissions')
            ->withCount([
                'submissions as completed_exercises_count' => function ($query) {
                    $query->where('status', 'success')
                        ->selectRaw('COUNT(DISTINCT exercise_id)');
                },
            ])
            ->withMax('submissions', 'created_at');

        if ($levelFilter && in_array($levelFilter, ['high', 'medium', 'low', 'zero', 'none'], true)) {
            $studentsQuery->where('current_support_level', $levelFilter);
        }

        if ($search !== '') {
            $studentsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $students = $studentsQuery
            ->orderByDesc('completed_exercises_count')
            ->orderBy('name')
            ->get();

        $summary = [
            'total_students' => User::where('role', 'siswa')->count(),
            'high' => User::where('role', 'siswa')->where('current_support_level', 'high')->count(),
            'medium' => User::where('role', 'siswa')->where('current_support_level', 'medium')->count(),
            'low' => User::where('role', 'siswa')->where('current_support_level', 'low')->count(),
            'total_submissions' => Submission::count(),
        ];

        return view('guru.students.index', compact(
            'students',
            'totalExercises',
            'summary',
            'levelFilter',
            'search'
        ));
    }

    /**
     * Menampilkan detail progres & riwayat submit seorang siswa.
     */
    public function show($id)
    {
        $student = User::where('role', 'siswa')->findOrFail($id);

        $exercises = Exercise::with('module')
            ->orderBy('module_id')
            ->orderBy('id')
            ->get();

        $submissionsByExercise = Submission::where('user_id', $student->id)
            ->orderByDesc('id')
            ->get()
            ->groupBy('exercise_id');

        $exerciseProgress = $exercises->map(function ($exercise) use ($submissionsByExercise) {
            $subs = $submissionsByExercise->get($exercise->id, collect());
            $latest = $subs->first();
            $passed = $subs->contains('status', 'success');

            return [
                'exercise' => $exercise,
                'attempts' => $subs->count(),
                'passed' => $passed,
                'latest' => $latest,
            ];
        });

        $completedCount = $exerciseProgress->where('passed', true)->count();

        return view('guru.students.show', compact(
            'student',
            'exerciseProgress',
            'completedCount'
        ));
    }

    /**
     * Mengekspor rekap progres & AI Fading seluruh siswa ke file CSV.
     */
    public function export()
    {
        $totalExercises = Exercise::count();
        $students = User::where('role', 'siswa')
            ->withCount('submissions')
            ->withCount([
                'submissions as completed_exercises_count' => function ($query) {
                    $query->where('status', 'success')
                        ->selectRaw('COUNT(DISTINCT exercise_id)');
                },
            ])
            ->withMax('submissions', 'created_at')
            ->orderBy('name')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="rekap-progres-siswa.csv"',
        ];

        return response()->stream(function () use ($students, $totalExercises) {
            $handle = fopen('php://output', 'w');
            // BOM UTF-8 agar terbaca rapi di Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, [
                'Nama',
                'Email',
                'Level AI Fading',
                'Streak Benar',
                'Streak Gagal',
                'Soal Selesai',
                'Total Soal',
                'Total Submit',
                'Aktivitas Terakhir',
            ]);

            foreach ($students as $student) {
                fputcsv($handle, [
                    $student->name,
                    $student->email,
                    strtoupper($student->current_support_level ?? 'high'),
                    $student->ai_success_streak ?? 0,
                    $student->ai_failure_streak ?? 0,
                    $student->completed_exercises_count ?? 0,
                    $totalExercises,
                    $student->submissions_count ?? 0,
                    $student->submissions_max_created_at ?? '-',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
