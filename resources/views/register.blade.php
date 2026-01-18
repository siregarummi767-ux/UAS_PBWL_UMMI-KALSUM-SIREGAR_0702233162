<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register | WEOSTC</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            min-height:100vh;
            background:linear-gradient(135deg,#000,#1a0000);
            display:flex;
            justify-content:center;
            align-items:center;
            color:white;
            font-family:'Segoe UI',sans-serif;
        }

        .register-box{
            width:100%;
            max-width:420px;
            background:linear-gradient(145deg,#0e0e0e,#1f0000);
            padding:35px;
            border-radius:18px;
            box-shadow:0 0 40px rgba(255,0,0,.6);
            animation:fadeSlide .6s ease;
        }

        @keyframes fadeSlide{
            from{opacity:0; transform:translateY(40px);}
            to{opacity:1; transform:translateY(0);}
        }

        h3{
            text-align:center;
            font-weight:900;
            margin-bottom:25px;
            text-shadow:0 0 15px red;
        }

        input{
            background:#111 !important;
            border:1px solid #333 !important;
            color:white !important;
        }

        input::placeholder{
            color:#bbb;
        }

        input:focus{
            border-color:red !important;
            box-shadow:0 0 10px red !important;
        }

        button{
            width:100%;
            background:linear-gradient(90deg,#b30000,#ff1a1a);
            border:none;
            padding:10px;
            font-weight:bold;
            color:white;
            box-shadow:0 0 20px rgba(255,0,0,.6);
            transition:.3s;
        }

        button:hover{
            box-shadow:0 0 35px red;
            transform:translateY(-2px);
        }

        .link{
            text-align:center;
            margin-top:15px;
            font-size:14px;
        }

        .link a{
            color:#ff4d4d;
            text-decoration:none;
        }

        .link a:hover{
            text-decoration:underline;
        }
    </style>
</head>
<body>

<div class="register-box">

    <h3>REGISTER WEOSTC</h3>

    <form method="POST" action="/register">
        @csrf

        <div class="mb-3">
            <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required>
        </div>

        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>

        <div class="mb-4">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button type="submit">DAFTAR</button>
    </form>

    <div class="link">
        Sudah punya akun? <a href="/login">Login</a>
    </div>

</div>

</body>
</html>
    