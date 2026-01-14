<?php
// Query mengambil data dari tabel gallery
$sql_gallery = "SELECT judul, gambar FROM gallery ORDER BY tanggal DESC";
$result_gallery = $conn->query($sql_gallery);

if ($result_gallery->num_rows > 0) {
    while ($row_gallery = $result_gallery->fetch_assoc()) {
        $gambar_path = "img/" . $row_gallery['gambar'];
        
        // Cek apakah file gambar ada di folder img/
        if (!file_exists($gambar_path) || empty($row_gallery['gambar'])) {
            $gambar_path = "img/default-gallery.png"; // Placeholder jika gambar tidak ada
        }
        ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="gallery-item shadow-sm rounded-4 overflow-hidden h-100 bg-light" style="border: 3px solid var(--petal-glaze);">
                <img src="<?= $gambar_path ?>" 
                     class="img-fluid w-100" 
                     alt="<?= htmlspecialchars($row_gallery['judul']) ?>"
                     style="height: 200px; object-fit: cover; transition: transform 0.3s ease;">
                <div class="p-2 text-center bg-white">
                    <small class="fw-bold text-dark"><?= htmlspecialchars($row_gallery['judul']) ?></small>
                </div>
            </div>
        </div>
        
        <style>
            .gallery-item img:hover {
                transform: scale(1.1);
            }
            .gallery-item {
                cursor: pointer;
            }
        </style>
        <?php
    }
} else {
    echo "<div class='col-12 text-center'><p class='text-muted'>Belum ada koleksi foto di gallery.</p></div>";
}
?>