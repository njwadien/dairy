@extends('layouts.app')

@section('title', 'Edit Historical')

@section('content')

    <div class="card">
        <div class="card-body">

            <form method="POST" action="{{ route('historicals.update', $historical->id) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- ================= BASIC ================= --}}

                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', $historical->tanggal) }}"
                            class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label>LBN</label>
                        <select name="lbn" class="form-control">
                            <option value="">--Pilih--</option>
                            @foreach (['1st Line', '2nd Line'] as $p)
                                <option value="{{ $p }}" @selected(old('lbn', $historical->lbn) == $p)>
                                    {{ $p }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>SKU</label>
                        <select name="sku_id" class="form-control">
                            <option value="">--Pilih SKU--</option>
                            @foreach ($skus as $s)
                                <option value="{{ $s->id }}" @selected(old('sku_id', $historical->sku_id) == $s->id)>
                                    {{ $s->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Paper</label>
                        <select name="paper" class="form-control">
                            <option value="">--Pilih--</option>
                            @foreach (['TETRA', 'GV', 'LAMIPAK', 'NEWJF'] as $p)
                                <option value="{{ $p }}" @selected(old('paper', $historical->paper) == $p)>
                                    {{ $p }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Shift</label>
                        <select name="shift" class="form-control">
                            @foreach ([1, 2, 3] as $s)
                                <option value="{{ $s }}" @selected(old('shift', $historical->shift) == $s)>
                                    {{ $s }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Line</label>
                        <select name="line" class="form-control">
                            @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                                <option value="{{ $l }}" @selected(old('line', $historical->line) == $l)>
                                    {{ $l }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Batch</label>
                        <input type="text" name="batch" value="{{ old('batch', $historical->batch) }}"
                            class="form-control">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Batch Formula</label>
                        <input type="text" name="batch_formula"
                            value="{{ old('batch_formula', $historical->batch_formula) }}" class="form-control">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Start</label>
                        <input type="time" name="start" value="{{ old('start', $historical->start) }}"
                            class="form-control">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Finish</label>
                        <input type="time" name="finish" value="{{ old('finish', $historical->finish) }}"
                            class="form-control">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Time</label>
                        <input type="time" name="time" value="{{ old('time', $historical->time) }}"
                            class="form-control">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Menit</label>
                        <input type="number" name="minute" value="{{ old('minute', $historical->minute) }}"
                            class="form-control">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Mesin</label>
                        <input type="text" name="mesin" value="{{ old('mesin', $historical->mesin) }}"
                            class="form-control">
                    </div>

                    {{-- ================= LOSS ================= --}}

                    <div class="col-md-3">
                        <label>Loss Group</label>
                        <select name="loss_group" class="form-control">
                            <option value="">--Pilih--</option>
                            <option value="Shutdown Loss" @selected(old('loss_group', $historical->loss_group) == 'Shutdown Loss')>
                                Shutdown Loss
                            </option>
                            <option value="Startup Loss" @selected(old('loss_group', $historical->loss_group) == 'Startup Loss')>
                                Startup Loss
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Area</label>
                        <input type="text" name="area" value="{{ old('area', $historical->area) }}"
                            class="form-control">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Event</label>
                        <input type="text" name="event" value="{{ old('event', $historical->event) }}"
                            class="form-control">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Komponen</label>
                        <input type="text" name="komponen" value="{{ old('komponen', $historical->komponen) }}"
                            class="form-control">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Action</label>
                        <input type="text" name="action" value="{{ old('action', $historical->action) }}"
                            class="form-control">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Waste Isi</label>
                        <input type="text" name="waste_isi" value="{{ old('waste_isi', $historical->waste_isi) }}"
                            class="form-control">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Waste Kosong</label>
                        <input type="text" name="waste_kosong"
                            value="{{ old('waste_kosong', $historical->waste_kosong) }}" class="form-control">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label>Alarm Problem</label>
                        <input type="text" name="alarm_problem"
                            value="{{ old('alarm_problem', $historical->alarm_problem) }}" class="form-control">
                    </div>

                    {{-- ================= TEAM ================= --}}

                    <div class="col-md-3">
                        <label>TL</label>
                        <select id="team_leader_id" name="team_leader_id" class="form-control">
                            <option value="">--Pilih TL--</option>
                            @foreach ($teamLeaders as $tl)
                                <option value="{{ $tl->id }}" @selected(old('team_leader_id', $historical->team_leader_id) == $tl->id)>
                                    {{ $tl->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>PIC</label>
                        <select id="operator_id" name="operator_id" class="form-control">
                            <option value="">--Pilih Operator--</option>
                            @foreach ($operators as $op)
                                <option value="{{ $op->id }}" @selected(old('operator_id', $historical->operator_id) == $op->id)>
                                    {{ $op->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-success">Update</button>
                    <a href="{{ route('historicals.index') }}" class="btn btn-secondary">Batal</a>
                </div>

            </form>

        </div>
    </div>

@endsection
