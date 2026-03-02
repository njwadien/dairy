@extends('layouts.app')

@section('title', 'Dashboard UHT')

@section('content')

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .dashboard-at {
            border: none;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .05);
            background: #fff;
        }

        table {
            font-size: 12px !important;
        }

        .table th,
        .table td {
            padding: 4px 6px !important;
            vertical-align: middle !important;
        }

        .section-title,
        .prep-header {
            background: var(--primary-gradient);
            color: #fff;
            font-size: 12px;
            padding: 5px !important;
        }

        .check-yes {
            color: #16a34a;
            font-weight: bold;
        }

        .filter-card {
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .filter-header {
            background: linear-gradient(135deg, #0d3575, #1a5bc0);
            color: #fff;
            padding: 8px 15px;
            font-size: 13px;
            font-weight: 600;
        }

        .filter-body {
            padding: 15px;
        }

        .notes-card {
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
            height: 100%;
        }

        .notes-header {
            background: var(--primary-gradient);
            color: #fff;
            text-align: center;
            font-size: 12px;
            padding: 6px;
            font-weight: 600;
        }

        .notes-body {
            padding: 10px;
        }

        .notes-body textarea {
            width: 100%;
            height: 160px;
            font-size: 12px;
            resize: none;
            padding: 8px;
        }

        .cleaning-card {
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            overflow: hidden;
        }

        .cleaning-header {
            background: var(--primary-gradient);
            color: #fff;
            text-align: center;
            font-size: 12px;
            padding: 6px;
            font-weight: 600;
        }

        .cleaning-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            font-size: 12px;
        }

        .cleaning-item {
            display: flex;
            justify-content: space-between;
            padding: 6px 10px;
            border-bottom: 1px solid #e5e7eb;
            border-right: 1px solid #e5e7eb;
        }

        .cleaning-item:nth-child(2n) {
            border-right: none;
        }
    </style>


    <div class="card dashboard-at">
        <div class="card-body">

            {{-- ================= FILTER ================= --}}
            <div class="filter-card">
                <div class="filter-header">Filter Data</div>

                <div class="filter-body">
                    <form method="GET" class="row g-2 align-items-end">

                        <div class="col-md-3">
                            <label class="form-label">PO Date</label>
                            <input type="date" name="tanggal" value="{{ request('tanggal', now()->toDateString()) }}"
                                class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Product Type</label>
                            <select name="sku_id" class="form-select">
                                <option value="">-- Semua SKU --</option>
                                @foreach ($skus as $sku)
                                    <option value="{{ $sku->id }}"
                                        {{ request('sku_id') == $sku->id ? 'selected' : '' }}>
                                        {{ $sku->kode }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Shift</label>
                            <select name="shift" class="form-select">
                                <option value="">-- All --</option>
                                @for ($i = 1; $i <= 3; $i++)
                                    <option value="{{ $i }}" {{ request('shift') == $i ? 'selected' : '' }}>
                                        Shift {{ $i }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="col-md-3">
                            <button class="btn btn-primary w-100">Tampilkan</button>
                        </div>

                    </form>
                </div>
            </div>

            @php $first = $uhts->first(); @endphp

            {{-- ================= HEADER ================= --}}
            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th width="35%">PO Date</th>
                                <td>{{ $first ? \Carbon\Carbon::parse($first->tanggal)->format('d M Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <th>Product Type</th>
                                <td>{{ $first?->sku?->kode ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Shift</th>
                                <td>{{ $first?->shift ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="col-md-6">
                    <table class="table table-bordered text-center mb-0">
                        <thead>
                            <tr>
                                <th colspan="2" class="prep-header">Preparation Check</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr>
                                <td class="text-start">Water Supply</td>
                                <td>
                                    {!! $prepCheckUht && $prepCheckUht->water_supply ? '<span class="check-yes">✓</span>' : '-' !!}
                                </td>
                            </tr>

                            <tr>
                                <td class="text-start">Air Supply</td>
                                <td>
                                    {!! $prepCheckUht && $prepCheckUht->air_supply ? '<span class="check-yes">✓</span>' : '-' !!}
                                </td>
                            </tr>

                            <tr>
                                <td class="text-start">Steam Supply</td>
                                <td>
                                    {!! $prepCheckUht && $prepCheckUht->steam_supply ? '<span class="check-yes">✓</span>' : '-' !!}
                                </td>
                            </tr>

                            <tr>
                                <td class="text-start">Cooling Water Supply</td>
                                <td>
                                    {!! $prepCheckUht && $prepCheckUht->cooling_water_supply ? '<span class="check-yes">✓</span>' : '-' !!}
                                </td>
                            </tr>

                            <tr>
                                <td class="text-start">Cooling Tower Water Supply</td>
                                <td>
                                    {!! $prepCheckUht && $prepCheckUht->cooling_tower_water_supply ? '<span class="check-yes">✓</span>' : '-' !!}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>


            {{-- ================= 30 MIN CHECK ================= --}}
            <div class="report-scroll-wrapper mb-4">
                <table class="table table-bordered table-sm text-center">
                    <thead>
                        <tr>
                            <th style="min-width:180px;">Check Every 30 Minutes</th>
                            <th>Std</th>
                            @foreach ($times as $t)
                                <th>{{ $t }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ([
            'TI02' => 'Temperature Inlet Homo (TI02)',
            'TI03' => 'Temperature Outlet Homo (TI03)',
            'PH' => 'Pressure Homo (TOTAL)',
            'FLOW' => 'Flow Rate',
            'TC44' => 'Temp Sterilisation (TC44)',
            'HC' => 'Holding Time (HC)',
            'TSL42' => 'Temp Holding Tube (TSL42)',
            'F0' => 'F0',
            'TI06' => 'Temp Outlet (TI06)',
            'TI08' => 'Temp Hot Water (TI08)',
            'DT' => 'ΔT (TC44-TI08)',
            'PS44' => 'PSL 44',
            'PS66' => 'PS 66',
            'PWCA' => 'PWCA',
            'OPERATOR' => 'Operator',
        ] as $key => $label)
                            <tr>
                                <td class="text-start px-2">{{ $label }}</td>
                                <td>-</td>
                                @foreach ($times as $t)
                                    <td>{{ $matrix[$key][$t] ?? '-' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


            {{-- ================= BOTTOM ================= --}}
            <div class="row mt-3">

                <div class="col-lg-8">
                    <table class="table table-bordered text-center mb-0">
                        <thead>
                            <tr>
                                <th colspan="6" class="section-title">Production</th>
                            </tr>
                            <tr>
                                <th>No</th>
                                <th>Product</th>
                                <th>Start</th>
                                <th>Finish</th>
                                <th>Batch</th>
                                <th>Batch Code</th>

                            </tr>
                        </thead>
                        <tbody>
                            @forelse($prodUht as $prod)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $prod->sku?->kode ?? '-' }}</td>
                                    <td>{{ $prod->start ? \Carbon\Carbon::parse($prod->start)->format('H:i') : '-' }}</td>
                                    <td>{{ $prod->finish ? \Carbon\Carbon::parse($prod->finish)->format('H:i') : '-' }}
                                    </td>
                                    <td>{{ $prod->batch ?? '-' }}</td>
                                    <td>{{ $prod->batch_code ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">No Data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- NOTES --}}
                {{-- NOTES --}}
                <div class="col-lg-4">

                    <form action="{{ route('notes-uht.store') }}" method="POST" class="notes-card">
                        @csrf

                        <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                        <input type="hidden" name="shift" value="{{ $shift }}">
                        <input type="hidden" name="sku_id" value="{{ $skuId }}">

                        <div class="notes-header">
                            Notes
                        </div>

                        <div class="notes-body">
                            <textarea name="problem">{{ $noteUht->problem ?? '' }}</textarea>
                        </div>
                    </form>
                </div>
            </div>


            {{-- ================= CLEANING ================= --}}
            <div class="row mt-3">
                <div class="col-12">

                    <div class="cleaning-card">
                        <div class="cleaning-header">End Production & Cleaning</div>

                        <div class="cleaning-grid">

                            <div class="cleaning-item">
                                <span>Start CIP</span>
                                <span>{{ $endProdUht?->start_cip ?? '-' }}</span>
                            </div>

                            <div class="cleaning-item">
                                <span>Finish CIP</span>
                                <span>{{ $endProdUht?->finish_cip ?? '-' }}</span>
                            </div>

                            @foreach ([
            'ta_flex' => 'TA FLEX',
            'tpop' => 'TPOP',
            'homogenizer' => 'Homogenizer',
            'balance_tank' => 'Balance Tank',
            'floor' => 'Floor',
            'modul' => 'Modul',
        ] as $k => $l)
                                <div class="cleaning-item">
                                    <span>{{ $l }}</span>
                                    <span>
                                        {!! $endProdUht && $endProdUht->$k ? '<span class="check-yes">✓</span>' : '-' !!}
                                    </span>
                                </div>
                            @endforeach

                        </div>
                    </div>

                </div>
            </div>


            {{-- ================= FOOTER ================= --}}
            <table class="table table-bordered text-center mt-4">
                <tr>
                    <th>Date</th>
                    <th>Shift</th>
                    <th>Operator</th>
                    <th>Leader</th>
                    <th>Paraf</th>
                </tr>
                <tbody>
                    @forelse($shiftData->filter() as $shift => $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d M Y') }}</td>
                            <td>{{ $shift }}</td>
                            <td>{{ $row?->operator?->nama ?? '-' }}</td>
                            <td>{{ $row?->teamLeader?->nama ?? '-' }}</td>
                            <td style="height:50px"></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No Data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

@endsection
