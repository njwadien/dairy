@extends('layouts.app')

@section('title', 'Edit Team Leader')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Edit Team Leader</h5>

            <form action="{{ route('tl.update', $teamLeader) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="d-flex flex-column gap-3">

                    <div>
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $teamLeader->nama) }}"
                            required>
                    </div>

                    <div>
                        <label class="form-label">Bagian</label>
                        <select name="bagian" class="form-control" required>
                            <option value="filling" {{ $teamLeader->bagian == 'filling' ? 'selected' : '' }}>
                                Filling
                            </option>
                            <option value="processing" {{ $teamLeader->bagian == 'processing' ? 'selected' : '' }}>
                                Processing
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-control" required>
                            <option value="1" {{ $teamLeader->is_active == 1 ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ $teamLeader->is_active == 0 ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('tl.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
