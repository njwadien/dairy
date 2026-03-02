@extends('layouts.app')

@section('title', 'Historical')

@section('content')

    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-bold mb-0">Historical Problem</h5>

                <a href="{{ route('historicals.create') }}" class="btn btn-primary btn-sm">
                    + Tambah Data
                </a>
            </div>

            {{-- ================= TABLE ================= --}}
            <div class="table-responsive border rounded">

                <table class="table align-middle text-nowrap mb-0 historical-table">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Week</th>
                            <th>SKU</th>
                            <th>Shift</th>
                            <th>Line</th>
                            <th>Loss Group</th>
                            <th>PIC</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($historicals as $row)
                            <tr>

                                <td>{{ $loop->iteration + ($historicals->firstItem() - 1) }}</td>
                                <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d M Y') }}</td>
                                <td>{{ $row->week }}</td>
                                <td>{{ $row->sku?->kode ?? '-' }}</td>
                                <td>{{ $row->shift }}</td>
                                <td>{{ $row->line }}</td>
                                <td>{{ $row->loss_group ?? '-' }}</td>
                                <td>{{ $row->operator?->nama ?? '-' }}</td>

                                {{-- AKSI --}}
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">

                                        <a href="{{ route('historicals.show', $row->id) }}"
                                            class="btn btn-warning btn-sm text-decoration-none">
                                            <i class="ti ti-eye"></i>
                                        </a>

                                        <a href="{{ route('historicals.edit', $row->id) }}"
                                            class="btn btn-primary btn-sm text-decoration-none">
                                            <i class="ti ti-edit"></i>
                                        </a>

                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Tidak ada data.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $historicals->links() }}
            </div>

        </div>
    </div>

    {{-- ================= STYLE FIX ================= --}}
    <style>
        /* 🔥 HILANGKAN GARIS ITEM */
        .historical-table tbody tr td {
            border-bottom: none !important;
        }
    </style>

@endsection
