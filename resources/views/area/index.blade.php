@extends('layouts.app')

@section('title', 'Master Area')

@section('content')
    <div class="card">
        <div class="card-body">
            <x-alert />

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Data Area</h5>
                <a href="{{ route('area.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus"></i> Tambah Area
                </a>
            </div>

            <div class="table-responsive border rounded">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Area</th>
                            <th width="140">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($areas as $area)
                            <tr>
                                <td>{{ $loop->iteration + ($areas->firstItem() - 1) }}</td>
                                <td class="text-capitalize">{{ $area->nama }}</td>
                                <td class="d-flex gap-1">
                                    <a href="{{ route('area.edit', $area->id) }}" class="btn btn-sm btn-primary">
                                        <i class="ti ti-edit"></i>
                                    </a>

                                    <form action="{{ route('area.destroy', $area->id) }}" method="POST"
                                        onsubmit="return confirm('Nonaktifkan area ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada data area
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $areas->links() }}
            </div>
        </div>
    </div>
@endsection
