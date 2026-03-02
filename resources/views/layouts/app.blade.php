<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Tabler Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />

    {{-- Template CSS --}}
    <link rel="stylesheet" href="{{ asset('css/template/kaiadmin.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>

<style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }


        .dashboard-at {
            border: none;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .05);
        }

        /* table {
            font-size: 12px !important;
        }

        .table th,
        .table td {
            padding: 4px 6px !important;
            vertical-align: middle;
        } */

        table th, table td {
            font-size: 12px;
            text-align: center;
            vertical-align: middle;
        }

        table th:first-child,
        table td:first-child {
            text-align: left;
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

         /* Parameter Grid */
        .check-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            border-left: 1px solid var(--table-border);
        }
        .check-cell {
            border-right: 1px solid var(--table-border);
            border-bottom: 1px solid var(--table-border);
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Roboto Mono', monospace;
            font-size: 0.7rem;
        }
        .check-header {
            background: var(--primary-dark);
            color: black;
            font-weight: bold;
            font-size: 14px;
            height: 24px;
        }
    </style>

<body>
    <div class="wrapper">

        {{-- Sidebar --}}
        @include('layouts.sidebar')

        <div class="main-panel">

            {{-- Header --}}
            <div class="main-header">
                @include('layouts.navbar-header')
            </div>

            {{-- Content --}}
            <div class="container">
                <div class="page-inner">

                    {{-- Page Title --}}
                    <div class="card card-body mb-3" style="  background: linear-gradient(135deg, #14438B 0%, #2b6cdb 100%);">
                        <h4 class="text-white mb-0">
                            @yield('title')
                        </h4>
                    </div>

                    {{-- Page Content --}}
                    @yield('content')

                </div>
            </div>

            {{-- Footer --}}
            <footer class="footer text-center py-3">
                &copy; najwa
            </footer>

        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    {{-- PAGE SCRIPTS --}}
    @stack('scripts')
</body>

</html>
