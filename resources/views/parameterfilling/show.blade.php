@extends('layouts.app')

@section('title', 'Detail Parameter Filling')

@section('content')
    @php
        $paramLabels = [
            'temperature_ls' => 'Temperature LS',
            'temperature_sa' => 'Temperature SA',
            'aseptic_chamber' => 'Aseptic Chamber',
            'air_knife' => 'Air Knife',
            'steam_barrier' => 'Steam Barrier',
            'peroxide_bath' => 'Peroxide Bath',
            'peroxide_tank' => 'Peroxide Tank',
            'pack_top' => 'Temp. Pack Top',
            'pack_bottom' => 'Temp. Pack Bottom',
            'air_superheater' => 'Air Superheater',
            'conc_peroxide' => 'Conc Peroxide (H2O2)',
            'cooling_jaw_r' => 'Cooling Jaw (R)',
            'cooling_jaw_l' => 'Cooling Jaw (L)',
            'ls_pressure' => 'LS Pressure',
            'jaws_pressure' => 'Jaws Pressure',
            'cutting_pressure' => 'Cutting Pressure',
            'vol_pack_kiri' => 'Vol. Pack Kiri',
            'vol_pack_kanan' => 'Vol. Pack Kanan',
            'vol_rata_rata' => 'Vol. Rata-rata',
        ];

        function fmt($v)
        {
            if ($v === null || $v === '') {
                return '-';
            }

            return is_numeric($v) ? rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.') : $v;
        }

        function standarText($field, $line, $paramLabels)
        {
            if (!isset($paramLabels[$field])) {
                return null;
            }

            $parameter = \App\Models\Parameter::where('label', $paramLabels[$field])->first();
            if (!$parameter) {
                return null;
            }

            $std = \App\Models\ParameterStandard::where('parameter_id', $parameter->id)
                ->where(function ($q) use ($line) {
                    $q->where('line', $line)->orWhereNull('line');
                })
                ->orderByRaw('line IS NULL') 
                ->first();

            if (!$std) {
                return null;
            }

            return $std->display_standard ?? '-';
        }
    @endphp

    <div class="card">
        <div class="card-body">

            {{-- ================= HEADER ================= --}}
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Detail Parameter Filling</h6>
                <a href="{{ route('parameterfilling.index') }}" class="btn btn-secondary btn-sm">
                    <i class="ti ti-arrow-left"></i> Kembali
                </a>
            </div>

            {{-- ================= DATA PRODUKSI ================= --}}
            <div class="card mb-2">
                <div class="card-header fw-bold py-1">Data Produksi</div>
                <div class="card-body row g-2">

                    <div class="col-md-2">
                        <label class="form-label mb-1">Tanggal</label>
                        <input class="form-control form-control-sm"
                            value="{{ \Carbon\Carbon::parse($data->tanggal)->format('d-m-Y') }}" readonly>
                    </div>

                    <div class="col-md-1">
                        <label class="form-label mb-1">Shift</label>
                        <input class="form-control form-control-sm" value="{{ $data->shift }}" readonly>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label mb-1">SKU</label>
                        <input class="form-control form-control-sm" value="{{ $data->sku->kode ?? '-' }}" readonly>
                    </div>

                    <div class="col-md-1">
                        <label class="form-label mb-1">Line</label>
                        <input class="form-control form-control-sm" value="{{ $data->line }}" readonly>
                    </div>

                    <div class="col-md-1">
                        <label class="form-label mb-1">Check</label>
                        <input class="form-control form-control-sm" value="{{ $data->check_ke }}" readonly>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label mb-1">Operator</label>
                        <input class="form-control form-control-sm" value="{{ $data->operator->nama ?? '-' }}" readonly>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label mb-1">Jam</label>
                        <input class="form-control form-control-sm" value="{{ $data->jam_check }}" readonly>
                    </div>

                    <div class="col-md-1">
                        <label class="form-label mb-1">Tank No</label>
                        <input class="form-control form-control-sm" value="{{ $data->tank_no ?? '-' }}" readonly>
                    </div>
                </div>
            </div>

            {{-- ===================== PARAMETER SUHU ===================== --}}
            <div class="card mb-2">
                <div class="card-header fw-bold py-1">Parameter Suhu (°C)</div>

                <div class="card-body form-grid-7-6">
                    @foreach ($paramLabels as $field => $label)
                        @php
                            $parameter = \App\Models\Parameter::where('label', $label)->first();

                            $stdValue = '-';

                            if ($parameter) {
                                $std = \App\Models\ParameterStandard::where('parameter_id', $parameter->id)
                                    ->where(function ($q) use ($data) {
                                        $q->where('line', $data->line)->orWhereNull('line');
                                    })
                                    ->orderByRaw('line IS NULL') // prioritaskan line spesifik
                                    ->first();

                                $stdValue = $std->display_standard ?? '-';
                            }
                        @endphp

                        <div class="form-group">
                            <label>{{ $label }}</label>

                            <div class="text-muted small mb-1 std-text">
                                Standar: {{ $stdValue }}
                            </div>

                            <input class="form-control" value="{{ $data->$field ?? '-' }}" readonly>
                        </div>
                    @endforeach

                    {{-- CHECKLIST VALVE --}}
                    <div class="form-group">
                        <label>Cek Kebocoran Valve</label>
                        <div class="text-muted small mb-1 std-text">Standar: OK</div>
                        <input
                            class="form-control {{ $data->cek_kebocoran_valve === 'OK' ? 'border-success text-success' : 'border-danger text-danger' }}"
                            value="{{ $data->cek_kebocoran_valve ?? '-' }}" readonly>
                    </div>

                    {{-- CHECKLIST ASEPTIC --}}
                    <div class="form-group">
                        <label>Cek Aseptic Chamber</label>
                        <div class="text-muted small mb-1 std-text">Standar: OK</div>
                        <input
                            class="form-control {{ $data->cek_area_aseptic_chamber === 'OK' ? 'border-success text-success' : 'border-danger text-danger' }}"
                            value="{{ $data->cek_area_aseptic_chamber ?? '-' }}" readonly>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
