@extends('layouts.app')

@section('title', 'Tambah Area')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Tambah Area</h5>

            <form action="{{ route('area.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Area</label>
                        <input type="text" name="nama" class="form-control" placeholder="contoh: filling"
                            value="{{ old('nama') }}" required>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary">Simpan</button>
                    <a href="{{ route('area.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
