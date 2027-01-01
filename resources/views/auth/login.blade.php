
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sign in · CleanStock</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Laravel Vite CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body.login-page {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f4f7fb;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        .login-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 35px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: #2563eb;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .login-brand h3 {
            font-size: 22px;
            font-weight: 700;
            margin: 0;
            color: #172554;
        }

        .login-brand p {
            font-size: 10px;
            letter-spacing: 1.5px;
            color: #64748b;
            margin: 3px 0 0;
        }

        .login-card h1 {
            font-size: 28px;
            font-weight: 700;
            color: #172554;
            margin-bottom: 8px;
        }

        .muted {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
        }

        .form-control {
            padding: 11px 13px;
            border-radius: 8px;
            border-color: #dbe2ea;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .btn-primary {
            background: #2563eb;
            border: none;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .login-note {
            text-align: center;
            color: #64748b;
            font-size: 12px;
            margin-top: 25px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body class="login-page">

    <div class="login-card">

        <!-- Brand -->
        <div class="login-brand">
            <div class="brand-icon text-white">
                <i class="bi bi-box-seam"></i>
            </div>

            <div>
                <h3>CleanStock</h3>
                <p>WAREHOUSE MANAGEMENT</p>
            </div>
        </div>

        <!-- Heading -->
        <h1>Welcome back</h1>

        <p class="muted">
            Sign in to manage your warehouse inventory.
        </p>

        <!-- Error Message -->
        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <label class="form-label">Email address</label>

            <input
                class="form-control mb-3"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email"
                required
                autofocus
            >

            <label class="form-label">Password</label>

            <input
                class="form-control mb-3"
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <div class="form-check mb-4">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="remember"
                    value="1"
                    id="remember"
                >

                <label class="form-check-label" for="remember">
                    Keep me signed in
                </label>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Sign in
            </button>

        </form>

        <!-- Demo Account -->
        <div class="login-note">
            Demo: admin@cleanstock.test / password
        </div>

    </div>

</body>
</html>
