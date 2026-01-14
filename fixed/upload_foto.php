<?php

include "koneksi.php";

if (isset($_POST['tambah_gallery'])) {

    $judul = trim($_POST['judul']);
    $gambar = "";

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {

        $folder = "img/";
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        // Validasi ekstensi
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($ext, $allowed)) {
            echo "<script>alert('Format gambar tidak valid'); window.location='gallery.php';</script>";
            exit;
        }

        // Generate nama aman
        $gambar = uniqid('img_', true) . '.' . $ext;
        $target = $folder . $gambar;

        if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
            echo "<script>alert('Upload gagal'); window.location='gallery.php';</script>";
            exit;
        }
    }

    if ($gambar !== "") {
        // Prepared statement (AMAN)
        $stmt = $conn->prepare(
            "INSERT INTO gallery (judul, gambar, tanggal) VALUES (?, ?, NOW())"
        );
        $stmt->bind_param("ss", $judul, $gambar);

        if ($stmt->execute()) {
            header("location:gallery.php");
            exit;
        } else {
            echo "Database error: " . $stmt->error;
        }
    } else {
        echo "<script>alert('Gambar wajib diupload'); window.location='gallery.php';</script>";
    }
}

function upload_foto(array $file): string
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return "";
    }

    $folder = __DIR__ . "/img/";
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($ext, $allowed, true)) {
        return "";
    }

    $filename = uniqid('img_', true) . '.' . $ext;
    $target = $folder . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return "";
    }

    return $filename;
}

?>
