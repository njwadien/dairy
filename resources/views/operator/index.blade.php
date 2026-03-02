@extends('layouts.app')

@section('title', 'Data Operator')

@section('content')
    <div class="card">
        <div class="card-body">

            <x-alert />

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Data Operator</h5>
                <a href="{{ route('operator.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus"></i> Tambah Operator
                </a>
            </div>

            {{-- SEARCH --}}
            <form action="{{ route('operator.index') }}" method="GET" class="d-flex align-items-center gap-2 mb-3"
                style="max-width: 360px; width:100%;">

                <div class="position-relative flex-grow-1">
                    <input type="text" name="search" class="form-control ps-5" value="{{ request('search') }}"
                        placeholder="Cari operator / team leader / area">
                    <i class="ti ti-search position-absolute top-50 start-0 translate-middle-y fs-5 ms-3"></i>
                </div>

                {{-- RESET --}}
                @if (request('search'))
                    <a href="{{ route('operator.index') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                @endif
            </form>

            {{-- TABLE --}}
            <div class="table-responsive border rounded">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Operator</th>
                            <th>Area</th>
                            <th>Team Leader</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($operators as $operator)
                            <tr>
                                <td>
                                    {{ $loop->iteration + ($operators->firstItem() - 1) }}
                                </td>

                                <td>{{ $operator->nama }}</td>

                                <td>
                                    <span class="badge bg-primary-subtle text-primary text-capitalize">
                                        {{ $operator->area->nama ?? '-' }}
                                    </span>
                                </td>

                                {{-- TEAM LEADER --}}
                                <td>
                                    @if ($operator->teamLeader)
                                        <span class="badge bg-success-subtle text-success">
                                            {{ $operator->teamLeader->nama }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="d-flex gap-1">
                                    <a href="{{ route('operator.edit', $operator->id) }}" class="btn btn-sm btn-primary">
                                        <i class="ti ti-edit"></i>
                                    </a>

                                    <form action="{{ route('operator.destroy', $operator->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin mau nonaktifkan operator ini?')">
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
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada data operator
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $operators->links() }}
            </div>

        </div>
    </div>
@endsection
