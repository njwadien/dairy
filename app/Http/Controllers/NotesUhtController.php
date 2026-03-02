<?php

namespace App\Http\Controllers;

use App\Models\NotesUht;
use App\Models\Sku;
use App\Models\Operator;
use Illuminate\Http\Request;

class NotesUhtController extends Controller
{
    /* ================= INDEX ================= */
    public function index()
    {
        $notesUht = NotesUht::with(['sku', 'operator'])
            ->orderByDesc('tanggal')
            ->paginate(15);

        return view('notes-uht.index', compact('notesUht'));
    }

    /* ================= CREATE ================= */
    public function create()
    {
        return view('notes-uht.create', [
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    /* ================= STORE (DASHBOARD SAVE) ================= */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'shift'   => 'nullable',
            'sku_id'  => 'nullable',
            'problem' => 'required|string',
        ]);

        NotesUht::updateOrCreate(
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

        return back()->with('success', 'Notes UHT berhasil disimpan');
    }

    /* ================= SHOW ================= */
    public function show(NotesUht $notesUht)
    {
        $notesUht->load(['sku', 'operator']);
        return view('notes-uht.show', compact('notesUht'));
    }

    /* ================= EDIT ================= */
    public function edit(NotesUht $notesUht)
    {
        return view('notes-uht.edit', [
            'notesUht' => $notesUht,
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, NotesUht $notesUht)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'problem' => 'required|string',
        ]);

        $notesUht->update($request->all());

        return redirect()
            ->route('notes-uht.index')
            ->with('success', 'Notes UHT berhasil diupdate');
    }
}
