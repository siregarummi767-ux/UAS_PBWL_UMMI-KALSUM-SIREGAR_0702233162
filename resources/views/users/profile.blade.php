<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Akun Saya | WEOSTC</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: radial-gradient(circle at top, #1a0000, #000);
            color: white;
            font-family: 'Segoe UI', sans-serif;
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(90deg, #b30000, #ff1a1a);
            box-shadow: 0 0 20px rgba(255,0,0,.6);
        }

        /* CARD */
        .card {
            background: linear-gradient(145deg, #0f0f0f, #1c0000);
            border: none;
            border-radius: 18px;
            box-shadow: 0 0 30px rgba(255,0,0,.4);
        }

        .profile-icon {
            width: 110px;
            height: 110px;
            background: red;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: black;
            margin: auto;
            box-shadow: 0 0 25px red;
        }

        .stat {
            background: #111;
            border-radius: 14px;
            padding: 20px;
            text-align: center;
            transition: .3s;
        }

        .stat:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 25px red;
        }

        footer {
            margin-top: 60px;
            text-align: center;
            color: #777;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark">
    <div class="container">
        <span class="navbar-brand fw-bold">WEOSTC STORE</span>
        <div>
            <a href="/kategori" class="btn btn-dark btn-sm">Belanja</a>
            <a href="/logout" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">

    <!-- PROFILE CARD -->
    <div class="card p-4 mb-4 text-center">
        <div class="profile-icon mb-3">
            <i class="fas fa-user"></i>
        </div>

        <h4 class="fw-bold">{{ auth()->user()->name }}</h4>
        <p class="text-muted">{{ auth()->user()->email }}</p>

        <span class="badge bg-success">AKUN AKTIF</span>
    </div>

    <!-- STATS -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="stat">
                <h3>3</h3>
                <small>Total Pesanan</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat">
                <h3>2</h3>
                <small>Pesanan Diproses</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat">
                <h3>1</h3>
                <small>Pesanan Selesai</small>
            </div>
        </div>
    </div>

    <!-- DETAIL USER -->
    <div class="card p-4 mt-4">
        <h5 class="mb-3"><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</h5>
        <p>{{ auth()->user()->alamat ?? 'Alamat belum diisi' }}</p>

        <a href="#" class="btn btn-danger mt-3">
            <i class="fas fa-edit"></i> Edit Profil
        </a>
    </div>

</div>

<footer>
    © 2026 WEOSTC Store
</footer>

</body>
</html>
