<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    /* ================= INDEX ================= */
    public function index()
    {
        $areas = Area::orderBy('nama')->paginate(10);

        return view('area.index', compact('areas'));
    }

    /* ================= CREATE ================= */
    public function create()
    {
        return view('area.create');
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|unique:areas,nama',
        ]);

        Area::create([
            'nama' => strtolower($request->nama),
        ]);

        return redirect()
            ->route('area.index')
            ->with('success', 'Area berhasil ditambahkan');
    }

    /* ================= EDIT ================= */
    public function edit(Area $area)
    {
        return view('area.edit', compact('area'));
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, Area $area)
    {
        $request->validate([
            'nama' => 'required|string|unique:areas,nama,' . $area->id,
            'is_active' => 'required|boolean',
        ]);

        $area->update([
            'nama' => strtolower($request->nama),
            'is_active' => $request->is_active,
        ]);

        return redirect()
            ->route('area.index')
            ->with('success', 'Area berhasil diperbarui');
    }

    /* ================= DELETE (NONAKTIF) ================= */
    public function destroy(Area $area)
    {
        $area->update(['is_active' => false]);

        return redirect()
            ->route('area.index')
            ->with('success', 'Area dinonaktifkan');
    }
}
