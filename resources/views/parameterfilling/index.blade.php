@extends('layouts.app')

@section('title', 'Parameter Filling')

@section('content')
    <div class="card">
        <div class="card-body">
            <x-alert />

            {{-- ===================== HEADER ACTION ===================== --}}
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                {{-- SEARCH --}}
                <form action="{{ route('parameterfilling.index') }}" method="GET" class="position-relative"
                    style="max-width: 280px; width:100%;">

                    <input type="text" name="search" class="form-control ps-5" value="{{ request('search') }}"
                        placeholder="Cari kode / SKU / operator">

                    <i class="ti ti-search position-absolute top-50 start-0 translate-middle-y fs-5 ms-3"></i>
                </form>

                {{-- FILTER + ACTION --}}
                <div class="d-flex gap-2 align-items-center flex-wrap">

                    {{-- FILTER TANGGAL --}}
                    <form action="{{ route('parameterfilling.index') }}" method="GET" class="d-flex gap-2">
                        <input type="text" id="filterTanggal" name="range" class="form-control"
                            value="{{ request('range') }}" placeholder="Pilih tanggal" readonly>
                        <button class="btn btn-primary">
                            <i class="ti ti-filter"></i>
                        </button>
                    </form>

                    {{-- INPUT --}}
                    <a href="{{ route('parameterfilling.create') }}" class="btn btn-primary">
                        <i class="ti ti-plus"></i> Input Data
                    </a>

                    {{-- EXPORT
                    <a href="{{ route('parameterfilling.export') }}" class="btn btn-success">
                        <i class="ti ti-file-spreadsheet"></i> Export Excel
                    </a> --}}
                </div>
            </div>

            {{-- ===================== TABLE ===================== --}}
            <div class="table-responsive border rounded">
                <table class="table align-middle text-nowrap mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Gabung</th>
                            <th>Kode Gabung 2</th>
                            <th>Tanggal</th>
                            <th>Jam Check</th>
                            <th>Shift</th>
                            <th>SKU</th>
                            <th>Line</th>
                            <th>Check Ke</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($parameterfilling as $data)
                            <tr>
                                <td>{{ $loop->iteration + ($parameterfilling->firstItem() - 1) }}</td>

                                <td>{{ $data->kode_gabung }}</td>
                                <td>{{ $data->kode_gabung2 }}</td>

                                <td>{{ \Carbon\Carbon::parse($data->tanggal)->format('d-m-Y') }}</td>
                                <td>{{ $data->jam_check }}</td>
                                <td>{{ $data->shift }}</td>
                                <td>{{ $data->sku->kode ?? '-' }}</td>
                                <td>{{ $data->line }}</td>
                                <td>{{ $data->check_ke }}</td>

                                <td class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('parameterfilling.show', $data->id) }}"
                                        class="btn btn-warning btn-sm">
                                        <i class="ti ti-eye"></i>
                                    </a>

                                    <a href="{{ route('parameterfilling.edit', $data->id) }}"
                                        class="btn btn-primary btn-sm">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">
                                    Tidak ada data.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ===================== PAGINATION ===================== --}}
            <div class="mt-3">
                {{ $parameterfilling->withQueryString()->links() }}
            </div>
        </div>
    </div>

    {{-- ===================== DATE PICKER ===================== --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#filterTanggal", {
            dateFormat: "d-m-Y",
            altInput: true,
            altFormat: "d M Y",
        });
    </script>


@endsection
