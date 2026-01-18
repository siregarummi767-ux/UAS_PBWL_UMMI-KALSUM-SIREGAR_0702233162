<!DOCTYPE html>
<html>
<head>
    <title>Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<div class="container mt-5 col-md-6">

    <h3 class="text-danger mb-4">Transaksi Produk</h3>

    <div class="card bg-black border-danger mb-3">
        <div class="card-body">
            <h5 class="text-danger">{{ $product->nama_produk }}</h5>
            <p>{{ $product->deskripsi }}</p>
            <p class="fw-bold">Harga: Rp {{ number_format($product->harga) }}</p>
            <p>Stok tersedia: {{ $product->stok }}</p>
        </div>
    </div>

    <form action="/transaksi" method="POST">
        @csrf

        <input type="hidden" name="product_id" value="{{ $product->id }}">

        <div class="mb-3">
            <label>Jumlah Beli</label>
            <input type="number" name="qty" class="form-control" min="1" required>
        </div>

        <button class="btn btn-danger w-100">
            PROSES TRANSAKSI
        </button>
    </form>

</div>

</body>
</html>
