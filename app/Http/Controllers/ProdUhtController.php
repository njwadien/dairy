<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProdUht;
use App\Models\EndProdUht;
use App\Models\Sku;
use App\Models\Operator;

class ProdUhtController extends Controller
{
    /* =====================================================
       PRODUCTION UHT
    ===================================================== */

    public function index()
    {
        $prodUhts = ProdUht::with(['sku', 'operator'])
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('prod-uht.index', compact('prodUhts'));
    }

    public function create()
    {
        return view('prod-uht.create', [
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'shift' => 'required',
            'sku_id' => 'required|exists:skus,id',
            'operator_id' => 'required|exists:operators,id',
            'batch' => 'required',
        ]);

        ProdUht::create($request->all());

        return redirect()
            ->route('prod-uht.index')
            ->with('success', 'Production UHT berhasil disimpan');
    }

    public function edit(ProdUht $prodUht)
    {
        return view('prod-uht.edit', [
            'prodUht' => $prodUht,
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, ProdUht $prodUht)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'shift' => 'required',
            'sku_id' => 'required|exists:skus,id',
            'operator_id' => 'required|exists:operators,id',
            'batch' => 'required',
        ]);

        $prodUht->update($request->all());

        return redirect()
            ->route('prod-uht.index')
            ->with('success', 'Production UHT updated');
    }

    public function destroy(ProdUht $prodUht)
    {
        $prodUht->delete();

        return back()->with('success', 'Production deleted');
    }


    /* =====================================================
       END PRODUCTION UHT
    ===================================================== */

    public function indexEnd()
    {
        $endProdUhts = EndProdUht::with(['sku', 'operator'])
            ->orderByDesc('tanggal')
            ->paginate(15);

        return view('endproduht.index', compact('endProdUhts'));
    }

    public function createEnd()
    {
        return view('endproduht.create', [
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    public function showEnd(EndProdUht $endproduht)
    {
        return view('endproduht.show', compact('endproduht'));
    }

    public function editEnd(EndProdUht $endproduht)
    {
        return view('endproduht.edit', [
            'endproduht' => $endproduht,
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    public function storeEnd(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'shift' => 'required',
            'sku_id' => 'required|exists:skus,id',
            'operator_id' => 'required|exists:operators,id',
        ]);

        EndProdUht::create([

            'tanggal' => $request->tanggal,
            'shift' => $request->shift,
            'sku_id' => $request->sku_id,
            'operator_id' => $request->operator_id,

            'start_cip' => $request->start_cip,
            'finish_cip' => $request->finish_cip,

            'ta_flex' => $request->has('ta_flex'),
            'tpop' => $request->has('tpop'),
            'homogenizer' => $request->has('homogenizer'),
            'balance_tank' => $request->has('balance_tank'),
            'modul' => $request->has('modul'),
            'floor' => $request->has('floor'),
        ]);

        return redirect()
            ->route('endproduht.index')
            ->with('success', 'End Production UHT saved');
    }

    public function updateEnd(Request $request, EndProdUht $endproduht)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'shift' => 'required',
            'sku_id' => 'required|exists:skus,id',
            'operator_id' => 'required|exists:operators,id',
        ]);

        $endproduht->update([

            'tanggal' => $request->tanggal,
            'shift' => $request->shift,
            'sku_id' => $request->sku_id,
            'operator_id' => $request->operator_id,

            'start_cip' => $request->start_cip,
            'finish_cip' => $request->finish_cip,

            'ta_flex' => $request->has('ta_flex'),
            'tpop' => $request->has('tpop'),
            'homogenizer' => $request->has('homogenizer'),
            'balance_tank' => $request->has('balance_tank'),
            'modul' => $request->has('modul'),
            'floor' => $request->has('floor'),
        ]);

        return redirect()
            ->route('endproduht.index')
            ->with('success', 'End Production updated');
    }

    public function destroyEnd(EndProdUht $endproduht)
    {
        $endproduht->delete();

        return redirect()
            ->route('endproduht.index')
            ->with('success', 'End Production deleted');
    }
}
