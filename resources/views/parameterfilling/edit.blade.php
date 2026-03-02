@extends('layouts.app')

@section('title', 'Edit Parameter Filling')

@section('content')
    <form action="{{ route('parameterfilling.update', $parameterfilling->id) }}" method="POST"
        class="form-compact form-narrow">
        @csrf
        @method('PUT')

        {{-- ===================== DATA PRODUKSI ===================== --}}
        <div class="card mb-2">
            <div class="card-header fw-bold py-1">Data Produksi</div>
            <div class="card-body row g-2">

                <div class="col-md-2">
                    <label class="form-label mb-1">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control form-control-sm"
                        value="{{ $parameterfilling->tanggal }}" required>
                </div>

                <div class="col-md-1">
                    <label class="form-label mb-1">Shift</label>
                    <select name="shift" class="form-control form-control-sm" required>
                        @foreach ([1, 2, 3] as $s)
                            <option value="{{ $s }}" {{ $parameterfilling->shift == $s ? 'selected' : '' }}>
                                {{ $s }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label mb-1">SKU</label>
                    <select name="sku_id" class="form-control form-control-sm" required>
                        @foreach ($skus as $sku)
                            <option value="{{ $sku->id }}"
                                {{ $parameterfilling->sku_id == $sku->id ? 'selected' : '' }}>
                                {{ $sku->kode }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-1">
                    <label class="form-label mb-1">Line</label>
                    <select name="line" class="form-control form-control-sm" required>
                        @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $line)
                            <option value="{{ $line }}" {{ $parameterfilling->line == $line ? 'selected' : '' }}>
                                {{ $line }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-1">
                    <label class="form-label mb-1">Check</label>
                    <input type="number" name="check_ke" class="form-control form-control-sm" min="1" max="16"
                        value="{{ $parameterfilling->check_ke }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label mb-1">Operator</label>
                    <select name="operator_id" class="form-control form-control-sm" required>
                        @foreach ($operators as $operator)
                            <option value="{{ $operator->id }}"
                                {{ $parameterfilling->operator_id == $operator->id ? 'selected' : '' }}>
                                {{ $operator->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label mb-1">Jam</label>
                    <input type="time" name="jam_check" class="form-control form-control-sm"
                        value="{{ $parameterfilling->jam_check }}" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label mb-1">Tank No</label>
                    <input type="text" name="tank_no" class="form-control form-control-sm"
                        value="{{ old('tank_no', $parameterfilling->tank_no) }}">
                </div>

            </div>
        </div>

        {{-- ===================== PARAMETER SUHU (7–6) ===================== --}}
        <div class="card mb-2">
            <div class="card-header fw-bold py-1">Parameter Suhu (°C)</div>

            <div class="card-body form-grid-7-6">

                @foreach ([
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
        ] as $field => $label)
                    <div class="form-group">
                        <label>{{ $label }}</label>
                        <input type="number" step="0.01" name="{{ $field }}" class="form-control"
                            value="{{ is_numeric($parameterfilling->$field)
                                ? rtrim(rtrim(number_format($parameterfilling->$field, 2, '.', ''), '0'), '.')
                                : $parameterfilling->$field }}">
                    </div>
                @endforeach

            </div>
        </div>

        {{-- ===================== PRESSURE & VOLUME ===================== --}}
        <div class="card mb-2">
            <div class="card-header fw-bold py-1">Pressure & Volume</div>
            <div class="card-body row g-2">

                @foreach ([
            'ls_pressure' => 'LS Press',
            'jaws_pressure' => 'Jaws Press',
            'cutting_pressure' => 'Cutting',
            'vol_pack_kiri' => 'Vol Kiri',
            'vol_pack_kanan' => 'Vol Kanan',
            'vol_rata_rata' => 'Vol Avg',
        ] as $field => $label)
                    <div class="col-md-2">
                        <label>{{ $label }}</label>
                        <input type="number" step="0.01" name="{{ $field }}"
                            class="form-control form-control-sm" value="{{ $parameterfilling->$field }}">
                    </div>
                @endforeach

            </div>
        </div>

        {{-- ===================== CHECKLIST ===================== --}}
        <div class="card mb-2">
            <div class="card-header fw-bold py-1">Pengecekan</div>
            <div class="card-body row g-2">

                <div class="col-md-4">
                    <label>Check Kebocoran Valve</label>
                    <select name="cek_kebocoran_valve" class="form-control form-control-sm">
                        <option value="">-</option>
                        <option value="OK" {{ $parameterfilling->cek_kebocoran_valve === 'OK' ? 'selected' : '' }}>
                            OK
                        </option>
                        <option value="NOT OK" {{ $parameterfilling->cek_kebocoran_valve === 'NOT OK' ? 'selected' : '' }}>
                            NOT OK
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label>Area Aseptic Chamber</label>
                    <select name="cek_area_aseptic_chamber" class="form-control form-control-sm">
                        <option value="">-</option>
                        <option value="OK"
                            {{ $parameterfilling->cek_area_aseptic_chamber === 'OK' ? 'selected' : '' }}>
                            OK
                        </option>
                        <option value="NOT OK"
                            {{ $parameterfilling->cek_area_aseptic_chamber === 'NOT OK' ? 'selected' : '' }}>
                            NOT OK
                        </option>
                    </select>
                </div>

            </div>
        </div>

        {{-- ===================== ACTION ===================== --}}
        <div class="text-end">
            <a href="{{ route('parameterfilling.index') }}" class="btn btn-secondary btn-sm">
                Kembali
            </a>
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="ti ti-device-floppy"></i> Update
            </button>
        </div>

    </form>
@endsection
