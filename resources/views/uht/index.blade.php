@extends('layouts.app')

@section('title', 'Data UHT')

@section('content')

    <div class="card shadow-sm">
        <div class="card-body p-3">

            <x-alert />

            {{-- ================= HEADER ================= --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Data UHT</h6>

                <a href="{{ route('uht.create') }}" class="btn btn-primary btn-sm">
                    <i class="ti ti-plus"></i> Tambah UHT
                </a>
            </div>


            {{-- ================= TABLE ================= --}}
            <div class="table-responsive border rounded">

                <table class="table table-sm align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Kode Gabung</th>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>SKU</th>
                            <th>PWCA</th>
                            <th>Operator</th>
                            <th>Check</th>
                            <th class="text-center" width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($uhts as $row)
                            <tr>

                                <td>
                                    {{ $loop->iteration + ($uhts->firstItem() - 1) }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $row->kode_gabung }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}
                                </td>

                                <td>
                                    Shift {{ $row->shift }}
                                </td>

                                <td>
                                    {{ $row->sku->kode ?? '-' }}
                                </td>

                                <td class="text-uppercase">
                                    {{ $row->pwca }}
                                </td>

                                <td>
                                    {{ $row->operator->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $row->check_ke }}
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="{{ route('uht.show', $row->id) }}" class="btn btn-warning btn-sm"
                                            title="Detail">
                                            <i class="ti ti-eye"></i>
                                        </a>

                                        <a href="{{ route('uht.edit', $row->id) }}" class="btn btn-primary btn-sm"
                                            title="Edit">
                                            <i class="ti ti-edit"></i>
                                        </a>

                                    </div>
                                </td>

                            </tr>
                        @empty

                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Belum ada data UHT
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- ================= PAGINATION ================= --}}
            <div class="mt-3">
                {{ $uhts->links() }}
            </div>

        </div>
    </div>

@endsection
