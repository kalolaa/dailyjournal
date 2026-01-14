<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    exit;
}

/* ===============================
   HAPUS GALLERY
================================ */
if (isset($_POST['hapus_id'])) {
    $id = (int)$_POST['hapus_id'];

    // Ambil gambar lama
    $q = $conn->query("SELECT gambar FROM gallery WHERE id=$id");
    $data = $q->fetch_assoc();

    if ($data && file_exists("img/".$data['gambar'])) {
        unlink("img/".$data['gambar']);
    }

    $conn->query("DELETE FROM gallery WHERE id=$id");
    exit;
}

/* ===============================
   EDIT GALLERY
================================ */
if (isset($_POST['edit_gallery'])) {
    $id = (int)$_POST['id'];
    $judul = $conn->real_escape_string($_POST['judul']);
    $gambar_lama = $_POST['gambar_lama'];

    // Jika ganti gambar
    if (!empty($_FILES['gambar']['name'])) {
        $nama_baru = time() . "_" . $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "img/" . $nama_baru);

        if (file_exists("img/".$gambar_lama)) {
            unlink("img/".$gambar_lama);
        }

        $conn->query("UPDATE gallery SET judul='$judul', gambar='$nama_baru' WHERE id=$id");
    } else {
        $conn->query("UPDATE gallery SET judul='$judul' WHERE id=$id");
    }

    exit;
}

/* ===============================
   LOAD DATA (PAGINATION)
================================ */
$hlm = isset($_POST['hlm']) ? (int)$_POST['hlm'] : 1;
$limit = 5;
$limit_start = ($hlm - 1) * $limit;
$no = $limit_start + 1;

$sql = "SELECT * FROM gallery ORDER BY tanggal DESC LIMIT $limit_start, $limit";
$hasil = $conn->query($sql);
?>

<table class="table table-hover border text-center align-middle">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Gambar</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while ($row = $hasil->fetch_assoc()): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><strong><?= $row['judul'] ?></strong></td>
    <td>
        <?php if ($row['gambar']): ?>
            <img src="img/<?= $row['gambar'] ?>" width="100">
        <?php endif ?>
    </td>
    <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
    <td>
        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
            data-bs-target="#modalEditGallery<?= $row['id'] ?>">
            Edit
        </button>

        <button class="btn btn-danger btn-sm hapus-gallery"
            data-id="<?= $row['id'] ?>">
            Hapus
        </button>

        <!-- MODAL EDIT -->
        <div class="modal fade" id="modalEditGallery<?= $row['id'] ?>">
            <div class="modal-dialog">
                <div class="modal-content">
                <form class="form-edit-gallery" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5>Edit Gallery</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="gambar_lama" value="<?= $row['gambar'] ?>">

                        <div class="mb-3">
                            <label>Judul</label>
                            <input type="text" name="judul" class="form-control"
                                   value="<?= $row['judul'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Ganti Gambar</label>
                            <input type="file" name="gambar" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-primary" type="submit">Simpan</button>
                    </div>
                </form>
                </div>
            </div>
        </div>
    </td>
</tr>
<?php endwhile ?>
</tbody>
</table>

<?php
$total = $conn->query("SELECT COUNT(*) total FROM gallery")->fetch_assoc()['total'];
$total_hlm = ceil($total / $limit);
?>

<nav>
<ul class="pagination justify-content-center">
<?php for ($i=1; $i<=$total_hlm; $i++): ?>
    <li class="page-item <?= ($hlm==$i?'active':'') ?>">
        <button class="page-link halaman" id="<?= $i ?>"><?= $i ?></button>
    </li>
<?php endfor ?>
</ul>
</nav>
