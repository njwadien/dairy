@extends('layouts.app')

@section('title', 'Detail UHT')

@section('content')

    <div class="card shadow-sm">
        <div class="card-body p-3">
            {{-- ================= HEADER ================= --}}
            <div class="row g-2 mb-3">

                <div class="col-md-2">
                    <label class="form-label small text-muted">Tanggal</label>
                    <input type="text" class="form-control form-control-sm" value="{{ $uht->tanggal }}" readonly>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">Shift</label>
                    <input type="text" class="form-control form-control-sm" value="{{ $uht->shift }}" readonly>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">SKU</label>
                    <input type="text" class="form-control form-control-sm" value="{{ $uht->sku?->kode ?? '-' }}"
                        readonly>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">Check</label>
                    <input type="text" class="form-control form-control-sm" value="{{ $uht->check_ke }}" readonly>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">Check Time</label>
                    <input type="time" class="form-control form-control-sm" value="{{ $uht->check_time ?? '-' }}"
                        readonly>
                </div>
            </div>


            {{-- ================= TEAM & TIME ================= --}}
            <div class="row g-2 mb-3">

                <div class="col-md-2">
                    <label class="form-label small text-muted">Team Leader</label>
                    <input type="text" class="form-control form-control-sm" value="{{ $uht->teamLeader?->nama ?? '-' }}"
                        readonly>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">Operator</label>
                    <input type="text" class="form-control form-control-sm" value="{{ $uht->operator?->nama ?? '-' }}"
                        readonly>
                </div>
              
            </div>


            {{-- ================= PARAMETER ================= --}}
            <div class="border rounded p-2 mb-3">
                <div class="fw-semibold small mb-2">
                    Parameter UHT
                </div>

                @php
                    $params = [
                        'ti02' => 'TI02',
                        'ti03' => 'TI03',
                        'tt10' => 'TT10',
                        'press_homo' => 'PH',
                        'flow' => 'Flow',
                        'tc44' => 'TC44',
                        'hc' => 'HC',
                        'tsl42' => 'TSL42',
                        'f0' => 'F0',
                        'ti06' => 'TI06',
                        'ti08' => 'TI08',
                        'delta_t' => 'ΔT',
                        'ps44' => 'PS44',
                        'ps66' => 'PS66',
                        'pwca' => 'pwca',
                    ];
                @endphp

                <div class="row g-2">

                    @foreach ($params as $field => $label)
                        <div class="col-md-2 col-4">
                            <label class="form-label small text-muted">
                                {{ $label }}
                            </label>

                            <input type="text" class="form-control form-control-sm text-center"
                                value="{{ $uht->$field }}" readonly>
                        </div>
                    @endforeach

                </div>
            </div>


            {{-- ================= ACTION ================= --}}
            <div class="d-flex gap-2">
                <a href="{{ route('uht.index') }}" class="btn btn-secondary btn-sm">
                    Kembali
                </a>

                <a href="{{ route('uht.edit', $uht->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>
            </div>

        </div>
    </div>

@endsection
