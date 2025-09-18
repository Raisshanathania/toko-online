<?php
session_start();
include '../koneksi.php';

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    echo "<script>alert('Anda harus login terlebih dahulu');</script>";
    echo "<script>location='../admin_login.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan Fitur Baru - Admin Rumah Fashion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --soft-pink: #ffc2cd;
            --light-pink: #ffdae3;
            --dark-pink: #ff8fab;
            --very-light-pink: #fff0f5;
            --accent-pink: #ffafcc;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(to right, var(--soft-pink), var(--light-pink));
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .feature-card {
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border: 1px solid #eee;
            cursor: pointer;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 20px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Admin Rumah Fashion</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="produk.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pelanggan.php">Pelanggan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pembelian.php">Pembelian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="laporan.php">Laporan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold" style="color: #ff6b8b;">Fitur Baru Dashboard Admin</h1>
            <p class="lead">Panduan penggunaan fitur interaktif di dashboard admin</p>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="feature-card p-4 h-100" onclick="window.location='index.php'">
                    <div class="feature-icon bg-primary text-white">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <h4 class="text-center mb-3">Statistik Dashboard</h4>
                    <p>Setiap kartu statistik di dashboard sekarang dapat diklik:</p>
                    <ul>
                        <li><strong>Kartu Produk</strong>: Klik untuk melihat daftar semua produk</li>
                        <li><strong>Kartu Pelanggan</strong>: Klik untuk melihat daftar semua pelanggan</li>
                        <li><strong>Kartu Pembelian</strong>: Klik untuk melihat semua pesanan</li>
                        <li><strong>Kartu Pesanan Baru</strong>: Klik untuk melihat pesanan dengan status "Pending"</li>
                    </ul>
                    <div class="text-center mt-3">
                        <span class="badge bg-info">Baru</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="feature-card p-4 h-100" onclick="window.location='pembelian.php?status=pending'">
                    <div class="feature-icon bg-warning text-white">
                        <i class="bi bi-bell"></i>
                    </div>
                    <h4 class="text-center mb-3">Filter Pesanan</h4>
                    <p>Fitur filter pesanan berdasarkan status:</p>
                    <ul>
                        <li>Klik kartu "Pesanan Baru" di dashboard untuk melihat pesanan pending</li>
                        <li>Gunakan parameter URL <code>?status=pending</code> untuk filter langsung</li>
                        <li>Tombol "Tampilkan Semua" untuk menghapus filter</li>
                        <li>Filter akan menampilkan badge status di halaman pembelian</li>
                    </ul>
                    <div class="text-center mt-3">
                        <span class="badge bg-info">Baru</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="feature-card p-4 h-100" onclick="window.location='produk.php'">
                    <div class="feature-icon bg-success text-white">
                        <i class="bi bi-bag"></i>
                    </div>
                    <h4 class="text-center mb-3">Navigasi Cepat</h4>
                    <p>Navigasi yang ditingkatkan untuk efisiensi kerja:</p>
                    <ul>
                        <li>Semua kartu statistik mengarah ke halaman terkait</li>
                        <li>Hover effect untuk memberi indikasi klik</li>
                        <li>Animasi halus saat mengarahkan kursor</li>
                        <li>Semua halaman admin memiliki navigasi konsisten</li>
                    </ul>
                    <div class="text-center mt-3">
                        <span class="badge bg-info">Ditingkatkan</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="feature-card p-4 h-100">
                    <div class="feature-icon bg-info text-white">
                        <i class="bi bi-lightbulb"></i>
                    </div>
                    <h4 class="text-center mb-3">Tips Penggunaan</h4>
                    <p>Rekomendasi untuk menggunakan fitur baru:</p>
                    <ul>
                        <li>Gunakan kartu dashboard untuk navigasi cepat ke bagian yang sering digunakan</li>
                        <li>Filter pesanan berdasarkan status untuk fokus pada tugas tertentu</li>
                        <li>Gunakan sidebar untuk navigasi penuh ke semua fitur admin</li>
                        <li>Perhatikan efek hover untuk indikasi elemen yang dapat diklik</li>
                    </ul>
                    <div class="text-center mt-3">
                        <span class="badge bg-success">Tips</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4 mb-5">
            <a href="index.php" class="btn btn-primary btn-lg">
                <i class="bi bi-arrow-left-circle me-2"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>