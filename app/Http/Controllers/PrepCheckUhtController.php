<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrepCheckUht;
use App\Models\Sku;
use App\Models\Operator;

class PrepCheckUhtController extends Controller
{
    public function index()
    {
        $data = PrepCheckUht::with(['sku', 'operator'])
            ->orderByDesc('tanggal')
            ->paginate(15);

        return view('prep-check-uht.index', compact('data'));
    }

    public function create()
    {
        return view('prep-check-uht.create', [
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    public function show(PrepCheckUht $prepCheckUht)
    {
        $prepCheckUht->load(['sku', 'operator']);

        return view('prep-check-uht.show', compact('prepCheckUht'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'shift' => 'required',
            'sku_id' => 'required|exists:skus,id',
            'operator_id' => 'required|exists:operators,id',
        ]);

        PrepCheckUht::updateOrCreate(
            [
                'tanggal' => $request->tanggal,
                'shift' => $request->shift,
            ],
            [
                'sku_id' => $request->sku_id,
                'operator_id' => $request->operator_id,
                'uht_id' => $request->uht_id,

                'water_supply' => $request->has('water_supply'),
                'air_supply' => $request->has('air_supply'),
                'steam_supply' => $request->has('steam_supply'),
                'cooling_water_supply' => $request->has('cooling_water_supply'),
                'cooling_tower_water_supply' => $request->has('cooling_tower_water_supply'),
            ]
        );

        return redirect()
            ->route('prep-check-uht.index')
            ->with('success', 'Prep Check UHT berhasil disimpan');
    }

    public function edit(PrepCheckUht $prepCheckUht)
    {
        return view('prep-check-uht.edit', [
            'prepCheckUht' => $prepCheckUht,
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, PrepCheckUht $prepCheckUht)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'shift' => 'required',
            'sku_id' => 'required|exists:skus,id',
            'operator_id' => 'required|exists:operators,id',
        ]);

        $prepCheckUht->update([

            'tanggal' => $request->tanggal,
            'shift' => $request->shift,
            'sku_id' => $request->sku_id,
            'operator_id' => $request->operator_id,

            'water_supply' => $request->has('water_supply'),
            'air_supply' => $request->has('air_supply'),
            'steam_supply' => $request->has('steam_supply'),
            'cooling_water_supply' => $request->has('cooling_water_supply'),
            'cooling_tower_water_supply' => $request->has('cooling_tower_water_supply'),
        ]);

        return redirect()
            ->route('prep-check-uht.index')
            ->with('success', 'Prep Check UHT berhasil diupdate');
    }


    public function destroy(PrepCheckUht $prepCheckUht)
    {
        $prepCheckUht->delete();

        return back();
    }
}
