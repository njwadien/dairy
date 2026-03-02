@extends('layouts.app')

@section('title', 'Tambah Production UHT')

@section('content')

    <div class="card shadow-sm">
        <div class="card-body">

            <h5 class="fw-semibold mb-4">Tambah Production UHT</h5>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('prod-uht.store') }}" method="POST">
                @csrf

                {{-- ================= HEADER ================= --}}
                <div class="row g-3 mb-4">

                    <div class="col-md-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control form-control-sm"
                            value="{{ old('tanggal') }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Shift</label>
                        <select name="shift" class="form-select form-select-sm" required>
                            <option value="">-- Pilih --</option>
                            <option value="1">Shift 1</option>
                            <option value="2">Shift 2</option>
                            <option value="3">Shift 3</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">SKU</label>
                        <select name="sku_id" class="form-select form-select-sm" required>
                            <option value="">Pilih SKU</option>
                            @foreach ($skus as $sku)
                                <option value="{{ $sku->id }}">
                                    {{ $sku->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Operator</label>
                        <select name="operator_id" class="form-select form-select-sm" required>
                            <option value="">Pilih Operator</option>
                            @foreach ($operators as $operator)
                                <option value="{{ $operator->id }}">
                                    {{ $operator->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>


                {{-- ================= PRODUCTION INFO ================= --}}
                <div class="row g-3 mb-4">

                    <div class="col-md-3">
                        <label class="form-label">Batch</label>
                        <input type="text" name="batch" class="form-control form-control-sm"
                            value="{{ old('batch') }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Batch Code</label>
                        <input type="text" name="batch_code" class="form-control form-control-sm"
                            value="{{ old('batch_code') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Start</label>
                        <input type="time" name="start" class="form-control form-control-sm"
                            value="{{ old('start') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Finish</label>
                        <input type="time" name="finish" class="form-control form-control-sm"
                            value="{{ old('finish') }}">
                    </div>

                </div>


                {{-- ================= ACTION ================= --}}
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary btn-sm">
                        Simpan
                    </button>

                    <a href="{{ route('prod-uht.index') }}" class="btn btn-secondary btn-sm">
                        Batal
                    </a>

                </div>

            </form>

        </div>
    </div>

@endsection
