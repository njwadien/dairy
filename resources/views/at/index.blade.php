@extends('layouts.app')

@section('title', 'Data AT')

@section('content')
    <div class="card">
        <div class="card-body">

            <x-alert />

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Data AT</h5>
                <a href="{{ route('at.create') }}" class="btn btn-primary btn-sm">
                    <i class="ti ti-plus"></i> Tambah AT
                </a>
            </div>

            {{-- TABLE --}}
            <div class="table-responsive border rounded">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Kode Gabung</th>
                            <th>Kode Gabung 2</th>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>Operator</th>
                            <th>TL</th>
                            <th>Check</th>
                            <th>Jam</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($at as $row)
                            <tr>
                                <td>
                                    {{ $loop->iteration + ($at->firstItem() - 1) }}
                                </td>

                                <td>{{ $row->kode_gabung }}</td>

                                <td>{{ $row->kode_gabung_2 }}</td>

                                <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}</td>

                                <td>{{ $row->shift }}</td>

                                <td>
                                    {{ $row->operator->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $row->teamLeader->nama ?? '-' }}
                                </td>

                                <td>{{ $row->check_ke }}</td>

                                <td>{{ $row->check_time }}</td>


                                <td class="d-flex gap-1">
                                    <a href="{{ route('at.show', $row->id) }}" class="btn btn-warning btn-sm">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                    <a href="{{ route('at.edit', $row->id) }}" class="btn btn-sm btn-primary">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Belum ada data AT
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION (INI YANG TADI ERROR) --}}
            <div class="mt-3">
                {{ $at->links() }}
            </div>

        </div>
    </div>
@endsection
