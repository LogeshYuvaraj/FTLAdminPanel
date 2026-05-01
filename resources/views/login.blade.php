<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - Admin</title>

    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('assets/vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">

    <!-- main css -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <link rel="shortcut icon" href="{{ asset('assets/images/logo_bbg_trans.jpeg') }}">
</head>

<body>
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth px-0">
                <div class="row w-100 mx-0">
                    <div class="col-lg-4 mx-auto">

                        <div class="auth-form-light text-left py-5 px-4 px-sm-5">
                            <div class="brand-logo text-center">
                                <img src="{{ asset('assets/images/logo_bbg_trans.png') }}" alt="logo">
                            </div>

                            <h4 class="text-center">Hello! let's get started</h4>
                            <h6 class="font-weight-light text-center">Sign in to continue.</h6>

                            <!-- Login Form -->
                            <form class="pt-3" method="POST" action="{{ route('login') }}">
                                @csrf

                                <!-- Email -->
                                <div class="form-group">
                                    <input
                                        type="email"
                                        name="email"
                                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                                        placeholder="Email Address"
                                        value="{{ old('email') }}"
                                        required autofocus>

                                    @error('email')
                                    <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Password with Toggle -->
                                <div class="form-group">
                                    <div class="input-group">
                                        <input
                                            id="login-password"
                                            type="password"
                                            name="password"
                                            class="form-control form-control-lg @error('password') is-invalid @enderror"
                                            placeholder="Password"
                                            required>

                                        <div class="input-group-append">
                                            <span class="input-group-text"
                                                onclick="togglePassword('login-password', this)"
                                                style="cursor:pointer;">
                                                <i class="fa fa-eye"></i>
                                            </span>
                                        </div>
                                    </div>

                                    @error('password')
                                    <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Submit -->
                                <div class="mt-3 text-center">
                                    <button type="submit"
                                        class="btn btn-primary btn-lg btn-block font-weight-medium">
                                        SIGN IN
                                    </button>
                                </div>

                                <!-- Remember / Forgot -->
                                <div class="my-2 d-flex flex-column align-items-center">

                                    <div class="form-check text-center">
                                        <label class="form-check-label text-muted d-flex align-items-center justify-content-center">
                                            <input type="checkbox"
                                                class="form-check-input me-2"
                                                name="remember">
                                            Keep me signed in
                                        </label>
                                    </div>

                                    @if (Route::has('password.request'))
                                    <a class="auth-link text-black mt-2"
                                        href="{{ route('password.request') }}">
                                        Forgot password?
                                    </a>
                                    @endif

                                </div>



                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- scripts -->
    <script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('assets/js/template.js') }}"></script>
    <script src="{{ asset('assets/js/settings.js') }}"></script>
    <script src="{{ asset('assets/js/todolist.js') }}"></script>

    <!-- password toggle script -->
    <script>
        function togglePassword(inputId, el) {
            const input = document.getElementById(inputId);
            const icon = el.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

</body>

</html>