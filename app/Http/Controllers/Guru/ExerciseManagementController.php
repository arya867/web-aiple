<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\Module;
use Illuminate\Http\Request;

class ExerciseManagementController extends Controller
{
    public function index()
    {
        $exercises = Exercise::with('module')->latest()->get();
        $modules = Module::all();
        return view('guru.exercises.index', compact('exercises', 'modules'));
    }

    public function create()
    {
        $modules = Module::all();
        return view('guru.exercises.create', compact('modules'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'module_id' => 'required|exists:modules,id',
            'title' => 'required|string|max:255',
            'problem_statement' => 'required|string',
            'starter_code' => 'nullable|string',
            'expected_output' => 'nullable|string',
        ]);

        Exercise::create($validated);

        return redirect()->route('guru.exercises.index')->with('success', 'Soal C++ berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $exercise = Exercise::findOrFail($id);
        $modules = Module::all();
        return view('guru.exercises.edit', compact('exercise', 'modules'));
    }

    public function update(Request $request, $id)
    {
        $exercise = Exercise::findOrFail($id);

        $validated = $request->validate([
            'module_id' => 'required|exists:modules,id',
            'title' => 'required|string|max:255',
            'problem_statement' => 'required|string',
            'starter_code' => 'nullable|string',
            'expected_output' => 'nullable|string',
        ]);

        $exercise->update($validated);

        return redirect()->route('guru.exercises.index')->with('success', 'Soal berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $exercise = Exercise::findOrFail($id);
        $exercise->delete();

        return redirect()->route('guru.exercises.index')->with('success', 'Soal berhasil dihapus!');
    }
}