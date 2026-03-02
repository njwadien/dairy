<?php

namespace App\Http\Controllers;

use App\Models\Historicals;
use App\Models\Sku;
use App\Models\Operator;
use App\Models\TeamLeader;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HistoricalController extends Controller
{

    public function index()
    {
        $historicals = Historicals::with(['sku', 'operator', 'teamLeader'])
            ->latest()
            ->paginate(20);

        return view('historicals.index', compact('historicals'));
    }

    public function create()
    {
        return view('historicals.create', [
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
            'teamLeaders' => TeamLeader::orderBy('nama')->get(),
        ]);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'sku_id' => 'nullable|exists:skus,id',
            'team_leader_id' => 'nullable|exists:team_leader,id',
            'operator_id' => 'nullable|exists:operators,id',
            'shift' => 'nullable|in:1,2,3',
            'line' => 'nullable|in:A,B,C,D,E,F',
        ]);

        $tanggal = Carbon::parse($request->tanggal);

        $data = array_merge($request->all(), [
            'week' => 'W' . $tanggal->weekOfYear,
            'bulan' => $tanggal->format('M-y'),
        ]);

        Historicals::create($data);

        return redirect()
            ->route('historicals.index')
            ->with('success', 'Historical berhasil disimpan');
    }

    public function edit(Historicals $historicals)
    {
        return view('historicals.edit', [
            'historicals' => $historicals,
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
            'teamLeaders' => TeamLeader::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Historicals $historicals)
    {
        $data = $request->all();

        $tanggal = Carbon::parse($request->tanggal);

        $data['week'] = 'W' . $tanggal->weekOfYear;
        $data['bulan'] = $tanggal->format('M-y');

        $historicals->update($data);

        return redirect()
            ->route('historicals.index')
            ->with('success', 'Historical updated');
    }

    public function destroy(Historicals $historicals)
    {
        $historicals->delete();
        return back()->with('success', 'Deleted');
    }
}
