<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login</title>

    <link rel="icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/material.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style-preset.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dapurarsip.css') }}">
</head>

<body>

    <div class="auth-main">
        <div class="auth-wrapper v3">
            <div class="auth-form">
                <div class="auth-header">
                    <a href="javascript:void(0);"
                        class="d-flex align-items-center gap-2 app-brand text-decoration-none">
                        <img src="{{ asset('arpus.svg') }}" alt="logo" class="app-logo">
                        <span class="app-brand-text">ARPUS SPACE</span>
                    </a>
                </div>

                <div class="card my-5">
                    <div class="card-body">

                        <div class="d-flex justify-content-center align-items-end mb-4">
                            <h3 class="mb-0"><b>
                                    <center>Login</center>
                                </b></h3>
                        </div>
                        <br>
                        <!-- FORM LOGIN -->
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Username"
                                    required autofocus>
                            </div>
                            <br>
                            <div class="form-group mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control"
                                        placeholder="Password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggle-password"
                                        onclick="toggleLoginPassword(this)" aria-label="Tampilkan password"
                                        aria-pressed="false">
                                        <i class="ti ti-eye" id="password-icon"></i>
                                    </button>
                                </div>
                            </div>
                            <br>
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary">Login</button>
                            </div>
                        </form>
                        <!-- END FORM LOGIN -->

                    </div>
                </div>

                <div class="auth-footer row">
                    <div class="col my-1">
                        <p class="m-0">Copyright 2025 © <a href="#">Dinas Komunikasi dan Informatika</a></p>
                    </div>
                    <div class="col-auto my-1">
                        {{-- <ul class="list-inline footer-link mb-0">
                            <li class="list-inline-item"><a href="#">Home</a></li>
                            <li class="list-inline-item"><a href="#">Privacy Policy</a></li>
                            <li class="list-inline-item"><a href="#">Contact us</a></li>
                        </ul> --}}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
    {{-- <script src="{{ asset('assets/js/fonts/custom-font.js') }}"></script> --}}
    <script src="{{ asset('assets/js/pcoded.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>

    <script>
        function toggleLoginPassword(button) {
            const input = document.getElementById('password');
            const icon = document.getElementById('password-icon');
            const show = input.type === 'password';

            input.type = show ? 'text' : 'password';
            icon.classList.toggle('ti-eye', !show);
            icon.classList.toggle('ti-eye-off', show);
            button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            button.setAttribute('aria-pressed', String(show));
            input.focus();
        }
    </script>

</body>

</html>
