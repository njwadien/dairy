<?php

namespace App\Http\Controllers;

use App\Models\Preheating;
use App\Models\Sku;
use App\Models\Operator;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PreheatingController extends Controller
{
    public function index(Request $request)
    {
        $query = Preheating::with(['sku', 'operator'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_gabung', 'like', "%$search%")
                    ->orWhereHas('sku', fn($s) => $s->where('kode', 'like', "%$search%"))
                    ->orWhereHas('operator', fn($o) => $o->where('nama', 'like', "%$search%"));
            });
        }

        if ($request->filled('range')) {
            try {
                $tanggal = Carbon::createFromFormat('d-m-Y', $request->range);
                $query->whereDate('tanggal', $tanggal);
            } catch (\Exception $e) {
            }
        }

        $preheating = $query->paginate(15)->withQueryString();
        return view('preheating.index', compact('preheating'));
    }

    public function create()
    {
        return view('preheating.create', [
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'        => 'required|date',
            'shift'          => 'required|in:1,2,3',
            'sku_id'         => 'required|exists:skus,id',
            'line'           => 'required|string|max:1',
            'operator_id'    => 'required|exists:operators,id',
            'jam_ke'         => 'required|integer|min:1|max:6',

            'preheating'     => 'nullable|date_format:H:i',
            'tube_sealing'   => 'nullable|date_format:H:i',
            'spraying'       => 'nullable|date_format:H:i',
            'drying'         => 'nullable|date_format:H:i',
            'start_mesin'    => 'nullable|date_format:H:i',

            'temp_prester'   => 'required|integer',
            'temp_steam_bar' => 'required|integer',
        ]);

        $tanggal = Carbon::parse($validated['tanggal'])->startOfDay();
        $excelEpoch = Carbon::create(1899, 12, 30);
        $tanggalSerial = $excelEpoch->diffInDays($tanggal);

        $sku = Sku::findOrFail($validated['sku_id']);

        Preheating::create([
            ...$validated,

            'kode_gabung' =>
            $tanggalSerial .
                $validated['shift'] .
                $sku->kode .
                $validated['line'] .
                $validated['jam_ke'],

            'kode_gabung2' =>
            $tanggalSerial .
                $validated['shift'] .
                $validated['line'],
        ]);

        return redirect()->route('preheating.index')
            ->with('success', 'Data Preheating berhasil disimpan');
    }

    public function show(Preheating $preheating)
    {
        return view('preheating.show', compact('preheating'));
    }

    public function edit(Preheating $preheating)
    {
        return view('preheating.edit', [
            'preheating' => $preheating,
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Preheating $preheating)
    {
        $validated = $request->validate([
            'tanggal'        => 'required|date',
            'shift'          => 'required|in:1,2,3',
            'sku_id'         => 'required|exists:skus,id',
            'line'           => 'required|string|max:1',
            'operator_id'    => 'required|exists:operators,id',
            'jam_ke'         => 'required|integer|min:1|max:6',

            'preheating'     => 'nullable|date_format:H:i',
            'tube_sealing'   => 'nullable|date_format:H:i',
            'spraying'       => 'nullable|date_format:H:i',
            'drying'         => 'nullable|date_format:H:i',
            'start_mesin'    => 'nullable|date_format:H:i',

            'temp_prester'   => 'required|integer',
            'temp_steam_bar' => 'required|integer',
        ]);

        // ===== HITUNG ULANG KODE GABUNG =====
        $tanggal = Carbon::parse($validated['tanggal'])->startOfDay();
        $excelEpoch = Carbon::create(1899, 12, 30);
        $tanggalSerial = $excelEpoch->diffInDays($tanggal);

        $sku = Sku::findOrFail($validated['sku_id']);

        $preheating->update([
            ...$validated,

            'kode_gabung' =>
            $tanggalSerial .
                $validated['shift'] .
                $sku->kode .
                $validated['line'] .
                $validated['jam_ke'],

            'kode_gabung2' =>
            $tanggalSerial .
                $validated['shift'] .
                $validated['line'],
        ]);

        return redirect()
            ->route('preheating.index')
            ->with('success', 'Data Preheating berhasil diperbarui');
    }


    public function destroy(Preheating $preheating)
    {
        $preheating->delete();
        return back()->with('success', 'Data berhasil dihapus');
    }
}
