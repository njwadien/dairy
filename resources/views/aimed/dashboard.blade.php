@extends('layouts.app')

@section('title', 'Dashboard Aimed')

@section('content')

    <style>
        /* ================= BASE ================= */
        body {
            background: #f8fafc;
            font-family: 'Inter', sans-serif;
        }

        .main-wrapper {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .04);
            padding: 24px;
            border: 1px solid #e2e8f0;
        }

        .aimed-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        /* ================= LINE HEADER ================= */
        .line-title {
            font-weight: 700;
            font-size: 13px;
            padding: 14px !important;
            text-align: center;
            letter-spacing: .8px;
            text-transform: uppercase;
            box-shadow: inset 0 -1px 0 rgba(255, 255, 255, .15);
        }

        /* ===== SOFT INDUSTRIAL COLORS ===== */

        .grad-a {
            background: #d5e1e8 !important;
            color: #334155 !important;
        }

        .grad-b {
            background: #d5e1e8 !important;
            color: #334155 !important;
        }

        .grad-c {
            background: #d5e1e8 !important;
            color: #334155 !important;
        }

        .grad-d {
            background: #d5e1e8 !important;
            color: #334155 !important;
            font-weight: 800;
        }

        .grad-e {
            background: #d5e1e8 !important;
            color: #334155 !important;
            font-weight: 800;
        }

        .grad-f {
            background: #d5e1e8 !important;
            color: #334155 !important;
            font-weight: 800;
        }

        /* ================= SUB HEADER ================= */
        .sub-header th {
            background: #f8fafc !important;
            color: #475569 !important;
            font-size: 11px;
            font-weight: 600;
            padding: 10px 6px !important;
            border-bottom: 2px solid #edf2f7 !important;
            text-transform: uppercase;
        }

        /* ================= TABLE BODY ================= */
        .aimed-table td {
            font-size: 13px;
            padding: 10px 8px !important;
            background: #fff;
            border-bottom: 1px solid #f1f5f9 !important;
            text-align: center;
        }

        .sep {
            border-right: 1px solid #e5e7eb !important;
        }

        /* ================= TOTAL ROW ================= */
        .row-total td {
            background: #f8fafc !important;
            font-weight: 800;
            color: #475569;
            border-top: 2px solid #e2e8f0 !important;
        }

           /* ================= FILTER ================= */
        .filter-card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
        }
    </style>

    {{-- ================= FILTER ================= --}}
    <div class="filter-card shadow-sm">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="small fw-bold text-muted mb-1 d-block">Tanggal Produksi</label>
                <input type="date" name="tanggal" value="{{ request('tanggal', now()->toDateString()) }}"
                    class="form-control border-light shadow-sm">
            </div>
            <div class="col-md-2">
                <label class="small fw-bold text-muted mb-1 d-block">Shift</label>
                <select name="shift" class="form-select border-light shadow-sm">
                    <option value="">Semua</option>
                    @for ($i = 1; $i <= 3; $i++)
                        <option value="{{ $i }}" {{ request('shift') == $i ? 'selected' : '' }}>Shift
                            {{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4">
                <label class="small fw-bold text-muted mb-1 d-block">SKU</label>
                <select name="sku_id" class="form-select border-light shadow-sm">
                    <option value="">Semua SKU</option>
                    @foreach ($skus as $sku)
                        <option value="{{ $sku->id }}" {{ request('sku_id') == $sku->id ? 'selected' : '' }}>
                            {{ $sku->kode }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-dark w-100 fw-bold py-2 shadow-sm" style="background: #14438B; border:none;">
                    <i class="ti ti-search"></i> Cari
                </button>
            </div>
        </form>
    </div>

    {{-- ================= TABLE AREA ================= --}}
    <div class="main-wrapper">
        <div class="table-responsive">
            <table class="table aimed-table">
                <thead>
                    <tr>
                        @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                            <th colspan="4" class="line-title grad-{{ strtolower($l) }} {{ $l != 'F' ? 'sep' : '' }}">
                                Line {{ $l }}
                            </th>
                        @endforeach
                    </tr>
                    <tr class="sub-header">
                        @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                            <th>Batch</th>
                            <th>Aimed</th>
                            <th>Rilis</th>
                            <th class="{{ $l != 'F' ? 'sep' : '' }}">Reject</th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @php
                        $lineKeys = ['A', 'B', 'C', 'D', 'E', 'F'];
                        $lines = [];
                        foreach ($lineKeys as $l) {
                            $lines[$l] = $aimeds->where('line', $l)->values();
                        }
                        $maxRow = collect($lines)->map(fn($v) => $v->count())->max();
                        $maxRow = $maxRow > 0 ? $maxRow : 1;
                    @endphp

                    @for ($i = 0; $i < $maxRow; $i++)
                        <tr>
                            @foreach ($lineKeys as $l)
                                @php $row = $lines[$l][$i] ?? null; @endphp
                                <td>{{ $row->batch ?? '-' }}</td>
                                <td>{{ $row->jumlah_aimed ?? '-' }}</td>
                                <td>{{ $row->jumlah_rilis ?? '-' }}</td>
                                <td class="text-reject {{ $l != 'F' ? 'sep' : '' }}">
                                    {{ $row->jumlah_reject ?? '-' }}
                                </td>
                            @endforeach
                        </tr>
                    @endfor

                    <tr class="row-total">
                        @foreach ($lineKeys as $l)
                            <td>TOTAL</td>
                            <td>{{ $lines[$l]->sum('jumlah_aimed') }}</td>
                            <td>{{ $lines[$l]->sum('jumlah_rilis') }}</td>
                            <td class="text-reject {{ $l != 'F' ? 'sep' : '' }}">
                                {{ $lines[$l]->sum('jumlah_reject') }}
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

@endsection
