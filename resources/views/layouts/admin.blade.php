<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Coffee Shop Admin</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        body{
            background:#f5f6fa;
        }

        .sidebar{
            width:250px;
            height:100vh;
            position:fixed;
            left:0;
            top:0;
            background:#4e342e;
            color:white;
        }

        .sidebar h3{
            padding:20px;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:15px 25px;
        }

        .sidebar a:hover{
            background:#6d4c41;
        }

        .main{
            margin-left:250px;
        }

        .topbar{
            background:white;
            padding:15px 25px;
            box-shadow:0 2px 10px rgba(0,0,0,.1);
        }

        .content{
            padding:25px;
        }

    </style>

</head>

<body>

<div class="sidebar">

    <h3>☕ Coffee Shop</h3>

    <a href="{{ route('dashboard') }}">
        <i class="fa fa-home"></i> Dashboard
    </a>

    <a href="{{ route('menu.index') }}">
        <i class="fa fa-mug-hot"></i> Menu
    </a>

    <a href="{{ route('kategori.index') }}">
        <i class="fa fa-list"></i> Kategori
    </a>

    <a href="{{ route('pesanan.index') }}">
        <i class="fa fa-shopping-cart"></i> Pesanan
    </a>

    <a href="{{ route('pelanggan.index') }}">
        <i class="fa fa-users"></i> Pelanggan
    </a>

    <hr>

    <form method="POST" action="{{ route('logout') }}" class="p-3">
        @csrf
        <button class="btn btn-danger w-100">
            Logout
        </button>
    </form>

</div>

<div class="main">

    <div class="topbar">
        <h4>Coffee Shop Management</h4>
    </div>

    <div class="content">

        @yield('content')

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>

</html>