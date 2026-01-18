<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data User | WEOSTC</title>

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

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            height: 100vh;
            background: linear-gradient(180deg, #b30000, #ff1a1a);
            position: fixed;
            padding-top: 20px;
            box-shadow: 5px 0 25px rgba(255,0,0,.6);
        }

        .sidebar h4 {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: .3s;
        }

        .sidebar a:hover {
            background: rgba(0,0,0,.3);
            padding-left: 30px;
        }

        /* CONTENT */
        .content {
            margin-left: 240px;
            padding: 40px;
        }

        .topbar {
            background: #111;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(255,0,0,.4);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* TABLE */
        .table {
            color: white;
        }

        .table thead {
            background: linear-gradient(90deg, #b30000, #ff1a1a);
        }

        .table tbody tr {
            background: #111;
            transition: .3s;
        }

        .table tbody tr:hover {
            background: #1c0000;
            transform: scale(1.01);
        }

        .badge-active {
            background: limegreen;
            color: black;
        }

        .badge-user {
            background: #ff2e2e;
        }

        footer {
            margin-top: 40px;
            text-align: center;
            color: #777;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>WEOSTC</h4>
    <a href="/dashboard"><i class="fas fa-home"></i> Dashboard</a>
    <a href="/products"><i class="fas fa-box"></i> Produk</a>
    <a href="/kategori"><i class="fas fa-tags"></i> Kategori</a>
    <a href="/pesanan"><i class="fas fa-shopping-cart"></i> Pesanan</a>
    <a href="/users"><i class="fas fa-users"></i> User</a>
    <a href="/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- TOPBAR -->
    <div class="topbar">
        <h5><i class="fas fa-users"></i> Data User</h5>
        <span>Admin: <b>{{ auth()->user()->name }}</b></span>
    </div>

    <!-- TABLE USER -->
    <div class="card bg-dark border-0 shadow">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->alamat ?? '-' }}</td>
                        <td>
                            <span class="badge badge-active">AKTIF</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

    <footer>
        © 2026 WEOSTC Admin Panel
    </footer>

</div>

</body>
</html>
