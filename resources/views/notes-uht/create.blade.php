@extends('layouts.app')

@section('title', 'Tambah Notes UHT')

@section('content')
    <div class="card">
        <div class="card-body">

            <h5 class="fw-bold mb-4">Tambah Notes UHT</h5>

            <form method="POST" action="{{ route('notes-uht.store') }}">
                @csrf

                <div class="row g-3 mb-3">

                    <div class="col-md-3">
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

                    <div class="col-md-3">
                        <label>SKU</label>
                        <select name="sku_id" class="form-control">
                            @foreach ($skus as $sku)
                                <option value="{{ $sku->id }}">{{ $sku->kode }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Operator</label>
                        <select name="operator_id" class="form-control">
                            @foreach ($operators as $op)
                                <option value="{{ $op->id }}">{{ $op->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-11">
                        <label>Problem Description</label>
                        <textarea name="problem" class="form-control" rows="3" required></textarea>
                    </div>

                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('notes-uht.index') }}" class="btn btn-secondary">Batal</a>

            </form>
        </div>
    </div>
@endsection
