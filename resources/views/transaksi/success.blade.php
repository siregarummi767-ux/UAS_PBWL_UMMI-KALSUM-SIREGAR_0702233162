<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Berhasil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container mt-5 col-md-6 text-center">

    <h3 class="text-success mb-3">TRANSAKSI BERHASIL</h3>

    <div class="card bg-black border-success">
        <div class="card-body">
            <p>Produk: <b>{{ $product->nama_produk }}</b></p>
            <p>Jumlah: {{ $qty }}</p>
            <p>Total Bayar:</p>
            <h4 class="text-success">
                Rp {{ number_format($total,0,',','.') }}
            </h4>
        </div>
    </div>

    <a href="/kategori" class="btn btn-danger mt-4">
        Kembali ke Produk
    </a>

</div>

</body>
</html>
