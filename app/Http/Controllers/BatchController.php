<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Sku;
use App\Models\Operator;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BatchController extends Controller
{

    public function index(Request $request)
    {
        $query = Batch::with(['sku', 'operator'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc');

        // SEARCH
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_gabung', 'like', "%$search%")
                    ->orWhere('batch', 'like', "%$search%")
                    ->orWhereHas(
                        'sku',
                        fn($s) =>
                        $s->where('kode', 'like', "%$search%")
                    )
                    ->orWhereHas(
                        'operator',
                        fn($o) =>
                        $o->where('nama', 'like', "%$search%")
                    );
            });
        }

        if ($request->filled('range')) {
            try {
                $tanggal = Carbon::createFromFormat('d-m-Y', $request->range);
                $query->whereDate('tanggal', $tanggal);
            } catch (\Exception $e) {
            }
        }

        $batch = $query->paginate(15)->withQueryString();

        return view('batch.index', compact('batch'));
    }


    public function create()
    {
        $skus = Sku::orderBy('kode')->get();
        $operators = Operator::orderBy('nama')->get();

        return view('batch.create', compact('skus', 'operators'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'        => 'required|date',
            'shift'          => 'required|in:1,2,3',
            'sku_id'         => 'required|exists:skus,id',
            'line'           => 'required|string|max:1',
            'operator_id'    => 'required|exists:operators,id',
            'check_ke'       => 'required|integer|min:1|max:16',
            'batch'          => 'required|string|max:50',
            'batch_formula'  => 'required|string|max:10',
            'start_batch'    => 'required|date_format:H:i',
            'finish_batch'   => 'required|date_format:H:i',
        ]);

        // ===== HITUNG SERIAL TANGGAL (FORMAT EXCEL) =====
        $tanggal = Carbon::parse($validated['tanggal'])->startOfDay();
        $excelEpoch = Carbon::create(1899, 12, 30)->startOfDay();
        $tanggalSerial = $excelEpoch->diffInDays($tanggal);

        $sku = Sku::findOrFail($validated['sku_id']);

        // ===== SIMPAN =====
        Batch::create([
            'kode_gabung'  => $tanggalSerial
                . $validated['shift']
                . $sku->kode
                . $validated['line']
                . $validated['check_ke'],

            'kode_gabung2' => $tanggalSerial
                . $validated['shift']
                . $validated['line'],

            'tanggal'       => $validated['tanggal'],
            'shift'         => $validated['shift'],
            'sku_id'        => $validated['sku_id'],
            'line'          => $validated['line'],
            'operator_id'   => $validated['operator_id'],
            'check_ke'      => $validated['check_ke'],
            'batch'         => $validated['batch'],
            'batch_formula' => $validated['batch_formula'],
            'start_batch'   => $validated['start_batch'],
            'finish_batch'  => $validated['finish_batch'],
        ]);

        return redirect()
            ->route('batch.index')
            ->with('success', 'Data Batch berhasil disimpan');
    }

    public function show(Batch $batch)
    {
        $batch->load(['sku', 'operator']);

        return view('batch.show', compact('batch'));
    }

    /**
     * =====================
     * EDIT
     * =====================
     */
    public function edit(Batch $batch)
    {
        $skus = Sku::orderBy('kode')->get();
        $operators = Operator::orderBy('nama')->get();

        return view('batch.edit', compact('batch', 'skus', 'operators'));
    }

    public function update(Request $request, Batch $batch)
    {
        $validated = $request->validate([
            'tanggal'        => 'required|date',
            'shift'          => 'required|in:1,2,3',
            'sku_id'         => 'required|exists:skus,id',
            'line'           => 'required|string|max:1',
            'operator_id'    => 'required|exists:operators,id',
            'check_ke'       => 'required|integer|min:1|max:16',
            'batch'          => 'required|string|max:50',
            'batch_formula'  => 'required|digits:10',
            'start_batch'    => 'nullable|date_format:H:i',
            'finish_batch'   => 'nullable|date_format:H:i',
        ]);

        // ===== HITUNG ULANG KODE =====
        $tanggal = Carbon::parse($validated['tanggal'])->startOfDay();
        $excelEpoch = Carbon::create(1899, 12, 30)->startOfDay();
        $tanggalSerial = $excelEpoch->diffInDays($tanggal);
        $sku = Sku::findOrFail($validated['sku_id']);

        $batch->update([
            'tanggal'       => $validated['tanggal'],
            'shift'         => $validated['shift'],
            'sku_id'        => $validated['sku_id'],
            'line'          => $validated['line'],
            'operator_id'   => $validated['operator_id'],
            'check_ke'      => $validated['check_ke'],
            'batch'         => $validated['batch'],
            'batch_formula' => $validated['batch_formula'],
            'start_batch'   => $validated['start_batch'],
            'finish_batch'  => $validated['finish_batch'],

            'kode_gabung' => $tanggalSerial
                . $validated['shift']
                . $sku->kode
                . $validated['line']
                . $validated['check_ke'],

            'kode_gabung2' => $tanggalSerial
                . $validated['shift']
                . $validated['line'],
        ]);

        return redirect()
            ->route('batch.index')
            ->with('success', 'Data Batch berhasil diperbarui');
    }

    /**
     * =====================
     * DESTROY
     * =====================
     */
    public function destroy(Batch $batch)
    {
        $batch->delete();

        return back()->with('success', 'Data Batch berhasil dihapus');
    }
}
