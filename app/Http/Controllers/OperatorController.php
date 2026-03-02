<?php

namespace App\Http\Controllers;

use App\Models\Operator;
use App\Models\TeamLeader;
use App\Models\Area;
use Illuminate\Http\Request;

class OperatorController extends Controller
{
    /* ================= INDEX ================= */
    public function index(Request $request)
    {
        $search = $request->search;

        $operators = Operator::with(['area', 'teamLeader'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhereHas('teamLeader', function ($tl) use ($search) {
                            $tl->where('nama', 'like', "%{$search}%");
                        })
                        ->orWhereHas('area', function ($a) use ($search) {
                            $a->where('nama', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('area_id')
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString(); // search kebawa pagination

        return view('operator.index', compact('operators', 'search'));
    }

    /* ================= CREATE ================= */
    public function create()
    {
        return view('operator.create', [
            'areas'       => Area::orderBy('nama')->get(),
            'teamLeaders' => TeamLeader::where('is_active', true)->orderBy('nama')->get(),
        ]);
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'           => 'required|string|max:255',
            'area_id'        => 'required|exists:areas,id',
            'team_leader_id' => 'required|exists:team_leaders,id',
            'is_active'      => 'nullable|boolean',
        ]);

        Operator::create([
            'nama'           => $validated['nama'],
            'area_id'        => $validated['area_id'],
            'team_leader_id' => $validated['team_leader_id'],
            'is_active'      => $validated['is_active'] ?? true,
        ]);

        return redirect()
            ->route('operator.index')
            ->with('success', 'Operator berhasil ditambahkan');
    }

    /* ================= EDIT ================= */
    public function edit(Operator $operator)
    {
        return view('operator.edit', [
            'operator'    => $operator,
            'areas'       => Area::orderBy('nama')->get(),
            'teamLeaders' => TeamLeader::where('is_active', true)->orderBy('nama')->get(),
        ]);
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, Operator $operator)
    {
        $validated = $request->validate([
            'nama'           => 'required|string|max:255',
            'area_id'        => 'required|exists:areas,id',
            'team_leader_id' => 'required|exists:team_leaders,id',
            'is_active'      => 'nullable|boolean',
        ]);

        $operator->update([
            'nama'           => $validated['nama'],
            'area_id'        => $validated['area_id'],
            'team_leader_id' => $validated['team_leader_id'],
            'is_active'      => $validated['is_active'] ?? true,
        ]);

        return redirect()
            ->route('operator.index', ['page' => $request->page])
            ->with('success', 'Operator berhasil diperbarui');
    }

    /* ================= NONAKTIF ================= */
    public function destroy(Operator $operator)
    {
        $operator->update(['is_active' => false]);

        return redirect()
            ->route('operator.index')
            ->with('success', 'Operator berhasil dinonaktifkan');
    }

    /* ================= AJAX ================= */
    public function operatorsByTeamLeader($teamLeaderId)
    {
        return Operator::where('team_leader_id', $teamLeaderId)
            ->where('is_active', true)
            ->orderBy('nama')
            ->get(['id', 'nama']);
    }
}
