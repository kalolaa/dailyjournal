<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

/* ================= DELETE USER ================= */
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id   = $_GET['id'];
    $foto = $_GET['foto'];

    if ($foto != '' && file_exists("img/$foto")) {
        unlink("img/$foto");
    }

    $conn->query("DELETE FROM user WHERE id='$id'");
    echo "<script>alert('Data Berhasil Dihapus'); location='user.php';</script>";
    exit;
}

/* ================= ADD / EDIT USER ================= */
if (isset($_POST['simpan'])) {
    $id         = $_POST['id'] ?? '';
    $username   = $_POST['username'];
    $password   = $_POST['password'];
    $foto_lama  = $_POST['foto_lama'] ?? '';

    $foto = $foto_lama;

    if (!empty($_FILES['foto']['name'])) {
        $foto = date('YmdHis') . "_" . $_FILES['foto']['name'];

        if ($foto_lama && file_exists("img/$foto_lama")) {
            unlink("img/$foto_lama");
        }

        move_uploaded_file($_FILES['foto']['tmp_name'], "img/$foto");
    }

    if ($id != '') {
        $password_sql = ($password != '') ? ", password='".md5($password)."'" : "";
        $conn->query("UPDATE user SET username='$username' $password_sql, foto='$foto' WHERE id='$id'");
    } else {
        $conn->query("INSERT INTO user (username, password, foto)
                      VALUES ('$username', '".md5($password)."', '$foto')");
    }

    echo "<script>alert('Data Berhasil Disimpan'); location='user.php';</script>";
    exit;
}

/* ================= FETCH DATA ================= */
$hasil = $conn->query("SELECT * FROM user ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User | Daily Journal</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>
body {
    background: #F3EEF1;
    font-family: 'Segoe UI', sans-serif;
}
.navbar { background: #D56989 !important; }
.user-img {
    width: 50px; height: 50px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #EA9CAF;
}
.container-box {
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}
.btn-primary {
    background: #D56989;
    border: none;
    border-radius: 12px;
}
.btn-primary:hover { background: #EA9CAF; }
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
<div class="container">
    <a class="navbar-brand fw-bold">
        <i class="fa-solid fa-feather-pointed me-2"></i>Daily Journal Admin
    </a>
    <div class="ms-auto">
        <a href="logout.php" onclick="return confirm('Yakin ingin keluar?')" class="btn btn-light btn-sm">
            <i class="fa-solid fa-power-off"></i> Logout
        </a>
    </div>
</div>
</nav>

<!-- CONTENT -->
<div class="container mt-5">
<div class="container-box">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fa-solid fa-users me-2"></i> Manajemen User</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fa-solid fa-plus"></i> Tambah User
    </button>
</div>

<table class="table table-hover align-middle text-center">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Foto</th>
    <th class="text-start">Username</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php $no=1; while ($row = $hasil->fetch_assoc()): 
$img = ($row['foto'] && file_exists("img/".$row['foto'])) ? "img/".$row['foto'] : "img/default.png";
?>

<tr>
    <td><?= $no++ ?></td>
    <td><img src="<?= $img ?>" class="user-img"></td>
    <td class="text-start"><?= $row['username'] ?></td>
    <td>
        <button class="btn btn-warning btn-sm text-white" data-bs-toggle="modal" data-bs-target="#edit<?= $row['id'] ?>">
            <i class="fa-solid fa-pen"></i>
        </button>
        <a href="?action=delete&id=<?= $row['id'] ?>&foto=<?= $row['foto'] ?>"
           onclick="return confirm('Hapus user ini?')"
           class="btn btn-danger btn-sm">
            <i class="fa-solid fa-trash"></i>
        </a>
    </td>
</tr>

<!-- MODAL EDIT -->
<div class="modal fade" id="edit<?= $row['id'] ?>" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">
<form method="post" enctype="multipart/form-data">

<div class="modal-header">
    <h5>Edit User</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <input type="hidden" name="foto_lama" value="<?= $row['foto'] ?>">

    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" value="<?= $row['username'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Password Baru</label>
        <input type="password" name="password" class="form-control">
    </div>

    <div class="mb-3">
        <label>Foto</label>
        <input type="file" name="foto" class="form-control">
    </div>
</div>

<div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
    <button class="btn btn-primary" name="simpan">Simpan</button>
</div>

</form>
</div>
</div>
</div>

<?php endwhile; ?>

</tbody>
</table>

</div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">
<form method="post" enctype="multipart/form-data">

<div class="modal-header">
    <h5>Tambah User</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Foto</label>
        <input type="file" name="foto" class="form-control">
    </div>
</div>

<div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
    <button class="btn btn-primary" name="simpan">Simpan</button>
</div>

</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>