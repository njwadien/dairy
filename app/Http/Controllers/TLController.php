<?php

namespace App\Http\Controllers;

use App\Models\TeamLeader;
use Illuminate\Http\Request;

class TLController extends Controller
{
    public function index()
    {
        $teamLeaders = TeamLeader::orderBy('bagian')
            ->orderBy('nama')
            ->paginate(10);

        return view('tl.index', compact('teamLeaders'));
    }

    public function create()
    {
        return view('tl.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string',
            'bagian' => 'required|in:filling,processing',
        ]);

        TeamLeader::create($request->only('nama', 'bagian'));

        return redirect()
            ->route('tl.index')
            ->with('success', 'Team Leader berhasil ditambahkan');
    }

    public function edit(TeamLeader $tl)
    {
        // route model binding otomatis cari berdasarkan ID
        return view('tl.edit', [
            'teamLeader' => $tl
        ]);
    }

    public function update(Request $request, TeamLeader $tl)
    {
        $request->validate([
            'nama' => 'required',
            'bagian' => 'required|in:filling,processing',
            'is_active' => 'required|boolean'
        ]);

        $tl->update($request->all());

        return redirect()->route('tl.index')->with('success', 'Team Leader berhasil diupdate');
    }

    public function destroy(TeamLeader $teamLeader)
    {
        // soft delete logic manual (lebih aman)
        $teamLeader->update(['is_active' => false]);

        return redirect()
            ->route('tl.index')
            ->with('success', 'Team Leader dinonaktifkan');
    }
}
