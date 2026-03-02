@extends('layouts.app')

@section('title', 'Tambah Historical')

@section('content')

    <div class="card">
        <div class="card-body">

            <form method="POST" action="{{ route('historicals.store') }}">
                @csrf

                <div class="row g-3">

                    {{-- TANGGAL --}}
                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal') }}" class="form-control" required>
                    </div>

                    {{-- LBN --}}
                    <div class="col-md-3">
                        <label>LBN</label>
                        <select name="lbn" class="form-control">
                            <option value="">--Pilih--</option>
                            @foreach (['1st Line', '2nd Line'] as $p)
                                <option value="{{ $p }}" @selected(old('lbn') == $p)>
                                    {{ $p }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- SKU --}}
                    <div class="col-md-3">
                        <label>SKU</label>
                        <select name="sku_id" class="form-control">
                            <option value="">--Pilih Sku--</option>
                            @foreach ($skus as $s)
                                <option value="{{ $s->id }}" @selected(old('sku_id') == $s->id)>
                                    {{ $s->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- PAPER --}}
                    <div class="col-md-3">
                        <label>Paper</label>
                        <select name="paper" class="form-control">
                            <option value="">--Pilih Paper--</option>
                            @foreach (['TETRA', 'GV', 'LAMIPAK', 'NEWJF'] as $p)
                                <option value="{{ $p }}" @selected(old('paper') == $p)>
                                    {{ $p }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- SHIFT --}}
                    <div class="col-md-3">
                        <label>Shift</label>
                        <select name="shift" class="form-control">
                            <option value="">--Pilih Shift--</option>
                            @foreach ([1, 2, 3] as $s)
                                <option value="{{ $s }}" @selected(old('shift') == $s)>
                                    {{ $s }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- LINE --}}
                    <div class="col-md-3">
                        <label>Line</label>
                        <select name="line" class="form-control">
                            <option value="">--Pilih Line--</option>
                            @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                                <option value="{{ $l }}" @selected(old('line') == $l)>
                                    {{ $l }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Batch</label>
                        <input type="text" name="batch" class="form-control" required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Batch Formula</label>
                        <input type="text" name="batch_formula" class="form-control" required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Start</label>
                        <input type="time" name="start" class="form-control" required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Finish</label>
                        <input type="time" name="finish" class="form-control" required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Time</label>
                        <input type="time" name="time" class="form-control" required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Menit</label>
                        <input type="integer" name="minute" class="form-control" required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Mesin</label>
                        <input type="text" name="mesin" class="form-control" required>
                    </div>


                    {{-- LOSS GROUP --}}
                    <div class="col-md-3">
                        <label>Loss Group</label>
                        <select name="loss_group" class="form-control">
                            <option value="">--Pilih--</option>
                            <option value="Shutdown Loss">Shutdown Loss</option>
                            <option value="Startup Loss">Startup Loss</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Area</label>
                        <input type="text" name="area" class="form-control" required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Event</label>
                        <input type="text" name="event" class="form-control" required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Komponen</label>
                        <input type="text" name="komponen" class="form-control" required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Action</label>
                        <input type="text" name="action" class="form-control" required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Waste Isi</label>
                        <input type="text" name="waste_isi" class="form-control" required>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Waste Kosong</label>
                        <input type="text" name="waste_kosong" class="form-control" required>
                    </div>

                    <div class="col-lg-3 col-md-6">  
                        <label>Alarm Problem</label>
                        <input type="text" name="alarm_problem" class="form-control" required>
                    </div>

                    {{-- TEAM LEADER --}}
                    <div class="col-md-3">
                        <label>TL</label>
                        <select id="team_leader_id" name="team_leader_id" class="form-control">
                            <option value="">--Pilih Tl--</option>
                            @foreach ($teamLeaders as $tl)
                                <option value="{{ $tl->id }}" @selected(old('team_leader_id') == $tl->id)>
                                    {{ $tl->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- OPERATOR --}}
                    <div class="col-md-3">
                        <label>PIC</label>
                        <select id="operator_id" name="operator_id" class="form-control" disabled>
                            <option value="">--Pilih Operator--</option>
                        </select>
                    </div>

                </div>

                <div class="mt-4">
                    <button class="btn btn-primary">Simpan</button>
                    <a href="{{ route('historicals.index') }}" class="btn btn-secondary">Batal</a>
                </div>

            </form>

        </div>
    </div>

@endsection


{{-- ================= SCRIPT ================= --}}
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const tlSelect = document.getElementById('team_leader_id');
            const operatorSelect = document.getElementById('operator_id');

            tlSelect.addEventListener('change', function() {

                const tlId = this.value;

                operatorSelect.innerHTML =
                    '<option value="">-- Pilih Operator --</option>';
                operatorSelect.disabled = true;

                if (!tlId) return;

                fetch(`/historicals/operators/by-team-leader/${tlId}`)
                    .then(res => {
                        if (!res.ok) throw new Error('Route error');
                        return res.json();
                    })
                    .then(data => {

                        if (!data.length) {
                            operatorSelect.innerHTML =
                                '<option value="">Tidak ada operator</option>';
                            operatorSelect.disabled = true;
                            return;
                        }

                        data.forEach(op => {
                            const option = document.createElement('option');
                            option.value = op.id;
                            option.textContent = op.nama;
                            operatorSelect.appendChild(option);
                        });

                        // 🔥 WAJIB — aktifkan dropdown
                        operatorSelect.disabled = false;
                    })
                    .catchf(err => {
                        console.error(err);
                        operatorSelect.innerHTML =
                            '<option value="">Gagal load operator</option>';
                        operatorSelect.disabled = true;
                    });

            });

        });
    </script>
@endpush
