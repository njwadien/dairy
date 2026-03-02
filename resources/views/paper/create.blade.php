@extends('layouts.app')

@section('title', 'Input Paper')

@section('content')

    {{-- ================= ERROR VALIDATION ================= --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('paper.store') }}" method="POST">
        @csrf

        {{-- ================= DATA PRODUKSI ================= --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Data Produksi</div>
            <div class="card-body row g-3">

                <div class="col-md-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal') }}" class="form-control" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Shift</label>
                    <select name="shift" class="form-control" required>
                        <option value="">-- pilih --</option>
                        @foreach ([1, 2, 3] as $s)
                            <option value="{{ $s }}" {{ old('shift') == $s ? 'selected' : '' }}>
                                {{ $s }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">SKU</label>
                    <select name="sku_id" class="form-control" required>
                        <option value="">-- pilih --</option>
                        @foreach ($skus as $sku)
                            <option value="{{ $sku->id }}" {{ old('sku_id') == $sku->id ? 'selected' : '' }}>
                                {{ $sku->kode }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Line</label>
                    <select name="line" class="form-control" required>
                        <option value="">-- pilih --</option>
                        @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                            <option value="{{ $l }}" {{ old('line') == $l ? 'selected' : '' }}>
                                {{ $l }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Splicing ke</label>
                    <input type="number" name="splicing_ke" value="{{ old('splicing_ke') }}" min="1" max="16"
                        class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Operator</label>
                    <select name="operator_id" class="form-control" required>
                        <option value="">-- pilih --</option>
                        @foreach ($operators as $op)
                            <option value="{{ $op->id }}" {{ old('operator_id') == $op->id ? 'selected' : '' }}>
                                {{ $op->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>

        {{-- ================= DATA PAPER ================= --}}
        <div class="card mb-3">
            <div class="card-header fw-bold">Data Paper Splice</div>
            <div class="card-body row g-3">

                <div class="col-md-3">
                    <label class="form-label">Nama Paper</label>
                    <select name="nama_strip" class="form-control" required>
                        <option value="">-- pilih --</option>
                        @foreach (['TETRA', 'GV', 'LAMIPAK', 'NEWJF'] as $l)
                            <option value="{{ $l }}" {{ old('nama_strip') == $l ? 'selected' : '' }}>
                                {{ $l }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jam Splicing</label>
                    <input type="time" name="jam_splicing" value="{{ old('jam_splicing') }}" class="form-control"
                        required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">No Order</label>
                    <input type="text" name="no_order" value="{{ old('no_order') }}" class="form-control" required>
                </div>



                <div class="col-md-3">
                    <label class="form-label">No Reel</label>
                    <input type="text" name="no_reel" value="{{ old('no_reel') }}" class="form-control" required>
                </div>

                
                <div class="col-md-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" value="{{ old('quantity') }}" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Label Dating</label>
                    <input type="text" name="label_date" value="{{ old('label_date') }}" class="form-control" required>
                </div>

                {{-- 🔥 FIX UTAMA --}}
                <div class="col-md-3">
                    <label class="form-label">Counter Pack</label>
                    <input type="number" name="counter_pack" value="{{ old('counter_pack') }}" class="form-control"
                        required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Keterangan</label>
                    <select name="keterangan" class="form-control" required>
                        <option value="">-- pilih --</option>
                        @foreach (['New', 'Ex'] as $l)
                            <option value="{{ $l }}" {{ old('keterangan') == $l ? 'selected' : '' }}>
                                {{ $l }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>

        {{-- ================= ACTION ================= --}}
        <div class="text-end">
            <a href="{{ route('paper.index') }}" class="btn btn-secondary">Kembali</a>
            <button class="btn btn-primary">
                <i class="ti ti-device-floppy"></i> Simpan
            </button>
        </div>

    </form>
@endsection
