@extends('layouts.app')

@section('title', 'Checklist Operasional')

@section('content')

    <style>
        :root {
            --border-color: #bdc3c7;
            --header-bg: #f8f9fa;
            --text-main: #2d3436;
            --accent: #0984e3;
        }

        /* Layout Reset */
        .checklist-wrapper {
            font-family: &#39;
            Inter&#39;
            ,
            -apple-system,
            BlinkMacSystemFont,
            sans-serif;
            color: var(--text-main);
            background: #fff;
            padding: 20px;
        }

        /* Simple Grid Table */
        .table-clean {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0;
        }

        .table-clean th {
            background: var(--header-bg);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 8px;
            border: 1px solid var(--border-color);
            color: #636e72;
        }

        .table-clean td {
            border: 1px solid var(--border-color);
            padding: 8px 12px;
            font-size: 12px;
            line-height: 1.4;
        }

        /* Section Headers */
        .row-section {
            background-color: #2d3436 !important;
            color: white;
            font-weight: 700;
            text-align: left;
            font-size: 11px;
            letter-spacing: 1px;
        }

        .row-section td {
            padding: 6px 15px !important;
            border: none !important;
        }

        /* Input Styling */
        .data-input {
            font-weight: 600;
            color: var(--accent);
        }

        .step-box {
            background: #dfe6e9;
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 10px;
        }

        /* Simple Footer Grid */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 2fr 2fr;
            border: 1px solid var(--border-color);
            border-top: none;
        }

        .info-block {
            border-right: 1px solid var(--border-color);
            padding: 15px;
        }

        .info-block:last-child {
            border-right: none;
        }

        .info-label {
            font-size: 10px;
            color: #636e72;
            text-transform: uppercase;
            margin-bottom: 5px;
            display: block;
        }

        .info-value {
            font-weight: 600;
            font-size: 13px;
        }

        .footer-meta {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            background: #fdfdfd;
            border-top: 1px solid var(--border-color);
        }

        .meta-item {
            padding: 8px 15px;
            border-right: 1px solid var(--border-color);
            font-size: 11px;
        }

        .meta-item:last-child {
            border-right: none;
        }

        .notes-area {
            border: 1px solid var(--border-color);
            border-top: none;
            padding: 15px;
            font-size: 11px;
            background: #fff;
        }

        @media print {
            .checklist-wrapper {
                padding: 0;
            }

            .table-clean th {
                background: #eee !important;
                color: #000;
            }
        }
    </style>

    <div class="container-fluid py-4">
        <div class="checklist-wrapper shadow-sm border">

            <div class="table-responsive">
                <table class="table-clean">
                    <thead>
                        <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Item</th>
                            <th rowspan="2">Step</th>
                            <th colspan="2" class="text-center">EXAMPLE</th>
                            <th colspan="2" class="text-center">1st / 2nd LINE</th>
                        </tr>
                        <tr>
                            <th class="text-center">Status</th>
                            <th class="text-center">Jam</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Jam</th>
                        </tr>

                        <tr class="row-section">
                            <td colspan="7">Material, Equipments, Check, Clean</td>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- UTILITY --}}
                        <tr>
                            <td class="text-center text-muted">01</td>
                            <td>Utility supply (water, air, steam, ice water)</td>
                            <td class="text-center">
                                <span class="step-box">1</span>
                            </td>
                            <td class="text-center fw-semibold">OK</td>
                            <td class="text-center text-muted small">06:00</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">02</td>
                            <td>Mixing and kitchen area clean</td>
                            <td class="text-center"><span class="step-box">1</span></td>
                            <td class="text-center fw-semibold">OK</td>
                            <td class="text-center text-muted small">06:00</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">03</td>
                            <td>Mixing equipments clean and ready use</td>
                            <td class="text-center"><span class="step-box">1</span></td>
                            <td class="text-center fw-semibold">OK</td>
                            <td class="text-center text-muted small">06:00</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">04</td>
                            <td>Blending tank and transfer line clean</td>
                            </td>
                            <td class="text-center"><span class="step-box">1</span></td>
                            <td class="text-center fw-semibold">OK</td>
                            <td class="text-center text-muted small">06:00</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">05</td>
                            <td>Material (clean, correct quantity and quality) ready use in mixer room</td>
                            </td>
                            <td class="text-center"><span class="step-box">1</span></td>
                            <td class="text-center fw-semibold">OK</td>
                            <td class="text-center text-muted small">06:00</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>

                        {{-- PRODUCTION --}}
                        <tr class="row-section">
                            <td colspan="8">Production</td>
                        </tr>
                        <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Item</th>
                            <th rowspan="2">Standard</th>
                            <th rowspan="2">Step</th>
                            <th colspan="2" class="text-center">EXAMPLE</th>
                            <th colspan="2" class="text-center">1st / 2nd LINE</th>
                        </tr>
                        <tr>
                            <th class="text-center">Status</th>
                            <th class="text-center">Jam</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Jam</th>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">06</td>
                            <td>Recipe Quantity</td>
                            <td class="text-center">-</td>
                            <td class="text-center"><span class="step-box">1</span></td>
                            <td class="text-center text-muted small"></td>
                            <td class="data-input text-center">12000</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">07</td>
                            <td>Hot water preparation</td>
                            <td class="text-center fw-bold">80 - 85 °C</td>
                            <td class="text-center"><span class="step-box">2</span></td>
                            <td class="text-center text-muted small">80 °C</td>
                            <td class="data-input text-center">82 °C</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">08</td>
                            <td>Water transfer to T051/T251</td>
                            <td class="text-center fw-bold"></td>
                            <td class="text-center"><span class="step-box">2</span></td>
                            <td class="text-center text-muted small">80 °C</td>
                            <td class="data-input text-center">06:15</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">09</td>
                            <td>Hot water transfer to mixing tank </td>
                            <td class="text-center fw-bold">-</td>
                            <td class="text-center"><span class="step-box">3</span></td>
                            <td class="text-center text-muted small">3500</td>
                            <td class="data-input text-center">06:30</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">10</td>
                            <td>Start ALMIX (L009)</td>
                            <td class="text-center fw-bold">-</td>
                            <td class="text-center"><span class="step-box">4</span></td>
                            <td class="text-center text-muted small">-</td>
                            <td class="data-input text-center">06:30</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>

                        {{-- SUC --}}
                        <tr class="row-section">
                            <td colspan="8">SUC 01 / SUC05 / TMILK2 / TRINK2</td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">11</td>
                            <td>Mixing 1 Choco Slurry (S1 83-93) (S5 85-90) (TM/TR 80-90)</td>
                            <td class="text-center">90 °C</td>
                            <td class="text-center"><span class="step-box">5</span></td>
                            <td class="text-center text-muted small">90</td>
                            <td class="data-input text-center">06:40</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">12</td>
                            <td>Choco Circulation</td>
                            <td class="text-center">15 min</td>
                            <td class="text-center"><span class="step-box">6</span></td>
                            <td class="text-center text-muted small">90</td>
                            <td class="data-input text-center">06:40</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">13</td>
                            <td>Mixing 2 (S1 68-78) (S5 70-80) (TM/TR 75-80)</td>
                            <td class="text-center">90 °C</td>
                            <td class="text-center"><span class="step-box">6</span></td>
                            <td class="text-center text-muted small">90</td>
                            <td class="data-input text-center">06:40</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">14</td>
                            <td>Circulation</td>
                            <td class="text-center">15 min</td>
                            <td class="text-center"><span class="step-box">6</span></td>
                            <td class="text-center text-muted small">90</td>
                            <td class="data-input text-center">06:40</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">15</td>
                            <td>Mixing 3 (S1/TM 40-50) (S5 35-50) (TR 40-55)</td>
                            <td class="text-center">90 °C</td>
                            <td class="text-center"><span class="step-box">7</span></td>
                            <td class="text-center text-muted small">90</td>
                            <td class="data-input text-center">06:40</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">16</td>
                            <td>Choco Slurry Transfer</td>
                            <td class="text-center">-</td>
                            <td class="text-center"><span class="step-box">7</span></td>
                            <td class="text-center text-muted small">90</td>
                            <td class="data-input text-center">06:40</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">16</td>
                            <td>FM Transfer</td>
                            <td class="text-center">-</td>
                            <td class="text-center"><span class="step-box">8</span></td>
                            <td class="text-center text-muted small">90</td>
                            <td class="data-input text-center">06:40</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">17</td>
                            <td>Water Transfer (SR/FR)</td>
                            <td class="text-center">-</td>
                            <td class="text-center"><span class="step-box">8</span></td>
                            <td class="text-center text-muted small">90</td>
                            <td class="data-input text-center">06:40</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">18</td>
                            <td>Circulation + PSUC01 (menit ke-10) (khusus SUC01)</td>
                            <td class="text-center">15 min</td>
                            <td class="text-center"><span class="step-box">9</span></td>
                            <td class="text-center text-muted small">90</td>
                            <td class="data-input text-center">06:40</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>

                        {{-- SUC --}}
                        <tr class="row-section">
                            <td colspan="8">SUC 02 </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">19</td>
                            <td>Mixing 1 A02</td>
                            <td class="text-center">68-78</td>
                            <td class="text-center"><span class="step-box">5</span></td>
                            <td class="text-center text-muted small">06:35</td>
                            <td class="data-input text-center">06:40</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">20</td>
                            <td>Circulation</td>
                            <td class="text-center">15 min</td>
                            <td class="text-center"><span class="step-box">6</span></td>
                            <td class="text-center text-muted small">06:35</td>
                            <td class="data-input text-center">06:40</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">21</td>
                            <td>Mixing 2 MPSK04+EST02+SWS03+MLFM02</td>
                            <td class="text-center">68-78</td>
                            <td class="text-center"><span class="step-box">7</span></td>
                            <td class="text-center text-muted small">06:35</td>
                            <td class="data-input text-center">06:40</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">22</td>
                            <td>FM Transfer / W Transfer (FR)</td>
                            <td class="text-center">-</td>
                            <td class="text-center"><span class="step-box">8</span></td>
                            <td class="text-center text-muted small">06:35</td>
                            <td class="data-input text-center">06:40</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">23</td>
                            <td>Circulation + PSUC02 (menit ke-10)</td>
                            <td class="text-center">15 min</td>
                            <td class="text-center"><span class="step-box">9</span></td>
                            <td class="text-center text-muted small">06:35</td>
                            <td class="data-input text-center">06:40</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>

                        {{-- FINALIZE --}}
                        <tr class="row-section">
                            <td colspan="8">Finalize </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">24</td>
                            <td>Finalize ALMIX</td>
                            <td class="text-center fw-bold">40 - 50 °C</td>
                            <td class="text-center"><span class="step-box">10</span></td>
                            <td class="text-center text-muted small">08:05</td>
                            <td class="data-input text-center">08:10</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">25</td>
                            <td>Agitating in mixing tank</td>
                            <td class="text-center fw-bold">-</td>
                            <td class="text-center"><span class="step-box">11</span></td>
                            <td class="text-center text-muted small">08:05</td>
                            <td class="data-input text-center">08:10</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">25</td>
                            <td>QC Checking</td>
                            <td class="text-center fw-bold">-</td>
                            <td class="text-center"><span class="step-box">11</span></td>
                            <td class="text-center text-muted small">08:05</td>
                            <td class="data-input text-center">08:10</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">27</td>
                            <td>Finalize Volume / Convertion</td>
                            <td class="text-center fw-bold">-</td>
                            <td class="text-center"><span class="step-box">12</span></td>
                            <td class="text-center text-muted small">08:05</td>
                            <td class="data-input text-center">08:10</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">28</td>
                            <td>Water add 25-30oC</td>
                            <td class="text-center fw-bold">-</td>
                            <td class="text-center"><span class="step-box">13</span></td>
                            <td class="text-center text-muted small">08:05</td>
                            <td class="data-input text-center">08:10</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">29</td>
                            <td>QC Checking</td>
                            <td class="text-center fw-bold">-</td>
                            <td class="text-center"><span class="step-box">14</span></td>
                            <td class="text-center text-muted small">08:05</td>
                            <td class="data-input text-center">08:10</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">30</td>
                            <td>Final Volume / Convertion</td>
                            <td class="text-center fw-bold">-</td>
                            <td class="text-center"><span class="step-box">14</span></td>
                            <td class="text-center text-muted small">08:05</td>
                            <td class="data-input text-center">08:10</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center text-muted">31</td>
                            <td>QC Approval / Temp (S1/TM 40-50)(S2 38-55)(S5 35-50)(TR 40-55)</td>
                            <td class="text-center fw-bold">45 °C</td>
                            <td class="text-center"><span class="step-box">15</span></td>
                            <td class="text-center text-muted small">09:05</td>
                            <td class="data-input text-center text-success">09:05</td>
                            <td class="text-center">
                                <input type="text" class="form-control form-control-sm text-center" placeholder="OK">
                            </td>
                            <td class="text-center">
                                <input type="time" class="form-control form-control-sm">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- BOTTOM INFO GRID --}}
            <div class="info-grid">
                <div class="info-block d-flex flex-column justify-content-center align-items-center">
                    <span class="info-label">Pic Signature</span>
                    <div class="mt-2 fw-bold" style="border-bottom: 1px solid #000; padding: 0 20px;">Irfan Nursyifa</div>
                </div>
                <div class="info-block">
                    <div class="row g-3">
                        <div class="col-6">
                            <span class="info-label">Mix Tank No</span>
                            <div class="info-value">T041</div>
                        </div>
                        <div class="col-6">
                            <span class="info-label">Blending Tank</span>
                            <div class="info-value">T092</div>
                        </div>
                        <div class="col-12">
                            <span class="info-label">SKU / Variant</span>
                            <div class="info-value">SUC 01 / Choco</div>
                        </div>
                    </div>
                </div>
                <div class="info-block">
                    <div class="row g-3">
                        <div class="col-6">
                            <span class="info-label">Batch Number</span>
                            <div class="info-value">001</div>
                        </div>
                        <div class="col-6">
                            <span class="info-label">Team Leader</span>
                            <div class="info-value">Karno</div>
                        </div>
                        <div class="col-12">
                            <span class="info-label">Automation Officer</span>
                            <div class="info-value">Tomi</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-meta">
                <div class="meta-item"><span class="text-muted">Date:</span> <strong>06-Apr-2024</strong></div>
                <div class="meta-item"><span class="text-muted">Day:</span> <strong>Saturday</strong></div>
                <div class="meta-item"><span class="text-muted">Section:</span> <strong>Processing</strong></div>
                <div class="meta-item text-end"><span class="text-muted">Status:</span> <span
                        class="badge bg-success">COMPLETED</span></div>
            </div>

            <div class="notes-area">
                <div class="fw-bold mb-1 text-uppercase" style="font-size: 10px; color: #636e72;">Operator Notes</div>
                <div class="text-muted">
                    Mixing 2: SUC01=A01 | SUC05=ESME01+MS17+SWSO3<br>
                    Mixing 3: SUC01=MPFCO8+MPSKO4+SWSO3+ESTO2
                </div>
            </div>
        </div>


    </div>

@endsection
