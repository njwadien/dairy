@extends('layouts.app')

@section('title', 'Edit UHT')

@section('content')

    <div class="card shadow-sm">
        <div class="card-body p-3">

            <form method="POST" action="{{ route('uht.update', $uht->id) }}">
                @csrf
                @method('PUT')

                {{-- ================= HEADER ================= --}}
                <div class="row g-2 mb-3">

                    <div class="col-md-2">
                        <label class="form-label small text-muted">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control form-control-sm"
                            value="{{ old('tanggal', $uht->tanggal) }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-muted">Shift</label>
                        <select name="shift" class="form-select form-select-sm">
                            @for ($i = 1; $i <= 3; $i++)
                                <option value="{{ $i }}" @selected(old('shift', $uht->shift) == $i)>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-muted">SKU</label>
                        <select name="sku_id" class="form-select form-select-sm">
                            @foreach ($skus as $sku)
                                <option value="{{ $sku->id }}" @selected(old('sku_id', $uht->sku_id) == $sku->id)>
                                    {{ $sku->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-muted">Check Ke</label>
                        <input type="number" name="check_ke" class="form-control form-control-sm "
                            value="{{ old('check_ke', $uht->check_ke) }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-muted">Check Time</label>
                        <input type="time" name="check_time" class="form-control form-control-sm"
                            value="{{ old('check_time', \Carbon\Carbon::parse($uht->check_time)->format('H:i')) }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-muted">Team Leader</label>
                        <select name="team_leader_id" class="form-select form-select-sm">
                            @foreach ($teamLeaders as $tl)
                                <option value="{{ $tl->id }}" @selected(old('team_leader_id', $uht->team_leader_id) == $tl->id)>
                                    {{ $tl->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small text-muted">Operator</label>
                        <select name="operator_id" class="form-select form-select-sm">
                            @foreach ($operators as $op)
                                <option value="{{ $op->id }}" @selected(old('operator_id', $uht->operator_id) == $op->id)>
                                    {{ $op->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                {{-- ================= PARAMETER ================= --}}
                <div class="border rounded p-2 mb-3">
                    <div class="fw-semibold small mb-2">Parameter UHT</div>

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
                                    <select name="pwca" class="form-select form-select-sm">

                                        <option value="">-- pilih --</option>

                                        @foreach (['product', 'water', 'caustic', 'acid','rinse','final rinse'] as $opt)
                                            <option value="{{ $opt }}" @selected(old('pwca', $uht->pwca) == $opt)>
                                                {{ ucfirst($opt) }}
                                            </option>
                                        @endforeach

                                    </select>

                                    {{-- ===== PARAMETER NUMERIC ===== --}}
                                @else
                                    <input type="number" step="0.01" name="{{ $field }}"
                                        class="form-control form-control-sm text"
                                        value="{{ old($field, $uht->$field) }}">
                                @endif

                            </div>
                        @endforeach

                    </div>
                </div>

                {{-- ================= ACTION ================= --}}
                <div class="d-flex gap-2">
                    <button class="btn btn-primary btn-sm">
                        Update
                    </button>

                    <a href="{{ route('uht.index') }}" class="btn btn-secondary btn-sm">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

@endsection
