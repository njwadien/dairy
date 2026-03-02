@extends('layouts.app')

@section('title', 'MRU & Thermise Dashboard')
@section('content')

<div class="container-fluid py-4">

    <!-- TOP ACTION BAR -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div></div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-dark btn-custom bg-white">Download PDF</button>
            <button class="btn btn-dark btn-custom shadow-sm">+ New Batch Entry</button>
        </div>
    </div>

    <!-- MAIN TABLE SECTION (Based on Image 1) -->
    <div class="card">
        <div class="card-header py-2 fw-bold bg-light">Milk Reception Unit</div>
        <div class="table-responsive">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th rowspan="2" width="40">No</th>
                        <th rowspan="2" width="100">Tanggal</th>
                        <th rowspan="2">Kode Supplier</th>
                        <th rowspan="2" class="text-start ps-3">Nama Supplier</th>
                        <th>Temp. FM</th>
                        <th rowspan="2">Start</th>
                        <th rowspan="2">Finish</th>
                        <th>Flow Transfer (L/h)</th>
                        <th>Temp. T011</th>
                        <th rowspan="2">Total Minutes</th>
                        <th colspan="2">Volume</th>
                        <th rowspan="2">Thermised to T031/T032</th>
                        <th rowspan="2">Operator</th>
                        <th rowspan="2">Team Leader</th>
                    </tr>
                    <tr class="sub-header">
                        <th>&le; 10&deg;C</th>
                        <th>14 - 20 L/h</th>
                        <th>&le; 8&deg;C</th>
                        <th width="80">Liter</th>
                        <th width="80">Kilo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-bold">1</td>
                        <td class="mono">13-Jan-25</td>
                        <td>30</td>
                        <td class="text-start ps-3 fw-bold">Getasan</td>
                        <td class="fw-bold">7</td>
                        <td class="mono">17:00</td>
                        <td class="mono">18:00</td>
                        <td class="mono text-primary fw-bold">11500</td>
                        <td>-</td>
                        <td class="mono">60</td>
                        <td>-</td>
                        <td>-</td>
                        <td>T031</td>
                        <td>-</td>
                        <td>-</td>
                    </tr>
                    <!-- Loop for empty rows -->
                    <script>
                        for(let i=2; i<=7; i++) {
                            document.write(`<tr>
                                <td class="text-muted">${i}</td>
                                <td>${i==2 ? '0' : ''}</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                            </tr>`);
                        }
                    </script>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MIDDLE SECTION: LOGS & PARAMETERS (Based on Image 2) -->
    <div class="row g-3">
        <!-- Production Details (Left) -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header py-2 fw-bold bg-light">Production Details</div>
                <div class="card-body p-0">
                    <table class="table table-bordered table-sm">
                        <tbody>
                            <tr><td class="bg-light-gray ps-3" width="150">Date</td><td class="ps-3 mono">13-Jan-2025</td></tr>
                            <tr><td class="bg-light-gray ps-3">Start Sterilisation</td><td class="ps-3">-</td></tr>
                            <tr><td class="bg-light-gray ps-3">Start Production</td><td class="ps-3">-</td></tr>
                            <tr><td class="bg-light-gray ps-3">Stop Production</td><td class="ps-3">-</td></tr>
                            <tr><td class="bg-light-gray ps-3">Source / Supplier</td><td class="ps-3 fw-bold">Getasan</td></tr>
                            <tr><td class="bg-light-gray ps-3">Destination Tank</td><td class="ps-3">T031</td></tr>
                            <tr>
                                <td class="bg-light-gray ps-3 align-middle" style="height: 100px;">Used in Batch</td>
                                <td class="ps-3 align-middle"><span class="text-muted italic">No data entered...</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Parameter Check (Right) -->
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header py-2 fw-bold bg-light">Parameter Quality Check</div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle mb-0">
                        {{-- <thead class="text-center">
                            <tr>
                                <th class="text-start ps-3" style="width: 220px;">Parameter</th>
                                <th style="width: 70px;">ID</th>
                                <th style="width: 100px;">Standard</th>
                                <th class="bg-dark text-white">Check Every 10 Minutes</th>
                            </tr>
                        </thead> --}}
                        <thead class="text-center">
                            <tr>
                                <th rowspan="2" class="text-start ps-3" style="width: 220px;">Parameter</th>
                                <th rowspan="2" style="width: 70px;">ID</th>
                                <th rowspan="2" style="width: 100px;">Standard</th>
                                <th colspan="24" class="bg-dark text-white">Check Every 10 Minutes</th>
                            </tr>
                            <tr>
                                @for ($i = 1; $i <= 24; $i++)
                                    <th>{{ $i }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Param 1 -->
                            {{-- <tr>
                                <td class="ps-3 fw-bold">Inlet Temp. (&deg;C)</td>
                                <td class="text-center text-muted">-</td>
                                <td class="text-center"><span class="standard-label">&le; 8</span></td>
                                <td class="p-0">
                                    <div class="check-grid">
                                        <div class="d-flex flex-column">
                                            <div class="d-flex">
                                                <script>for(let i=1; i<=24; i++) document.write(`<div class="check-cell check-header">${i}</div>`)</script>
                                            </div>
                                            <div class="d-flex">
                                                <script>for(let i=1; i<=24; i++) document.write(`<div class="check-cell">-</div>`)</script>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr> --}}
                            <tr>
                                <td class="ps-3 fw-bold">Inlet Temp. (&deg;C)</td>
                                <td class="text-center text-muted">-</td>
                                <td class="text-center"><span class="standard-label">&le; 8</span></td>

                                @for ($i = 1; $i <= 24; $i++)
                                    <td class="text-center">-</td>
                                @endfor
                            </tr>
                            <!-- Param 2 -->
                            <tr>
                                <td class="ps-3 fw-bold">Thermising Temp. (&deg;C)</td>
                                <td class="text-center text-muted">TT201</td>
                                <td class="text-center"><span class="standard-label">70 - 75</span></td>

                                @for ($i = 1; $i <= 24; $i++)
                                    <td class="text-center">-</td>
                                @endfor
                            </tr>
                            <!-- Param 3 -->
                            <tr>
                                <td class="ps-3 fw-bold">Stabilization (&deg;C)</td>
                                <td class="text-center text-muted">TT202</td>
                                <td class="text-center"><span class="standard-label">70 - 75</span></td>

                                @for ($i = 1; $i <= 24; $i++)
                                    <td class="text-center">-</td>
                                @endfor
                            </tr>
                            <!-- Param 4 -->
                            <tr>
                                <td class="ps-3 fw-bold">Outlet Temp. (&deg;C)</td>
                                <td class="text-center text-muted">TT203</td>
                                <td class="text-center"><span class="standard-label">&le; 10</span></td>

                                @for ($i = 1; $i <= 24; $i++)
                                    <td class="text-center">-</td>
                                @endfor
                            </tr>
                            <!-- Param 5 -->
                            <tr>
                                <td class="ps-3 fw-bold">Steam Temp. (&deg;C)</td>
                                <td class="text-center text-muted">TT204</td>
                                <td class="text-center"><span class="standard-label">&le; 73 - 88</span></td>

                                @for ($i = 1; $i <= 24; $i++)
                                    <td class="text-center">-</td>
                                @endfor
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER SIGNATURE & NOTES -->
        <div class="row mt-3 g-3">
        <div class="col-md-8">
            <div class="card h-100 shadow-sm">
                <div class="card-header py-1 bg-light fw-bold small">Approval Workflow</div>
                <div class="row g-0 h-100">
                    <div class="col-6">
                        <div class="p-2 text-center bg-light border-bottom fw-bold small text-muted">Automation Officer</div>
                        <div class="p-0">
                            <table class="table table-sm table-bordered mb-0 border-0">
                                <tr><td width="40" class="text-center bg-light small">1</td><td></td></tr>
                                <tr><td class="text-center bg-light small">2</td><td></td></tr>
                                <tr><td class="text-center bg-light small">3</td><td></td></tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 text-center bg-light border-bottom fw-bold small text-muted">Team Leader</div>
                        <div class="p-0">
                            <table class="table table-sm table-bordered mb-0 border-0">
                                <tr><td width="40" class="text-center bg-light small">1</td><td></td></tr>
                                <tr><td class="text-center bg-light small">2</td><td></td></tr>
                                <tr><td class="text-center bg-light small">3</td><td></td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="notes-card h-100 shadow-sm border-0">
                <div class="notes-header">Notes</div>
                <div class="notes-body">
                    <textarea
                            style="font-size: 0.875rem;"
                            readonly>{{ $noteAt->problem ?? 'No observations recorded.' }}</textarea>
                </div>
            </div>
        </div>
    </div>
    </div>

</div>

@endsection
