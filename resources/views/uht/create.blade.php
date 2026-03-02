@extends('layouts.app')

@section('title', 'Tambah UHT')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-3">

            <h6 class="fw-bold mb-3">Tambah Data UHT</h6>

            <form method="POST" action="{{ route('uht.store') }}">
                @csrf

                {{-- ================= HEADER ================= --}}
                <div class="row g-2 mb-3">

                    <div class="col-md-2">
                        <label class="form-label small text-muted">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control form-control-sm"
                            value="{{ old('tanggal', now()->toDateString()) }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-muted">Shift</label>
                        <select name="shift" class="form-select form-select-sm">
                            <option value="">-- Pilih --</option>
                            @for ($i = 1; $i <= 3; $i++)
                                <option value="{{ $i }}" @selected(old('shift') == $i)>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-muted">SKU</label>
                        <select name="sku_id" class="form-select form-select-sm">
                            <option value="">-- Pilih --</option>
                            @foreach ($skus as $sku)
                                <option value="{{ $sku->id }}" @selected(old('sku_id') == $sku->id)>
                                    {{ $sku->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-muted">Check Ke</label>
                        <input type="number" name="check_ke" class="form-control form-control-sm "
                            value="{{ old('check_ke', 1) }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-muted">Check Time</label>
                        <input type="time" name="check_time" class="form-control form-control-sm"
                            value="{{ old('check_time', now()->format('H:i')) }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-muted">Team Leader</label>
                        <select name="team_leader_id" id="team_leader" class="form-select form-select-sm">
                            <option value="">-- Pilih TL --</option>
                            @foreach ($teamLeaders as $tl)
                                <option value="{{ $tl->id }}">
                                    {{ $tl->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-muted">Operator</label>
                        <select name="operator_id" id="operator" class="form-select form-select-sm" disabled>
                            <option value="">-- Pilih --</option>
                        </select>
                    </div>

                </div>

                {{-- ================= PARAMETER ================= --}}
                <div class="border rounded p-2 mb-3">
                    <div class="fw-semibold small mb-2">Parameter UHT</div>

                    @php
                        $params = [
                            'ti02' => 'Temp. Inlet Homo TI02',
                            'ti03' => 'Temp Outlet Homo TI03',
                            // 'tt10' => 'TT10',
                            'press_homo' => 'Press Homo (Total)',
                            'flow' => 'Flow Rate',
                            'tc44' => 'Temp. Inlet Steril (TC44)', 
                            'hc' => 'UHT Holding Time (HC)',
                            'tsl42' => 'Temp. Outlet Hold (TSL42)',
                            'f0' => 'F0',
                            'ti06' => 'Temp. Outlet (TI06)',
                            'ti08' => 'Temp. Hot Water (TI08)',
                            'delta_t' => 'ΔT (TC44-T108)',
                            'ps44' => 'PSl44',
                            'ps66' => 'PS66',
                            'pwca' => 'PWCAR',
                        ];
                    @endphp

                    <div class="row g-2">

                        @foreach ($params as $field => $label)
                            <div class="col-md-2 col-4">

                                <label class="form-label small text-muted">
                                    {{ $label }}
                                </label>

                                {{-- ===== ENUM PWCA ===== --}}
                                @if ($field === 'pwca')
                                    <select name="pwca" class="form-select form-select-sm ">

                                        <option value="">-- pilih --</option>

                                        @foreach (['product', 'water', 'caustic', 'acid','rinse','final rinse'] as $opt)
                                            <option value="{{ $opt }}" @selected(old('pwca') == $opt)>
                                                {{ ucfirst($opt) }}
                                            </option>
                                        @endforeach

                                    </select>

                                    {{-- ===== NUMERIC PARAMETER ===== --}}
                                @else
                                    <input type="number" step="0.01" name="{{ $field }}"
                                        class="form-control form-control-sm" value="{{ old($field) }}">
                                @endif

                            </div>
                        @endforeach

                    </div>
                </div>

                {{-- ================= ACTION ================= --}}
                <div class="d-flex gap-2">
                    <button class="btn btn-primary btn-sm">
                        Simpan
                    </button>

                    <a href="{{ route('uht.index') }}" class="btn btn-secondary btn-sm">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const tl = document.getElementById('team_leader');
            const op = document.getElementById('operator');

            tl.addEventListener('change', function() {

                const tlId = this.value;

                op.innerHTML = '<option value="">-- Pilih Operator --</option>';
                op.disabled = true;

                if (!tlId) return;

                fetch(`/operators/by-team-leader/${tlId}`)
                    .then(res => res.json())
                    .then(data => {

                        data.forEach(o => {
                            const option = document.createElement('option');
                            option.value = o.id;
                            option.textContent = o.nama;
                            op.appendChild(option);
                        });

                        op.disabled = false;
                    });
            });

        });
    </script>
@endpush
