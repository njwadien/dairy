@extends('layouts.app')

@section('title', 'Edit Paper Splice')

@section('content')

    {{-- ===== ERROR VALIDATION ===== --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan :</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('paper.update', $paper->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- ===================== DATA PRODUKSI ===================== --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Data Produksi</div>
            <div class="card-body row g-3">

                <div class="col-md-3">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control"
                        value="{{ old('tanggal', $paper->tanggal?->format('Y-m-d')) }}" required>
                </div>

                <div class="col-md-2">
                    <label>Shift</label>
                    <select name="shift" class="form-control" required>
                        @foreach ([1, 2, 3] as $s)
                            <option value="{{ $s }}" {{ old('shift', $paper->shift) == $s ? 'selected' : '' }}>
                                {{ $s }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>SKU</label>
                    <select name="sku_id" class="form-control" required>
                        @foreach ($skus as $sku)
                            <option value="{{ $sku->id }}"
                                {{ old('sku_id', $paper->sku_id) == $sku->id ? 'selected' : '' }}>
                                {{ $sku->kode }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Line</label>
                    <select name="line" class="form-control" required>
                        @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                            <option value="{{ $l }}" {{ old('line', $paper->line) == $l ? 'selected' : '' }}>
                                {{ $l }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Splicing Ke</label>
                    <input type="number" name="splicing_ke" class="form-control"
                        value="{{ old('splicing_ke', $paper->splicing_ke) }}" min="1" required>
                </div>

                <div class="col-md-4">
                    <label>Operator</label>
                    <select name="operator_id" class="form-control" required>
                        @foreach ($operators as $operator)
                            <option value="{{ $operator->id }}"
                                {{ old('operator_id', $paper->operator_id) == $operator->id ? 'selected' : '' }}>
                                {{ $operator->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>

        {{-- ===================== DATA PAPER ===================== --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Data Paper Splice</div>
            <div class="card-body row g-3">

                <div class="col-md-2">
                    <label>Nama Strip</label>
                    <select name="nama_strip" class="form-control" required>
                        @foreach (['TETRA', 'GV', 'LAMIPAK', 'NEWJF'] as $l)
                            <option value="{{ $l }}"
                                {{ old('nama_strip', $paper->nama_strip) == $l ? 'selected' : '' }}>
                                {{ $l }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Jam Splicing</label>
                    <input type="time" name="jam_splicing" class="form-control"
                        value="{{ old('jam_splicing', $paper->jam_splicing ? substr($paper->jam_splicing, 0, 5) : '') }}">
                </div>

                <div class="col-md-2">
                    <label>No Order</label>
                    <input type="text" name="no_order" class="form-control"
                        value="{{ old('no_order', $paper->no_order) }}" required>
                </div>

                <div class="col-md-2">
                    <label>No Reel</label>
                    <input type="text" name="no_reel" class="form-control" value="{{ old('no_reel', $paper->no_reel) }}"
                        required>
                </div>

                <div class="col-md-2">
                    <label>Label Date</label>
                    <input type="text" name="label_date" class="form-control"
                        value="{{ old('label_date', $paper->label_date) }}">
                </div>

                {{-- 🔥 FIX INTEGER --}}
                <div class="col-md-2">
                    <label>Quantity</label>
                    <input type="number" name="quantity" class="form-control"
                        value="{{ old('quantity', $paper->quantity) }}" required>
                </div>

                {{-- 🔥 FIX INTEGER --}}
                <div class="col-md-2">
                    <label>Counter Pack</label>
                    <input type="number" name="counter_pack" class="form-control"
                        value="{{ old('counter_pack', $paper->counter_pack) }}" required>
                </div>

                <div class="col-md-2">
                    <label>Keterangan</label>
                    <select name="keterangan" class="form-control" required>
                        @foreach (['New', 'Ex'] as $l)
                            <option value="{{ $l }}"
                                {{ old('keterangan', $paper->keterangan) == $l ? 'selected' : '' }}>
                                {{ $l }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>

        {{-- ===================== ACTION ===================== --}}
        <div class="text-end">
            <a href="{{ route('paper.index') }}" class="btn btn-secondary">
                Kembali
            </a>
            <button type="submit" class="btn btn-primary">
                Update
            </button>
        </div>

    </form>
@endsection
