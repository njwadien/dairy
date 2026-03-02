@extends('layouts.app')

@section('title', 'Edit Area')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Edit Area</h5>

            <form action="{{ route('area.update', $area->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Area</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $area->nama) }}"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-control">
                            <option value="1" {{ $area->is_active ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !$area->is_active ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary">Update</button>
                    <a href="{{ route('area.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
