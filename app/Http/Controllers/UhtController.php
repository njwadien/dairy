<?php

namespace App\Http\Controllers;

use App\Models\Uht;
use App\Models\Sku;
use App\Models\Operator;
use App\Models\TeamLeader;
use App\Models\PrepCheckUht;
use App\Models\ProdUht;
use App\Models\EndProdUht;
use App\Models\NotesUht;
use Illuminate\Http\Request;
use Carbon\Carbon;

class UhtController extends Controller
{
    /* ================= INDEX ================= */
    public function index()
    {
        $uhts = Uht::with(['sku', 'operator', 'teamLeader'])
            ->orderByDesc('tanggal')
            ->orderBy('check_ke')
            ->paginate(20);

        return view('uht.index', compact('uhts'));
    }

    /* ================= CREATE ================= */
    public function create()
    {
        return view('uht.create', [
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::where('is_active', true)->orderBy('nama')->get(),
            'teamLeaders' => TeamLeader::where('is_active', true)->orderBy('nama')->get(),
        ]);
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $data = $this->validateData($request);

        Uht::create($this->prepareData($data));

        return redirect()
            ->route('uht.index')
            ->with('success', 'Data UHT berhasil disimpan');
    }

    /* ================= SHOW ================= */
    public function show(Uht $uht)
    {
        $uht->load(['sku', 'operator', 'teamLeader']);
        return view('uht.show', compact('uht'));
    }

    /* ================= EDIT ================= */
    public function edit(Uht $uht)
    {
        return view('uht.edit', [
            'uht' => $uht,
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
            'teamLeaders' => TeamLeader::orderBy('nama')->get(),
        ]);
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, Uht $uht)
    {
        $data = $this->validateData($request);

        $uht->update($this->prepareData($data));

        return redirect()
            ->route('uht.index')
            ->with('success', 'Data UHT berhasil diperbarui');
    }

    /* ================= DESTROY ================= */
    public function destroy(Uht $uht)
    {
        $uht->delete();
        return back()->with('success', 'Data UHT berhasil dihapus');
    }

    /* ================= HELPER ================= */

    private function validateData(Request $request)
    {
        return $request->validate([
            'tanggal' => 'required|date',
            'shift' => 'required|in:1,2,3',
            'sku_id' => 'required|exists:skus,id',
            'operator_id' => 'required|exists:operators,id',
            'team_leader_id' => 'required|exists:team_leader,id',
            'check_ke' => 'required|integer',

            /* 🔥 INI YANG KURANG TADI */
            'check_time' => 'required|date_format:H:i',

            'pwca' => 'required|in:product,water,caustic,acid,rinse,final rinse',

            /* optional numeric */
            'ti02' => 'nullable|numeric',
            'ti03' => 'nullable|numeric',
            'tt10' => 'nullable|numeric',
            'press_homo' => 'nullable|numeric',
            'flow' => 'nullable|numeric',
            'tc44' => 'nullable|numeric',
            'hc' => 'nullable|numeric',
            'tsl42' => 'nullable|numeric',
            'f0' => 'nullable|numeric',
            'ti06' => 'nullable|numeric',
            'ti08' => 'nullable|numeric',
            'delta_t' => 'nullable|numeric',
            'ps44' => 'nullable|numeric',
            'ps66' => 'nullable|numeric',
        ]);
    }

    private function prepareData(array $data)
    {
        $tanggal = Carbon::parse($data['tanggal']);
        $excelEpoch = Carbon::create(1899, 12, 30);
        $tanggalSerial = $excelEpoch->diffInDays($tanggal);

        $sku = Sku::findOrFail($data['sku_id']);

        $data['kode_gabung'] =
            $tanggalSerial . $data['shift'] . $sku->kode . $data['check_ke'];

        $data['kode_gabung2'] =
            $tanggalSerial . $data['shift'];

        return $data;
    }


    public function uhtDashboard(Request $request)
    {
        $tanggal = $request->tanggal ?? now()->toDateString();
        $shift   = $request->shift;
        $skuId   = $request->sku_id;

        $uhts = Uht::with(['sku', 'operator', 'teamLeader'])
            ->whereDate('tanggal', $tanggal)
            ->when($shift, fn($q) => $q->where('shift', $shift))
            ->when($skuId, fn($q) => $q->where('sku_id', $skuId))
            ->orderBy('check_ke')     // urutan proses
            ->orderBy('created_at')   // fallback aman
            ->get();
        /* ================= FOOTER SHIFT ================= */
        $shiftData = collect([1, 2, 3])
            ->mapWithKeys(function ($s) use ($uhts) {
                return [
                    $s => $uhts->firstWhere('shift', $s)
                ];
            });

        /* ================= TIMES (SESUI INPUT ASLI) ================= */
        $times = $uhts
            ->map(fn($r) => Carbon::parse($r->check_time)->format('H:i'))
            ->unique()
            ->values();

        /* ================= MATRIX ================= */
        $matrix = [];

        foreach ($uhts as $row) {

            // 🔥 PAKAI JAM ASLI — TANPA DIUBAH
            $time = Carbon::parse($row->check_time)->format('H:i');

            $matrix['TI02'][$time] = $row->ti02;
            $matrix['TI03'][$time] = $row->ti03;
            $matrix['TT10'][$time] = $row->tt10;
            $matrix['PH'][$time]   = $row->press_homo;
            $matrix['FLOW'][$time] = $row->flow;
            $matrix['TC44'][$time] = $row->tc44;
            $matrix['HC'][$time]   = $row->hc;
            $matrix['TSL42'][$time] = $row->tsl42;
            $matrix['F0'][$time]   = $row->f0;
            $matrix['TI06'][$time] = $row->ti06;
            $matrix['TI08'][$time] = $row->ti08;
            $matrix['DT'][$time]   = $row->delta_t;
            $matrix['PS44'][$time] = $row->ps44;
            $matrix['PS66'][$time] = $row->ps66;
            $matrix['PWCA'][$time] = strtoupper($row->pwca);

            $matrix['OPERATOR'][$time] =
                "S{$row->shift} - " . ($row->operator?->nama ?? '-');
        }

        /* ================= DATA LAIN ================= */

        $prodUht = ProdUht::with(['sku', 'operator'])
            ->whereDate('tanggal', $tanggal)
            ->when($shift, fn($q) => $q->where('shift', $shift))
            ->when($skuId, fn($q) => $q->where('sku_id', $skuId))
            ->get();

        $prepCheckUht = PrepCheckUht::whereDate('tanggal', $tanggal)
            ->latest()
            ->first();

        $endProdUht = EndProdUht::whereDate('tanggal', $tanggal)
            ->latest()
            ->first();

        $notesUht = NotesUht::whereDate('tanggal', $tanggal)
            ->latest()
            ->first();

        $skus = Sku::orderBy('kode')->get();

        return view('uht.dashboard', compact(
            'uhts',
            'skus',
            'times',
            'matrix',
            'tanggal',
            'shift',
            'skuId',
            'prepCheckUht',
            'prodUht',
            'endProdUht',
            'notesUht',
            'shiftData'
        ));
    }
}
