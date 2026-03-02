@extends('layouts.app')

@section('title', 'Detail Finish Good')

@section('content')
    <div class="card">
        <div class="card-body">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Detail Finish Good</h5>

                <a href="{{ route('fg.index') }}" class="btn btn-secondary btn-sm">
                    <i class="ti ti-arrow-left"></i> Kembali
                </a>
            </div>

            {{-- ================= INFO FORM ================= --}}
            <div class="card mb-3">
                <div class="card-header fw-bold">Informasi Produksi</div>
                <div class="card-body row g-3">

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Produksi</label>
                        <input class="form-control"
                            value="{{ \Carbon\Carbon::parse($header->tanggal_produksi)->format('d-m-Y') }}" readonly>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Shift</label>
                        <input class="form-control" value="{{ $header->shift }}" readonly>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">No Dokumen</label>
                        <input class="form-control" value="{{ $header->no_dokumen }}" readonly>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Serah Terima</label>
                        <input class="form-control"
                            value="{{ \Carbon\Carbon::parse($header->tanggal_serah_terima)->format('d-m-Y') }}" readonly>
                    </div>

                </div>
            </div>

            {{-- ================= DATA PALET ================= --}}
            @foreach ($rows as $line => $items)
                <div class="card mb-4">
                    <div class="card-header fw-bold">
                        Line {{ $line }}
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>No Palet</th>
                                    <th>Jam Awal</th>
                                    <th>Jam Akhir</th>
                                    <th>Qty</th>
                                    <th>Kode Batch</th>
                                    <th>Tempat Penyimpanan</th>

                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($items as $item)
                                    <tr>
                                        <td>{{ $item->no_palet ?? '-' }}</td>
                                        <td>{{ $item->jam_awal_palet ?? '-' }}</td>
                                        <td>{{ $item->jam_akhir_palet ?? '-' }}</td>
                                        <td>{{ $item->qty ?? '-' }}</td>
                                        <td>{{ $item->kode_batch ?? '-' }}</td>
                                        <td>{{ $item->tempat_penyimpanan ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-muted">
                                            Belum ada data palet
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
@endsection
