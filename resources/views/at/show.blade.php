@extends('layouts.app')

@section('title', 'Detail AT')

@section('content')

    @php
        function smartNumber($value)
        {
            if ($value === null || $value === '') {
                return '-';
            }

            return rtrim(rtrim($value, '0'), '.');
        }
    @endphp

    <div class="card">
        <div class="card-body">

            <h5 class="fw-bold mb-4">Detail AT</h5>

            <div class="row g-3 mb-4">

                <div class="col-md-3">
                    <label>Kode Gabung</label>
                    <input class="form-control form-control-sm" value="{{ $at->kode_gabung }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Kode Gabung 2</label>
                    <input class="form-control form-control-sm" value="{{ $at->kode_gabung_2 }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>SKU</label>
                    <input class="form-control form-control-sm" value="{{ $at->sku->kode ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Team Leader</label>
                    <input class="form-control form-control-sm" value="{{ $at->teamLeader->nama ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Operator</label>
                    <input class="form-control form-control-sm" value="{{ $at->operator->nama ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Tanggal</label>
                    <input class="form-control form-control-sm"
                        value="{{ \Carbon\Carbon::parse($at->tanggal)->format('d-m-Y') }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Shift</label>
                    <input class="form-control form-control-sm" value="{{ $at->shift }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Check Ke</label>
                    <input class="form-control form-control-sm" value="{{ $at->check_ke }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Jam Check</label>
                    <input class="form-control form-control-sm" value="{{ $at->check_time }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Alsafe No</label>
                    <input class="form-control form-control-sm" value="{{ $at->alsafe_no }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Alsafe Pressure</label>
                    <input class="form-control form-control-sm" value="{{ smartNumber($at->alsafe_pressure) }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>TT101</label>
                    <input class="form-control form-control-sm" value="{{ smartNumber($at->tt101) }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>TT140</label>
                    <input class="form-control form-control-sm" value="{{ smartNumber($at->tt140) }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>TT150</label>
                    <input class="form-control form-control-sm" value="{{ smartNumber($at->tt150) }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>TT160</label>
                    <input class="form-control form-control-sm" value="{{ smartNumber($at->tt160) }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>LT110</label>
                    <input class="form-control form-control-sm" value="{{ smartNumber($at->lt110) }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>PT130</label>
                    <input class="form-control form-control-sm" value="{{ smartNumber($at->pt130) }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>M124</label>
                    <input class="form-control form-control-sm" value="{{ smartNumber($at->m124) }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Total Filling Machine Run</label>
                    <input class="form-control form-control-sm" value="{{ smartNumber($at->afm_run) }}" readonly>
                </div>

            </div>

            <a href="{{ route('at.index') }}" class="btn btn-secondary btn-sm">
                Kembali
            </a>

        </div>
    </div>

@endsection
