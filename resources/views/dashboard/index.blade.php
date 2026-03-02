@extends('layouts.app')

@section('title', 'Production Report A3 Compact Flex')

@section('content')
    {{-- GLOBAL SCROLL --}}
    <div class="report-scroll-wrapper">

        <div class="report-scroll-inner">

            {{-- ================= HEADER ================= --}}
            <div class="row g-2 mb-3">

                {{-- LEFT --}}
                <div class="col-md-3">
                    <table class="table table-bordered report-table report-compact">
                        
                        @foreach ([
                            'TANGGAL PROD',
                            'EXP DATE',
                            'SHIFT PRODUKSI',
                            'FILLING LINE',
                            'TIPE PRODUK',
                            'A-TANK NO'
                        ] as $label)
                            <tr>
                                <th>{{ $label }}</th>
                                <td>--</td>
                            </tr>
                        @endforeach
                    </table>
                </div>

                {{-- CENTER --}}
                <div class="col-md-5">
                    <table class="table table-bordered report-table report-compact text-center">
                        <tr>
                            <th></th>
                            <th colspan="5">JAM</th>
                        </tr>
                        <tr>
                            <th></th>
                            @for ($i = 1; $i <= 5; $i++)
                                <th>{{ $i }}</th>
                            @endfor
                        </tr>

                        @foreach ([
                            'PREHATING',
                            'TUBE SEALING',
                            'SPRAYING',
                            'DRYING',
                            'START',
                            'FINISH',
                            'BATCH',
                            'BATCH FORMULA',
                            'TEMP. PRESTER',
                            'TEMP. STEAM BAR'
                        ] as $row)
                            <tr>
                                <th class="text-start">{{ $row }}</th>
                                @for ($i = 1; $i <= 5; $i++)
                                    <td>-</td>
                                @endfor
                            </tr>
                        @endforeach
                    </table>
                </div>

                {{-- RIGHT --}}
                <div class="col-md-3">
                    <table class="table table-bordered report-table report-compact">
                        <tr><th>HOUR START</th><td>--</td></tr>
                        <tr><th>HOUR STOP</th><td>--</td></tr>
                        <tr><th>TOTAL HOUR</th><td>--</td></tr>
                        <tr><th>NO DOKUMEN</th><td>FR-C04.3.PROD/DR-02-06</td></tr>
                    </table>
                </div>

            </div>

            {{-- ================= PARAMETER ================= --}}
            
                <table class="table table-bordered report-table report-compact text-center">
                <thead>
                    <tr>
                        <th rowspan="2">PARAMETER</th>
                        <th rowspan="2">STD</th>
                        <th colspan="16">CEK SETIAP 30 MENIT</th>
                    </tr>
                    <tr>
                        @for ($i = 1; $i <= 16; $i++)
                            <th>{{ $i }}</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @foreach ([
                        'CEK KEBOCORAN VALVE',
                        'TEMPERATURE LS',
                        'TEMPERATURE SA',
                        'ASEPTIC CHAMBER',
                        'AIR KNIFE',
                        'STEAM BARRIER',
                        'PEROXIDE BATH',
                        'PEROXIDE TANK',
                        'TEMP PACK TOP',
                        'TEMP PACK BOTTOM',
                        'AIR SUPERHEATER',
                        'CONC PEROXIDE',
                        'COOLING JAW (R)',
                        'COOLING JAW (L)',
                        'LS PRESSURE',
                        'JAWS PRESSURE',
                        'CUTTING PRESSURE',
                        'VOL PACK KIRI',
                        'VOL PACK KANAN',
                        'VOL RATA-RATA'
                    ] as $param)
                        <tr>
                            <th class="text-start">{{ $param }}</th>
                            <td>--</td>
                            @for ($i = 1; $i <= 16; $i++)
                                <td></td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- ================= STRIP & PAPER ================= --}}
            <div class="row g-2">
                <div class="col-md-6">
                    <h6 class="fw-bold mb-1">STRIP CHANGE</h6>
                    <table class="table table-bordered report-table report-compact text-center">
                        <tr>
                            <th>No</th><th>Time</th><th>No Order</th>
                            <th>No Reel</th><th>Counter</th><th>Ket</th>
                        </tr>
                        @for ($i = 1; $i <= 5; $i++)
                            <tr>
                                <td>{{ $i }}</td><td>-</td><td>-</td>
                                <td>-</td><td>-</td><td>-</td>
                            </tr>
                        @endfor
                    </table>
                </div>

                <div class="col-md-6">
                    <h6 class="fw-bold mb-1">PAPER CHANGE</h6>
                    <table class="table table-bordered report-table report-compact text-center">
                        <tr>
                            <th>No</th><th>Time</th><th>No Order</th>
                            <th>No Reel</th><th>Qty</th>
                            <th>Label</th><th>Counter</th><th>Ket</th>
                        </tr>
                        @for ($i = 1; $i <= 5; $i++)
                            <tr>
                                <td>{{ $i }}</td><td>-</td><td>-</td>
                                <td>-</td><td>-</td>
                                <td>-</td><td>-</td><td>-</td>
                            </tr>
                        @endfor
                    </table>
                </div>
            </div>

        </div>
    </div>

@endsection
