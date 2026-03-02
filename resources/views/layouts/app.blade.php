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

</head>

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
    {{-- PAGE SCRIPTS --}}
    @stack('scripts')
</body>

</html>
