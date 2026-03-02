@extends('layouts.app')

@section('title', 'Edit Production UHT')

@section('content')

<div class="card shadow-sm">
    <div class="card-body">

        <h5 class="fw-bold mb-4">Edit Production UHT</h5>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form method="POST" action="{{ route('prod-uht.update', $prodUht->id) }}">
            @csrf
            @method('PUT')

            {{-- ================= HEADER ================= --}}
            <div class="row g-3 mb-4">

                <div class="col-md-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date"
                        name="tanggal"
                        class="form-control form-control-sm"
                        value="{{ old('tanggal', $prodUht->tanggal) }}"
                        required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Shift</label>
                    <select name="shift"
                        class="form-select form-select-sm"
                        required>
                        @for($i=1;$i<=3;$i++)
                            <option value="{{ $i }}"
                                {{ old('shift',$prodUht->shift)==$i ? 'selected' : '' }}>
                                Shift {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">SKU</label>
                    <select name="sku_id"
                        class="form-select form-select-sm"
                        required>
                        @foreach($skus as $sku)
                            <option value="{{ $sku->id }}"
                                {{ old('sku_id',$prodUht->sku_id)==$sku->id ? 'selected' : '' }}>
                                {{ $sku->kode }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Operator</label>
                    <select name="operator_id"
                        class="form-select form-select-sm"
                        required>
                        @foreach($operators as $op)
                            <option value="{{ $op->id }}"
                                {{ old('operator_id',$prodUht->operator_id)==$op->id ? 'selected' : '' }}>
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
                    <input type="text"
                        name="batch"
                        class="form-control form-control-sm"
                        value="{{ old('batch', $prodUht->batch) }}"
                        required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Batch Code</label>
                    <input type="text"
                        name="batch_code"
                        class="form-control form-control-sm"
                        value="{{ old('batch_code', $prodUht->batch_code) }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Start</label>
                    <input type="time"
                        name="start"
                        class="form-control form-control-sm"
                        value="{{ old('start', $prodUht->start) }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Finish</label>
                    <input type="time"
                        name="finish"
                        class="form-control form-control-sm"
                        value="{{ old('finish', $prodUht->finish) }}">
                </div>

            </div>


            {{-- ================= STATUS ================= --}}
            <div class="mb-4">
                <strong>Status :</strong>

                @if ($prodUht->finish)
                    <span class="badge bg-success">Selesai</span>
                @else
                    <span class="badge bg-warning text-dark">
                        Sedang Berjalan
                    </span>
                @endif
            </div>


            {{-- ================= ACTION ================= --}}
            <div class="d-flex gap-2">

                <button type="submit"
                    class="btn btn-primary btn-sm">
                    Update
                </button>

                <a href="{{ route('prod-uht.index') }}"
                   class="btn btn-secondary btn-sm">
                    Batal
                </a>

            </div>

        </form>

    </div>
</div>

@endsection
