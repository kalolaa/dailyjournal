<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Article | My Daily Journal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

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
        .container-box {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .btn-primary {
            background-color: #D56989;
            border: none;
            border-radius: 12px;
        }
        .btn-primary:hover {
            background-color: #EA9CAF;
        }

    </style>
</head>

<body>

<!-- NAVBAR -->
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
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link fw-bold text-white border-bottom border-white" href="admin.php">Article</a></li>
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

<!-- CONTENT -->
<div class="container mt-5">
<div class="container-box">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fa-solid fa-newspaper me-2"></i> Manajemen Artikel</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fa-solid fa-plus"></i> Tambah Artikel
    </button>
</div>

<div id="article_table"></div>

</div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah" tabindex="-1">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<form method="post" action="article.php" enctype="multipart/form-data">
    <div class="modal-header">
        <h5 class="modal-title">Tambah Artikel</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Isi</label>
            <textarea name="isi" class="form-control" rows="5" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Gambar</label>
            <input type="file" name="gambar" class="form-control">
        </div>
    </div>
    <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    </div>
</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function(){
    load_data();

    function load_data(hlm){
        $.ajax({
            url : "article_data.php",
            method : "POST",
            data : {hlm:hlm},
            success : function(data){
                $('#article_table').html(data);
            }
        });
    }

    $(document).on('click', '.halaman', function(){
        load_data($(this).attr("id"));
    });
});
</script>

</body>
</html>
