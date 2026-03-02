@extends('layouts.app')

@section('title', 'Edit Prep Check UHT')

@section('content')

    <div class="card shadow-sm">
        <div class="card-body">

            <h6 class="fw-bold mb-3">Edit Preparation Check UHT</h6>

            <form action="{{ route('prep-check-uht.update', $prepCheckUht->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- HEADER --}}
                <div class="row mb-3">

                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                            value="{{ old('tanggal', $prepCheckUht->tanggal) }}">
                    </div>

                    <div class="col-md-3">
                        <label>Shift</label>
                        <select name="shift" class="form-select">
                            @for ($i = 1; $i <= 3; $i++)
                                <option value="{{ $i }}" @selected(old('shift', $prepCheckUht->shift) == $i)>
                                    Shift {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>SKU</label>
                        <select name="sku_id" class="form-select">
                            @foreach ($skus as $sku)
                                <option value="{{ $sku->id }}" @selected(old('sku_id', $prepCheckUht->sku_id) == $sku->id)>
                                    {{ $sku->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Operator</label>
                        <select name="operator_id" class="form-select">
                            @foreach ($operators as $op)
                                <option value="{{ $op->id }}" @selected(old('operator_id', $prepCheckUht->operator_id) == $op->id)>
                                    {{ $op->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>


                {{-- CHECKLIST --}}
                <table class="table table-bordered text-center">

                    <tr>
                        <td class="text-start">Water Supply</td>
                        <td>
                            <input type="checkbox" name="water_supply"
                                {{ old('water_supply', $prepCheckUht->water_supply) ? 'checked' : '' }}>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start">Air Supply</td>
                        <td>
                            <input type="checkbox" name="air_supply"
                                {{ old('air_supply', $prepCheckUht->air_supply) ? 'checked' : '' }}>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start">Steam Supply</td>
                        <td>
                            <input type="checkbox" name="steam_supply"
                                {{ old('steam_supply', $prepCheckUht->steam_supply) ? 'checked' : '' }}>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start">Cooling Water Supply</td>
                        <td>
                            <input type="checkbox" name="cooling_water_supply"
                                {{ old('cooling_water_supply', $prepCheckUht->cooling_water_supply) ? 'checked' : '' }}>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-start">Cooling Tower Water Supply</td>
                        <td>
                            <input type="checkbox" name="cooling_tower_water_supply"
                                {{ old('cooling_tower_water_supply', $prepCheckUht->cooling_tower_water_supply) ? 'checked' : '' }}>
                        </td>
                    </tr>

                </table>


                <div class="text-end">
                    <button class="btn btn-primary">
                        Update Checklist
                    </button>

                    <a href="{{ route('prep-check-uht.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

@endsection
