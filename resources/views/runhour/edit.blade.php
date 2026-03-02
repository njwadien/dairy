@extends('layouts.app')

@section('title', 'Edit Running Hour')

@section('content')
    <form action="{{ route('runhour.update', $runhour->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- ===================== DATA PRODUKSI ===================== --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Data Produksi</div>
            <div class="card-body row g-3">

                <div class="col-md-3">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ $runhour->tanggal?->format('Y-m-d') }}"
                        required>
                </div>

                <div class="col-md-2">
                    <label>Shift</label>
                    <select name="shift" class="form-control" required>
                        @foreach ([1, 2, 3] as $s)
                            <option value="{{ $s }}" {{ $runhour->shift == $s ? 'selected' : '' }}>
                                {{ $s }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label>SKU</label>
                    <select name="sku_id" class="form-control" required>
                        @foreach ($skus as $sku)
                            <option value="{{ $sku->id }}" {{ $runhour->sku_id == $sku->id ? 'selected' : '' }}>
                                {{ $sku->kode }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Line</label>
                    <select name="line" class="form-control" required>
                        @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                            <option value="{{ $l }}" {{ $runhour->line == $l ? 'selected' : '' }}>
                                {{ $l }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Operator</label>
                    <select name="operator_id" class="form-control" required>
                        @foreach ($operators as $operator)
                            <option value="{{ $operator->id }}"
                                {{ $runhour->operator_id == $operator->id ? 'selected' : '' }}>
                                {{ $operator->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>

        {{-- ===================== Runhour ===================== --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Data Running Hour</div>
            <div class="card-body row g-3">

                <div class="col-md-2">
                    <label>Hour Start</label>
                    <input type="number" step="0.01" name="hour_start" class="form-control"
                        value="{{ $runhour->hour_start }}"required>
                </div>
                <div class="col-md-2">
                    <label>Hour Stop</label>
                    <input type="number" step="0.01" name="hour_stop" class="form-control"
                    value="{{ $runhour->hour_stop }}"required>
                </div>
                <div class="col-md-2">
                    <label>Total Hour</label>
                    <input type="text" name="total_hour" class="form-control" value="{{ $runhour->total_hour }}"required>
                </div>
            </div>
        </div>

        {{-- ===================== ACTION ===================== --}}
        <div class="text-end">
            <a href="{{ route('runhour.index') }}" class="btn btn-secondary">
                Kembali
            </a>
            <button type="submit" class="btn btn-primary">
                Update
            </button>
        </div>
    </form>
@endsection
