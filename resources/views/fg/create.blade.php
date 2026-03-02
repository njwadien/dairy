@extends('layouts.app')

@section('title', 'Input Finish Good')

@section('content')
    <div class="card">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Input Finish Good</h5>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('fg.store') }}" method="POST">
                @csrf

                <div class="row g-4">

                    {{-- ===== ROW 1 (5 kolom) ===== --}}
                    <div class="col-lg-2 col-md-4">
                        <label>Tanggal Produksi</label>
                        <input type="date" name="tanggal_produksi" class="form-control" required>
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <label>Tanggal Serah Terima</label>
                        <input type="date" name="tanggal_serah_terima" class="form-control" required>
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <label>Shift</label>
                        <select name="shift" class="form-control" required>
                            <option value="">-- pilih --</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Line</label>
                        <select name="line" class="form-control" required>
                            <option value="">-- pilih --</option>
                            @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                                <option value="{{ $l }}">{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>No Palet</label>
                        <input type="number" name="no_palet" class="form-control" required>
                    </div>

                    {{-- ===== ROW 2 (5 kolom) ===== --}}
                    <div class="col-lg-2 col-md-4">
                        <label>Jam Awal</label>
                        <input type="time" name="jam_awal_palet" class="form-control" required>
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <label>Jam Akhir</label>
                        <input type="time" name="jam_akhir_palet" class="form-control" required>
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <label>Qty</label>
                        <input type="number" name="qty" class="form-control" required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Batch</label>
                        <input type="text" name="kode_batch" class="form-control" required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Tempat Penyimpanan</label>
                        <input type="text" name="tempat_penyimpanan" class="form-control" required>
                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">
                    <a href="{{ route('fg.index') }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        </i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
