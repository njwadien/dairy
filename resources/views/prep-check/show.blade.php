@extends('layouts.app')

@section('title', 'Detail Preparation Check')

@section('content')

    <div class="card shadow-sm">
        <div class="card-body py-3">

            {{-- HEADER INFO --}}
            <div class="row mb-3 g-2 small">

                <div class="col-md-3">
                    <label class="form-label mb-1">Tanggal</label>
                    <input type="text" class="form-control form-control-sm"
                        value="{{ \Carbon\Carbon::parse($prepCheck->tanggal)->format('d-m-Y') }}" readonly>
                </div>

                <div class="col-md-3">
                    <label class="form-label mb-1">Shift</label>
                    <input type="text" class="form-control form-control-sm" value="Shift {{ $prepCheck->shift }}"
                        readonly>
                </div>

                <div class="col-md-3">
                    <label class="form-label mb-1">SKU</label>
                    <input type="text" class="form-control form-control-sm" value="{{ $prepCheck->sku->kode ?? '-' }}"
                        readonly>
                </div>

                <div class="col-md-3">
                    <label class="form-label mb-1">Operator</label>
                    <input type="text" class="form-control form-control-sm"
                        value="{{ $prepCheck->operator->nama ?? '-' }}" readonly>
                </div>

            </div>

            {{-- TABLE CHECKLIST --}}
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle text-center prep-table mb-2">
                    <tbody>

                        <tr>
                            <td class="text-start">Leaks</td>
                            <td>
                                <input type="checkbox" disabled {{ $prepCheck->leaks ? 'checked' : '' }}>
                            </td>

                            <td class="text-start">Working Area</td>
                            <td>
                                <input type="checkbox" disabled {{ $prepCheck->working_area ? 'checked' : '' }}>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-start">Machine</td>
                            <td>
                                <input type="checkbox" disabled {{ $prepCheck->machine ? 'checked' : '' }}>
                            </td>

                            <td class="text-start">TPOP</td>
                            <td>
                                <input type="checkbox" disabled {{ $prepCheck->tpop ? 'checked' : '' }}>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-start">Pipes</td>
                            <td>
                                <input type="checkbox" disabled {{ $prepCheck->pipes ? 'checked' : '' }}>
                            </td>

                            <td class="text-start">CIP Return Valve</td>
                            <td>
                                <input type="checkbox" disabled {{ $prepCheck->cip_return_valve ? 'checked' : '' }}>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-start">Tank</td>
                            <td>
                                <input type="checkbox" disabled {{ $prepCheck->tank ? 'checked' : '' }}>
                            </td>

                            <td class="text-start">Operation Air</td>
                            <td>
                                <input type="checkbox" disabled {{ $prepCheck->operation_air ? 'checked' : '' }}>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-start">Tank Outlet Union</td>
                            <td>
                                <input type="checkbox" disabled {{ $prepCheck->tank_outlet_union ? 'checked' : '' }}>
                            </td>

                            <td class="text-start">Steam Pressure</td>
                            <td>
                                <input type="checkbox" disabled {{ $prepCheck->steam_pressure ? 'checked' : '' }}>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-start">Tank Safety Valve</td>
                            <td>
                                <input type="checkbox" disabled {{ $prepCheck->tank_safety_valve ? 'checked' : '' }}>
                            </td>

                            <td class="text-start">Water Supply</td>
                            <td>
                                <input type="checkbox" disabled {{ $prepCheck->water_supply ? 'checked' : '' }}>
                            </td>
                        </tr>

                        <tr>
                            <td class="text-start">Steam Safety Valve</td>
                            <td>
                                <input type="checkbox" disabled {{ $prepCheck->steam_safety_valve ? 'checked' : '' }}>
                            </td>

                            <td class="text-start">Cooling Water</td>
                            <td>
                                <input type="checkbox" disabled {{ $prepCheck->cooling_water ? 'checked' : '' }}>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            {{-- BUTTON --}}
            <div class="text-end mt-3">
                <a href="{{ route('prep-check.index') }}" class="btn btn-secondary btn-sm">
                    Kembali
                </a>
            </div>

        </div>
    </div>

@endsection
