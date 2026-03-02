@extends('layouts.app')

@section('title', 'Tambah End Production')

@section('content')

    <div class="card shadow-sm">
        <div class="card-body">

            <h5 class="fw-bold mb-4">Tambah End Production</h5>

            <form method="POST" action="{{ route('endprod.store') }}">
                @csrf

                {{-- ================= HEADER ================= --}}
                <div class="row g-3 mb-3">

                    <div class="col-md-2">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Shift</label>
                        <select name="shift" class="form-select">
                            <option value="1">Shift 1</option>
                            <option value="2">Shift 2</option>
                            <option value="3">Shift 3</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">SKU</label>
                        <select name="sku_id" class="form-select">
                            @foreach ($skus as $sku)
                                <option value="{{ $sku->id }}">
                                    {{ $sku->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Operator</label>
                        <select name="operator_id" class="form-select">
                            @foreach ($operators as $op)
                                <option value="{{ $op->id }}">
                                    {{ $op->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Start CIP</label>
                        <input type="time" name="start_cip" class="form-control">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Finish CIP</label>
                        <input type="time" name="finish_cip" class="form-control">
                    </div>

                </div>
                <hr>

                {{-- ================= CLEANING CHECKLIST ================= --}}
                <h6 class="fw-bold mb-3">Cleaning Checklist</h6>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center">

                        <thead class="table-light">
                            <tr>
                                <th class="text-start">Item Check</th>
                                <th style="width:180px;">Status</th>
                                <th class="text-start">Item Check</th>
                                <th style="width:180px;">Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td class="text-start">TA FLEX</td>
                                <td>
                                    <div class="form-check d-flex justify-content-center">
                                        <input type="checkbox" name="ta_flex_area" class="form-check-input me-2">
                                        <label class="form-check-label text-success fw-semibold">
                                            OK / Sesuai Standard
                                        </label>
                                    </div>
                                </td>

                                <td class="text-start">TPOP</td>
                                <td>
                                    <div class="form-check d-flex justify-content-center">
                                        <input type="checkbox" name="tpop" class="form-check-input me-2">
                                        <label class="form-check-label text-success fw-semibold">
                                            OK / Sesuai Standard
                                        </label>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td class="text-start">Homogenizer</td>
                                <td>
                                    <div class="form-check d-flex justify-content-center">
                                        <input type="checkbox" name="homogenizer" class="form-check-input me-2">
                                        <label class="form-check-label text-success fw-semibold">
                                            OK / Sesuai Standard
                                        </label>
                                    </div>
                                </td>

                                <td class="text-start">Balance Tank</td>
                                <td>
                                    <div class="form-check d-flex justify-content-center">
                                        <input type="checkbox" name="balance_tank" class="form-check-input me-2">
                                        <label class="form-check-label text-success fw-semibold">
                                            OK / Sesuai Standard
                                        </label>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td class="text-start">Modul</td>
                                <td>
                                    <div class="form-check d-flex justify-content-center">
                                        <input type="checkbox" name="modul" class="form-check-input me-2">
                                        <label class="form-check-label text-success fw-semibold">
                                            OK / Sesuai Standard
                                        </label>
                                    </div>
                                </td>

                                <td class="text-start">Floor</td>
                                <td>
                                    <div class="form-check d-flex justify-content-center">
                                        <input type="checkbox" name="floor" class="form-check-input me-2">
                                        <label class="form-check-label text-success fw-semibold">
                                            OK / Sesuai Standard
                                        </label>
                                    </div>
                                </td>
                            </tr>

                        </tbody>

                    </table>
                </div>

                {{-- ================= ACTION ================= --}}
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-success">
                        <i class="ti ti-check"></i> Simpan Checklist
                    </button>

                    <a href="{{ route('endprod.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

@endsection
