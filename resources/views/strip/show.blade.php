@extends('layouts.app')

@section('title', content: 'Detail Strip Splice')

@section('content')
    <div class="card">
        <div class="card-body">

            {{-- ===================== DATA PRODUKSI ===================== --}}
            <div class="card mb-3">
                {{-- 🔑 PAKAI row-cols --}}
                <div class="card-body row row-cols-1 row-cols-md-5 g-3">

                    <div class="col">
                        <label>Tanggal</label>
                        <input class="form-control" value="{{ $strip->tanggal?->format('d-m-Y') }}" readonly>
                    </div>

                    <div class="col">
                        <label>Shift</label>
                        <input class="form-control" value="{{ $strip->shift }}" readonly>
                    </div>

                    <div class="col">
                        <label>SKU</label>
                        <input class="form-control" value="{{ $strip->sku->kode ?? '-' }}" readonly>
                    </div>

                    <div class="col">
                        <label>Line</label>
                        <input class="form-control" value="{{ $strip->line }}" readonly>
                    </div>

                    <div class="col">
                        <label>Splicing Ke</label>
                        <input class="form-control" value="{{ $strip->splicing_ke }}" readonly>
                    </div>

                    {{-- ===== BARIS KE-2 ===== --}}

                    <div class="col">
                        <label>Operator</label>
                        <input class="form-control" value="{{ $strip->operator->nama ?? '-' }}" readonly>
                    </div>

                    <div class="col">
                        <label>Nama Strip</label>
                        <input class="form-control" value="{{ $strip->nama_strip }}" readonly>
                    </div>

                    <div class="col">
                        <label>Jam Splicing</label>
                        <input class="form-control"
                            value="{{ $strip->jam_splicing ? substr($strip->jam_splicing, 0, 5) : '-' }}" readonly>
                    </div>

                    <div class="col">
                        <label>No Order</label>
                        <input class="form-control" value="{{ $strip->no_order }}" readonly>
                    </div>
                    <div class="col">
                        <label>No Reel</label>
                        <input class="form-control" value="{{ $strip->no_reel }}" readonly>
                    </div>
                    <div class="col">
                        <label>Keterangan</label>
                        <input class="form-control" value="{{ $strip->keterangan }}" readonly>
                    </div>
                </div>
            </div>
            <div class="text-start mt-3">
                <a href="{{ route('paper.index') }}" class="btn btn-secondary">
                    <i class="ti ti-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
@endsection
