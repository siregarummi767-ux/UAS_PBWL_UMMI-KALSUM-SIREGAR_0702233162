<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi | WEOSTC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #0f0f0f;
            color: white;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            background: linear-gradient(145deg, #1a1a1a, #0f0f0f);
            border: 1px solid #333;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(255,0,0,.3);
        }
        .card-header {
            background: linear-gradient(90deg, #b30000, #ff1a1a);
            border-radius: 15px 15px 0 0;
            padding: 20px;
        }
        .form-control, .form-select {
            background: #1a1a1a;
            border: 1px solid #444;
            color: white;
        }
        .form-control:focus, .form-select:focus {
            background: #1a1a1a;
            border-color: #ff2e2e;
            color: white;
            box-shadow: 0 0 10px rgba(255,46,46,.3);
        }
        .form-label {
            color: #ff2e2e;
            font-weight: 600;
        }
        .btn-danger {
            background: linear-gradient(90deg, #b30000, #ff1a1a);
            border: none;
            transition: .3s;
        }
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,0,0,.5);
        }
        .price-display {
            background: #1a1a1a;
            padding: 15px;
            border-radius: 10px;
            border: 2px solid #ff2e2e;
            margin-top: 10px;
        }
        .price-display h5 {
            color: #ff2e2e;
            margin: 0;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark" style="background:#b30000">
    <div class="container">
        <span class="navbar-brand fw-bold">WEOSTC | TAMBAH TRANSAKSI</span>
        <a href="/pesanan" class="btn btn-dark btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header text-center">
                    <h4 class="mb-0 fw-bold">
                        <i class="fas fa-shopping-cart"></i> FORM TAMBAH TRANSAKSI
                    </h4>
                </div>
                <div class="card-body p-4">
                    <form action="/pesanan" method="POST" id="transactionForm">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Pembeli <span class="text-danger">*</span></label>
                            <input type="text" name="nama_pembeli" class="form-control" 
                                   placeholder="Masukkan nama pembeli" required
                                   value="{{ old('nama_pembeli') }}">
                            @error('nama_pembeli')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" 
                                   placeholder="contoh@email.com"
                                   value="{{ old('email') }}">
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilih Produk <span class="text-danger">*</span></label>
                            <select name="product_id" id="product_id" class="form-select" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" 
                                            data-harga="{{ $product->harga }}"
                                            data-stok="{{ $product->stok }}"
                                            {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->nama_produk }} - Rp {{ number_format($product->harga, 0, ',', '.') }} 
                                        (Stok: {{ $product->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah" id="jumlah" class="form-control" 
                                   placeholder="Masukkan jumlah" min="1" required
                                   value="{{ old('jumlah', 1) }}">
                            @error('jumlah')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <small class="text-muted" id="stok-info"></small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Processing" {{ old('status') == 'Processing' ? 'selected' : '' }}>Processing</option>
                                <option value="Completed" {{ old('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                                <option value="Cancelled" {{ old('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <!-- Total Harga Display -->
                        <div class="price-display">
                            <h5>
                                <i class="fas fa-money-bill-wave"></i> Total Harga: 
                                <span id="total_harga">Rp 0</span>
                            </h5>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="/pesanan" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-save"></i> Simpan Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const productSelect = document.getElementById('product_id');
    const jumlahInput = document.getElementById('jumlah');
    const totalHargaDisplay = document.getElementById('total_harga');
    const stokInfo = document.getElementById('stok-info');

    function calculateTotal() {
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        const harga = selectedOption ? parseInt(selectedOption.getAttribute('data-harga')) || 0 : 0;
        const jumlah = parseInt(jumlahInput.value) || 0;
        const stok = selectedOption ? parseInt(selectedOption.getAttribute('data-stok')) || 0 : 0;

        // Update stok info
        if (selectedOption && selectedOption.value) {
            stokInfo.textContent = `Stok tersedia: ${stok}`;
            stokInfo.className = jumlah > stok ? 'text-danger' : 'text-muted';
            
            // Limit jumlah input
            if (jumlah > stok) {
                jumlahInput.setCustomValidity('Jumlah melebihi stok yang tersedia');
            } else {
                jumlahInput.setCustomValidity('');
            }
        } else {
            stokInfo.textContent = '';
        }

        // Calculate total
        const total = harga * jumlah;
        totalHargaDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    productSelect.addEventListener('change', calculateTotal);
    jumlahInput.addEventListener('input', calculateTotal);

    // Calculate on page load
    calculateTotal();
</script>

</body>
</html>
