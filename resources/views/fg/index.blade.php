@extends('layouts.app')

@section('title', 'Form Finish Good')

@section('content')
    <div class="card">
        <div class="card-body">
            <x-alert />
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                {{-- FILTER TANGGAL --}}
                <form method="GET" class="d-flex gap-2">
                    <input type="text" id="filterTanggal" name="range" class="form-control" value="{{ request('range') }}"
                        placeholder="Pilih tanggal" readonly>
                    <button class="btn btn-primary">
                        <i class="ti ti-filter"></i>
                    </button>
                </form>

                {{-- INPUT --}}
                <a href="{{ route('fg.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus"></i> Buat Form
                </a>
            </div>

            {{-- ===================== TABLE ===================== --}}
            <div class="table-responsive border rounded">
                <table class="table align-middle text-nowrap mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>Line</th>
                            <th>No Palet</th>
                            <th>Jam Awal</th>
                            <th>Jam Akhir</th>
                            <th>Qty</th>
                            <th>Kode Batch</th>
                            <th>Tempat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($fg as $data)
                            <tr>
                                <td>{{ $loop->iteration + ($fg->firstItem() - 1) }}</td>
                                <td>{{ \Carbon\Carbon::parse($data->tanggal_produksi)->format('d-m-Y') }}</td>
                                <td>{{ $data->shift }}</td>
                                <td>{{ $data->line }}</td>
                                <td>{{ $data->no_palet }}</td>
                                <td>{{ $data->jam_awal_palet }}</td>
                                <td>{{ $data->jam_akhir_palet }}</td>
                                <td>{{ $data->qty }}</td>
                                <td>{{ $data->kode_batch }}</td>
                                <td>{{ $data->tempat_penyimpanan }}</td>
                                <td class="d-flex gap-1">

                                    {{-- DETAIL --}}
                                    <a href="{{ route('fg.show', [
                                        'tanggal' => $data->tanggal_produksi,
                                        'shift' => $data->shift,
                                    ]) }}"
                                        class="btn btn-warning btn-sm">
                                        <i class="ti ti-eye"></i>
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('fg.edit', $data->id) }}" class="btn btn-primary btn-sm">
                                        <i class="ti ti-edit"></i>
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('fg.destroy', $data->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin mau hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>

                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">
                                    Tidak ada data
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- ===================== PAGINATION ===================== --}}
            <div class="mt-3">
                {{ $fg->withQueryString()->links() }}
            </div>
        </div>
    </div>

    {{-- ===================== DATE PICKER ===================== --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#filterTanggal", {
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "d M Y",
        });
    </script>
@endsection
