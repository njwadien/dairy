<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrepCheck;
use App\Models\Sku;
use App\Models\Operator;
use Carbon\Carbon;

class PrepCheckController extends Controller
{
    public function index()
    {
        $prepChecks = PrepCheck::with(['sku', 'operator'])
            ->orderByDesc('tanggal')
            ->orderBy('shift')
            ->paginate(15);

        return view('prep-check.index', compact('prepChecks'));
    }
    public function create()
    {
        return view('prep-check.create', [
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    public function show(PrepCheck $prepCheck)
    {
        $prepCheck->load(['sku', 'operator']);

        return view('prep-check.show', compact('prepCheck'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'shift' => 'required',
            'sku_id' => 'required|exists:skus,id',
            'operator_id' => 'required|exists:operators,id',
        ]);

        PrepCheck::updateOrCreate(
            [
                'tanggal' => $request->tanggal,
                'shift'   => $request->shift,
            ],
            [
                'sku_id' => $request->sku_id,
                'operator_id' => $request->operator_id,
                'at_id' => $request->at_id,

                'leaks' => $request->has('leaks'),
                'machine' => $request->has('machine'),
                'pipes' => $request->has('pipes'),
                'tank' => $request->has('tank'),
                'tank_outlet_union' => $request->has('tank_outlet_union'),
                'tank_safety_valve' => $request->has('tank_safety_valve'),
                'steam_safety_valve' => $request->has('steam_safety_valve'),

                'working_area' => $request->has('working_area'),
                'tpop' => $request->has('tpop'),
                'cip_return_valve' => $request->has('cip_return_valve'),
                'operation_air' => $request->has('operation_air'),
                'steam_pressure' => $request->has('steam_pressure'),
                'water_supply' => $request->has('water_supply'),
                'cooling_water' => $request->has('cooling_water'),
            ]
        );
        return redirect()
            ->route('prep-check.index')
            ->with('success', 'Preparation Check berhasil disimpan');
    }
}
