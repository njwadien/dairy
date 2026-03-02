<?php

namespace App\Http\Controllers;

use App\Models\Paper;
use App\Models\Sku;
use App\Models\Operator;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PaperController extends Controller
{
    public function index(Request $request)
    {
        $paper = Paper::with(['sku', 'operator'])
            ->orderBy('tanggal', 'desc')
            ->paginate(15);

        return view('paper.index', compact('paper'));
    }

    public function create()
    {
        $skus = Sku::orderBy('kode')->get();
        $operators = Operator::orderBy('nama')->get();

        return view('paper.create', compact('skus', 'operators'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'        => 'required|date',
            'shift'          => 'required|in:1,2,3',
            'sku_id'         => 'required|exists:skus,id',
            'line'           => 'required|string|max:1',
            'operator_id'    => 'required|exists:operators,id',
            'splicing_ke'    => 'required|integer|min:1|max:16',
            'nama_strip'     => 'required|string|max:50',
            'jam_splicing'   => 'required',
            'no_order'       => 'required',
            'no_reel'        => 'required',
            'label_date'     => 'required',
            'quantity'       => 'required|integer',
            'counter_pack'   => 'required|integer',
            'keterangan'     => 'required',
        ]);

        $tanggal = Carbon::parse($validated['tanggal'])->startOfDay();
        $excelEpoch = Carbon::create(1899, 12, 30)->startOfDay();
        $serial = $excelEpoch->diffInDays($tanggal);

        $sku = Sku::findOrFail($validated['sku_id']);

        Paper::create([
            ...$validated,
            'kode_gabung' => $serial . $validated['shift'] . $sku->kode . $validated['line'] . $validated['splicing_ke'],
            'kode_gabung2' => $serial . $validated['shift'] . $validated['line'],
        ]);

        return redirect()->route('paper.index')
            ->with('success', 'Data berhasil disimpan');
    }

    /* ================= SHOW (FIX) ================= */
    public function show(Paper $paper)
    {
        $paper->load(['sku', 'operator']);
        return view('paper.show', compact('paper'));
    }

    /* ================= EDIT (FIX) ================= */
    public function edit(Paper $paper)
    {
        $skus = Sku::orderBy('kode')->get();
        $operators = Operator::orderBy('nama')->get();

        return view('paper.edit', compact('paper', 'skus', 'operators'));
    }

    public function update(Request $request, Paper $paper)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'shift' => 'required|in:1,2,3',
            'sku_id' => 'required|exists:skus,id',
            'line' => 'required',
            'operator_id' => 'required|exists:operators,id',
            'splicing_ke' => 'required|integer|min:1|max:16',
            'nama_strip' => 'required',
            'jam_splicing' => 'required',
            'no_order' => 'required',
            'no_reel' => 'required',
            'label_date' => 'required',
            'quantity' => 'required|integer',
            'counter_pack' => 'required|integer',
            'keterangan' => 'required'
        ]);

        $tanggal = Carbon::parse($validated['tanggal'])->startOfDay();
        $excelEpoch = Carbon::create(1899, 12, 30)->startOfDay();
        $serial = $excelEpoch->diffInDays($tanggal);

        $sku = Sku::findOrFail($validated['sku_id']);

        $paper->update([
            ...$validated,
            'kode_gabung' => $serial . $validated['shift'] . $sku->kode . $validated['line'] . $validated['splicing_ke'],
            'kode_gabung2' => $serial . $validated['shift'] . $validated['line'],
        ]);

        return redirect()->route('paper.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Paper $paper)
    {
        $paper->delete();
        return back()->with('success', 'Data dihapus');
    }
}
