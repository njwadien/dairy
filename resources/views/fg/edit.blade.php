@extends('layouts.app')

@section('title', 'Edit Finish Good')

@section('content')
    <div class="card">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Edit Finish Good</h5>

            <form action="{{ route('fg.update', $fg->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- ROW 1 --}}
                    <div class="col-lg-2 col-md-4">
                        <label>Tanggal Produksi</label>
                        <input type="date" name="tanggal_produksi" value="{{ $fg->tanggal_produksi }}" class="form-control">
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <label>Tanggal Serah Terima</label>
                        <input type="date" name="tanggal_serah_terima" value="{{ $fg->tanggal_serah_terima }}"
                            class="form-control">
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <label>Shift</label>
                        <select name="shift" class="form-control">
                            <option value="1" {{ $fg->shift == 1 ? 'selected' : '' }}>1</option>
                            <option value="2" {{ $fg->shift == 2 ? 'selected' : '' }}>2</option>
                            <option value="3" {{ $fg->shift == 3 ? 'selected' : '' }}>3</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Line</label>
                        <select name="line" class="form-control">
                            @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                                <option value="{{ $l }}" {{ $fg->line === $l ? 'selected' : '' }}>
                                    {{ $l }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>No Palet</label>
                        <input type="number" value="{{ $fg->no_palet }}" class="form-control" readonly>
                    </div>


                    {{-- ROW 2 --}}
                    <div class="col-lg-2 col-md-4">
                        <label>Jam Awal</label>
                        <input type="time" name="jam_awal_palet" value="{{ $fg->jam_awal_palet }}" class="form-control">
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <label>Jam Akhir</label>
                        <input type="time" name="jam_akhir_palet" value="{{ $fg->jam_akhir_palet }}"
                            class="form-control">
                    </div>

                    <div class="col-lg-2 col-md-4">
                        <label>Qty</label>
                        <input type="number" name="qty" value="{{ $fg->qty }}" class="form-control">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Kode Batch</label>
                        <input type="text" name="kode_batch" value="{{ $fg->kode_batch }}" class="form-control">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Tempat Penyimpanan</label>
                        <input type="text" name="tempat_penyimpanan" value="{{ $fg->tempat_penyimpanan }}"
                            class="form-control">
                    </div>

                </div>
                <div class="mt-4 d-flex gap-2">
                    <a href="{{ route('fg.index') }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-device-floppy"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
