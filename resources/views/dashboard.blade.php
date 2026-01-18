<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | WEOSTC</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body{
            background:#0f0f0f;
            color:#fff;
            font-family:'Segoe UI',sans-serif;
        }

        /* SIDEBAR */
        .sidebar{
            width:240px;
            height:100vh;
            background:#b30000;
            position:fixed;
            padding-top:20px;
        }

        .sidebar h4{
            color:#fff;
            text-align:center;
            margin-bottom:30px;
            font-weight:bold;
        }

        .sidebar a{
            display:block;
            padding:12px 20px;
            color:#000;
            font-weight:600;
            text-decoration:none;
        }

        .sidebar a:hover{
            background:#000;
            color:#fff;
        }

        /* CONTENT */
        .content{
            margin-left:240px;
            padding:30px;
        }

        .topbar{
            background:#111;
            padding:15px 30px;
            margin-bottom:30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        /* DASHBOARD CARD MERAH */
        .dash-card{
            background:linear-gradient(135deg,#b30000,#ff2e2e);
            border:none;
            border-radius:14px;
            padding:25px;
            color:#fff;
            transition:all .35s ease;
            cursor:pointer;
            box-shadow:0 0 0 rgba(0,0,0,0);
        }

        .dash-card:hover{
            transform:translateY(-10px) scale(1.02);
            box-shadow:0 20px 40px rgba(255,0,0,.45);
        }

        .dash-card i{
            font-size:28px;
            margin-bottom:10px;
        }

        .dash-card h2{
            font-size:42px;
            margin:5px 0;
            font-weight:bold;
        }

        .dash-card small{
            opacity:.85;
        }

        /* CHART CARD */
        .chart-card{
            background:#151515;
            border-radius:14px;
            box-shadow:0 0 25px rgba(255,0,0,.25);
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
        <h5>Dashboard Admin</h5>
        <span>Halo, <b>{{ auth()->user()->name }}</b></span>
    </div>

    <!-- DASHBOARD CARDS -->
    <div class="row g-4 mb-4">

        <div class="col-md-3">
            <div class="dash-card">
                <i class="fas fa-box"></i>
                <h2>12</h2>
                <small>Total Produk</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dash-card">
                <i class="fas fa-tags"></i>
                <h2>5</h2>
                <small>Total Kategori</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dash-card">
                <i class="fas fa-shopping-cart"></i>
                <h2>8</h2>
                <small>Total Pesanan</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dash-card">
                <i class="fas fa-users"></i>
                <h2>3</h2>
                <small>Total User</small>
            </div>
        </div>

    </div>

    <!-- GRAFIK -->
    <div class="chart-card p-4">
        <h5 class="text-danger mb-3">
            <i class="fas fa-chart-line"></i> Grafik Pesanan
        </h5>
        <canvas id="orderChart" height="100"></canvas>
    </div>

</div>

<script>
const ctx = document.getElementById('orderChart');
new Chart(ctx,{
    type:'line',
    data:{
        labels:['Jan','Feb','Mar','Apr','Mei','Jun'],
        datasets:[{
            label:'Pesanan',
            data:[3,5,2,8,6,9],
            borderColor:'#ff2e2e',
            backgroundColor:'rgba(255,46,46,0.2)',
            tension:.4
        }]
    }
});
</script>

</body>
</html>
