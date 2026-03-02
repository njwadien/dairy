@extends('layouts.app')

@section('title', 'Edit Operator')

@section('content')
    <div class="card">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Edit Operator</h5>

            <form action="{{ route('operator.update', $operator->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- NAMA --}}
                    <div class="col-md-6">
                        <label class="form-label">Nama Operator</label>
                        <input type="text" name="nama" value="{{ old('nama', $operator->nama) }}" class="form-control"
                            required>
                    </div>

                    {{-- AREA --}}
                    <div class="col-md-6">
                        <label class="form-label">Area</label>
                        <select name="area_id" class="form-control" required>
                            @foreach ($areas as $area)
                                <option value="{{ $area->id }}"
                                    {{ old('area_id', $operator->area_id) == $area->id ? 'selected' : '' }}>
                                    {{ ucfirst($area->nama) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- TEAM LEADER --}}
                    <div class="col-md-6">
                        <label class="form-label">Team Leader</label>
                        <select name="team_leader_id" class="form-control" required>
                            <option value="">-- Pilih Team Leader --</option>
                            @foreach ($teamLeaders as $tl)
                                <option value="{{ $tl->id }}"
                                    {{ old('team_leader_id', $operator->team_leader_id) == $tl->id ? 'selected' : '' }}>
                                    {{ $tl->nama }} ({{ ucfirst($tl->bagian) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-control">
                            <option value="1" {{ old('is_active', $operator->is_active) == 1 ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="0" {{ old('is_active', $operator->is_active) == 0 ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                    {{-- PAGINATION BACK --}}
                    <input type="hidden" name="page" value="{{ request('page') }}">

                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary">Update</button>
                    <a href="{{ route('operator.index', ['page' => request('page')]) }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>
@endsection
