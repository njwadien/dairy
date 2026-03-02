@extends('layouts.app')

@section('title', 'Tambah Serah Terima Aimed Sample Finish Good')

@section('content')

    <div class="card">
        <div class="card-body">

            <form method="POST" action="{{ route(name: 'aimed.store') }}">
                @csrf

                <div class="row g-3">

                    <div class="col-md-2">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                        <label>Shift</label>
                        <select name="shift" class="form-control">
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>Line</label>
                        <select name="line" class="form-control" required>
                            <option value="">-- Pilih --</option>

                            @foreach (['A', 'B', 'C', 'D', 'E','F'] as $line)
                                <option value="{{ $line }}" {{ old('line') == $line ? 'selected' : '' }}>
                                    {{ $line }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">SKU</label>
                        <select name="sku_id" class="form-select form-select-sm" required>
                            <option value="">Pilih SKU</option>
                            @foreach ($skus as $sku)
                                <option value="{{ $sku->id }}" @selected(old('sku_id') == $sku->id)>
                                    {{ $sku->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Batch</label>
                        <input type="text" name="batch" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label>Jumlah Aimed</label>
                        <input type="number" name="jumlah_aimed" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label>Jumlah Rilis</label>
                        <input type="number" name="jumlah_rilis" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label>Jumlah Reject</label>
                        <input type="number" name="jumlah_reject" class="form-control">
                    </div>

                </div>

                <div class="mt-4">
                    <button class="btn btn-primary">Simpan</button>
                    <a href="{{ route('aimed.index') }}" class="btn btn-secondary">Batal</a>
                </div>

            </form>

        </div>
    </div>

@endsection
