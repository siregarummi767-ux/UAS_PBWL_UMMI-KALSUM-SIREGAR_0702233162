<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Produk | WEOSTC</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body{
            background:#0f0f0f;
            color:#fff;
            font-family:'Segoe UI', sans-serif;
        }

        /* HEADER */
        .header-nav{
            background:linear-gradient(135deg,#ff2e2e,#b30000);
            padding:18px 25px;
            border-radius:14px;
            box-shadow:0 12px 30px rgba(255,0,0,.4);
            margin-bottom:30px;
        }

        .page-title{
            color:#fff;
            font-weight:700;
            letter-spacing:1px;
            margin:0;
        }

        .btn-back{
            color:#fff;
            border:2px solid rgba(255,255,255,.8);
            border-radius:50px;
            padding:10px 22px;
            font-weight:600;
            background:transparent;
            transition:.3s;
            text-decoration:none;
        }

        .btn-back:hover{
            background:#fff;
            color:#ff2e2e;
            transform:translateY(-3px);
            box-shadow:0 10px 25px rgba(255,255,255,.4);
        }

        /* PRODUCT CARD */
        .product-card{
            background:linear-gradient(160deg,#1a1a1a,#0f0f0f);
            border-radius:18px;
            overflow:hidden;
            box-shadow:0 0 25px rgba(255,0,0,.25);
            transition:.4s;
            height:100%;
        }

        .product-card:hover{
            transform:translateY(-8px);
            box-shadow:0 20px 40px rgba(255,0,0,.45);
        }

        .product-img{
            height:220px;
            overflow:hidden;
        }

        .product-img img{
            width:100%;
            height:100%;
            object-fit:cover;
            transition:.4s;
        }

        .product-card:hover img{
            transform:scale(1.1);
        }

        .product-body{
            padding:20px;
        }

        .product-title{
            font-size:18px;
            font-weight:700;
            color:#fff;
        }

        .product-price{
            color:#ff2e2e;
            font-size:20px;
            font-weight:700;
        }

        .btn-buy{
            background:#ff2e2e;
            border:none;
            color:#fff;
            font-weight:600;
            border-radius:50px;
            padding:10px;
            transition:.3s;
        }

        .btn-buy:hover{
            background:#fff;
            color:#ff2e2e;
            transform:translateY(-2px);
            box-shadow:0 8px 20px rgba(255,255,255,.4);
        }
    </style>
</head>
<body>

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center header-nav">
        <a href="/dashboard" class="btn-back">
            <i class="fas fa-arrow-left"></i> Dashboard
        </a>
        <h2 class="page-title">
            <i class="fas fa-box"></i> DATA PRODUK
        </h2>
    </div>

    <!-- TOMBOL TAMBAH -->
    <div class="mb-4">
        <a href="/products/create" class="btn btn-danger">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>

    <!-- PRODUK -->
    <div class="row g-4">
        @foreach($products as $p)
        <div class="col-md-4">
            <div class="product-card">

                <!-- GAMBAR -->
                <div class="product-img">
                    @if($p->gambar && !empty($p->gambar))
                        <img 
                            src="{{ asset('storage/produk/'.$p->gambar) }}" 
                            alt="{{ $p->nama_produk }}"
                            onerror="this.onerror=null; this.src='https://via.placeholder.com/400x300?text=Image+Not+Found'">
                    @else
                        <img 
                            src="https://via.placeholder.com/400x300?text=No+Image" 
                            alt="{{ $p->nama_produk }}">
                    @endif
                </div>
                <!-- BODY -->
                <div class="product-body">
                    <h5 class="product-title">{{ $p->nama_produk }}</h5>
                    @if($p->kategori)
                        <span class="badge bg-danger mb-2">{{ strtoupper($p->kategori) }}</span>
                    @endif
                    <p class="text-light small">{{ $p->deskripsi ?? '-' }}</p>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="product-price">
                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <a href="/products/{{ $p->id }}/edit" class="btn btn-warning btn-sm flex-fill">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="/products/{{ $p->id }}" method="POST" class="flex-fill" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm w-100">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
        @endforeach
    </div>

</div>

</body>
</html>
