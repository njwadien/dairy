@extends('layouts.app')

@section('title', 'Tambah Team Leader')

@section('content')
    <div class="card">
        <div class="card-body">

            <form action="{{ route('tl.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label>Bagian</label>
                        <select name="bagian" class="form-control" required>
                            <option value="">-- pilih --</option>
                            <option value="filling">Filling</option>
                            <option value="processing">Processing</option>
                        </select>
                    </div>

                </div>

                <div class="mt-4">
                    <button class="btn btn-primary">Simpan</button>
                    <a href="{{ route('tl.index') }}" class="btn btn-secondary">Batal</a>
                </div>

            </form>

        </div>
    </div>
@endsection
