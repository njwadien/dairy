@extends('layouts.app')

@section('title', 'Dashboard AT')

@section('content')

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .dashboard-at {
            border: none;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .05);
        }

        table {
            font-size: 12px !important;
        }

        .table th,
        .table td {
            padding: 4px 6px !important;
            vertical-align: middle;
        }

        .section-title,
        .prep-header,
        .cleaning-header,
        .notes-header {
            background: var(--primary-gradient);
            color: #fff;
            font-size: 12px;
            padding: 6px;
            text-align: center;
        }

        .check-yes {
            color: #16a34a;
            font-weight: bold
        }

        /* scroll table */
        .report-scroll {
            overflow-x: auto;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .report-scroll table {
            min-width: max-content;
            white-space: nowrap;
        }

        /* notes */
        .notes-card {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
        }

        .notes-body {
            padding: 10px;
        }

        .notes-body textarea {
            width: 100%;
            height: 150px;
            resize: none;
            font-size: 12px;
        }

        /* end prod */
        .cleaning-card {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
        }

        .cleaning-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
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

    @php
        function smartNumber($v)
        {
            if ($v === null || $v === '') {
                return '-';
            }
            return rtrim(rtrim($v, '0'), '.');
        }
        $first = $ats->first();
    @endphp

    <div class="card dashboard-at">
        <div class="card-body">

            {{-- ================= FILTER ================= --}}
            <form method="GET" class="row g-2 mb-4">
                <div class="col-md-3">
                    <label>PO Date</label>
                    <input type="date" name="tanggal" value="{{ request('tanggal', now()->toDateString()) }}"
                        class="form-control">
                </div>

                <div class="col-md-3">
                    <label>Product Type</label>
                    <select name="sku_id" class="form-select">
                        <option value="">-- Semua SKU --</option>
                        @foreach ($skus as $sku)
                            <option value="{{ $sku->id }}" {{ request('sku_id') == $sku->id ? 'selected' : '' }}>
                                {{ $sku->kode }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label>Shift</label>
                    <select name="shift" class="form-select">
                        <option value="">-- All --</option>
                        @for ($i = 1; $i <= 3; $i++)
                            <option value="{{ $i }}" {{ request('shift') == $i ? 'selected' : '' }}>
                                Shift {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-primary w-100">
                        <i class="ti ti-search"></i> Cari
                    </button>
                </div>
            </form>


            {{-- ================= HEADER TOP ================= --}}
            <div class="row g-3 mb-4">

                {{-- LEFT : INFO --}}
                <div class="col-md-5">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th width="35%">PO Date</th>
                                <td><span class="badge badge-date">{{ $first ? \Carbon\Carbon::parse($first->tanggal)->format('d M Y') : '-' }}</span></td>
                            </tr>
                            <tr>
                                <th>Product Type (SKU)</th>
                                <td><span class="badge badge-sku">{{ $first?->sku?->kode ?? '-' }}</span></td>
                            </tr>
                            <tr>
                                <th>ALSAFE No</th>
                                <td><span class="badge badge-shift">{{ $first->alsafe_no ?? '-' }}</span></td>
                            </tr>
                            <tr>
                                <th>Pressure</th>
                                <td><span class="badge badge-exp">{{ $first->alsafe_pressure ?? '-' }}</span></td>
                            </tr>
                            <tr>
                                <th>Filter Usage</th>
                                <td><span class="badge badge-tank">{{ $first->alsafe_filter_usage ?? '-' }}</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- RIGHT : PREPARATION --}}
                <div class="col-md-7">
                    <table class="table table-bordered text-center mb-0">
                        <thead>
                            <tr>
                                <th colspan="4" class="prep-header">Preparation Checklist</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ([['leaks' => 'Leaks', 'machine' => 'Machine'], ['pipes' => 'Pipes', 'tank' => 'Tank'], ['tank_outlet_union' => 'Tank Outlet', 'tank_safety_valve' => 'Tank S.Valve'], ['steam_safety_valve' => 'Steam S.Valve', 'working_area' => 'Work Area'], ['tpop' => 'TPOP', 'cip_return_valve' => 'CIP Return']] as $row)
                                <tr>
                                    @foreach ($row as $k => $l)
                                        <td class="text-start bg-light">{{ $l }}</td>
                                        <td>{!! $prepCheck && $prepCheck->$k ? '<span class="check-yes">✓</span>' : '-' !!}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>


            {{-- ================= CHECK EVERY 30 MIN ================= --}}
            <div class="report-scroll mb-4">
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th style="min-width:180px">Check Every 30 Minutes</th>
                            <th>STD</th>
                            @foreach ($times as $t)
                                <th>{{ $t }}</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ([
            'TT101' => 'TT101 Prod Inlet',
            'TT140' => 'TT140 Tank Outlet',
            'TT150' => 'TT150 Agitator Temp',
            'TT160' => 'TT160 Steam Barrier',
            'LT110' => 'LT110 Volume',
            'PT130' => 'PT130 Pressure',
            'M124' => 'M124 Agitator Run',
            'AFM' => 'Total FM Run',
            'operator' => 'Operator',
        ] as $key => $label)
                            <tr>
                                <td class="text-start">{{ $label }}</td>
                                <td>-</td>
                                @foreach ($times as $t)
                                    <td>{{ isset($matrix[$key][$t]) ? smartNumber($matrix[$key][$t]) : '-' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


            {{-- ================= PRODUCTION + NOTES ================= --}}
            <div class="row mb-3">

                <div class="col-lg-8">
                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th colspan="6" class="section-title">Production</th>
                            </tr>
                            <tr>
                                <th>No</th>
                                <th>SKU</th>
                                <th>Start</th>
                                <th>Finish</th>
                                <th>Batch</th>
                                <th>Batch Code</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($production as $prod)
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

                <div class="col-lg-4">
                    <form class="notes-card">
                        <div class="notes-header">Notes</div>
                        <div class="notes-body">
                            <textarea readonly>{{ $noteAt->problem ?? '' }}</textarea>
                        </div>
                    </form>
                </div>

            </div>


            {{-- ================= END PRODUCTION ================= --}}
            <div class="cleaning-card mb-3">
                <div class="cleaning-header">End Production</div>
                <div class="cleaning-grid">

                    <div class="cleaning-item">
                        <span>Start CIP</span>
                        <span>{{ $endProd?->start_cip ?? '-' }}</span>
                    </div>

                    <div class="cleaning-item">
                        <span>Finish CIP</span>
                        <span>{{ $endProd?->finish_cip ?? '-' }}</span>
                    </div>

                    @foreach ([
            'ta_flex_area' => 'TA Flex Area',
            'tpop' => 'TPOP',
            'homogenizer' => 'Homogenizer',
            'balance_tank' => 'Balance Tank',
            'modul' => 'Modul',
            'floor' => 'Floor',
        ] as $k => $l)
                        <div class="cleaning-item">
                            <span>{{ $l }}</span>
                            <span>{!! $endProd && $endProd->$k ? '<span class="check-yes">✓</span>' : '-' !!}</span>
                        </div>
                    @endforeach

                </div>
            </div>


            {{-- ================= PARAF ALL SHIFT ================= --}}
            <table class="table table-bordered text-center mt-3">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Shift</th>
                        <th>Operator</th>
                        <th>Team Leader</th>
                        <th>Paraf</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($shiftData as $shift=>$row)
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
