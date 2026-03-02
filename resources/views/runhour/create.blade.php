@extends('layouts.app')

@section('title', 'Input Running Hour')

@section('content')
    <form action="{{ route('runhour.store') }}" method="POST">
        @csrf

        {{-- ================= DATA PRODUKSI ================= --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Data Produksi</div>
            <div class="card-body row g-3">

                <div class="col-md-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Shift</label>
                    <select name="shift" class="form-control" required>
                        <option value="">-- pilih --</option>
                        <option>1</option>
                        <option>2</option>
                        <option>3</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">SKU</label>
                    <select name="sku_id" class="form-control" required>
                        <option value="">-- pilih --</option>
                        @foreach ($skus as $sku)
                            <option value="{{ $sku->id }}">{{ $sku->kode }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Line</label>
                    <select name="line" class="form-control" required>
                        <option value="">-- pilih --</option>
                        @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                            <option>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Operator</label>
                    <select name="operator_id" class="form-control" required>
                        <option value="">-- pilih --</option>
                        @foreach ($operators as $op)
                            <option value="{{ $op->id }}">{{ $op->nama }}</option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>

        {{-- ================= DATA RUNNING HOUR ================= --}}
        {{-- ================= DATA RUNNING HOUR ================= --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Data Running Hour</div>
            <div class="card-body row g-3">

                <div class="col-md-3">
                    <label class="form-label">Hour Start</label>
                    <input type="number" step="0.01" name="hour_start" value="{{ old('hour_start') }}"
                        class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Hour Stop</label>
                    <input type="number" step="0.01" name="hour_stop" value="{{ old('hour_stop') }}"
                        class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Total Hour</label>
                    <input type="text" name="total_hour" value="{{ old('total_hour') }}" class="form-control" required>
                </div>

            </div>
        </div>

        {{-- ================= ACTION ================= --}}
        <div class="text-end">
            <a href="{{ route('runhour.index') }}" class="btn btn-secondary">Kembali</a>
            <button class="btn btn-primary">
                <i class="ti ti-device-floppy"></i> Simpan
            </button>
        </div>

    </form>
@endsection
