@extends('layouts.app')

@section('title', 'Prep Check UHT')

@section('content')

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('prep-check-uht.store') }}" method="POST">
                @csrf

                <div class="row mb-3">

                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label>Shift</label>
                        <select name="shift" class="form-select">
                            <option value="1">Shift 1</option>
                            <option value="2">Shift 2</option>
                            <option value="3">Shift 3</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>SKU</label>
                        <select name="sku_id" class="form-select">
                            @foreach ($skus as $sku)
                                <option value="{{ $sku->id }}">
                                    {{ $sku->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Operator</label>
                        <select name="operator_id" class="form-select">
                            @foreach ($operators as $op)
                                <option value="{{ $op->id }}">
                                    {{ $op->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <table class="table table-bordered text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-start">Parameter</th>
                            <th width="220">
                                Checklist <br>
                                (✔ = Sesuai Standar / OK)
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td class="text-start">Water Supply</td>
                            <td>
                                <input class="form-check-input" type="checkbox" name="water_supply">
                            </td>
                        </tr>

                        <tr>
                            <td class="text-start">Air Supply</td>
                            <td>
                                <input class="form-check-input" type="checkbox" name="air_supply">
                            </td>
                        </tr>

                        <tr>
                            <td class="text-start">Steam Supply</td>
                            <td>
                                <input class="form-check-input" type="checkbox" name="steam_supply">
                            </td>
                        </tr>

                        <tr>
                            <td class="text-start">Cooling Water Supply</td>
                            <td>
                                <input class="form-check-input" type="checkbox" name="cooling_water_supply">
                            </td>
                        </tr>

                        <tr>
                            <td class="text-start">Cooling Tower Water Supply</td>
                            <td>
                                <input class="form-check-input" type="checkbox" name="cooling_tower_water_supply">
                            </td>
                        </tr>

                    </tbody>
                </table>

                <div class="text-end">
                    <button class="btn btn-success">Simpan</button>
                </div>

            </form>
        </div>
    </div>

@endsection
