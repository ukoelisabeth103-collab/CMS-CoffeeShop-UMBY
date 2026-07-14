<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Coffee Shop</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    </a>
</li>
    <style>

        body{
            background:#f8f5f2;
            font-family:Arial, Helvetica, sans-serif;
        }

        .navbar{
            background:#4e342e;
        }

        .navbar-brand{
            color:white !important;
            font-weight:bold;
            font-size:24px;
        }

        .nav-link{
            color:white !important;
            margin-left:10px;
        }

        .nav-link:hover{
            color:#ffc107 !important;
        }

        .hero{
            background:url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1600');
            background-size:cover;
            background-position:center;
            height:500px;
            display:flex;
            justify-content:center;
            align-items:center;
            color:white;
            text-shadow:2px 2px 8px black;
        }

        .hero h1{
            font-size:55px;
            font-weight:bold;
        }

        .hero p{
            font-size:22px;
        }

        .card{
            border:none;
            border-radius:15px;
        }

        footer{
            background:#4e342e;
            color:white;
            padding:20px;
            margin-top:60px;
        }

        .badge{
            font-size:12px;
        }

    </style>

</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand"
href="{{ route('home') }}">

☕ Coffee Shop

</a>

<button
class="navbar-toggler bg-light"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbar">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse"
id="navbar">

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<a class="nav-link"
href="{{ route('home') }}">

<i class="fa fa-house"></i>

Home

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="{{ route('front.menu') }}">

<i class="fa fa-mug-hot"></i>

Menu

</a>

</li>

<!-- ================= KERANJANG ================= -->

<li class="nav-item">

<a class="nav-link" href="{{ route('cart.index') }}">

<i class="fa fa-shopping-cart"></i>

Keranjang

@if(session('cart'))

<span class="badge bg-danger">

{{ count(session('cart')) }}

</span>

@endif

</a>

</li>

<!-- ========================================== -->

<li class="nav-item">

<a class="nav-link"
href="{{ route('about') }}">

<i class="fa fa-circle-info"></i>

About

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="{{ route('contact') }}">

<i class="fa fa-envelope"></i>

Contact

</a>

</li>
<li class="nav-item">
    <a class="nav-link" href="{{ route('dashboard') }}">
        Dashboard
    </a>
</li>
</ul>

</div>

</div>

</nav>

<!-- ================= HERO ================= -->

@if(request()->routeIs('home'))

<div class="hero">

<div class="text-center">

<h1>

Selamat Datang di Coffee Shop

</h1>

<p>

Nikmati kopi terbaik dengan cita rasa premium

</p>

<a href="{{ route('front.menu') }}"
class="btn btn-warning btn-lg mt-3">

Lihat Menu

</a>

</div>

</div>

@endif

<!-- ================= CONTENT ================= -->

<div class="container">

@yield('content')

</div>

<!-- ================= FOOTER ================= -->

<footer class="text-center">

<h5>

Coffee Shop Management System

</h5>

<p>

Jl. Coffee No.123 • Jakarta

</p>

<p>

© {{ date('Y') }} Coffee Shop

</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>