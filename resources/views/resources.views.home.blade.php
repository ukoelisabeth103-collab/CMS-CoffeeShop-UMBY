<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Coffee Haven – Nikmati secangkir kopi terbaik di kota Anda.">
    <title>Coffee Haven | Home</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fafafa;
        }
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                        url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            height: 80vh;
            display: flex;
            align-items: center;
            color: white;
        }
        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .hero-section p {
            font-size: 1.25rem;
            max-width: 600px;
        }
        .btn-primary {
            background-color: #6f4e37;
            border-color: #6f4e37;
        }
        .btn-primary:hover {
            background-color: #5a3e2b;
            border-color: #5a3e2b;
        }
        .section-title {
            text-align: center;
            margin: 3rem 0 2rem;
            color: #6f4e37;
            font-weight: 600;
        }
        .feature-card {
            text-align: center;
            padding: 1.5rem;
            transition: transform 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-10px);
        }
        .feature-card i {
            font-size: 2.5rem;
            color: #6f4e37;
            margin-bottom: 1rem;
        }
        footer {
            background-color: #333;
            color: white;
            padding: 1.5rem 0;
            margin-top: 3rem;
        }
    </style>
</head>
<body>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center">
        <h1>Selamat Datang di Coffee Haven</h1>
        <p>Kami menyajikan kopi berkualitas tinggi dari biji pilihan, diseduh dengan cinta untuk hari Anda.</p>
        <a href="{{ route('front.menu') }}" class="btn btn-primary btn-lg mt-3">Lihat Menu Kopi</a>
    </div>
</section>

<!-- Fitur Unggulan -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Mengapa Memilih Kami?</h2>
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <i>☕</i>
                    <h5>Kopi Premium</h5>
                    <p>Biji kopi dipanggang segar setiap minggu dari petani lokal terpercaya.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <i>🚚</i>
                    <h5>Pengiriman Cepat</h5>
                    <p>Pesanan dikirim dalam 30 menit setelah konfirmasi (area tertentu).</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <i>💯</i>
                    <h5>100% Puas</h5>
                    <p>Jaminan kualitas rasa atau uang kembali.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="text-center">
    <div class="container">
        <p>&copy; 2025 Coffee Haven. All rights reserved.</p>
        <p>Jl. Kopi Nikmat No. 123, Kota Rasa – ☕ (021) 1234-5678</p>
    </div>
</footer>

<!-- Bootstrap JS (opsional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
