<?php

namespace App\Http\Controllers;

use App\Models\At;
use App\Models\Operator;
use App\Models\TeamLeader;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Sku;
use App\Models\PrepCheck;
use App\Models\Production;
use App\Models\EndProd;
use App\Models\NotesAt;

class AtController extends Controller
{

    private function normalizeDecimal($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        return str_replace(',', '.', $value);
    }

    /* ================= INDEX ================= */
    public function index(Request $request)
    {
        $tanggal = $request->tanggal;
        $search  = $request->search;

        $at = At::with(['operator', 'teamLeader', 'sku'])

            ->when(
                $tanggal,
                fn($q) =>
                $q->whereDate('tanggal', $tanggal)
            )

            ->when($search, function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('kode_gabung', 'like', "%$search%")
                        ->orWhereHas('sku', fn($s) =>
                        $s->where('kode', 'like', "%$search%"))
                        ->orWhereHas('operator', fn($o) =>
                        $o->where('nama', 'like', "%$search%"));
                });
            })

            ->orderByDesc('tanggal')
            ->orderBy('check_time')
            ->paginate(20)
            ->withQueryString();

        return view('at.index', compact('at'));
    }

    /* ================= CREATE ================= */
    public function create()
    {
        return view('at.create', [
            'operators'   => Operator::where('is_active', true)->orderBy('nama')->get(),
            'teamLeaders' => TeamLeader::where('is_active', true)->orderBy('nama')->get(),
            'skus'        => Sku::orderBy('kode')->get(),
        ]);
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'        => 'required|date',
            'shift'          => 'required',
            'sku_id'         => 'required|exists:skus,id',
            'operator_id'    => 'required|exists:operators,id',
            'team_leader_id' => 'required|exists:team_leader,id',
            'check_ke'       => 'required|integer|min:1',
            'check_time'     => 'required',
            'alsafe_no'      => 'nullable|string|max:50',
            'alsafe_filter_usage' => 'nullable|integer',
        ]);

        $tanggal = Carbon::parse($request->tanggal)->startOfDay();
        $excelEpoch = Carbon::create(1899, 12, 30)->startOfDay();
        $tanggalSerial = $excelEpoch->diffInDays($tanggal);

        $sku = Sku::findOrFail($request->sku_id);

        $kodeGabung =
            $tanggalSerial .
            $request->shift .
            $sku->kode .
            $request->check_ke;

        $kodeGabung2 =
            $tanggalSerial .
            $request->shift;

        At::create([
            'kode_gabung'   => $kodeGabung,
            'kode_gabung_2' => $kodeGabung2,
            'tanggal'       => $request->tanggal,
            'shift'         => $request->shift,
            'sku_id'        => $request->sku_id,
            'operator_id'   => $request->operator_id,
            'team_leader_id' => $request->team_leader_id,
            'check_ke'      => $request->check_ke,
            'check_time'    => $request->check_time,

            'alsafe_no'           => $request->alsafe_no,
            'alsafe_pressure'     => $this->normalizeDecimal($request->alsafe_pressure),
            'alsafe_filter_usage' => $request->alsafe_filter_usage,

            'tt101'   => $this->normalizeDecimal($request->tt101),
            'tt140'   => $this->normalizeDecimal($request->tt140),
            'tt150'   => $this->normalizeDecimal($request->tt150),
            'tt160'   => $this->normalizeDecimal($request->tt160),
            'lt110'   => $this->normalizeDecimal($request->lt110),
            'pt130'   => $this->normalizeDecimal($request->pt130),
            'm124' => $request->m124,
            'afm_run' => $this->normalizeDecimal($request->afm_run),
        ]);

        return redirect()
            ->route('at.index')
            ->with('success', 'Data AT berhasil disimpan');
    }

    /* ================= SHOW ================= */
    public function show(At $at)
    {
        $at->load(['sku', 'operator', 'teamLeader']);
        return view('at.show', compact('at'));
    }

    /* ================= EDIT ================= */
    public function edit(At $at)
    {
        return view('at.edit', [
            'at' => $at,
            'operators' => Operator::where('is_active', true)->orderBy('nama')->get(),
            'teamLeaders' => TeamLeader::where('is_active', true)->orderBy('nama')->get(),
            'skus' => Sku::orderBy('kode')->get(),
        ]);
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, At $at)
    {
        $request->validate([
            'tanggal'        => 'required|date',
            'shift'          => 'required',
            'sku_id'         => 'required|exists:skus,id',
            'operator_id'    => 'required|exists:operators,id',
            'team_leader_id' => 'required|exists:team_leader,id',
            'check_ke'       => 'required|integer|min:1',
            'check_time'     => 'required',

            'alsafe_no'      => 'nullable|string|max:50',
            'alsafe_filter_usage' => 'nullable|integer',

            'm124' => 'nullable|string',
        ]);

        $tanggal = Carbon::parse($request->tanggal)->startOfDay();
        $excelEpoch = Carbon::create(1899, 12, 30)->startOfDay();
        $tanggalSerial = $excelEpoch->diffInDays($tanggal);

        $sku = Sku::findOrFail($request->sku_id);

        $kodeGabung = $tanggalSerial
            . $request->shift
            . $sku->kode
            . $request->check_ke;

        $kodeGabung2 = $tanggalSerial . $request->shift;

        $at->update([
            'kode_gabung'   => $kodeGabung,
            'kode_gabung_2' => $kodeGabung2,

            'tanggal'       => $request->tanggal,
            'shift'         => $request->shift,
            'sku_id'        => $request->sku_id,
            'operator_id'   => $request->operator_id,
            'team_leader_id' => $request->team_leader_id,
            'check_ke'      => $request->check_ke,
            'check_time'    => $request->check_time,

            'alsafe_no'           => $request->alsafe_no,
            'alsafe_pressure'     => $this->normalizeDecimal($request->alsafe_pressure),
            'alsafe_filter_usage' => $request->alsafe_filter_usage,

            'tt101'   => $this->normalizeDecimal($request->tt101),
            'tt140'   => $this->normalizeDecimal($request->tt140),
            'tt150'   => $this->normalizeDecimal($request->tt150),
            'tt160'   => $this->normalizeDecimal($request->tt160),
            'lt110'   => $this->normalizeDecimal($request->lt110),
            'pt130'   => $this->normalizeDecimal($request->pt130),
            'm124' => in_array($request->m124, ['ON', 'OFF'])
                ? $request->m124
                : null,
            'afm_run' => $this->normalizeDecimal($request->afm_run),
        ]);

        return redirect()
            ->route('at.index')
            ->with('success', 'Data AT diperbarui');
    }

    /* ================= DELETE ================= */
    public function destroy(At $at)
    {
        $at->delete();
        return redirect()->route('at.index')
            ->with('success', 'Data AT dihapus');
    }

    /* ================= OPERATOR BY TL ================= */
    public function operatorsByTeamLeader($teamLeaderId)
    {
        return Operator::where('team_leader_id', $teamLeaderId)
            ->where('is_active', true)
            ->orderBy('nama')
            ->get(['id', 'nama']);
    }

    /* ================= DASHBOARD ================= */
    public function atdashboard(Request $request)
    {
        $tanggal = $request->tanggal ?? now()->toDateString();
        $shift   = $request->shift;
        $skuId   = $request->sku_id;

        $ats = At::with(['sku', 'operator', 'teamLeader'])
            ->whereDate('tanggal', $tanggal)
            ->when($shift, fn($q) => $q->where('shift', $shift))
            ->when($skuId, fn($q) => $q->where('sku_id', $skuId))
            ->orderBy('check_ke')     // urutan proses
            ->orderBy('created_at')   // fallback aman
            ->get();

        $shiftData = $ats->groupBy('shift')
            ->map(fn($i) => $i->sortBy('check_time')->first());

        $times = $ats
            ->map(fn($r) => Carbon::parse($r->check_time)->format('H:i'))
            ->unique()
            ->values();
        $matrix = [];

        foreach ($ats as $row) {
            $time = Carbon::parse($row->check_time)->format('H:i');

            $matrix['TT101'][$time] = $row->tt101;
            $matrix['TT140'][$time] = $row->tt140;
            $matrix['TT150'][$time] = $row->tt150;
            $matrix['TT160'][$time] = $row->tt160;
            $matrix['LT110'][$time] = $row->lt110;
            $matrix['PT130'][$time] = $row->pt130;
            $matrix['M124'][$time]  = $row->m124;
            $matrix['AFM'][$time]   = $row->afm_run;

            $matrix['operator'][$time] =
                "S{$row->shift} - " . ($row->operator?->nama ?? '-');
        }

        $skus = Sku::orderBy('kode')->get();

        $prepCheck = PrepCheck::whereDate('tanggal', $tanggal)->latest()->first();
        $production = Production::whereDate('tanggal', $tanggal)->get();
        $endProd = EndProd::whereDate('tanggal', $tanggal)->latest()->first();
        $noteAt = NotesAt::whereDate('tanggal', $tanggal)->latest()->first();

        return view('at.dashboard', compact(
            'ats',
            'shiftData',
            'times',
            'matrix',
            'tanggal',
            'shift',
            'skuId',
            'skus',
            'prepCheck',
            'production',
            'endProd',
            'noteAt'
        ));
    }

    /* ================= NOTES ================= */
    public function updateNotes(Request $request, At $at)
    {
        $request->validate([
            'notes' => 'nullable|string'
        ]);

        $at->update([
            'notes' => $request->notes
        ]);

        return back()->with('success', 'Notes berhasil disimpan');
    }
}
