<?php

namespace App\Http\Controllers;

use App\Models\Production;
use App\Models\Sku;
use App\Models\Operator;
use App\Models\EndProd;
use Illuminate\Http\Request;

class ProdController extends Controller
{
    public function index()
    {
        $productions = Production::with(['sku', 'operator'])
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('production.index', compact('productions'));
    }

    public function create()
    {
        return view('production.create', [
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'     => 'required|date',
            'shift'       => 'required|integer',
            'sku_id'      => 'required|exists:skus,id',
            'operator_id' => 'required|exists:operators,id',
            'batch'       => 'required',
            'batch_code'  => 'nullable|string',
            'start'       => 'nullable',
            'finish'      => 'nullable',
        ]);

        Production::create($request->all());

        return redirect()
            ->route('production.index')
            ->with('success', 'Production berhasil disimpan');
    }

    public function edit(Production $production)
    {
        return view('production.edit', [
            'production' => $production,
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Production $production)
    {
        $request->validate([
            'tanggal'     => 'required|date',
            'shift'       => 'required|integer',
            'sku_id'      => 'required|exists:skus,id',
            'operator_id' => 'required|exists:operators,id',
            'batch'       => 'required',
            'batch_code'  => 'nullable|string',
            'start'       => 'nullable',
            'finish'      => 'nullable',
        ]);

        $production->update($request->all());

        return redirect()
            ->route('production.index')
            ->with('success', 'Production berhasil diperbarui');
    }

    public function destroy(Production $production)
    {
        $production->delete();

        return back()->with('success', 'Production dihapus');
    }

    public function createEnd()
    {
        return view('endprod.create', [
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    public function indexEnd()
    {
        $endProds = EndProd::with(['sku', 'operator'])
            ->orderByDesc('tanggal')
            ->paginate(15);

        return view('endprod.index', compact('endProds'));
    }

    public function showEnd(EndProd $endProd)
    {
        return view('endprod.show', compact('endProd'));
    }

    public function editEnd(EndProd $endProd)
    {
        return view('endprod.edit', [
            'endProd' => $endProd,
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    public function updateEnd(Request $request, EndProd $endProd)
    {
        if ($endProd->finish_cip) {
            return back()->with('error', 'CIP sudah selesai, data terkunci.');
        }

        $request->validate([
            'tanggal'     => 'required|date',
            'shift'       => 'required|integer',
            'sku_id'      => 'required|exists:skus,id',
            'operator_id' => 'required|exists:operators,id',
        ]);

        $endProd->update([
            'tanggal'     => $request->tanggal,
            'shift'       => $request->shift,
            'sku_id'      => $request->sku_id,
            'operator_id' => $request->operator_id,

            'start_cip'   => $request->start_cip,
            'finish_cip'  => $request->finish_cip,

            'ta_flex_area' => $request->has('ta_flex_area'),
            'tpop'         => $request->has('tpop'),
            'homogenizer'  => $request->has('homogenizer'),
            'balance_tank' => $request->has('balance_tank'),
            'modul'        => $request->has('modul'),
            'floor'        => $request->has('floor'),
        ]);

        return redirect()->route('endprod.index')
            ->with('success', 'End Production updated');
    }


    public function storeEnd(Request $request)
    {
        $request->validate([
            'tanggal'     => 'required|date',
            'shift'       => 'required|integer',
            'sku_id'      => 'required|exists:skus,id',
            'operator_id' => 'required|exists:operators,id',
        ]);

        EndProd::create([
            'tanggal' => $request->tanggal,
            'shift' => $request->shift,
            'sku_id' => $request->sku_id,
            'operator_id' => $request->operator_id,

            'start_cip' => $request->start_cip,
            'finish_cip' => $request->finish_cip,

            'ta_flex_area' => $request->has('ta_flex_area'),
            'tpop' => $request->has('tpop'),
            'homogenizer' => $request->has('homogenizer'),
            'balance_tank' => $request->has('balance_tank'),
            'modul' => $request->has('modul'),
            'floor' => $request->has('floor'),
        ]);


        return redirect()->route('endprod.index')
            ->with('success', 'End Production berhasil disimpan');
    }



    public function destroyEnd(EndProd $endProd)
    {
        $endProd->delete();

        return redirect()->route('endprod.index')
            ->with('success', 'End Production deleted');
    }
}
