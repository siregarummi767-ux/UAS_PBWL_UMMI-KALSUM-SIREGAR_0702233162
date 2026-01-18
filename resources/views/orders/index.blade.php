<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pesanan | WEOSTC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#0f0f0f;color:white">

<nav class="navbar navbar-dark" style="background:#b30000">
    <div class="container">
        <span class="navbar-brand fw-bold">WEOSTC | DATA PESANAN</span>
        <a href="/dashboard" class="btn btn-dark btn-sm">Dashboard</a>
    </div>
</nav>

<div class="container mt-5">

    <h3 class="text-danger fw-bold mb-4 text-center">
        DAFTAR PESANAN MASUK
    </h3>

    <div class="table-responsive">
        <table class="table table-dark table-bordered">
            <thead class="table-danger text-dark">
                <tr class="text-center">
                    <th>#</th>
                    <th>Nama Pembeli</th>
                    <th>Email</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $o)
                <tr class="text-center">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $o->nama_pembeli }}</td>
                    <td>{{ $o->email ?? '-' }}</td>
                    <td class="text-danger fw-bold">{{ $o->nama_produk }}</td>
                    <td>{{ $o->jumlah }}</td>
                    <td>Rp {{ number_format($o->total_harga,0,',','.') }}</td>
                    <td>
                        <span class="badge bg-warning text-dark">
                            {{ $o->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        Belum ada pesanan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
