@extends('layouts.app')

@section('title', 'Detail Prep Check UHT')

@section('content')

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="row g-2 mb-3">

                <div class="col-md-3">
                    <input class="form-control form-control-sm" value="{{ $prepCheckUht->tanggal }}" readonly>
                </div>

                <div class="col-md-3">
                    <input class="form-control form-control-sm" value="Shift {{ $prepCheckUht->shift }}" readonly>
                </div>

                <div class="col-md-3">
                    <input class="form-control form-control-sm" value="{{ $prepCheckUht->sku?->kode }}" readonly>
                </div>

                <div class="col-md-3">
                    <input class="form-control form-control-sm" value="{{ $prepCheckUht->operator?->nama }}" readonly>
                </div>

            </div>


            <table class="table table-bordered text-center">

                <tr>
                    <td class="text-start">Water Supply</td>
                    <td><input type="checkbox" disabled {{ $prepCheckUht->water_supply ? 'checked' : '' }}></td>
                </tr>

                <tr>
                    <td class="text-start">Air Supply</td>
                    <td><input type="checkbox" disabled {{ $prepCheckUht->air_supply ? 'checked' : '' }}></td>
                </tr>

                <tr>
                    <td class="text-start">Steam Supply</td>
                    <td><input type="checkbox" disabled {{ $prepCheckUht->steam_supply ? 'checked' : '' }}></td>
                </tr>

                <tr>
                    <td class="text-start">Cooling Water Supply</td>
                    <td><input type="checkbox" disabled {{ $prepCheckUht->cooling_water_supply ? 'checked' : '' }}></td>
                </tr>

                <tr>
                    <td class="text-start">Cooling Tower Water Supply</td>
                    <td><input type="checkbox" disabled {{ $prepCheckUht->cooling_tower_water_supply ? 'checked' : '' }}></td>
                </tr>

            </table>

            <a href="{{ route('prep-check-uht.index') }}" class="btn btn-secondary btn-sm">
                Kembali
            </a>

        </div>
    </div>

@endsection
