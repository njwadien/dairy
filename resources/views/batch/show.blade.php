@extends('layouts.app')

@section('title', 'Detail Batch')

@section('content')
    <div class="card">
        <div class="card-body">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Detail Data Batch</h5>
                <a href="{{ route('batch.index') }}" class="btn btn-secondary">
                    <i class="ti ti-arrow-left"></i> Kembali
                </a>
            </div>

            {{-- ===================== DATA PRODUKSI ===================== --}}
            <div class="card mb-3">
                <div class="card-header fw-bold">Data Produksi</div>

                {{-- 🔑 PAKAI row-cols --}}
                <div class="card-body row row-cols-1 row-cols-md-5 g-3">

                    <div class="col">
                        <label>Tanggal</label>
                        <input class="form-control" value="{{ $batch->tanggal?->format('d-m-Y') }}" readonly>
                    </div>

                    <div class="col">
                        <label>Shift</label>
                        <input class="form-control" value="{{ $batch->shift }}" readonly>
                    </div>

                    <div class="col">
                        <label>SKU</label>
                        <input class="form-control" value="{{ $batch->sku->kode ?? '-' }}" readonly>
                    </div>

                    <div class="col">
                        <label>Line</label>
                        <input class="form-control" value="{{ $batch->line }}" readonly>
                    </div>

                    <div class="col">
                        <label>Check Ke</label>
                        <input class="form-control" value="{{ $batch->check_ke }}" readonly>
                    </div>

                    {{-- ===== BARIS KE-2 ===== --}}

                    <div class="col">
                        <label>Operator</label>
                        <input class="form-control" value="{{ $batch->operator->nama ?? '-' }}" readonly>
                    </div>

                    <div class="col">
                        <label>Batch</label>
                        <input class="form-control" value="{{ $batch->batch }}" readonly>
                    </div>

                    <div class="col">
                        <label>Batch Formula</label>
                        <input class="form-control" value="{{ $batch->batch_formula }}" readonly>
                    </div>

                    <div class="col">
                        <label>Start Batch</label>
                        <input class="form-control"
                            value="{{ $batch->start_batch ? \Carbon\Carbon::parse($batch->start_batch)->format('H:i') : '-' }}"
                            readonly>
                    </div>

                    <div class="col">
                        <label>Finish Batch</label>
                        <input class="form-control"
                            value="{{ $batch->finish_batch ? \Carbon\Carbon::parse($batch->finish_batch)->format('H:i') : '-' }}"
                            readonly>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection