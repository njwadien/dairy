@extends('layouts.app')

@section('title', 'Detail Running Hour')

@section('content')
    <div class="card">
        <div class="card-body">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Detail Running Hour</h5>
                <a href="{{ route('runhour.index') }}" class="btn btn-secondary">
                    <i class="ti ti-arrow-left"></i> Kembali
                </a>
            </div>

            {{-- ===================== DATA PRODUKSI ===================== --}}
            <div class="card mb-3">
                <div class="card-header fw-bold">Data Paper Splice</div>

                {{-- 🔑 PAKAI row-cols --}}
                <div class="card-body row row-cols-1 row-cols-md-5 g-3">

                    <div class="col">
                        <label>Tanggal</label>
                        <input class="form-control" value="{{ $runhour->tanggal?->format('d-m-Y') }}" readonly>
                    </div>

                    <div class="col">
                        <label>Shift</label>
                        <input class="form-control" value="{{ $runhour->shift }}" readonly>
                    </div>

                    <div class="col">
                        <label>SKU</label>
                        <input class="form-control" value="{{ $runhour->sku->kode ?? '-' }}" readonly>
                    </div>

                    <div class="col">
                        <label>Line</label>
                        <input class="form-control" value="{{ $runhour->line }}" readonly>
                    </div>

                    {{-- ===== BARIS KE-2 ===== --}}

                    <div class="col">
                        <label>Operator</label>
                        <input class="form-control" value="{{ $runhour->operator->nama ?? '-' }}" readonly>
                    </div>

                    <div class="col">
                        <label>Hour Start</label>
                        <input class="form-control" value="{{ $runhour->hour_start }}" readonly>
                    </div>

                    <div class="col">
                        <label>Hour Stop</label>
                        <input class="form-control" value="{{ $runhour->hour_stop }}" readonly>
                    </div>

                    <div class="col">
                        <label>Total Hour</label>
                        <input class="form-control" value="{{ $runhour->total_hour }}" readonly>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
