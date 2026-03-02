@extends('layouts.app')

@section('title', 'Detail Historical')

@section('content')

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="row g-3">

                {{-- ================= BASIC ================= --}}

                <div class="col-md-3">
                    <label>Tanggal</label>
                    <input class="form-control" value="{{ $historical->tanggal }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>LBN</label>
                    <input class="form-control" value="{{ $historical->lbn ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>SKU</label>
                    <input class="form-control" value="{{ $historical->sku?->kode ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Paper</label>
                    <input class="form-control" value="{{ $historical->paper ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Shift</label>
                    <input class="form-control" value="{{ $historical->shift ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Line</label>
                    <input class="form-control" value="{{ $historical->line ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Batch</label>
                    <input class="form-control" value="{{ $historical->batch ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Batch Formula</label>
                    <input class="form-control" value="{{ $historical->batch_formula ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Start</label>
                    <input class="form-control" value="{{ $historical->start ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Finish</label>
                    <input class="form-control" value="{{ $historical->finish ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Time</label>
                    <input class="form-control" value="{{ $historical->time ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Menit</label>
                    <input class="form-control" value="{{ $historical->minute ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Mesin</label>
                    <input class="form-control" value="{{ $historical->mesin ?? '-' }}" readonly>
                </div>

                {{-- ================= LOSS ================= --}}

                <div class="col-md-3">
                    <label>Loss Group</label>
                    <input class="form-control" value="{{ $historical->loss_group ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Area</label>
                    <input class="form-control" value="{{ $historical->area ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Event</label>
                    <input class="form-control" value="{{ $historical->event ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Komponen</label>
                    <input class="form-control" value="{{ $historical->komponen ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Action</label>
                    <input class="form-control" value="{{ $historical->action ?? '-' }}" readonly>
                </div>

                {{-- ================= WASTE ================= --}}

                <div class="col-md-3">
                    <label>Waste Isi</label>
                    <input class="form-control" value="{{ $historical->waste_isi ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>Waste Kosong</label>
                    <input class="form-control" value="{{ $historical->waste_kosong ?? '-' }}" readonly>
                </div>

                {{-- ================= TEAM ================= --}}

                <div class="col-md-3">
                    <label>Team Leader</label>
                    <input class="form-control" value="{{ $historical->teamLeader?->nama ?? '-' }}" readonly>
                </div>

                <div class="col-md-3">
                    <label>PIC</label>
                    <input class="form-control" value="{{ $historical->operator?->nama ?? '-' }}" readonly>
                </div>

                {{-- ================= ALARM ================= --}}

                <div class="col-md-6">
                    <label>Alarm / Problem</label>
                    <textarea class="form-control" rows="1" readonly>
{{ $historical->alarm_problem ?? '-' }}
</textarea>
                </div>

            </div>

            <div class="mt-4">
                <a href="{{ route('historicals.index') }}" class="btn btn-secondary btn-sm">
                    Kembali
                </a>
            </div>

        </div>
    </div>

@endsection
