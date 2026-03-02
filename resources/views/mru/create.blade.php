@extends('layouts.app')

@section('title', 'Form MRU')
@section('content')
<div class="card">
        <div class="card-body">
            <h5 class="fw-bold mb-4">Form MRU</h5>

            <form action="" method="post" class="">
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal') }}"
                            class="form-control form-control-sm" required>
                    </div>

                    <div class="col-md-3">
                        <label for="Supplier" class="form-label">Suplier</label>
                        <select name="supplier" id="" class="form-select form-select-sm" required>
                            <option value="">--Pilih Supllier</option>
                            @foreach ($suppliers as $spl)
                                <option value="{{ $spl->id }}" @selected(old('supplier') == $spl->id)>
                                    {{ $spl->kode }} - {{ $spl->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="Temperature FM" class="form-label">Temperature FM <small class="text-muted fs-6">&le; 10 (&deg;C)</small> </label>
                        <input type="number" name="temp_fm" value="{{ old('temp_fm') }}"
                            class="form-control form-control-sm" required>
                    </div>

                    <div class="col-md-3">
                        <label for="Start Time" class="form-label">Start</label>
                        <input type="time" name="start" value="{{ old('start') }}"
                            class="form-control form-control-sm" required>
                    </div>

                    <div class="col-md-3">
                        <label for="Finish Time" class="form-label">Finish</label>
                        <input type="time" name="finish" class="form-control form-control-sm" value="{{ old('finish') }}" id="">
                    </div>

                    <div class="col-md-3">
                    <label for="Flow Transfer" class="form-label">Flow Transfer (L/h) <small class="text-muted fs-6">(14 - 20 L/h)</small> </label>
                    <input type="number" name="flow_transfer" value="{{ old('flow_transfer') }}"
                        class="form-control form-control-sm" required>
                    </div>

                    <div class="col-md-3">
                    <label for="Temp T011" class="form-label">Temp. T011 <small class="text-muted fs-6">&le; 8 (&deg;C)</small> </label>
                    <input type="number" name="temp_t011" value="{{ old('temp_t011') }}"
                        class="form-control form-control-sm" required>
                    </div>

                    <div class="col-md-3">
                    <label for="Total Minute" class="form-label">Total Minute</label>
                    <input type="number" name="total_minute" value="{{ old('total_minute') }}"
                        class="form-control form-control-sm" required>
                    </div>

                    <div class="col-md-3">
                        <label for="Volume Liter" class="form-label">Volume Liter</label>
                        <input type="text" name="vol_liter" class="form-control form-control-sm" value="{{ old('vol_liter') }}" required>
                    </div>

                    <div class="col-md-3">
                        <label for="Volume Kilo" class="form-label">Volume Kilo</label>
                        <input type="text" name="vol_kilo" class="form-control form-control-sm" value="{{ old('vol_kilo') }}" required>
                    </div>

                    <div class="col-md-3">
                        <label for="Thermise To" class="form-label">Thermise to</label>
                        <select name="thermise_to" id="" class="form-select form-select-sm" required>
                            <option value="">--Pilih Thermise--</option>
                            <option value="T031">Thermise T031</option>
                            <option value="T032">Thermise T032</option>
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

                    <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-sm">
                        Simpan
                    </button>
                    <a href="{{ route('at.index') }}" class="btn btn-secondary btn-sm">
                        Batal
                    </a>
                </div>

                </div>
            </form>
        </div>
</div>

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
@endsection
