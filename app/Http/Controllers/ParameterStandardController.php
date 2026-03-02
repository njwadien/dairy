<?php

namespace App\Http\Controllers;

use App\Models\Parameter;
use App\Models\ParameterStandard;
use Illuminate\Http\Request;

class ParameterStandardController extends Controller
{
    public function index()
    {
        $standards = ParameterStandard::with('parameter')
            ->orderBy('line')
            ->get();

        return view('parameter-standards.index', compact('standards'));
    }

    public function create()
    {
        $parameters = Parameter::orderBy('label')->get();
        return view('parameter-standards.create', compact('parameters'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'parameter_id'  => 'required|exists:parameters,id',
            'line'          => 'nullable|in:A,B,C,D,E,F',
            'standard_type' => 'required|in:range,fixed',
            'min_value'     => 'nullable|numeric',
            'max_value'     => 'nullable|numeric',
            'fixed_value'   => 'nullable|string',
            'berlaku'       => 'nullable|date',
            'acuan'         => 'nullable|string',
            'all_line'      => 'nullable',

        ]);

        // 👉 JIKA BERLAKU UNTUK SEMUA LINE
        if ($request->filled('all_line')) {
            $data['line'] = null;
        }

        // 👉 JIKA TIPE RANGE
        if ($data['standard_type'] === 'range') {
            $data['fixed_value'] = null;
        }

        // 👉 JIKA TIPE FIXED
        if ($data['standard_type'] === 'fixed') {
            $data['min_value'] = null;
            $data['max_value'] = null;
        }

        ParameterStandard::create($data);

        return redirect()
            ->route('parameter-standards.index')
            ->with('success', 'Standar berhasil disimpan');
    }


    public function edit(ParameterStandard $parameterStandard)
    {
        $parameters = Parameter::orderBy('label')->get();
        return view('parameter-standards.edit', compact('parameterStandard', 'parameters'));
    }

    public function update(Request $request, ParameterStandard $parameterStandard)
    {
        $data = $request->validate([
            'parameter_id'  => 'required|exists:parameters,id',
            'line'          => 'nullable|in:A,B,C,D,E,F',
            'standard_type' => 'required|in:range,fixed',
            'min_value'     => 'nullable|numeric',
            'max_value'     => 'nullable|numeric',
            'fixed_value'   => 'nullable|string',
            'berlaku'       => 'nullable|date',
            'acuan'         => 'nullable|string',
            'all_line'      => 'nullable',
        ]);

        // 🔥 INI YANG PENTING
        $data['line'] = $request->has('all_line') ? null : $request->line;

        if ($data['standard_type'] === 'range') {
            $data['fixed_value'] = null;
        }

        if ($data['standard_type'] === 'fixed') {
            $data['min_value'] = null;
            $data['max_value'] = null;
        }

        $parameterStandard->update($data);

        return redirect()
            ->route('parameter-standards.index')
            ->with('success', 'Standar diperbarui');
    }


    public function destroy(ParameterStandard $parameterStandard)
    {
        $parameterStandard->delete();

        return back()->with('success', 'Standar dihapus');
    }
}
