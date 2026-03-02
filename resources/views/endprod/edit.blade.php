@extends('layouts.app')

@section('title', 'Edit End Production')

@section('content')
    <div class="card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('endprod.update', $endProd->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- ================= HEADER ================= --}}
                <div class="row g-3 mb-4">

                    <div class="col-md-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                            value="{{ old('tanggal', $endProd->tanggal) }}" required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Shift</label>
                        <select name="shift" class="form-control" required>
                            @for ($i = 1; $i <= 3; $i++)
                                <option value="{{ $i }}" @selected(old('shift', $endProd->shift) == $i)>
                                    Shift {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">SKU</label>
                        <select name="sku_id" class="form-control" required>
                            @foreach ($skus as $sku)
                                <option value="{{ $sku->id }}" @selected(old('sku_id', $endProd->sku_id) == $sku->id)>
                                    {{ $sku->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Operator</label>
                        <select name="operator_id" class="form-control" required>
                            @foreach ($operators as $op)
                                <option value="{{ $op->id }}" @selected(old('operator_id', $endProd->operator_id) == $op->id)>
                                    {{ $op->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                {{-- ================= CIP TIME ================= --}}
                <div class="row g-3 mb-4">

                    <div class="col-md-3">
                        <label class="form-label">Start CIP</label>
                        <input type="time" name="start_cip" class="form-control"
                            value="{{ old('start_cip', $endProd->start_cip) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Finish CIP</label>
                        <input type="time" name="finish_cip" class="form-control"
                            value="{{ old('finish_cip', $endProd->finish_cip) }}">
                    </div>

                </div>

                {{-- ================= CHECKLIST ================= --}}
                <div class="card mb-4">
                    <div class="card-header fw-bold">
                        Cleaning Checklist
                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            @php
                                $checks = [
                                    'ta_flex_area' => 'TA FLEX Area',
                                    'tpop' => 'TPOP',
                                    'homogenizer' => 'Homogenizer',
                                    'balance_tank' => 'Balance Tank',
                                    'modul' => 'Modul',
                                    'floor' => 'Floor',
                                ];
                            @endphp

                            @foreach ($checks as $field => $label)
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="{{ $field }}"
                                            id="{{ $field }}" {{ old($field, $endProd->$field) ? 'checked' : '' }}>

                                        <label class="form-check-label" for="{{ $field }}">
                                            {{ $label }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach

                        </div>

                    </div>
                </div>

                {{-- ================= ACTION ================= --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('endprod.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>
@endsection
