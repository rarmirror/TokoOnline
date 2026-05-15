<!DOCTYPE html>
{{-- File: resources/views/auth/login.blade.php --}}
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Projek Toko Online</title>

    {{-- Bootstrap 4 --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1a252f 0%, #2c3e50 50%, #3498db 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .login-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 40px 36px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-logo {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2c3e50, #3498db);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 22px;
            color: white;
            margin: 0 auto 14px;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
        }

        .login-title {
            font-size: 21px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 4px;
        }

        .login-subtitle {
            font-size: 13px;
            color: #95a5a6;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #495057;
            margin-bottom: 6px;
        }

        .input-group-icon {
            position: relative;
        }

        .input-group-icon i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
            font-size: 14px;
            z-index: 5;
        }

        .input-group-icon .form-control {
            padding-left: 38px;
            height: 44px;
            border-radius: 8px;
            font-size: 13.5px;
            border: 1.5px solid #dee2e6;
            transition: border-color .2s, box-shadow .2s;
        }

        .input-group-icon .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.15);
            outline: none;
        }

        .input-group-icon .form-control.is-invalid {
            border-color: #e74c3c;
        }

        .btn-login {
            width: 100%;
            height: 44px;
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity .2s, transform .1s;
            margin-top: 8px;
        }

        .btn-login:hover {
            opacity: 0.92;
            color: white;
        }

        .btn-login:active {
            transform: scale(0.98);
        }

        .alert {
            border-radius: 8px;
            font-size: 13px;
            padding: 12px 14px;
        }

        .login-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: #adb5bd;
        }

        /* Info akun untuk demo */
        .demo-info {
            background: #f0f8ff;
            border: 1px solid #bee3f8;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 20px;
            font-size: 12px;
            color: #2c5282;
        }
        .demo-info strong { color: #2b6cb0; }
        .demo-info .demo-row { display: flex; justify-content: space-between; margin-top: 4px; }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">

        {{-- Header --}}
        <div class="login-header">
            <div class="login-logo">TO</div>
            <div class="login-title">Projek Toko Online</div>
            <div class="login-subtitle">Masukkan email dan password untuk login</div>
        </div>

        {{-- Info akun demo --}}
        <div class="demo-info">
            <strong><i class="fa-solid fa-circle-info"></i> Akun Default:</strong>
            <div class="demo-row">
                <span>📧 admin@gmail.com</span>
                <span>🔑 password</span>
            </div>
        </div>

        {{-- Pesan sukses (setelah logout) --}}
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        {{-- Pesan error --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form Login --}}
        {{--
            ACTION  : POST ke route 'login.proses' → /login
            METHOD  : POST (wajib untuk keamanan, bukan GET)
            @csrf   : Token CSRF wajib ada di setiap form POST di Laravel
        --}}
        <form action="{{ route('login.proses') }}" method="POST" novalidate>
            @csrf

            {{-- Field Email --}}
            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-group-icon">
                    <i class="fa-solid fa-envelope"></i>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        placeholder="Masukkan Email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >
                </div>
                {{-- Tampilkan error email jika ada --}}
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Field Password --}}
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-group-icon">
                    <i class="fa-solid fa-lock"></i>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan Password"
                        autocomplete="current-password"
                        required
                    >
                </div>
            </div>

            {{-- Remember Me --}}
            <div class="form-group">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                    <label class="custom-control-label" for="remember" style="font-size:13px;color:#6c757d;">
                        Ingat saya
                    </label>
                </div>
            </div>

            {{-- Tombol Login --}}
            <button type="submit" class="btn-login">
                <i class="fa-solid fa-right-to-bracket"></i> &nbsp; Login
            </button>

        </form>

        <div class="login-footer">
            Web Programming. Studi Kasus Toko Online <strong>Kuliah.? BSI Aja !!!</strong>
        </div>

    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>