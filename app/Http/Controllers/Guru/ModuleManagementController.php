<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleManagementController extends Controller
{
    public function index()
    {
        $modules = Module::withCount('exercises')->latest()->get();
        return view('guru.modules', compact('modules')); // <--- Arahkan ke guru/modules.blade.php
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'tkj_category' => 'required|string|max:255',
        ]);

        Module::create($validated);

        return redirect()->back()->with('success', 'Modul praktikum berhasil dibuat!');
    }

    public function destroy($id)
    {
        $module = Module::findOrFail($id);
        $module->delete();

        return redirect()->back()->with('success', 'Modul berhasil dihapus!');
    }
}