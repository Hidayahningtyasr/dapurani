<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('app.name') }}</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">

    <style>
        .login-page {
            background: linear-gradient;
        }
        .login-box {
            width: 400px;
        }
        .login-logo {
            margin-bottom: 25px;
        }
        .login-logo a {
            color: #000000;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        .login-card-body {
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .login-box-msg {
            font-size: 1.1rem;
            font-weight: 300;
            margin-bottom: 20px;
        }
        .input-group-text {
            border: none;
            background-color: transparent;
        }
        .form-control {
            border: none;
            border-bottom: 2px solid #ddd;
            border-radius: 0;
            padding-left: 0;
        }
        .form-control:focus {
            border-color: #764ba2;
            box-shadow: none;
        }
        .btn-primary {
            background: #ffb3d7;
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        .btn-primary:hover {
            background:  #ffb3d7;
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .remember-me {
            display: flex;
            align-items: center;
        }
        .remember-me input {
            margin-right: 5px;
        }
        .forgot-password {
            color: #764ba2;
        }
        .forgot-password:hover {
            color: #667eea;
            text-decoration: none;
        }
        .register-link {
            color: #764ba2;
        }
        .register-link:hover {
            color: #667eea;
            text-decoration: none;
        }
        .invalid-feedback {
            font-size: 0.85rem;
            margin-top: 5px;
        }
    </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="login-logo">
        <a href="{{ url('/') }}"><b>{{ config('app.name') }}</b></a>
    </div>
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Sign in to start your session</p>

            <form action="{{ route('login') }}" method="post">
                @csrf
                <div class="mb-3">
                    <div class="input-group">
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" value="{{ old('email') }}" required autofocus>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="input-group">
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="row mb-3">
                    <div class="col-8">
                        <div class="remember-me">
                            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label for="remember">Remember Me</label>
                        </div>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                    </div>
                </div>
            </form>

            @if (Route::has('password.request'))
                <p class="mb-1 text-center">
                    <a href="{{ route('password.request') }}" class="forgot-password">Forgot your password?</a>
                </p>
            @endif

            @if (Route::has('register'))
                <p class="mb-0 text-center">
                    <a href="{{ route('register') }}" class="register-link">Register a new account</a>
                </p>
            @endif
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.1/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
    // Add animation to form submission
    $('form').on('submit', function() {
        $(this).find('button[type="submit"]')
            .prop('disabled', true)
            .html('<i class="fas fa-spinner fa-spin"></i> Signing in...');
    });

    // Add animation to input fields
    $('.form-control').on('focus', function() {
        $(this).closest('.input-group').addClass('border-primary');
    }).on('blur', function() {
        $(this).closest('.input-group').removeClass('border-primary');
    });
});
</script>
</body>
</html>
