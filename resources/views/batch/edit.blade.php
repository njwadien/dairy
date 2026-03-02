@extends('layouts.app')

@section('title', 'Edit Batch')

@section('content')
    <form action="{{ route('batch.update', $batch->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- ===================== DATA PRODUKSI ===================== --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Data Produksi</div>
            <div class="card-body row g-3">

                <div class="col-md-3">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ $batch->tanggal?->format('Y-m-d') }}"
                        required>
                </div>

                <div class="col-md-2">
                    <label>Shift</label>
                    <select name="shift" class="form-control" required>
                        @foreach ([1, 2, 3] as $s)
                            <option value="{{ $s }}" {{ $batch->shift == $s ? 'selected' : '' }}>
                                {{ $s }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>SKU</label>
                    <select name="sku_id" class="form-control" required>
                        @foreach ($skus as $sku)
                            <option value="{{ $sku->id }}" {{ $batch->sku_id == $sku->id ? 'selected' : '' }}>
                                {{ $sku->kode }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Line</label>
                    <select name="line" class="form-control" required>
                        @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                            <option value="{{ $l }}" {{ $batch->line == $l ? 'selected' : '' }}>
                                {{ $l }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Check Ke</label>
                    <input type="number" name="check_ke" class="form-control" value="{{ $batch->check_ke }}"
                        min="1" required>
                </div>

                <div class="col-md-3">
                    <label>Operator</label>
                    <select name="operator_id" class="form-control" required>
                        @foreach ($operators as $operator)
                            <option value="{{ $operator->id }}"
                                {{ $batch->operator_id == $operator->id ? 'selected' : '' }}>
                                {{ $operator->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>

        {{-- ===================== BATCH ===================== --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Batch</div>
            <div class="card-body row g-3">

                <div class="col-md-4">
                    <label>Batch</label>
                    <input type="text" name="batch" class="form-control" value="{{ $batch->batch }}" required>
                </div>

                <div class="col-md-4">
                    <label>Batch Formula</label>
                    <input type="text" name="batch_formula" class="form-control" value="{{ $batch->batch_formula }}"
                        maxlength="10" required>
                </div>

                <div class="col-md-2">
                    <label>Start Batch</label>
                    <input type="time" name="start_batch" class="form-control" value="{{ $batch->start_batch }}">
                </div>

                <div class="col-md-2">
                    <label>Finish Batch</label>
                    <input type="time" name="finish_batch" class="form-control" value="{{ $batch->finish_batch }}">
                </div>

            </div>
        </div>

        {{-- ===================== ACTION ===================== --}}
        <div class="text-end">
            <a href="{{ route('batch.index') }}" class="btn btn-secondary">
                Kembali
            </a>
            <button type="submit" class="btn btn-primary">
                Update
            </button>
        </div>
    </form>
@endsection
