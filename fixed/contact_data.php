<?php
include "koneksi.php";

$sql = "SELECT * FROM contact ORDER BY tanggal DESC";
$hasil = $conn->query($sql);
$no = 1;
?>

<div class="table-responsive">
    <table class="table table-hover align-middle shadow-sm" style="border-radius: 15px; overflow: hidden;">
        <thead style="background-color: #5A4A4A; color: #ffffff;">
            <tr>
                <th width="5%">No</th>
                <th width="15%">Nama</th>
                <th width="20%">Kontak</th>
                <th width="40%">Pesan</th>
                <th width="20%">Waktu</th>
            </tr>
        </thead>
        <tbody class="bg-white">
            <?php while ($row = $hasil->fetch_assoc()) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td class="fw-bold" style="color: #D56989;"><?= htmlspecialchars($row['nama']) ?></td>
                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['kontak']) ?></span></td>
                    <td class="text-muted"><?= htmlspecialchars($row['pesan']) ?></td>
                    <td class="small"><?= date('d M Y, H:i', strtotime($row['tanggal'])) ?></td>
                </tr>
            <?php endwhile; ?>
            
            <?php if ($hasil->num_rows == 0) : ?>
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada pesan yang masuk.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>