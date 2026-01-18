<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk - WEOSTC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#0f0f0f; color:white">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-lg border-0" style="background:#1c1c1c">
                <div class="card-header text-center fw-bold" style="background:#b30000">
                    TAMBAH PRODUK WEOSTC
                </div>
                <a href="/products/create" class="btn btn-danger mb-3">
    + Tambah Produk
</a>

                <div class="card-body">

                    <form action="/products" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label text-danger">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control bg-dark text-light border-danger" placeholder="Contoh: Kaos WEOSTC" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-danger">Harga</label>
                            <input type="number" name="harga" class="form-control bg-dark text-light border-danger" placeholder="Contoh: 150000" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-danger">Stok</label>
                            <input type="number" name="stok" class="form-control bg-dark text-light border-danger" placeholder="Contoh: 50" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-danger">Kategori</label>
                            <select name="kategori" class="form-control bg-dark text-light border-danger" required>
                                <option value="">Pilih Kategori</option>
                                <option value="fashion">Fashion</option>
                                <option value="gaming">Gaming</option>
                                <option value="aksesoris">Aksesoris</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-danger">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control bg-dark text-light border-danger" rows="3" placeholder="Deskripsi produk"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-danger">Gambar Produk</label>
                            <input type="file" name="gambar" class="form-control bg-dark text-light border-danger" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG, GIF (Max: 2MB)</small>
                        </div>

                        <div class="d-grid">
                            <button class="btn btn-danger fw-bold">
                                SIMPAN PRODUK
                            </button>
                        </div>
                    </form>

                </div>
            </div>

            <div class="text-center mt-3">
                <a href="/products" class="text-danger text-decoration-none">
                    ← Kembali ke Produk
                </a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
