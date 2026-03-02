<?php

namespace App\Http\Controllers;

use App\Models\MRUModel;
use App\Models\Operator;
use App\Models\Supplier;
use App\Models\TeamLeader;
use Illuminate\Http\Request;

class MRUController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function dashboard(){
        return view('mru.dashboard');
        // dd('ini bisa');
    }

    public function index()
    {
        //

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::orderBy('nama')->get();
        $teamLeaders = TeamLeader::where('is_active', true)->orderBy('nama')->get();
        $operators = Operator::where('is_active', true)->orderBy('nama')->get();

        return view('mru.create', compact('suppliers', 'teamLeaders', 'operators'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(MRUModel $mRUModel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MRUModel $mRUModel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MRUModel $mRUModel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MRUModel $mRUModel)
    {
        //
    }
}
