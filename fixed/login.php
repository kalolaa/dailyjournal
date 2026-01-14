<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['username'])) {
    header("location:dashboard.php");
    exit;
}

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"]; 

    $stmt = $conn->prepare("SELECT username FROM user WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password); 
    $stmt->execute();
    $hasil = $stmt->get_result();
    $row = $hasil->fetch_array();

    if ($row) {
        $_SESSION['username'] = $row['username'];
        echo "<script>
                alert('Selamat Datang Kembali!');
                window.location.href='dashboard.php';
              </script>";
        exit; 
    } else {
        $error_msg = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | My Daily Journal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            background-color: #F3EEF1; /* Off White */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            color: #5A4A4A;
        }
        .login-card {
            border: none;
            border-radius: 25px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(90, 74, 74, 0.1);
        }
        .login-header {
            background: #D56989; /* Deep Rose */
            color: white;
            padding: 40px;
            text-align: center;
            border-bottom: 5px solid #C2DC80; /* Aksen Sage Green */
        }
        .btn-login {
            background-color: #D56989;
            color: white;
            border-radius: 12px;
            padding: 12px;
            border: none;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-login:hover {
            background-color: #EA9CAF; /* Soft Pink saat hover */
            color: white;
            transform: translateY(-2px);
        }
        .form-control {
            border-radius: 10px;
            border: 1px solid #eee;
            padding: 12px;
        }
        .form-control:focus {
            border-color: #EA9CAF;
            box-shadow: 0 0 0 0.25rem rgba(234, 156, 175, 0.25);
        }
        .input-group-text {
            background-color: #ffffff;
            color: #D56989;
            border: 1px solid #eee;
            border-right: none;
            border-radius: 10px 0 0 10px;
        }
        .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }
        .text-rose {
            color: #D56989;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card login-card">
                <div class="login-header">
                    <i class="fa-solid fa-feather-pointed fa-3x mb-3"></i>
                    <h3 class="fw-bold mb-0">Daily Journal</h3>
                    <p class="small opacity-75">Admin Login</p>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (isset($error_msg)): ?>
                        <div class="alert alert-danger text-center py-2 mb-4" style="font-size: 14px; border-radius: 10px;">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> <?= $error_msg ?>
                        </div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                <input type="text" name="username" class="form-control" placeholder="Username" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Password" required>
                            </div>
                        </div>
                        <button type="submit" name="login" class="btn btn-login w-100 shadow-sm">
                            LOGIN <i class="fa-solid fa-right-to-bracket ms-2"></i>
                        </button>
                    </form>
                </div>
                <div class="card-footer bg-white border-0 text-center pb-4">
                    <small class="text-muted">Designed with <i class="fa-solid fa-heart text-rose"></i> by Celline</small>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="index.php" class="text-decoration-none text-rose small fw-bold">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>