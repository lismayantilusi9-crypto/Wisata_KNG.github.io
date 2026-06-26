<?php
// 1. Memulai session
session_start();

// 2. Menghubungkan ke database
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesona Wisata Kuningan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fcfbf7;
        }

        /* PERBAIKAN NAVBAR: Menggantung Ramping & Efek Blur Kaca */
        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.85) !important; /* Transparan putih */
            backdrop-filter: blur(8px); /* Efek blur kaca di belakangnya */
            box-shadow: 0 2px 10px rgba(0,0,0,0.05); /* Bayangan tipis halus */
            padding-top: 8px !important;   /* Jarak atas sangat tipis */
            padding-bottom: 8px !important;/* Jarak bawah sangat tipis */
            transition: all 0.3s ease;
        }

        .navbar-custom .navbar-brand img {
            height: 42px !important; /* Ukuran logo dirampingkan */
            width: auto;
            margin-top: -3px; /* Menjaga posisi logo tetap seimbang di tengah navbar */
        }

        .navbar-custom .navbar-nav .nav-link {
            color: #1b4332 !important;
            font-weight: 600;
            font-size: 0.9rem; /* Ukuran teks proporsional */
            margin-left: 20px;
            transition: color 0.2s;
        }

        .navbar-custom .navbar-nav .nav-link:hover {
            color: #2e6930 !important;
        }

        /* Hero Section Styling */
        .hero-section {
    background: linear-gradient(rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1)), 
                url('gambar/bg LP.png') no-repeat center center;
    background-size: cover;
    min-height: 100vh;
    position: relative;
    padding-top: 50px; /* Dikurangi dari 100px agar seluruh konten otomatis naik ke atas */
    padding-bottom: 150px;
        }

        .main-logo {
    max-width: 220px;
    margin-top: -30px; /* Memberikan efek menarik logo tengah ke atas */
}
        .hero-title {
            color: #1b4d3e;
            font-weight: 800;
            font-size: 3.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-shadow: 1px 1px 4px rgba(255,255,255,0.9);
        }

        .hero-subtitle {
            color: #2b2b2b;
            font-weight: 600;
            font-size: 1.25rem;
            text-shadow: 1px 1px 2px rgba(255,255,255,0.8);
        }

        /* Card Destinations Styling */
        .destination-container {
            margin-top: -150px;
            position: relative;
            z-index: 10;
        }

        .card-custom {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
            background: #fff;
            transition: transform 0.3s ease;
        }

        .card-custom:hover {
            transform: translateY(-5px);
        }

        .card-custom img {
        height: 250px; /* Diubah ke 250px agar tingginya pas seperti yang kamu mau */
        width: 100%;
        object-fit: cover; /* Menjaga gambar tetap proporsional dan tidak gepeng */
        border-radius: 16px;
        padding: 10px 10px 0 10px; 
        }

        .card-custom .card-title {
            color: #1b4d3e;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .card-custom .card-text {
            font-size: 0.85rem;
            color: #666;
        }

        /* Tombol Utama */
        .btn-daftar {
            background-color: #1c4d34;
            color: #fff;
            border: none;
            font-weight: 700;
            padding: 14px 35px;
            border-radius: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-decoration: none;
        }

        .btn-portal {
            background-color: #143a24;
            color: #fff;
            border: none;
            font-weight: 700;
            padding: 14px 35px;
            border-radius: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-decoration: none;
        }

        .btn-custom:hover {
            opacity: 0.9;
            color: #fff;
        }

        /* Footer Styling */
        .footer-custom {
            background-color: #143a24;
            color: #fff;
            padding: 40px 0;
            margin-top: 60px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light fixed-top navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="gambar/logo bawah.png" alt="Logo Wisata Kuningan">
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="font-size: 0.85rem;"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#destinasi">Destinasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="container text-center mt-5">
            <img src="gambar/logo luar.png" alt="Pesona Wisata Kuningan" class="img-fluid main-logo mb-3">
            <h1 class="hero-title mb-2">Jelajahi Keindahan<br>Alam Kuningan</h1>
            <p class="hero-subtitle">Berhenti Berimajinasi, Saatnya Menjejakkan Kaki di Pesona Kuningan!</p>
        </div>
    </div>

    <div class="container destination-container" id="destinasi">
        <div class="row g-4 justify-content-center">
            
            <div class="col-md-3 col-sm-6">
                <div class="card card-custom h-100">
                    <img src="gambar/curug putri.jpg" class="card-img-top" alt="Waterfall Curug Putri">
                    <div class="card-body">
                        <h5 class="card-title">📍 Waterfall Curug Putri</h5>
                        <p class="card-text">Segarkan diri di bawah air terjun</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card card-custom h-100">
                    <img src="gambar/situ cicereum.jpg" class="card-img-top" alt="Situ Cicerem">
                    <div class="card-body">
                        <h5 class="card-title">🌾 Situ Cicerem</h5>
                        <p class="card-text">Keindahan danau biru yang alami</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card card-custom h-100">
                    <img src="gambar/arunika.jpg" class="card-img-top" alt="Arunika Eatery">
                    <div class="card-body">
                        <h5 class="card-title">🏛️ Arunika Cafe</h5>
                        <p class="card-text">Suasana khas jepang di kaki gunung ciremai</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card card-custom h-100">
                    <img src="gambar/kebun raya.jpg" class="card-img-top" alt="Kebun Raya">
                    <div class="card-body">
                        <h5 class="card-title">🐴 Kebun Raya</h5>
                        <p class="card-text">Menikmati sensasi berkuda di alam alami</p>
                    </div>
                </div>
            </div>

        </div>

        <div class="row mt-5">
            <div class="col-12 text-center d-flex justify-content-center gap-3">
                <a href="daftar.php" class="btn btn-daftar btn-custom">Daftar Sekarang</a>
                <a href="login.php" class="btn btn-portal btn-custom">Masuk Ke Portal</a>
            </div>
        </div>
    </div>

    <footer class="footer-custom text-center">
        <div class="container">
            <img src="gambar/logo bawah.png" alt="Logo Kuningan Footer" class="mb-3" height="35" style="filter: brightness(0) invert(1);">
            <p class="mb-0 style="color: #a3b899; font-size: 0.9rem;">&copy; 2026 Portal Wisata Kuningan - Kelompok5 </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>