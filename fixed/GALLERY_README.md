# Dokumentasi Fitur Gallery

## Overview
Sistem Gallery yang lengkap untuk Web Daily Journal dengan kemampuan CRUD (Create, Read, Update, Delete).

## Fitur-Fitur

### 1. **View Gallery di Public (index.php)**
- Menampilkan galeri yang telah diupload admin
- Tampil max 12 gambar terbaru
- Design responsive dengan grid layout
- Menampilkan gambar, keterangan, dan tanggal upload

### 2. **Manajemen Gallery (gallery.php)**
Hanya bisa diakses oleh admin yang sudah login

#### Fitur Tambah Gallery
- Upload gambar (JPG, PNG, GIF)
- Input keterangan gambar
- Validasi tipe file
- Auto-rename file dengan timestamp

#### Fitur Lihat Gallery
- Menampilkan semua gallery dalam grid
- Menampilkan informasi keterangan dan tanggal
- Total count gallery

#### Fitur Edit Gallery
- Edit keterangan gambar
- Upload gambar baru (opsional)
- Hapus gambar lama otomatis saat upload baru
- Konfirmasi data sebelumnya

#### Fitur Hapus Gallery
- Hapus data gallery dari database
- Hapus file gambar dari folder
- Konfirmasi sebelum menghapus

## Database Structure

```sql
CREATE TABLE gallery (
    id INT(11) NOT NULL AUTO_INCREMENT,
    gambar VARCHAR(255) NOT NULL,
    keterangan TEXT,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);
```

## Folder Structure
```
/
├── index.php              # Public website dengan gallery view
├── gallery.php            # Admin panel untuk manage gallery
├── view_gallery.php       # Component tampilan gallery (di-include di index.php)
├── dashboard.php          # Updated dengan menu gallery
├── img/
│   └── gallery/          # Folder penyimpanan gambar gallery
└── webdailyjournal.sql   # Database dengan tabel gallery
```

## Cara Menggunakan

### Untuk Public
1. Buka index.php
2. Klik menu "Gallery" di navigasi
3. Lihat galeri yang ditampilkan admin

### Untuk Admin
1. Login ke sistem
2. Buka Dashboard
3. Klik menu "Kelola Gallery"
4. Pilih action:
   - **Tambah**: Upload gambar baru + keterangan
   - **Edit**: Klik tombol Edit di gallery, ubah keterangan/gambar
   - **Hapus**: Klik tombol Hapus, confirm untuk menghapus
   - **Lihat**: Otomatis ditampilkan di halaman

## Fitur Keamanan
- Session check (hanya admin yang login)
- Validasi tipe file gambar
- Auto-increment filename dengan timestamp
- Folder img/gallery terpisah untuk organization
- Konfirmasi sebelum delete

## File Upload
- Format: JPG, JPEG, PNG, GIF
- Lokasi: img/gallery/
- Naming: {timestamp}_{original_filename}
- Contoh: 1705070400_photo.jpg

## Notes
- Tabel gallery sudah di-create otomatis via script
- Kompatibel dengan PHP 7.4+
- Bootstrap 5.3.3 untuk styling
- Font Awesome 6.5.2 untuk icons
