@extends('layouts.app')

@section('title', 'Detail Preheating')

@section('content')
    <div class="card">
        <div class="card-body">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Detail Data Preheating</h5>
                <a href="{{ route('preheating.index') }}" class="btn btn-secondary">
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
                        <input class="form-control" value="{{ $preheating->tanggal?->format('d-m-Y') }}" readonly>
                    </div>

                    <div class="col">
                        <label>Shift</label>
                        <input class="form-control" value="{{ $preheating->shift }}" readonly>
                    </div>

                    <div class="col">
                        <label>SKU</label>
                        <input class="form-control" value="{{ $preheating->sku->kode ?? '-' }}" readonly>
                    </div>

                    <div class="col">
                        <label>Line</label>
                        <input class="form-control" value="{{ $preheating->line }}" readonly>
                    </div>

                    <div class="col">
                        <label>Jam Ke</label>
                        <input class="form-control" value="{{ $preheating->jam_ke }}" readonly>
                    </div>

                    {{-- ===== BARIS KE-2 ===== --}}

                    <div class="col">
                        <label>Operator</label>
                        <input class="form-control" value="{{ $preheating->operator->nama ?? '-' }}" readonly>
                    </div>

                    <div class="col">
                        <label>Preheating</label>
                        <input class="form-control"
                            value="{{ $preheating->preheating ? substr($preheating->preheating, 0, 5) : '-' }}"
                            readonly>
                    </div>

                    <div class="col">
                        <label>Tube Sealing</label>
                        <input class="form-control"
                            value="{{ $preheating->tube_sealing ? substr($preheating->tube_sealing, 0, 5) : '-' }}"
                            readonly>
                    </div>

                    <div class="col">
                        <label>Spraying</label>
                        <input class="form-control"
                            value="{{ $preheating->spraying ? substr($preheating->spraying, 0, 5) : '-' }}" readonly>
                    </div>

                    <div class="col">
                        <label>Drying</label>
                        <input class="form-control"
                            value="{{ $preheating->drying ? substr($preheating->drying, 0, 5) : '-' }}" readonly>
                    </div>

                    <div class="col">
                        <label>Start Mesin</label>
                        <input class="form-control"
                            value="{{ $preheating->start_mesin ? substr($preheating->start_mesin, 0, 5) : '-' }}"
                            readonly>
                    </div>

                    <div class="col">
                        <label>Temp. Prester</label>
                        <input class="form-control" value="{{ $preheating->temp_prester }}" readonly>
                    </div>

                    <div class="col">
                        <label>Temp. Steam Bar</label>
                        <input class="form-control" value="{{ $preheating->temp_steam_bar }}" readonly>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
