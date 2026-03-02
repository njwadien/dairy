<?php

namespace App\Http\Controllers;

use App\Models\NotesAt;
use App\Models\Sku;
use App\Models\Operator;
use Illuminate\Http\Request;

class NotesAtController extends Controller
{
    /* ================= INDEX ================= */
    public function index()
    {
        $notesAt = NotesAt::with(['sku', 'operator'])
            ->orderByDesc('tanggal')
            ->paginate(15);

        return view('notes-at.index', compact('notesAt'));
    }

    /* ================= CREATE ================= */
    public function create()
    {
        return view('notes-at.create', [
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    /* ================= STORE / UPDATE FROM DASHBOARD ================= */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'shift'   => 'nullable',
            'sku_id'  => 'nullable',
            'problem' => 'required|string',
        ]);

        NotesAt::updateOrCreate(
            [
                'tanggal' => $request->tanggal,
                'shift'   => $request->shift,
                'sku_id'  => $request->sku_id,
            ],
            [
                'operator_id' => $request->operator_id,
                'line'        => $request->line,
                'problem'     => $request->problem,
            ]
        );

        return back()->with('success', 'Notes berhasil disimpan');
    }

    /* ================= SHOW ================= */
    public function show(NotesAt $notesAt)
    {
        $notesAt->load(['sku', 'operator']);
        return view('notes-at.show', compact('notesAt'));
    }

    /* ================= EDIT ================= */
    public function edit(NotesAt $notesAt)
    {
        return view('notes-at.edit', [
            'notesAt' => $notesAt,
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, NotesAt $notesAt)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'problem' => 'required|string',
        ]);

        $notesAt->update($request->all());

        return redirect()
            ->route('notes-at.index')
            ->with('success', 'Notes berhasil diupdate');
    }
}
