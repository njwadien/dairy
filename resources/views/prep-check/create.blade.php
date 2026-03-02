@extends('layouts.app')

@section('title', 'Preparation Check')

@section('content')
<div class="card shadow-sm">
       <div class="card-body">

        <form action="{{ route('prep-check.store') }}" method="POST">
            @csrf

            {{-- HEADER FILTER --}}
            <div class="row mb-4">
                <div class="col-md-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Shift</label>
                    <select name="shift" class="form-select" required>
                        <option value="">Pilih</option>
                        <option value="1">Shift 1</option>
                        <option value="2">Shift 2</option>
                        <option value="3">Shift 3</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">SKU</label>
                    <select name="sku_id" class="form-select" required>
                        @foreach($skus as $sku)
                            <option value="{{ $sku->id }}">{{ $sku->kode }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Operator</label>
                    <select name="operator_id" class="form-select" required>
                        @foreach($operators as $operator)
                            <option value="{{ $operator->id }}">{{ $operator->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- TABLE CHECKLIST --}}
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center prep-table">
                    <tbody>

                        <tr>
                            <td class="text-start">Leaks</td>
                            <td><input type="checkbox" name="leaks"></td>

                            <td class="text-start">Working Area</td>
                            <td><input type="checkbox" name="working_area"></td>
                        </tr>

                        <tr>
                            <td class="text-start">Machine</td>
                            <td><input type="checkbox" name="machine"></td>

                            <td class="text-start">TPOP</td>
                            <td><input type="checkbox" name="tpop"></td>
                        </tr>

                        <tr>
                            <td class="text-start">Pipes</td>
                            <td><input type="checkbox" name="pipes"></td>

                            <td class="text-start">CIP Return Valve</td>
                            <td><input type="checkbox" name="cip_return_valve"></td>
                        </tr>

                        <tr>
                            <td class="text-start">Tank</td>
                            <td><input type="checkbox" name="tank"></td>

                            <td class="text-start">Operation Air</td>
                            <td><input type="checkbox" name="operation_air"></td>
                        </tr>

                        <tr>
                            <td class="text-start">Tank Outlet Union</td>
                            <td><input type="checkbox" name="tank_outlet_union"></td>

                            <td class="text-start">Steam Pressure</td>
                            <td><input type="checkbox" name="steam_pressure"></td>
                        </tr>

                        <tr>
                            <td class="text-start">Tank Safety Valve</td>
                            <td><input type="checkbox" name="tank_safety_valve"></td>

                            <td class="text-start">Water Supply</td>
                            <td><input type="checkbox" name="water_supply"></td>
                        </tr>

                        <tr>
                            <td class="text-start">Steam Safety Valve</td>
                            <td><input type="checkbox" name="steam_safety_valve"></td>

                            <td class="text-start">Cooling Water</td>
                            <td><input type="checkbox" name="cooling_water"></td>
                        </tr>

                    </tbody>
                </table>
            </div>

            {{-- BUTTON --}}
            <div class="text-end mt-3">
                <button type="submit" class="btn btn-success">
                    <i class="ti ti-check"></i> Simpan Checklist
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
