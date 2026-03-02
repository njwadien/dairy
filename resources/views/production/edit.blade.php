@extends('layouts.app')

@section('title', 'Edit Production')

@section('content')
    <div class="card">
        <div class="card-body">

            <h5 class="fw-bold mb-4">Edit Production</h5>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('production.update', $production->id) }}">
                @csrf
                @method('PUT')

                {{-- ================= HEADER ================= --}}
                <div class="row g-3 mb-4">

                    <div class="col-md-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                            value="{{ old('tanggal', $production->tanggal) }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Shift</label>
                        <select name="shift" class="form-control" required>
                            @for ($i = 1; $i <= 3; $i++)
                                <option value="{{ $i }}"
                                    {{ old('shift', $production->shift) == $i ? 'selected' : '' }}>
                                    Shift {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">SKU</label>
                        <select name="sku_id" class="form-control" required>
                            @foreach ($skus as $sku)
                                <option value="{{ $sku->id }}"
                                    {{ old('sku_id', $production->sku_id) == $sku->id ? 'selected' : '' }}>
                                    {{ $sku->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Operator</label>
                        <select name="operator_id" class="form-control" required>
                            @foreach ($operators as $op)
                                <option value="{{ $op->id }}"
                                    {{ old('operator_id', $production->operator_id) == $op->id ? 'selected' : '' }}>
                                    {{ $op->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                {{-- ================= BATCH & TIME ================= --}}
                <div class="row g-3 mb-4">

                    <div class="col-md-3">
                        <label class="form-label">Batch</label>
                        <input type="text" name="batch" class="form-control"
                            value="{{ old('batch', $production->batch) }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Batch Code</label>
                        <input type="text" name="batch_code" class="form-control"
                            value="{{ old('batch_code', $production->batch_code) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Start</label>
                        <input type="time" name="start" class="form-control"
                            value="{{ old('start', $production->start) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Finish</label>
                        <input type="time" name="finish" class="form-control"
                            value="{{ old('finish', $production->finish) }}">
                    </div>

                </div>

                {{-- ================= ACTION ================= --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('production.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>
@endsection
