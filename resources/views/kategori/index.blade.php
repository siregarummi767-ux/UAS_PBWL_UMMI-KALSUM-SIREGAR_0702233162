<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kategori Produk | WEOSTC</title>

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

        .navbar {
            background: linear-gradient(90deg, #b30000, #ff1a1a);
            box-shadow: 0 0 25px rgba(255,0,0,.6);
        }

        .title {
            text-align: center;
            margin: 60px 0 40px;
        }

        .title h1 {
            font-weight: 900;
            text-shadow: 0 0 20px red;
        }

        .cat-btn {
            background: #111;
            color: white;
            border: 2px solid red;
            padding: 12px 25px;
            border-radius: 30px;
            margin: 5px;
            font-weight: bold;
            transition: .3s;
            box-shadow: 0 0 15px rgba(255,0,0,.4);
        }

        .cat-btn:hover,
        .cat-btn.active {
            background: red;
            color: black;
            box-shadow: 0 0 30px red;
        }

        .product {
            background: linear-gradient(145deg, #0f0f0f, #1c0000);
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 0 25px rgba(255,0,0,.4);
            transition: .4s;
            height: 100%;
            animation: slideUp .6s ease forwards;
        }

        .product:hover {
            transform: translateY(-10px);
            box-shadow: 0 0 45px rgba(255,0,0,.8);
        }

        .product img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .product h5 {
            color: #ff2e2e;
            font-weight: bold;
        }

        .product span {
            font-size: 14px;
            color: #ccc;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <span class="navbar-brand fw-bold">WEOSTC STORE</span>
        <a href="/dashboard" class="btn btn-dark btn-sm">Dashboard</a>
    </div>
</nav>

<div class="title">
    <h1>KATEGORI PRODUK</h1>
    <p class="text-muted">Pilih kategori produk WEOSTC</p>
</div>

<!-- FILTER -->
<div class="container text-center mb-4">
    <button class="cat-btn active" onclick="filterProduct('all', this)">SEMUA</button>
    <button class="cat-btn" onclick="filterProduct('fashion', this)">FASHION</button>
    <button class="cat-btn" onclick="filterProduct('gaming', this)">GAMING</button>
    <button class="cat-btn" onclick="filterProduct('aksesoris', this)">AKSESORIS</button>
</div>

<!-- PRODUK -->
<div class="container">
    <div class="row g-4">

        @foreach($products as $p)
        <div class="col-md-4 product-item {{ $p->kategori ? strtolower($p->kategori) : 'all' }}">
            <div class="product">
                @if($p->gambar && !empty($p->gambar))
                    <img src="{{ asset('storage/produk/'.$p->gambar) }}" 
                         alt="{{ $p->nama_produk }}"
                         onerror="this.onerror=null; this.src='https://via.placeholder.com/400x300?text=Image+Not+Found'">
                @else
                    <img src="https://via.placeholder.com/400x300?text=No+Image" alt="{{ $p->nama_produk }}">
                @endif
                <h5>{{ $p->nama_produk }}</h5>
                @if($p->kategori)
                    <span>{{ strtoupper($p->kategori) }}</span>
                @else
                    <span>UNCATEGORIZED</span>
                @endif
                <p class="mt-2">Rp {{ number_format($p->harga,0,',','.') }}</p>
                <a href="/transaksi/{{ $p->id }}" class="btn btn-danger w-100 mt-2">BELI</a>
            </div>
        </div>
        @endforeach

    </div>
</div>

<script>
function filterProduct(category, btn) {
    let items = document.querySelectorAll('.product-item');
    let buttons = document.querySelectorAll('.cat-btn');

    buttons.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    items.forEach(item => {
        item.style.display = 'none';
        if (category === 'all' || item.classList.contains(category)) {
            item.style.display = 'block';
            item.style.animation = 'none';
            item.offsetHeight;
            item.style.animation = 'slideUp .6s ease forwards';
        }
    });
}
</script>

</body>
</html>
