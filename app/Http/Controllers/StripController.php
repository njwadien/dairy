<?php

namespace App\Http\Controllers;

use App\Models\Strip;
use App\Models\Sku;
use App\Models\Operator;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StripController extends Controller
{

    public function index(Request $request)
    {
        $query = Strip::with(['sku', 'operator'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc');

        // SEARCH
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_gabung', 'like', "%$search%")
                    ->orWhere('strip', 'like', "%$search%")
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

        $strip = $query->paginate(15)->withQueryString();

        return view('strip.index', compact('strip'));
    }


    public function create()
    {
        $skus = Sku::orderBy('kode')->get();
        $operators = Operator::orderBy('nama')->get();

        return view('strip.create', compact('skus', 'operators'));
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
            'jam_splicing'   => 'required|date_format:H:i',
            'no_order'       => 'required|string',
            'no_reel'        => 'required|string',
            'counter_pack'   => 'required|integer',
            'keterangan'     => 'required|string|max:50',
        ]);

        // ===== HITUNG SERIAL TANGGAL (FORMAT EXCEL) =====
        $tanggal = Carbon::parse($validated['tanggal'])->startOfDay();
        $excelEpoch = Carbon::create(1899, 12, 30)->startOfDay();
        $tanggalSerial = $excelEpoch->diffInDays($tanggal);

        $sku = Sku::findOrFail($validated['sku_id']);

        // ===== SIMPAN =====
        Strip::create([
            'kode_gabung'  => $tanggalSerial
                . $validated['shift']
                . $sku->kode
                . $validated['line']
                . $validated['splicing_ke'],

            'kode_gabung2' => $tanggalSerial
                . $validated['shift']
                . $validated['line'],

            'tanggal'       => $validated['tanggal'],
            'shift'         => $validated['shift'],
            'sku_id'        => $validated['sku_id'],
            'line'          => $validated['line'],
            'operator_id'   => $validated['operator_id'],
            'splicing_ke'   => $validated['splicing_ke'],
            'nama_strip'    => $validated['nama_strip'],
            'jam_splicing'  => $validated['jam_splicing'],
            'no_order'      => $validated['no_order'],
            'no_reel'       => $validated['no_reel'],
            'counter_pack'  => $validated['counter_pack'],
            'keterangan'    => $validated['keterangan'],

        ]);

        return redirect()
            ->route('strip.index')
            ->with('success', 'Data Paper berhasil disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Strip $strip)
    {
        $strip->load(['sku', 'operator']);

        return view('strip.show', compact('strip'));
    }

    public function edit(Strip $strip)
    {
        $skus = Sku::orderBy('kode')->get();
        $operators = Operator::orderBy('nama')->get();

        return view('strip.edit', compact('strip', 'skus', 'operators'));
    }

    public function update(Request $request, Strip $strip)
    {
        $validated = $request->validate([
            'tanggal'        => 'required|date',
            'shift'          => 'required|in:1,2,3',
            'sku_id'         => 'required|exists:skus,id',
            'line'           => 'required|string|max:1',
            'operator_id'    => 'required|exists:operators,id',
            'splicing_ke'    => 'required|integer|min:1|max:16',
            'nama_strip'     => 'required|string|max:50',
            'jam_splicing'   => 'required|date_format:H:i',
            'no_order'       => 'required|string',
            'no_reel'        => 'required|string',
            'counter_pack'   => 'required|integer',
            'keterangan'     => 'required|string|max:50',
        ]);

        // ===== HITUNG ULANG KODE =====
        $tanggal = Carbon::parse($validated['tanggal'])->startOfDay();
        $excelEpoch = Carbon::create(1899, 12, 30)->startOfDay();
        $tanggalSerial = $excelEpoch->diffInDays($tanggal);
        $sku = Sku::findOrFail($validated['sku_id']);

        $strip->update([
            'tanggal'       => $validated['tanggal'],
            'shift'         => $validated['shift'],
            'sku_id'        => $validated['sku_id'],
            'line'          => $validated['line'],
            'operator_id'   => $validated['operator_id'],
            'splicing_ke'   => $validated['splicing_ke'],
            'nama_strip'    => $validated['nama_strip'],
            'jam_splicing'  => $validated['jam_splicing'],
            'no_order'      => $validated['no_order'],
            'no_reel'       => $validated['no_reel'],
            'counter_pack'  => $validated['counter_pack'],
            'keterangan'    => $validated['keterangan'],

            'kode_gabung' => $tanggalSerial
                . $validated['shift']
                . $sku->kode
                . $validated['line']
                . $validated['splicing_ke'],

            'kode_gabung2' => $tanggalSerial
                . $validated['shift']
                . $validated['line'],
        ]);

        return redirect()
            ->route('strip.index')
            ->with('success', 'Data Paper berhasil diperbarui');
    }

    public function destroy(Strip $strip)
    {
        $strip->delete();

        return back()->with('success', 'Data Strip berhasil dihapus');
    }
}
