<?php
include "koneksi.php"; // Pastikan nama file koneksi kamu benar

if (isset($_POST['kirim'])) {
    $nama = $_POST['nama'];
    $kontak = $_POST['kontak'];
    $pesan = $_POST['pesan'];
    $tanggal = date("Y-m-d H:i:s");

    // 1. Pastikan kamu sudah membuat tabel 'contact' di database kamu
    // 2. Gunakan query untuk menyimpan data
    $sql = "INSERT INTO contact (nama, kontak, pesan, tanggal) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $nama, $kontak, $pesan, $tanggal);

    if ($stmt->execute()) {
        // Jika berhasil, balikkan ke halaman utama dengan pesan sukses
        echo "<script>
                alert('Pesan terkirim! Terima kasih sudah menghubungi.');
                window.location.href='index.php#contact';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>