<?php
include "koneksi.php";

// 1. Pengaturan Pagination
$limit = 3; // Tentukan mau berapa data per halaman
$hlm = (isset($_POST['hlm'])) ? $_POST['hlm'] : 1;
$limit_start = ($hlm - 1) * $limit;
$no = $limit_start + 1;

// 2. Query Ambil Data dengan LIMIT
$sql = "SELECT * FROM article ORDER BY tanggal DESC LIMIT $limit_start, $limit";
$hasil = $conn->query($sql);
?>

<table class="table table-hover border text-center align-middle">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($row = $hasil->fetch_assoc()) : ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><strong><?= $row['judul'] ?></strong></td>
            <td class="text-start"><?= substr($row['isi'], 0, 50) ?>...</td>
            <td>
                <?php if ($row['gambar'] != '' && file_exists("img/" . $row['gambar'])) : ?>
                    <img src="img/<?= $row['gambar'] ?>" width="100" class="rounded shadow-sm">
                <?php endif; ?>
            </td>
            <td>
                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id'] ?>">Edit</button>
                <a href="article.php?id=<?= $row['id'] ?>&action=delete" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                <div class="modal fade" id="modalEdit<?= $row['id'] ?>" tabindex="-1" aria-labelledby="modalEditLabel<?= $row['id'] ?>" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content text-start">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="modalEditLabel<?= $row['id'] ?>">Edit Artikel</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form method="post" action="article.php" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="gambar_lama" value="<?= $row['gambar'] ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Judul</label>
                                        <input type="text" name="judul" class="form-control" value="<?= $row['judul'] ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Isi</label>
                                        <textarea name="isi" class="form-control" rows="5" required><?= $row['isi'] ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Ganti Gambar</label>
                                        <input type="file" name="gambar" class="form-control">
                                        <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </td>
        </tr>

    <?php endwhile; ?>
    </tbody>
</table>

<?php
// 3. Menghitung Total Halaman untuk Pagination
$sql_total = "SELECT * FROM article";
$query_total = $conn->query($sql_total);
$total_data = $query_total->num_rows;
$total_halaman = ceil($total_data / $limit);
?>

<nav>
    <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $total_halaman; $i++) : ?>
            <?php $active = ($hlm == $i) ? 'active' : ''; ?>
            <li class="page-item <?= $active ?>">
                <button class="page-link halaman" id="<?= $i ?>"><?= $i ?></button>
            </li>
        <?php endfor; ?>
    </ul>
</nav>