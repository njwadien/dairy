@extends('layouts.app')

@section('title', 'Edit End Production UHT')

@section('content')

    <div class="card">
        <div class="card-body">

            <h5 class="fw-bold mb-4">Edit End Production UHT</h5>

            <form method="POST" action="{{ route('endproduht.update', $endproduht->id) }}">
                @csrf
                @method('PUT')

                {{-- ================= DATA PRODUKSI ================= --}}
                <div class="row g-3 mb-4">

                    <div class="col-md-2">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                            value="{{ old('tanggal', $endproduht->tanggal) }}" required>
                    </div>

                    <div class="col-md-1">
                        <label>Shift</label>
                        <select name="shift" class="form-control">
                            @for ($i = 1; $i <= 3; $i++)
                                <option value="{{ $i }}" @selected(old('shift', $endproduht->shift) == $i)>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>SKU</label>
                        <select name="sku_id" class="form-control">
                            @foreach ($skus as $sku)
                                <option value="{{ $sku->id }}" @selected(old('sku_id', $endproduht->sku_id) == $sku->id)>
                                    {{ $sku->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>Operator</label>
                        <select name="operator_id" class="form-control">
                            @foreach ($operators as $op)
                                <option value="{{ $op->id }}" @selected(old('operator_id', $endproduht->operator_id) == $op->id)>
                                    {{ $op->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>Start CIP</label>
                        <input type="time" name="start_cip" class="form-control"
                            value="{{ old('start_cip', $endproduht->start_cip) }}">
                    </div>

                    <div class="col-md-2">
                        <label>Finish CIP</label>
                        <input type="time" name="finish_cip" class="form-control"
                            value="{{ old('finish_cip', $endproduht->finish_cip) }}">
                    </div>

                </div>


                {{-- ================= CHECKLIST ================= --}}
                <hr>

                <h6 class="mb-3">Cleaning Checklist</h6>

                <div class="row g-3">

                    @foreach ([
            'ta_flex' => 'TA FLEX',
            'tpop' => 'TPOP',
            'homogenizer' => 'Homogenizer',
            'balance_tank' => 'Balance Tank',
            'modul' => 'Modul',
            'floor' => 'Floor',
        ] as $field => $label)
                        <div class="col-md-2">
                            <div class="form-check">
                                <input type="checkbox" name="{{ $field }}" class="form-check-input"
                                    id="{{ $field }}" {{ old($field, $endproduht->$field) ? 'checked' : '' }}>
                                <label class="form-check-label" for="{{ $field }}">
                                    {{ $label }}
                                </label>
                            </div>
                        </div>
                    @endforeach

                </div>


                <div class="mt-4">
                    <button class="btn btn-primary">Update</button>
                    <a href="{{ route('endproduht.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

@endsection
