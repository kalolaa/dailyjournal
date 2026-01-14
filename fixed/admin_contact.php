<?php
session_start();
if (!isset($_SESSION['username'])) { header("location:login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Inbox Pesan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background-color: #F3EEF1; color: #5A4A4A; }
        .navbar { background-color: #D56989 !important; }
        .container-box { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-top: 30px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php"><i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Dashboard</a>
        </div>
    </nav>

    <div class="container container-box">
        <h3 class="fw-bold mb-4" style="color: #D56989;"><i class="fa-solid fa-inbox me-2"></i> Pesan Masuk</h3>
        <div id="contact_table">
            <?php include "contact_data.php"; ?>
        </div>
    </div>
</body>
</html>