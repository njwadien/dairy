@extends('layouts.app')

@section('title', 'Master Team Leader')

@section('content')
    <div class="card">
        <div class="card-body">
            <x-alert />

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Data Team Leader</h5>

                <a href="{{ route('tl.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus"></i> Tambah
                </a>
            </div>

            <div class="table-responsive border rounded">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Bagian</th>
                            <th>Status</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($teamLeaders as $leader)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $leader->nama }}</td>
                                <td class="text-capitalize">{{ $leader->bagian }}</td>
                                <td>
                                    <span class="badge bg-{{ $leader->is_active ? 'success' : 'secondary' }}">
                                        {{ $leader->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="d-flex gap-1">
                                    <a href="{{ route('tl.edit', $leader) }}" class="btn btn-warning btn-sm">
                                        <i class="ti ti-edit"></i>
                                    </a>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada data
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection
