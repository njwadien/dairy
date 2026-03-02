<?php

namespace App\Http\Controllers;

use App\Models\Historicals;
use App\Models\Sku;
use App\Models\Operator;
use App\Models\TeamLeader;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HistoricalsController extends Controller
{
    /* ================= INDEX ================= */
    public function index()
    {
        $historicals = Historicals::with([
            'sku',
            'operator',
            'teamLeader'
        ])
            ->latest()
            ->paginate(20);

        return view('historicals.index', compact('historicals'));
    }

    /* ================= CREATE ================= */
    public function create()
    {
        return view('historicals.create', [
            'skus' => Sku::orderBy('kode')->get(),
            'teamLeaders' => TeamLeader::orderBy('nama')->get(),
        ]);
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $tanggal = Carbon::parse($data['tanggal']);
        $data['week'] = 'W' . $tanggal->weekOfYear;
        $data['bulan'] = $tanggal->format('M-y');

        Historicals::create($data);

        return redirect()
            ->route('historicals.index')
            ->with('success', 'Historical berhasil disimpan');
    }

    /* ================= SHOW ================= */
    public function show(Historicals $historical)
    {
        return view('historicals.show', compact('historical'));
    }

    /* ================= EDIT ================= */
    public function edit(Historicals $historical)
    {
        return view('historicals.edit', [
            'historical' => $historical,
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
            'teamLeaders' => TeamLeader::orderBy('nama')->get(),
        ]);
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, Historicals $historical)
    {
        $data = $this->validateData($request);

        $tanggal = Carbon::parse($data['tanggal']);
        $data['week'] = 'W' . $tanggal->weekOfYear;
        $data['bulan'] = $tanggal->format('M-y');

        $historical->update($data);

        return redirect()
            ->route('historicals.index')
            ->with('success', 'Historical updated');
    }

    /* ================= DELETE ================= */
    public function destroy(Historicals $historical)
    {
        $historical->delete();

        return back()->with('success', 'Deleted');
    }

    /* ================= AJAX OPERATOR ================= */
    public function operatorsByTeamLeader($teamLeader)
    {
        return Operator::where('team_leader_id', $teamLeader)
            ->where('is_active', true)
            ->orderBy('nama')
            ->get(['id', 'nama']);
    }

    /* ================= VALIDATION (REUSABLE) ================= */
    private function validateData(Request $request)
    {
        return $request->validate([
            'tanggal' => 'required|date',
            'sku_id' => 'nullable|exists:skus,id',

            // SESUAI NAMA TABEL KAMU
            'team_leader_id' => 'nullable|exists:team_leader,id',

            'operator_id' => 'nullable|exists:operators,id',

            'shift' => 'nullable|in:1,2,3',
            'line' => 'nullable|in:A,B,C,D,E,F',

            'lbn' => 'nullable',
            'paper' => 'nullable',
            'batch' => 'nullable',
            'batch_formula' => 'nullable',
            'start' => 'nullable',
            'finish' => 'nullable',
            'time' => 'nullable',
            'minute' => 'nullable',
            'mesin' => 'nullable',

            'loss_group' => 'nullable',
            'area' => 'nullable',
            'event' => 'nullable',
            'komponen' => 'nullable',
            'action' => 'nullable',

            'alarm_problem' => 'nullable',

            'waste_isi' => 'nullable',
            'waste_kosong' => 'nullable',
        ]);
    }
}
