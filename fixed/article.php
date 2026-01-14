<?php
session_start();

require_once "koneksi.php";
require_once "upload_foto.php";

/* ===============================
   AUTH GUARD
================================ */
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

/* ===============================
   TAMBAH ARTIKEL
================================ */
if (isset($_POST['simpan'])) {

    $judul    = trim($_POST['judul']);
    $isi      = trim($_POST['isi']);
    $tanggal  = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $gambar   = "";

    if (!empty($_FILES['gambar']['name'])) {
        $gambar = upload_foto($_FILES['gambar']);
        if ($gambar === "") {
            echo "<script>alert('Upload gambar gagal'); window.location='admin.php';</script>";
            exit;
        }
    }

    $stmt = $conn->prepare(
        "INSERT INTO article (judul, isi, gambar, tanggal, username)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);

    if ($stmt->execute()) {
        echo "<script>alert('Simpan data sukses'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Simpan data gagal'); window.location='admin.php';</script>";
    }

    $stmt->close();
    $conn->close();
    exit;
}

/* ===============================
   UPDATE ARTIKEL
================================ */
if (isset($_POST['update'])) {

    $id          = (int)$_POST['id'];
    $judul       = trim($_POST['judul']);
    $isi         = trim($_POST['isi']);
    $gambar_lama = $_POST['gambar_lama'];
    $gambar      = $gambar_lama;

    if (!empty($_FILES['gambar']['name'])) {
        $gambar = upload_foto($_FILES['gambar']);

        if ($gambar === "") {
            echo "<script>alert('Upload gambar gagal'); window.location='admin.php';</script>";
            exit;
        }

        if ($gambar_lama && file_exists("img/" . $gambar_lama)) {
            unlink("img/" . $gambar_lama);
        }
    }

    $stmt = $conn->prepare(
        "UPDATE article SET judul = ?, isi = ?, gambar = ? WHERE id = ?"
    );
    $stmt->bind_param("sssi", $judul, $isi, $gambar, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Update data sukses'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Update data gagal'); window.location='admin.php';</script>";
    }

    $stmt->close();
    $conn->close();
    exit;
}

/* ===============================
   HAPUS ARTIKEL
================================ */
if (isset($_GET['action']) && $_GET['action'] === 'delete') {

    $id = (int)$_GET['id'];

    $stmt = $conn->prepare("SELECT gambar FROM article WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if ($row && $row['gambar'] && file_exists("img/" . $row['gambar'])) {
        unlink("img/" . $row['gambar']);
    }

    $stmt = $conn->prepare("DELETE FROM article WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Hapus data sukses'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Hapus data gagal'); window.location='admin.php';</script>";
    }

    $stmt->close();
    $conn->close();
    exit;
}
