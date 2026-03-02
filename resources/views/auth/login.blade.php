<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - {{ config('app.name') }}</title>

    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('images/logoGF.png') }}" type="image/x-icon">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Tabler Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />

    {{-- Font --}}
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    {{-- Page CSS --}}
    <link rel="stylesheet" href="{{ asset('css/page-auth.css') }}">

    <style>
        .toggle-password-btn {
            display: none;
            cursor: pointer;
            z-index: 10;
        }

        .login-background {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
        }

        .login-background::before {
            content: "";
            background-image: url('{{ asset('images/GF.jpeg') }}');
            background-size: cover;
            background-position: center;
            position: absolute;
            inset: 0;
            opacity: 0.4;
            z-index: 0;
        }

        .container-fluid {
            position: relative;
            z-index: 1;
        }
    </style>
</head>

<body class="login-background">

    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">
        <div class="row w-100 bg-white rounded-4 shadow overflow-hidden" style="max-width: 960px;">

            {{-- KIRI --}}
            <div class="col-12 col-md-7 d-flex flex-column justify-content-center align-items-center text-center p-5">
                <div style="max-width: 200px; margin-bottom: 20px;">
                    <img src="{{ asset('images/logoGF.png') }}" class="img-fluid" style="max-width:200px;"
                        alt="Logo">
                </div>

                <h4 class="fw-bold mb-2">
                    Selamat Datang di
                    <span class="text-primary">{{ $profil->nama_aplikasi }}</span>
                </h4>
            </div>

            {{-- KANAN --}}
            <div class="col-12 col-md-5 d-flex align-items-center justify-content-center bg-light p-4">
                <div class="card shadow w-100 border-0" style="max-width: 400px; border-radius: 1rem;">
                    <div class="card-body px-4 py-4">

                        <h5 class="text-center mb-1 fw-semibold text-primary">
                            {{ $profil->nama_aplikasi }}
                        </h5>
                        <p class="text-center text-muted mb-4">
                            Silahkan login untuk masuk ke dashboard
                        </p>

                        {{-- ALERT --}}
                        <x-alert />

                        {{-- FORM LOGIN --}}
                        <form method="POST" action="{{ route('login.authenticate') }}">
                            @csrf

                            {{-- USERNAME --}}
                            <div class="form-floating mb-3">
                                <input type="text" name="username"
                                    class="form-control @error('username') is-invalid @enderror" placeholder="Username"
                                    value="{{ old('username') }}" required>

                                <label>
                                    <i class="ti ti-user"></i>
                                    <span class="ps-2">Username</span>
                                </label>

                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- PASSWORD --}}
                            <div class="form-floating mb-3 position-relative">
                                <input type="password" name="password" id="loginPassword"
                                    class="form-control @error('password') is-invalid @enderror" placeholder="Password"
                                    required>

                                <label for="loginPassword">
                                    <i class="ti ti-lock"></i>
                                    <span class="ps-2">Password</span>
                                </label>

                                <span
                                    class="position-absolute top-50 end-0 translate-middle-y pe-3 toggle-password-btn">
                                    <i class="ti ti-eye"></i>
                                </span>

                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- BUTTON --}}
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-3"
                                style="border-radius: .5rem;">
                                LOGIN
                            </button>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Toggle password --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const password = document.getElementById('loginPassword');
            const toggle = document.querySelector('.toggle-password-btn');

            function updateToggle() {
                toggle.style.display = password.value ? 'block' : 'none';
            }

            password.addEventListener('input', updateToggle);
            updateToggle();

            toggle.addEventListener('click', function() {
                const icon = this.querySelector('i');
                password.type = password.type === 'password' ? 'text' : 'password';
                icon.classList.toggle('ti-eye');
                icon.classList.toggle('ti-eye-off');
            });
        });
    </script>

</body>

</html>
