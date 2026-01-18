<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | WEOSTC</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #000000, #8b0000);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-box {
            width: 380px;
            background: #111;
            border-radius: 10px;
            box-shadow: 0 0 30px rgba(255,0,0,.4);
            padding: 30px;
            color: #fff;
        }

        .login-box h3 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 25px;
            color: #ff2e2e;
        }

        .form-control {
            background: #222;
            border: 1px solid #444;
            color: #fff;
        }

        .form-control:focus {
            background: #222;
            color: #fff;
            border-color: #ff2e2e;
            box-shadow: none;
        }

        .btn-login {
            background: #ff2e2e;
            border: none;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #c90000;
        }

        .login-footer {
            text-align: center;
            margin-top: 15px;
        }

        .login-footer a {
            color: #ff2e2e;
            text-decoration: none;
        }

        .alert {
            background: #8b0000;
            border: none;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h3><i class="fas fa-user-shield"></i> WEOSTC ADMIN</h3>

    @if(session('error'))
        <div class="alert alert-danger text-center">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="admin@email.com" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <button class="btn btn-login w-100 text-white">
            <i class="fas fa-sign-in-alt"></i> Login
        </button>
    </form>

    <div class="login-footer">
        <small>© WEOSTC Clothing</small><br>
        <a href="/register">Register Akun</a>
    </div>
</div>

</body>
</html>
