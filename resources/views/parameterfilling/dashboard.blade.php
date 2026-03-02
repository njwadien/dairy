@extends('layouts.app')

@section('title', 'Production Report A3 Compact Flex')

@section('content')
    <div class="modern-report">

        {{-- ================= FILTER ================= --}}
        <div class="card border-0">
            <div class="card-body py-2">

                <form method="GET" class="filter-grid">

                    <div>
                        <label class="form-label small text-muted">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ $tanggal->toDateString() }}">
                    </div>

                    <div>
                        <label class="form-label small text-muted">Shift</label>
                        <select name="shift" class="form-select">
                            @for ($i = 1; $i <= 3; $i++)
                                <option value="{{ $i }}" @selected($shift == $i)>Shift {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="form-label small text-muted">Line</label>
                        <select name="line" class="form-select">
                            @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                                <option value="{{ $l }}" @selected($line == $l)>Line {{ $l }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label small text-muted">Produk</label>
                        <select name="produk" class="form-select">
                            <option value="">Pilih Produk</option>
                            @foreach (\App\Models\Sku::orderBy('kode')->get() as $s)
                                <option value="{{ $s->kode }}" @selected(request('produk') == $s->kode)>
                                    {{ $s->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex align-items-end">
                        <button class="btn btn-primary w-100">
                            <i class="ti ti-search"></i> Cari
                        </button>
                    </div>

                </form>
            </div>
        </div>

        {{-- ================= HEADER ATAS ================= --}}

        <div class="section-block">
            <div class="top-two-grid">
                {{-- INFORMASI PRODUKSI --}}
                <div class="card card-top">
                    <div class="card-header text-center">Informasi Produksi</div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <th class="text-muted">Tanggal Produksi</th>
                                <td><span class="badge badge-date">{{ $tanggal->format('d M Y') }}</span></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Exp Date</th>
                                <td><span class="badge badge-exp">{{ $expDate->format('d M Y') }}</span></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Shift</th>
                                <td><span class="badge badge-shift">Shift {{ $shift }}</span></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Line</th>
                                <td><span class="badge badge-line">Line {{ $line }}</span></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Product Type (SKU)</th>
                                <td><span class="badge badge-sku">{{ optional($sku)->kode ?? '-' }}</span></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Batch Code</th>
                                {{-- <td><span class="badge badge-sku">{{ optional($sku)->kode ?? '-' }}</span></td> --}}
                            </tr>
                            <tr>
                                <th class="text-muted">A-Tank No</th>
                                <td><span class="badge badge-tank">A-Tank No {{ $tank_no ?? '-' }}</span></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="card card-top">
                    <div class="card-header text-center">PENGECEKAN</div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <th class="text-muted">No</th>
                                <td>-</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Jam</th>
                                <td>-</td>
                            </tr>
                            <tr>
                                <th class="text-muted">No. PO</th>
                                <td>-</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Qty (L)</th>
                                <td>-</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Operator</th>
                                <td>-</td>
                            </tr>
                            <tr>
                                <th class="text-muted">QA/QC</th>
                                <td>-</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        {{-- BARIS 2 : WAKTU PRODUKSI + RUNNING HOUR --}}
        <div class="second-row-grid section-block">
            {{-- WAKTU PRODUKSI --}}
            <div class="card card-top">
                <div class="card-header text-center">Ganti Batch</div>
                <div class="card-body p-0">

                    @php $batch = $batches; @endphp

                    <table class="table table-bordered table-sm text-center mb-0 jam-table"
                        style="table-layout: fixed; width:100%;">
                        <colgroup>
                            <col style="width:20%;">
                            <col style="width:17%;">
                            <col style="width:17%;">
                            <col style="width:17%;">
                            <col style="width:17%;">
                            <col style="width:17%;">
                        </colgroup>
                        <thead class="table-light">

                            <tr>
                                <th></th>
                                @for ($i = 1; $i <= 5; $i++)
                                    <th>{{ $i }}</th>
                                @endfor
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <th class="text-muted">Start :</th>
                                @for ($i = 0; $i < 5; $i++)
                                    <td>
                                        {{ isset($batch[$i]->start_batch) ? \Carbon\Carbon::parse($batch[$i]->start_batch)->format('H:i') : '-' }}
                                    </td>
                                @endfor
                            </tr>
                            <tr>
                                <th class="text-muted">Finish :</th>
                                @for ($i = 0; $i < 5; $i++)
                                    <td>
                                        {{ isset($batch[$i]->finish_batch) ? \Carbon\Carbon::parse($batch[$i]->finish_batch)->format('H:i') : '-' }}
                                    </td>
                                @endfor
                            </tr>
                            <tr>
                                <th class="text-muted">Batch :</th>
                                @for ($i = 0; $i < 5; $i++)
                                    <td>{{ $batch[$i]->batch ?? '-' }}</td>
                                @endfor
                            </tr>
                            <tr>
                                <th class="text-muted">
                                    Batch <br> Formula :
                                </th>

                                @for ($i = 0; $i < 5; $i++)
                                    <td>{{ $batch[$i]->batch_formula ?? '-' }}</td>
                                @endfor
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>

            <div class="card card-top">
                <div class="card-header text-center">RUNNING HOUR</div>
                <div class="card-body">
                    @php $rhFirst = $runhours->sortByDesc('id')->first(); @endphp
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <th class="text-muted">Hour Start</th>
                            <td>{{ $rhFirst->hour_start ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Hour Stop</th>
                            <td>{{ $rhFirst->hour_stop ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Total Hour</th>
                            <td>{{ isset($rhFirst->total_hour) ? rtrim(rtrim(number_format($rhFirst->total_hour, 2, '.', ''), '0'), '.') : '-' }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

        </div>


        {{-- ================= TABLE PARAMETER ================= --}}
        <div class="card border border-1 shadow-sm section-block">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm at-table text-center align-middle">
                        <thead>
                            <tr>
                                <th rowspan="2" class="lh-sm text-center align-middle check-col">
                                    Parameter
                                </th>
                                <th rowspan="2" class="text-center" style="width:50px;">
                                    Std
                                </th>

                                <th colspan="{{ $checks->count() }}" class="text-center fw-semibold">
                                    Cek setiap 30 menit
                                </th>
                            </tr>

                            <tr>
                                @foreach ($checks as $jam => $items)
                                    <th class="text-center small text-nowrap" style="width:60px;">
                                        {{ \Carbon\Carbon::parse($jam)->format('H:i') }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($parameters as $parameter)
                                <tr>

                                    {{-- NAMA PARAMETER --}}
                                    <td class="text-start">
                                        {{ $parameter->label }}
                                    </td>

                                    {{-- STANDAR --}}
                                    <td class="text-middle fw-semibold">
                                        {{ $standards[$parameter->id]->display_standard ?? '-' }}
                                    </td>

                                    {{-- VALUE PER JAM --}}
                                    @foreach ($checks as $jam => $items)
                                        @php
                                            $row = $items->first();
                                            $value = $row && !empty($parameter->key) ? $row->{$parameter->key} : null;

                                            $std = $standards[$parameter->id] ?? null;
                                            $status = null;

                                            if ($std && is_numeric($value)) {
                                                // ===== RANGE =====
                                                if ($std->standard_type === 'range') {
                                                    if ($value < $std->min_value) {
                                                        $status = 'low';
                                                    }

                                                    if ($value > $std->max_value) {
                                                        $status = 'high';
                                                    }
                                                }

                                                // ===== FIXED =====
                                                if ($std->standard_type === 'fixed') {
                                                    if ((float) $value != (float) $std->fixed_value) {
                                                        $status = 'high';
                                                    }
                                                }
                                            }

                                            // FORMAT ANGKA TANPA .00
                                            $displayValue = is_numeric($value)
                                                ? rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.')
                                                : $value;
                                        @endphp

                                        <td>
                                            @if ($value !== null)
                                                @if ($status === 'low')
                                                    <span class="badge badge-low">
                                                        {{ $displayValue }}
                                                    </span>
                                                @elseif ($status === 'high')
                                                    <span class="badge badge-high">
                                                        {{ $displayValue }}
                                                    </span>
                                                @else
                                                    {{ $displayValue }}
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                    @endforeach

                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

        <div class="row g-3 mt-3">
            {{-- STRIP CHANGE --}}
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header text-center">
                        Strip Change
                    </div>

                    <div class="card-body p-0">
                        <div class="table-compact ">
                            <table class="table table-sm table-hover text-center mb-0 strip-table">
                                <colgroup>
                                    <col style="width:10%;">
                                    <col style="width:10%;">
                                    <col style="width:10%;">
                                    <col style="width:10%;">
                                    <col style="width:10%;">
                                    <col style="width:10%;">
                                </colgroup>
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Time</th>
                                        <th>No Order</th>
                                        <th>No Reel</th>
                                        <th>Counter Pack</th>
                                        <th>Ket</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @for ($i = 0; $i < 5; $i++)
                                        @php $strip = $strips[$i] ?? null; @endphp
                                        <tr>
                                            <td class="fw-semibold">{{ $i + 1 }}</td>
                                            <td>
                                                {{ $strip ? \Carbon\Carbon::parse($strip->jam_splicing)->format('H:i') : '-' }}
                                            </td>
                                            <td>{{ $strip->no_order ?? '-' }}</td>
                                            <td>{{ $strip->no_reel ?? '-' }}</td>
                                            <td>{{ $strip->counter_pack ?? '-' }}</td>
                                            <td>{{ $strip->keterangan ?? '-' }}</td>
                                        </tr>
                                    @endfor
                                </tbody>

                            </table>

                        </div>
                    </div>
                </div>
            </div>

            {{-- PAPER CHANGE --}}
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header text-center">
                        Paper Change
                    </div>

                    <div class="card-body p-0">
                        <div class="table-compact">

                            <table class="table table-sm table-hover text-center mb-0 paper-table">

                                <colgroup>
                                    <col style="width:10%;">
                                    <col style="width:10%;">
                                    <col style="width:10%%;">
                                    <col style="width:10%%;">
                                    <col style="width:10%%;">
                                    <col style="width:10%;">
                                    <col style="width:10%%;">
                                    <col style="width:10%%;">
                                </colgroup>

                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Time</th>
                                        <th>No Order</th>
                                        <th>No Reel</th>
                                        <th>QTY</th>
                                        <th>Label Date</th>
                                        <th>Counter Pack</th>
                                        <th>Ket</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @for ($i = 0; $i < 5; $i++)
                                        @php $paper = $papers[$i] ?? null; @endphp
                                        <tr>
                                            <td class="fw-semibold">{{ $i + 1 }}</td>
                                            <td>
                                                {{ $paper ? \Carbon\Carbon::parse($paper->jam_splicing)->format('H:i') : '-' }}
                                            </td>
                                            <td>{{ $paper->no_order ?? '-' }}</td>
                                            <td>{{ $paper->no_reel ?? '-' }}</td>
                                            <td>{{ $paper->quantity ?? '-' }}</td>
                                            <td>{{ $paper->label_date ?? '-' }}</td>
                                            <td>{{ $paper->counter_pack ?? '-' }}</td>
                                            <td>{{ $paper->keterangan ?? '-' }}</td>
                                        </tr>
                                    @endfor

                                    {{-- SISA PAPER --}}
                                    <tr class="table-light fw-semibold">
                                        <td colspan="3">SISA PAPER</td>
                                        <td colspan="2">
                                            <input type="number" name="sisa_paper"
                                                class="form-control form-control-sm text-center" placeholder="0"
                                                min="0">
                                        </td>
                                        <td>
                                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                                OK
                                            </button>
                                        </td>
                                        <td colspan="2"></td>
                                    </tr>
                                </tbody>

                            </table>

                        </div>
                    </div>
                </div>
            </div>

        @endsection
