<?php
session_start();
include "koneksi.php";

// Proteksi Halaman
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

// Menghitung jumlah artikel, gallery, & user
$jumlah_artikel = $conn->query("SELECT id FROM article")->num_rows;
$jumlah_gallery = $conn->query("SELECT id FROM gallery")->num_rows;
$jumlah_user = $conn->query("SELECT id FROM user")->num_rows; // Tambahan untuk User
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | My Daily Journal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            background-color: #F3EEF1; /* Off White */
            font-family: 'Segoe UI', sans-serif;
            color: #5A4A4A; /* Dark Grey */
        }
        .navbar {
            background-color: #D56989 !important; /* Deep Rose */
        }
        /* Style tambahan untuk link nav agar rapi seperti di contoh */
        .nav-link {
            font-size: 0.9rem;
            text-transform: capitalize;
            margin: 0 5px;
        }
        .card-custom {
            border: none;
            border-radius: 20px;
            background: #ffffff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-custom:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(90, 74, 74, 0.1);
        }
        .icon-box {
            width: 60px;
            height: 60px;
            background: #EA9CAF; /* Soft Pink */
            color: white;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }
        .btn-manage {
            background-color: #D56989; /* Deep Rose */
            color: white;
            border-radius: 12px;
            border: none;
            padding: 10px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-manage:hover {
            background-color: #EA9CAF; /* Hover ke Soft Pink */
            color: white;
        }
        .welcome-section {
            background: white;
            border-radius: 20px;
            padding: 35px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            border-left: 8px solid #C2DC80; /* Aksen Sage Green */
        }
        .text-rose {
            color: #D56989;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fa-solid fa-feather-pointed me-2"></i>Daily Journal Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link fw-bold text-white border-bottom border-white" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin.php">Article</a></li>
                    <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="user.php">User</a></li>
                    <li class="nav-item ms-lg-3">
                        <a href="logout.php" class="btn btn-light btn-sm fw-bold text-rose rounded-pill px-3" onclick="return confirm('Yakin ingin keluar?')">
                            <i class="fa-solid fa-power-off"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="welcome-section d-flex align-items-center justify-content-between">
            <div>
                <h2 class="fw-bold" style="color: #5A4A4A;">Selamat Datang, <?php echo $_SESSION['username']; ?>! ✨</h2>
                <p class="mb-0 opacity-75">Kelola isi jurnal dan koleksi galerimu hari ini melalui panel ini.</p>
            </div>
            <div class="d-none d-md-block" style="color: #EA9CAF; opacity: 0.5;">
                <i class="fa-solid fa-quote-right fa-4x"></i>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-custom shadow-sm p-4 h-100">
                    <div class="icon-box">
                        <i class="fa-solid fa-pen-fancy"></i>
                    </div>
                    <h4 class="fw-bold">Manajemen Artikel</h4>
                    <p class="opacity-75">Tersimpan: <strong><?php echo $jumlah_artikel; ?> Artikel</strong></p>
                    <a href="admin.php" class="btn btn-manage w-100 py-2 shadow-sm mt-auto">
                        Buka Artikel <i class="fa-solid fa-arrow-right-long ms-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-custom shadow-sm p-4 h-100">
                    <div class="icon-box" style="background: #C2DC80;"> <i class="fa-solid fa-camera-retro"></i>
                    </div>
                    <h4 class="fw-bold">Manajemen Gallery</h4>
                    <p class="opacity-75">Koleksi: <strong><?php echo $jumlah_gallery; ?> Foto</strong></p>
                    <a href="gallery.php" class="btn btn-manage w-100 py-2 shadow-sm mt-auto">
                        Buka Gallery <i class="fa-solid fa-arrow-right-long ms-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-custom shadow-sm p-4 h-100">
                    <div class="icon-box" style="background: #8db5e6;"> <i class="fa-solid fa-users"></i>
                    </div>
                    <h4 class="fw-bold">Manajemen User</h4>
                    <p class="opacity-75">Total: <strong><?php echo $jumlah_user; ?> User</strong></p>
                    <a href="user.php" class="btn btn-manage w-100 py-2 shadow-sm mt-auto">
                        Buka User <i class="fa-solid fa-arrow-right-long ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <small class="opacity-50">My Daily Journal &copy; 2026 | Handcrafted with <i class="fa-solid fa-heart text-rose"></i> by Celline</small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>