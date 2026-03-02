@extends('layouts.app')

@section('title', 'Input Preheating')

@section('content')
    <form action="{{ route('preheating.store') }}" method="POST">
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

                <div class="col-md-3">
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

                <div class="col-md-2">
                    <label class="form-label">Jam Ke</label>
                    <input type="number" name="jam_ke" class="form-control" min="1" max="6" required>
                </div>

                <div class="col-md-4">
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


        <div class="card mb-3">
            <div class="card-header fw-bold">Data Preheating</div>
            <div class="card-body row g-3">
                <div class="col-md-3">
                    <label class="form-label">Preheating</label>
                    <input type="time" name="preheating" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tube Sealing</label>
                    <input type="time" name="tube_sealing" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label>Spraying</label>
                    <input type="time" name="spraying" class="form-control">
                </div>

                <div class="col-md-3">
                    <label>Drying</label>
                    <input type="time" name="drying" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Start Mesin</label>
                    <input type="time" name="start_mesin" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Temp. Prester</label>
                    <input type="text" name="temp_prester" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Temp. Steam Bar</label>
                    <input type="text" name="temp_steam_bar" class="form-control" required>
                </div>
            </div>
        </div>

        {{-- ================= ACTION ================= --}}
        <div class="text-end">
            <a href="{{ route('preheating.index') }}" class="btn btn-secondary">Kembali</a>
            <button class="btn btn-primary">
                <i class="ti ti-device-floppy"></i> Simpan
            </button>
        </div>

    </form>
    @endsection