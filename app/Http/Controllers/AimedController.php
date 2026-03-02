<?php

namespace App\Http\Controllers;

use App\Models\Aimed;
use App\Models\Sku;
use Illuminate\Http\Request;

class AimedController extends Controller
{
    /* ================= INDEX ================= */
    public function index(Request $request)
    {
        $query = Aimed::with('sku')
            ->orderByDesc('created_at'); // 🔥 urut terbaru dulu

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $aimeds = $query->paginate(15);

        return view('aimed.index', compact('aimeds'));
    }
    /* ================= CREATE ================= */
    public function create()
    {
        return view('aimed.create', [
            'skus' => Sku::orderBy('kode')->get(),
        ]);
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $request->merge([
            'jumlah_aimed'  => $request->jumlah_aimed === '-' ? null : $request->jumlah_aimed,
            'jumlah_rilis'  => $request->jumlah_rilis === '-' ? null : $request->jumlah_rilis,
            'jumlah_reject' => $request->jumlah_reject === '-' ? null : $request->jumlah_reject,
        ]);

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'shift' => 'required|in:1,2,3',
            'line' => 'required|in:A,B,C,D,E,F',
            'sku_id' => 'required|exists:skus,id',
            'batch' => 'nullable|string',
            'jumlah_aimed'  => 'nullable|integer|min:0',
            'jumlah_rilis'  => 'nullable|integer|min:0',
            'jumlah_reject' => 'nullable|integer|min:0',
        ]);

        Aimed::create($validated);

        return redirect()
            ->route('aimed.index')
            ->with('success', 'Data Aimed berhasil disimpan');
    }

    /* ================= EDIT ================= */
    public function edit(Aimed $aimed)
    {
        return view('aimed.edit', [
            'aimed' => $aimed,
            'skus' => Sku::orderBy('kode')->get(),
        ]);
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, Aimed $aimed)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'shift' => 'required|in:1,2,3',
            'line' => 'required|in:A,B,C,D,E,F',
            'sku_id' => 'required|exists:skus,id',
            'batch' => 'nullable|string',
            'jumlah_aimed' => 'nullable|integer|min:0',
            'jumlah_rilis' => 'nullable|integer|min:0',
            'jumlah_reject' => 'nullable|integer|min:0',
        ]);

        $aimed->update($validated);

        return redirect()
            ->route('aimed.index',)
            ->with('success', 'Data berhasil diupdate');
    }

    /* ================= DELETE ================= */
    public function destroy(Aimed $aimed)
    {
        $aimed->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }

    /* ================= DASHBOARD ================= */
    public function dashboardaimed(Request $request)
    {
        $tanggal = $request->tanggal ?? now()->toDateString();
        $shift   = $request->shift;
        $skuId   = $request->sku_id;

        $aimeds = Aimed::with('sku')
            ->whereDate('tanggal', $tanggal)
            ->when($shift, fn($q) => $q->where('shift', $shift))
            ->when($skuId, fn($q) => $q->where('sku_id', $skuId))
            ->orderBy('line')
            ->orderByRaw('CAST(batch AS UNSIGNED)')
            ->get();

        $skus = Sku::orderBy('kode')->get();

        return view('aimed.dashboard', compact(
            'aimeds',
            'tanggal',
            'shift',
            'skuId',
            'skus'
        ));
    }
}
