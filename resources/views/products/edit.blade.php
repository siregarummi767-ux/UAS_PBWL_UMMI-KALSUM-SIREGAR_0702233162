<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#0f0f0f; color:white">

<div class="container mt-5" style="max-width:700px">

    <div class="card border-0 shadow" style="background:#1c1c1c">
        <div class="card-body">

            <h4 class="text-danger fw-bold mb-4 text-center">
                EDIT PRODUK
            </h4>

            <form action="/products/{{ $product->id }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label text-danger">Nama Produk</label>
                    <input type="text" name="nama_produk"
                           class="form-control bg-dark text-white border-danger"
                           value="{{ $product->nama_produk }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label text-danger">Harga</label>
                    <input type="number" name="harga"
                           class="form-control bg-dark text-white border-danger"
                           value="{{ $product->harga }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label text-danger">Stok</label>
                    <input type="number" name="stok"
                           class="form-control bg-dark text-white border-danger"
                           value="{{ $product->stok }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label text-danger">Kategori</label>
                    <select name="kategori" class="form-control bg-dark text-white border-danger" required>
                        <option value="">Pilih Kategori</option>
                        <option value="fashion" {{ $product->kategori == 'fashion' ? 'selected' : '' }}>Fashion</option>
                        <option value="gaming" {{ $product->kategori == 'gaming' ? 'selected' : '' }}>Gaming</option>
                        <option value="aksesoris" {{ $product->kategori == 'aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label text-danger">Deskripsi</label>
                    <textarea name="deskripsi"
                              class="form-control bg-dark text-white border-danger"
                              rows="4">{{ $product->deskripsi }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label text-danger">Gambar Produk</label>
                    @if($product->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/produk/'.$product->gambar) }}" 
                                 alt="{{ $product->nama_produk }}" 
                                 style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                            <p class="text-muted small mt-1">Gambar saat ini</p>
                        </div>
                    @endif
                    <input type="file" name="gambar"
                           class="form-control bg-dark text-white border-danger"
                           accept="image/*">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar. Format: JPG, PNG, GIF (Max: 2MB)</small>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/products" class="btn btn-secondary">
                        Kembali
                    </a>

                    <button class="btn btn-danger fw-bold">
                        Update Produk
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
