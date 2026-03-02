@extends('layouts.app')

@section('title', 'Tambah AT')

@section('content')
    <div class="card">
        <div class="card-body">

            <h5 class="fw-bold mb-4">Tambah AT</h5>

            <form method="POST" action="{{ route('at.store') }}">
                @csrf

                {{-- ================= INFO UTAMA ================= --}}
                <div class="row g-3 mb-4">

                    <div class="col-md-3">
                        <label class="form-label">SKU</label>
                        <select name="sku_id" class="form-select form-select-sm" required>
                            <option value="">Pilih SKU</option>
                            @foreach ($skus as $sku)
                                <option value="{{ $sku->id }}" @selected(old('sku_id') == $sku->id)>
                                    {{ $sku->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <div class="col-md-3">
                        <label class="form-label">Team Leader</label>
                        <select id="team_leader_id" name="team_leader_id" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Team Leader --</option>
                            @foreach ($teamLeaders as $tl)
                                <option value="{{ $tl->id }}" @selected(old('team_leader_id') == $tl->id)>
                                    {{ $tl->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Operator</label>
                        <select id="operator_id" name="operator_id" class="form-select form-select-sm" required disabled>
                            <option value="">-- Pilih Operator --</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal') }}"
                            class="form-control form-control-sm" required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Shift</label>
                        <select name="shift" class="form-select form-select-sm" required>
                            <option value="">-- Pilih --</option>
                            @for ($i = 1; $i <= 3; $i++)
                                <option value="{{ $i }}" @selected(old('shift') == $i)>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Check Ke</label>
                        <input type="number" name="check_ke" value="{{ old('check_ke') }}"
                            class="form-control form-control-sm" required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Jam Check</label>
                        <input type="time" name="check_time" value="{{ old('check_time') }}"
                            class="form-control form-control-sm" required>
                    </div>

                    {{-- ALSAFE --}}
                    <div class="col-md-3">
                        <label class="form-label">ALSAFE No</label>
                        <input type="text" name="alsafe_no" value="{{ old('alsafe_no') }}"
                            class="form-control form-control-sm">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">ALSAFE Pressure (bar)</label>
                        <input type="text" name="alsafe_pressure" value="{{ old('alsafe_pressure') }}"
                            class="form-control form-control-sm" placeholder="contoh: 10 atau 10.5">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">ALSAFE Filter Usage</label>
                        <input type="number" name="alsafe_filter_usage" value="{{ old('alsafe_filter_usage') }}"
                            class="form-control form-control-sm">
                    </div>
                </div>


                {{-- ================= PARAMETER ================= --}}
                <hr>
                <h6 class="fw-bold mb-3">Parameter</h6>

                <div class="row g-3 mb-4">

                    {{-- PARAMETER ANGKA --}}
                    @foreach (['tt101', 'tt140', 'tt150', 'tt160', 'lt110', 'pt130', 'afm_run'] as $p)
                        <div class="col-md-3">
                            <label class="form-label">{{ strtoupper($p) }}</label>
                            <input type="text" name="{{ $p }}" value="{{ old($p) }}"
                                class="form-control form-control-sm" placeholder="angka / decimal">
                        </div>
                    @endforeach


                    {{-- 🔥 M124 ON OFF --}}
                    <div class="col-md-3">
                        <label class="form-label">M124 (Agitator Run)</label>
                        <select name="m124" class="form-select form-select-sm">
                            <option value="">-- pilih --</option>
                            <option value="ON" {{ old('m124') == 'ON' ? 'selected' : '' }}>ON</option>
                            <option value="OFF" {{ old('m124') == 'OFF' ? 'selected' : '' }}>OFF</option>
                        </select>
                    </div>

                </div>


                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        Simpan
                    </button>
                    <a href="{{ route('at.index') }}" class="btn btn-secondary btn-sm">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>
@endsection

{{-- ================= SCRIPT ================= --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const tlSelect = document.getElementById('team_leader_id');
        const operatorSelect = document.getElementById('operator_id');
        const form = document.querySelector('form');

        tlSelect.addEventListener('change', function() {

            const tlId = this.value;

            operatorSelect.innerHTML =
                '<option value="">-- Pilih Operator --</option>';
            operatorSelect.disabled = true;

            if (!tlId) return;

            fetch(`/operators/by-team-leader/${tlId}`)
                .then(res => res.json())
                .then(data => {

                    if (!data.length) {
                        operatorSelect.innerHTML =
                            '<option value="">Tidak ada operator</option>';
                        return;
                    }

                    data.forEach(op => {
                        const option = document.createElement('option');
                        option.value = op.id;
                        option.textContent = op.nama;
                        operatorSelect.appendChild(option);
                    });

                    operatorSelect.disabled = false;
                });
        });

        form.addEventListener('submit', function() {
            operatorSelect.disabled = false;
        });

    });
</script>
