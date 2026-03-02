@extends('layouts.app')

@section('title', 'Input Parameter Filling')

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

        function standarText($field, $line, $paramLabels)
        {
            if (!isset($paramLabels[$field])) {
                return '-';
            }

            $parameter = \App\Models\Parameter::where('label', $paramLabels[$field])->first();
            if (!$parameter) {
                return '-';
            }

            $standard = \App\Models\ParameterStandard::forLine($parameter->id, $line);
            return $standard ? $standard->display_standard : '-';
        }
    @endphp

    @php
        $standardsJs = $standards
            ->map(function ($s) {
                return [
                    'parameter' => $s->parameter->label,
                    'line' => $s->line,
                    'value' => $s->display_standard,
                ];
            })
            ->values();
    @endphp

    <script>
        window.parameterStandards = @json($standardsJs);
    </script>


    <form action="{{ route('parameterfilling.store') }}" method="POST" class="form-compact form-narrow">
        @csrf

        {{-- ===================== DATA PRODUKSI ===================== --}}
        <div class="card mb-2">
            <div class="card-header fw-bold py-1">Data Produksi</div>
            <div class="card-body row g-2">

                <div class="col-md-2">
                    <label class="form-label mb-1">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control form-control-sm" required>
                </div>

                <div class="col-md-1">
                    <label class="form-label mb-1">Shift</label>
                    <select name="shift" class="form-control form-control-sm" required>
                        <option value="">-</option>
                        <option>1</option>
                        <option>2</option>
                        <option>3</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label mb-1">SKU</label>
                    <select name="sku_id" class="form-control form-control-sm" required>
                        <option value="">-</option>
                        @foreach ($skus as $sku)
                            <option value="{{ $sku->id }}">{{ $sku->kode }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-1">
                    <label class="form-label mb-1">Line</label>
                    <select name="line" class="form-control form-control-sm" required>
                        <option value="">-</option>
                        <option>A</option>
                        <option>B</option>
                        <option>C</option>
                        <option>D</option>
                        <option>E</option>
                        <option>F</option>
                    </select>
                </div>

                <div class="col-md-1">
                    <label class="form-label mb-1">Check</label>
                    <input type="number" name="check_ke" class="form-control form-control-sm" min="1" max="16"
                        required>
                </div>

                <div class="col-md-2">
                    <label class="form-label mb-1">Operator</label>
                    <select name="operator_id" class="form-control form-control-sm" required>
                        <option value="">-</option>
                        @foreach ($operators as $operator)
                            <option value="{{ $operator->id }}">{{ $operator->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label mb-1">Jam</label>
                    <input type="time" name="jam_check" class="form-control form-control-sm" required>
                </div>

                <div class="col-md-1">
                    <label class="form-label mb-1">Tank No</label>
                    <input type="text" name="tank_no" class="form-control form-control-sm" value="{{ old('tank_no') }}">
                </div>

            </div>
        </div>

        {{-- ===================== PARAMETER SUHU ===================== --}}
        <div class="card mb-2">
            <div class="card-header fw-bold py-1">Parameter Suhu (°C)</div>

            <div class="card-body form-grid-7-6">
                @foreach ($paramLabels as $field => $label)
                    <div class="form-group">
                        <label>{{ $label }}</label>

                        <div class="std-text" data-parameter="{{ $label }}">
                            Standar: {{ standarText($field, old('line', 'A'), $paramLabels) }}
                        </div>

                        <input type="number" step="0.01" name="{{ $field }}" class="form-control">
                    </div>
                @endforeach

                {{-- CHECKLIST VALVE --}}
                <div class="form-group">
                    <label>Cek Kebocoran Valve</label>
                    <div class="std-text">Standar: OK</div>
                    <select name="cek_kebocoran_valve" class="form-control">
                        <option value="">-- pilih --</option>
                        <option value="OK">OK</option>
                        <option value="NOT OK">NOT OK</option>
                    </select>
                </div>

                {{-- CHECKLIST ASEPTIC --}}
                <div class="form-group">
                    <label>Cek Aseptic Chamber</label>
                    <div class="std-text">Standar: OK</div>
                    <select name="cek_area_aseptic_chamber" class="form-control">
                        <option value="">-- pilih --</option>
                        <option value="OK">OK</option>
                        <option value="NOT OK">NOT OK</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- ===================== ACTION ===================== --}}
        <div class="text-end">
            <a href="{{ route('parameterfilling.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">
                <i class="ti ti-device-floppy"></i> Simpan
            </button>
        </div>
    </form>

    {{-- ===================== JS AUTO UPDATE STANDAR PER LINE ===================== --}}
    <script>
        const lineSelect = document.querySelector('select[name="line"]');
        const standardEls = document.querySelectorAll('[data-parameter]');

        function updateStandards(line) {
            if (!line) return;

            standardEls.forEach(el => {
                const label = el.dataset.parameter;

                let found = window.parameterStandards.find(s =>
                    s.parameter === label && s.line === line
                );

                if (!found) {
                    found = window.parameterStandards.find(s =>
                        s.parameter === label && s.line === null
                    );
                }

                el.innerHTML = 'Standar: ' + (found ? found.value : '-');
            });
        }

        updateStandards(lineSelect.value || 'A');

        lineSelect.addEventListener('change', e => {
            updateStandards(e.target.value);
        });
    </script>
@endsection
