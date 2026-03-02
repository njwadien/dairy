@extends('layouts.app')

@section('title', 'Edit Preheating')

@section('content')
    <form action="{{ route('preheating.update', $preheating->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- ===================== DATA PRODUKSI ===================== --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Data Produksi</div>
            <div class="card-body row g-3">

                <div class="col-md-3">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control"
                        value="{{ $preheating->tanggal?->format('Y-m-d') }}" required>
                </div>

                <div class="col-md-2">
                    <label>Shift</label>
                    <select name="shift" class="form-control" required>
                        @foreach ([1, 2, 3] as $s)
                            <option value="{{ $s }}" {{ $preheating->shift == $s ? 'selected' : '' }}>
                                {{ $s }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>SKU</label>
                    <select name="sku_id" class="form-control" required>
                        @foreach ($skus as $sku)
                            <option value="{{ $sku->id }}" {{ $preheating->sku_id == $sku->id ? 'selected' : '' }}>
                                {{ $sku->kode }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Line</label>
                    <select name="line" class="form-control" required>
                        @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                            <option value="{{ $l }}" {{ $preheating->line == $l ? 'selected' : '' }}>
                                {{ $l }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Jam Ke</label>
                    <input type="number" name="jam_ke" class="form-control" value="{{ $preheating->jam_ke }}"
                        min="1" required>
                </div>

                <div class="col-md-4">
                    <label>Operator</label>
                    <select name="operator_id" class="form-control" required>
                        @foreach ($operators as $operator)
                            <option value="{{ $operator->id }}"
                                {{ $preheating->operator_id == $operator->id ? 'selected' : '' }}>
                                {{ $operator->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>

        {{-- ===================== preheating ===================== --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">preheating</div>
            <div class="card-body row g-3">

                <div class="col-md-3">
                    <label>Preheating</label>
                    <input type="time" name="preheating" class="form-control"
                        value="{{ $preheating->preheating ? substr($preheating->preheating, 0, 5) : '' }}">
                </div>

                <div class="col-md-3">
                    <label>Tube Sealing</label>
                    <input type="time" name="tube_sealing" class="form-control"
                        value="{{ $preheating->tube_sealing ? substr($preheating->tube_sealing, 0, 5) : '' }}">
                </div>

                <div class="col-md-3">
                    <label>Spraying</label>
                    <input type="time" name="spraying" class="form-control"
                        value="{{ $preheating->spraying ? substr($preheating->spraying, 0, 5) : '' }}">
                </div>

                <div class="col-md-3">
                    <label>Drying</label>
                    <input type="time" name="drying" class="form-control"
                        value="{{ $preheating->drying ? substr($preheating->drying, 0, 5) : '' }}">
                </div>

                <div class="col-md-3">
                    <label>Start Mesin</label>
                    <input type="time" name="start_mesin" class="form-control"
                        value="{{ $preheating->start_mesin ? substr($preheating->start_mesin, 0, 5) : '' }}">
                </div>

                <div class="col-md-2">
                    <label>Temp. Prester</label>
                    <input type="text" name="temp_prester" class="form-control"
                        value="{{ $preheating->temp_prester }}"required>
                </div>

                <div class="col-md-2">
                    <label>Temp. Prester</label>
                    <input type="text" name="temp_prester" class="form-control"
                        value="{{ $preheating->temp_prester }}"required>
                </div>
                <div class="col-md-2">
                    <label>Temp. Steam Bar</label>
                    <input type="text" name="temp_steam_bar" class="form-control"
                        value="{{ $preheating->temp_steam_bar }}"required>
                </div>

            </div>
        </div>

        {{-- ===================== ACTION ===================== --}}
        <div class="text-end">
            <a href="{{ route('preheating.index') }}" class="btn btn-secondary">
                Kembali
            </a>
            <button type="submit" class="btn btn-primary">
                Update
            </button>
        </div>
    </form>
    @endsection
