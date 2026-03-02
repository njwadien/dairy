@extends('layouts.app')

@section('title', 'Edit Serah Terima Aimed Sample Finish Good')

@section('content')

    <div class="card">
        <div class="card-body">

            {{-- ================= ALERT SUCCESS ================= --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- ================= ALERT ERROR ================= --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('aimed.update', $aimed->id) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-2">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                            value="{{ old('tanggal', $aimed->tanggal->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-2">
                        <label>Shift</label>
                        <select name="shift" class="form-control">
                            @for ($i = 1; $i <= 3; $i++)
                                <option value="{{ $i }}" {{ old('shift', $aimed->shift) == $i ? 'selected' : '' }}>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>Line</label>
                        <select name="line" class="form-control">
                            @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                                <option value="{{ $l }}" {{ old('line', $aimed->line) == $l ? 'selected' : '' }}>
                                    {{ $l }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>SKU</label>
                        <select name="sku_id" class="form-control" required>
                            @foreach ($skus as $sku)
                                <option value="{{ $sku->id }}"
                                    {{ old('sku_id', $aimed->sku_id) == $sku->id ? 'selected' : '' }}>
                                    {{ $sku->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Batch</label>
                        <input type="text" name="batch" class="form-control" value="{{ old('batch', $aimed->batch) }}">
                    </div>

                    <div class="col-md-4">
                        <label>Jumlah Aimed</label>
                        <input type="number" name="jumlah_aimed" class="form-control"
                            value="{{ old('jumlah_aimed', $aimed->jumlah_aimed) }}">
                    </div>

                    <div class="col-md-4">
                        <label>Jumlah Rilis</label>
                        <input type="number" name="jumlah_rilis" class="form-control"
                            value="{{ old('jumlah_rilis', $aimed->jumlah_rilis) }}">
                    </div>

                    <div class="col-md-4">
                        <label>Jumlah Reject</label>
                        <input type="number" name="jumlah_reject" class="form-control"
                            value="{{ old('jumlah_reject', $aimed->jumlah_reject) }}">
                    </div>

                </div>

                <div class="mt-4">
                    <button class="btn btn-primary">Update</button>
                    <a href="{{ route('aimed.index') }}" class="btn btn-secondary">Kembali</a>
                </div>

            </form>
        </div>
    </div>

@endsection
