<?php

namespace App\Http\Controllers;

use App\Models\Sku;
use App\Models\Operator;
use App\Models\ParameterFilling;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ParameterFillingExport;
use App\Models\ParameterStandard;
use App\Models\Parameter;
use App\Models\Strip;
use App\Models\Paper;
use App\Models\Runhour;
use App\Models\Batch;

class ParameterFillingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ParameterFilling::query();

        // SEARCH
        if ($request->search) {
            $query->where('kode_gabung', 'like', '%' . $request->search . '%');
        }

        // FILTER TANGGAL (RANGE)
        if ($request->filled('range')) {

            try {
                $date = Carbon::createFromFormat(
                    'd-m-Y',
                    trim($request->range)
                )->format('Y-m-d');

                $query->whereDate('tanggal', $date);
            } catch (\Exception $e) {
                // ignore invalid format
            }
        }

        $parameterfilling = $query
            ->latest()
            ->paginate($request->perPage ?? 10);

        return view('parameterfilling.index', compact('parameterfilling'))
            ->with('i', ($parameterfilling->currentPage() - 1) * $parameterfilling->perPage());
    }

    public function create()
    {
        $skus = Sku::orderBy('kode')->get();
        $operators = Operator::orderBy('nama')->get();

        $standards = ParameterStandard::with('parameter')->get();

        return view('parameterfilling.create', compact(
            'skus',
            'operators',
            'standards'
        ));
    }


    public function store(Request $request)
    {
        $request->validate([
            'tanggal'      => 'required|date',
            'shift'        => 'required',
            'sku_id'       => 'required|exists:skus,id',
            'line'         => 'required',
            'operator_id'  => 'required|exists:operators,id',
            'check_ke'     => 'required|integer|min:1',
            'jam_check'    => 'required',
            'tank_no'      => 'nullable|string|max:50',
        ]);

        // =========================
        // DATA MASTER
        // =========================
        $sku = Sku::findOrFail($request->sku_id);
        $checkKe = (int) $request->check_ke;

        // =========================
        // SERIAL TANGGAL (MATCH EXCEL)
        // =========================
        $tanggal = Carbon::parse($request->tanggal)->startOfDay();
        $excelEpoch = Carbon::create(1899, 12, 30)->startOfDay();

        $tanggalSerial = $excelEpoch->diffInDays($tanggal);

        // =========================
        // GENERATE KODE
        // =========================
        $kodeGabung =
            $tanggalSerial .
            $request->shift .
            $sku->kode .
            $request->line .
            $checkKe;

        $kodeGabung2 =
            $tanggalSerial .
            $request->shift .
            $request->line;

        // =========================
        // SIMPAN DATA
        // =========================
        ParameterFilling::create([
            'kode_gabung'  => $kodeGabung,
            'kode_gabung2' => $kodeGabung2,

            'tanggal'     => $request->tanggal,
            'shift'       => $request->shift,
            'sku_id'      => $request->sku_id,
            'line'        => $request->line,
            'operator_id' => $request->operator_id,
            'check_ke'    => $request->check_ke,
            'jam_check'   => $request->jam_check,
            'tank_no' => $request->tank_no,

            // ===== SUHU =====
            'temperature_ls'  => $request->temperature_ls,
            'temperature_sa'  => $request->temperature_sa,
            'aseptic_chamber' => $request->aseptic_chamber,
            'air_knife'       => $request->air_knife,
            'steam_barrier'   => $request->steam_barrier,
            'peroxide_bath'   => $request->peroxide_bath,
            'peroxide_tank'   => $request->peroxide_tank,
            'pack_top'   => $request->pack_top,
            'pack_bottom' => $request->pack_bottom,
            'air_superheater' => $request->air_superheater,
            'conc_peroxide'   => $request->conc_peroxide,

            // ===== PRESSURE =====
            'cooling_jaw_r'   => $request->cooling_jaw_r,
            'cooling_jaw_l'   => $request->cooling_jaw_l,
            'ls_pressure'     => $request->ls_pressure,
            'jaws_pressure'   => $request->jaws_pressure,
            'cutting_pressure' => $request->cutting_pressure,

            // ===== VOLUME =====
            'vol_pack_kiri'   => $request->vol_pack_kiri,
            'vol_pack_kanan'  => $request->vol_pack_kanan,
            'vol_rata_rata'   => $request->vol_rata_rata,

            // ===== CHECK =====
            'cek_kebocoran_valve'      => $request->cek_kebocoran_valve,
            'cek_area_aseptic_chamber' => $request->cek_area_aseptic_chamber,
        ]);


        return redirect()
            ->route('parameterfilling.index')
            ->with('success', 'Data parameter filling berhasil disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(ParameterFilling $parameterfilling)
    {
        $parameterfilling->load(['sku', 'operator']);

        return view('parameterfilling.show', [
            'data' => $parameterfilling
        ]);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ParameterFilling $parameterfilling)
    {
        $skus = Sku::orderBy('kode')->get();
        $operators = Operator::orderBy('nama')->get();

        return view('parameterfilling.edit', compact(
            'parameterfilling',
            'skus',
            'operators'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ParameterFilling $parameterfilling)
    {
        $request->validate([
            'tanggal'      => 'required|date',
            'shift'        => 'required',
            'sku_id'       => 'required|exists:skus,id',
            'line'         => 'required',
            'operator_id'  => 'required|exists:operators,id',
            'check_ke'     => 'required|integer',
            'jam_check'    => 'required',
            'tank_no'      => 'nullable|string|max:50',
        ]);

        $sku = Sku::findOrFail($request->sku_id);

        $tanggal = Carbon::parse($request->tanggal)->startOfDay();
        $excelEpoch = Carbon::create(1899, 12, 30)->startOfDay();
        $tanggalSerial = $excelEpoch->diffInDays($tanggal);

        $kodeGabung =
            $tanggalSerial .
            $request->shift .
            $sku->kode .
            $request->line .
            $request->check_ke;

        $kodeGabung2 =
            $tanggalSerial .
            $request->shift .
            $request->line;

        $parameterfilling->update([
            'kode_gabung'  => $kodeGabung,
            'kode_gabung2' => $kodeGabung2,

            'tanggal'     => $request->tanggal,
            'shift'       => $request->shift,
            'sku_id'      => $request->sku_id,
            'line'        => $request->line,
            'operator_id' => $request->operator_id,
            'check_ke'    => $request->check_ke,
            'jam_check'   => $request->jam_check,
            'tank_no'     => $request->tank_no,
            'temperature_ls' => $request->temperature_ls,
            'temperature_sa' => $request->temperature_sa,
            'aseptic_chamber' => $request->aseptic_chamber,
            'air_knife'      => $request->air_knife,
            'steam_barrier'  => $request->steam_barrier,
            'peroxide_bath'  => $request->peroxide_bath,
            'peroxide_tank'  => $request->peroxide_tank,
            'pack_top'  => $request->pack_top,
            'pack_bottom' => $request->pack_bottom,
            'air_superheater' => $request->air_superheater,
            'conc_peroxide'  => $request->conc_peroxide,

            'cooling_jaw_r' => $request->cooling_jaw_r,
            'cooling_jaw_l' => $request->cooling_jaw_l,
            'ls_pressure'   => $request->ls_pressure,
            'jaws_pressure' => $request->jaws_pressure,
            'cutting_pressure' => $request->cutting_pressure,

            'vol_pack_kiri'  => $request->vol_pack_kiri,
            'vol_pack_kanan' => $request->vol_pack_kanan,
            'vol_rata_rata'  => $request->vol_rata_rata,

            'cek_kebocoran_valve'      => $request->cek_kebocoran_valve,
            'cek_area_aseptic_chamber' => $request->cek_area_aseptic_chamber,
        ]);

        return redirect()
            ->route('parameterfilling.index')
            ->with('success', 'Data berhasil diperbarui & kode gabung diperbarui');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ParameterFilling $parameterfilling)
    {
        $parameterfilling->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }

    public function fildashboard(Request $request)
    {
        // ================= VALIDASI FILTER WAJIB =================
        if (
            !$request->filled('tanggal') ||
            !$request->filled('shift') ||
            !$request->filled('line')
        ) {
            return view('parameterfilling.dashboard', [
                'parameters' => collect(),
                'standards'  => collect(),
                'checks'     => collect(),
                'tanggal'    => Carbon::today(),
                'expDate'    => Carbon::today()->addYear(),
                'shift'      => null,
                'line'       => null,
                'sku'        => null,
                'strips'     => collect(),
                'papers'     => collect(),
                'runhours'   => collect(),
                'batches'    => collect(),
                'tank_no'    => '-',
            ]);
        }

        // ================= FILTER =================
        $tanggal = Carbon::parse($request->tanggal)->startOfDay();
        $shift   = (int) $request->shift;
        $line    = strtoupper($request->line);
        $expDate = (clone $tanggal)->addYear();

        // ================= PARAMETER =================
        $parameters = Parameter::orderBy('id')->get();

        // ================= STANDAR =================
        $standards = collect();

        foreach ($parameters as $parameter) {

            $standard = ParameterStandard::forLine(
                $parameter->id,
                $line,
                $tanggal
            );

            if ($standard) {
                $standards[$parameter->id] = $standard;
            }
        }


        // ================= FILTER PRODUK (OPTIONAL) =================
        $produk = $request->produk ?? null;

        // ================= DATA FILLING =================
        $fillings = ParameterFilling::with('sku')
            ->whereDate('tanggal', $tanggal)
            ->where('shift', $shift)
            ->where('line', $line)
            ->when($produk, function ($q) use ($produk) {
                $q->whereHas('sku', function ($qq) use ($produk) {
                    $qq->where('kode', $produk);
                });
            })
            ->orderBy('check_ke')
            ->orderBy('created_at')
            ->get();

        // ================= A-TANK NO =================
        $tank_no = optional(
            $fillings->sortByDesc('id')->first()
        )->tank_no ?? '-';

        // ================= DATA STRIP =================
        $strips = Strip::with('operator')
            ->whereDate('tanggal', $tanggal)
            ->where('shift', $shift)
            ->where('line', $line)
            ->when($produk, function ($q) use ($produk) {
                $q->whereHas('sku', function ($qq) use ($produk) {
                    $qq->where('kode', $produk);
                });
            })
            ->orderBy('jam_splicing')
            ->limit(5)
            ->get()
            ->values();

        // ================= DATA PAPER =================
        $papers = Paper::with('operator')
            ->whereDate('tanggal', $tanggal)
            ->where('shift', $shift)
            ->where('line', $line)
            ->when($produk, function ($q) use ($produk) {
                $q->whereHas('sku', function ($qq) use ($produk) {
                    $qq->where('kode', $produk);
                });
            })
            ->orderBy('jam_splicing')
            ->limit(5)
            ->get()
            ->values();

        // ================= DATA BATCH =================
        $batches = Batch::with('sku')
            ->whereDate('tanggal', $tanggal)
            ->where('shift', $shift)
            ->where('line', $line)
            ->when($produk, function ($q) use ($produk) {
                $q->whereHas('sku', function ($qq) use ($produk) {
                    $qq->where('kode', $produk);
                });
            })
            ->orderBy('check_ke')
            ->limit(5)
            ->get()
            ->values();

        // ================= RUNNING HOUR =================
        $runhours = Runhour::with(['sku', 'operator'])
            ->whereDate('tanggal', $tanggal)
            ->where('shift', $shift)
            ->where('line', $line)
            ->when($produk, function ($q) use ($produk) {
                $q->whereHas('sku', function ($qq) use ($produk) {
                    $qq->where('kode', $produk);
                });
            })
            ->orderBy('created_at')
            ->get();
        // ================= JAM CHECK =================
        $checks = collect();

        foreach ($fillings as $item) {

            $jam = Carbon::parse($item->jam_check)->format('H:i');

            if (!isset($checks[$jam])) {
                $checks[$jam] = collect();
            }

            $checks[$jam]->push($item);
        }

        // ================= SKU YANG DITAMPILKAN =================
        $sku = null;

        if ($produk) {
            $sku = Sku::where('kode', $produk)->first();
        }

        if (!$sku && $fillings->isNotEmpty()) {
            $sku = $fillings->first()->sku;
        }

        return view('parameterfilling.dashboard', compact(
            'parameters',
            'standards',
            'checks',
            'tanggal',
            'expDate',
            'shift',
            'line',
            'sku',
            'strips',
            'papers',
            'runhours',
            'batches',
            'tank_no',
        ));
    }
};
