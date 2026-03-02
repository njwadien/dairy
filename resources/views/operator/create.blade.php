@extends('layouts.app')

@section('title', 'Tambah Operator')

@section('content')
    <div class="card">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Tambah Operator</h5>

            <form action="{{ route('operator.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    {{-- NAMA --}}
                    <div class="col-md-6">
                        <label class="form-label">Nama Operator</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    {{-- AREA --}}
                    <div class="col-md-6">
                        <label class="form-label">Area</label>
                        <select name="area_id" class="form-control" required>
                            <option value="">-- Pilih Area --</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area->id }}">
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
                            <option value="{{ $tl->id }}">
                                {{ $tl->nama }} ({{ ucfirst($tl->bagian) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                    {{-- STATUS --}}
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-control">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary">Simpan</button>
                    <a href="{{ route('operator.index') }}" class="btn btn-secondary">Batal</a>
                </div>

                


            </form>

        </div>
    </div>
@endsection
