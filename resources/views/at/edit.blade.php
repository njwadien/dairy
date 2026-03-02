@extends('layouts.app')

@section('title', 'Edit AT')

@section('content')
<div class="card">
    <div class="card-body">

        <h5 class="fw-bold mb-4">Edit AT</h5>

        <form method="POST" action="{{ route('at.update', $at->id) }}" id="atForm">
            @csrf
            @method('PUT')

            {{-- ================= HEADER ================= --}}
            <div class="row g-3 mb-4">

                <div class="col-md-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal"
                        class="form-control"
                        value="{{ old('tanggal', $at->tanggal) }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Shift</label>
                    <select name="shift" class="form-control">
                        @for ($i=1;$i<=3;$i++)
                            <option value="{{ $i }}" @selected(old('shift',$at->shift)==$i)>
                                Shift {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">SKU</label>
                    <select name="sku_id" class="form-control">
                        @foreach ($skus as $sku)
                            <option value="{{ $sku->id }}"
                                @selected(old('sku_id',$at->sku_id)==$sku->id)>
                                {{ $sku->kode }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>ALSAFE No</label>
                    <input type="text" name="alsafe_no"
                        class="form-control"
                        value="{{ old('alsafe_no',$at->alsafe_no) }}">
                </div>

                <div class="col-md-3">
                    <label>ALSAFE Pressure</label>
                    <input type="text" name="alsafe_pressure"
                        class="form-control decimal-input"
                        value="{{ old('alsafe_pressure',$at->alsafe_pressure) }}">
                </div>

                <div class="col-md-3">
                    <label>ALSAFE Filter Usage</label>
                    <input type="number" name="alsafe_filter_usage"
                        class="form-control"
                        value="{{ old('alsafe_filter_usage',$at->alsafe_filter_usage) }}">
                </div>

            </div>

            {{-- ================= OPERATOR ================= --}}
            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <label class="form-label">Team Leader</label>
                    <select name="team_leader_id" class="form-control">
                        @foreach ($teamLeaders as $tl)
                            <option value="{{ $tl->id }}"
                                @selected(old('team_leader_id',$at->team_leader_id)==$tl->id)>
                                {{ $tl->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Operator</label>
                    <select name="operator_id" class="form-control">
                        @foreach ($operators as $op)
                            <option value="{{ $op->id }}"
                                @selected(old('operator_id',$at->operator_id)==$op->id)>
                                {{ $op->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Check Ke</label>
                    <input type="number" name="check_ke"
                        class="form-control"
                        value="{{ old('check_ke',$at->check_ke) }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Check Time</label>
                    <input type="time" name="check_time"
                        class="form-control"
                        value="{{ old('check_time',\Carbon\Carbon::parse($at->check_time)->format('H:i')) }}">
                </div>

            </div>


            {{-- ================= PARAMETER ================= --}}
            <div class="card mb-4">
                <div class="card-header fw-bold">
                    Parameter Check
                </div>

                <div class="card-body">
                    <div class="row g-3">

                        {{-- PARAMETER ANGKA --}}
                        @foreach([
                            'tt101'=>'TT101 Prod Inlet',
                            'tt140'=>'TT140 Tank Outlet',
                            'tt150'=>'TT150 Agitator Temp',
                            'tt160'=>'TT160 Steam Barrier',
                            'lt110'=>'LT110 Volume in AT',
                            'pt130'=>'PT130 Filling Pressure',
                            'afm_run'=>'Total Filling Machine Run',
                        ] as $field=>$label)

                            <div class="col-md-3">
                                <label class="form-label">{{ $label }}</label>
                                <input type="text"
                                    name="{{ $field }}"
                                    class="form-control decimal-input"
                                    value="{{ old($field,$at->$field) }}">
                            </div>

                        @endforeach


                        <div class="col-md-3">
                            <label class="form-label">M124 Agitator Run</label>
                            <select name="m124" class="form-control">
                                <option value="">-- pilih --</option>
                                <option value="ON"  {{ old('m124',$at->m124)=='ON'?'selected':'' }}>ON</option>
                                <option value="OFF" {{ old('m124',$at->m124)=='OFF'?'selected':'' }}>OFF</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>


            {{-- ================= ACTION ================= --}}
            <div class="d-flex gap-2">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('at.index') }}" class="btn btn-secondary">Batal</a>
            </div>

        </form>

    </div>
</div>


{{-- ================= SCRIPT FIX DECIMAL ================= --}}
<script>
document.getElementById('atForm').addEventListener('submit', function () {

    document.querySelectorAll('.decimal-input').forEach(function(input) {

        if (input.value) {
            input.value = input.value.replace(',', '.');
        }

    });

});
</script>

@endsection