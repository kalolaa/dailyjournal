<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Journal Celline</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
    html { scroll-behavior: smooth; }
    :root {
        --sorbet-stem: #C2DC80;
        --petal-glaze: #EA9CAF;
        --dusty-orchid: #D56989;
        --powdered-lilac: #F3EEF1;
        --text-dark: #5A4A4A;
        --white: #ffffff;
    }

    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: var(--powdered-lilac);
        color: var(--text-dark); 
        margin: 0;
        transition: background-color 0.3s ease;
    }

    /* Hero Section Header */
    .hero-section {
        padding: 40px 0 20px 0;
        background-color: var(--white);
        border-bottom: 2px solid var(--petal-glaze);
    }
    .hero-title { font-size: 3.5rem; font-weight: bold; color: var(--dusty-orchid); margin-bottom: 5px; }
    .hero-subtitle { font-size: 1.3rem; color: var(--text-dark); }

    /* Home Section with kupat.jpg */
    #home {
        background: linear-gradient(rgba(255, 255, 255, 0.6), rgba(255, 255, 255, 0.6)), url('kupat.jpg');
        background-size: cover;
        background-position: center;
        min-height: 500px;
        display: flex;
        align-items: center;
        text-align: left;
        padding: 60px 0;
    }
    .home-content h1 { font-size: 3.5rem; font-weight: bold; color: var(--text-dark); line-height: 1.2; }
    .home-content p { font-size: 1.5rem; color: var(--text-dark); margin-top: 15px; }
    #live-clock { font-size: 1.2rem; font-weight: 500; color: var(--dusty-orchid); margin-top: 20px; }

    /* Navbar */
    nav { background-color: var(--dusty-orchid) !important; padding: 8px 0; }
    .nav-link { color: var(--white) !important; font-weight: 500; text-transform: uppercase; margin: 0 12px; font-size: 0.85rem; }
    .nav-link:hover { color: var(--sorbet-stem) !important; }

    /* Dark Mode Switcher Circle */
    #theme-toggle {
        cursor: pointer;
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: var(--white);
        border: 1px solid rgba(255,255,255,0.3);
        transition: 0.3s;
    }
    #theme-toggle:hover {
        background-color: rgba(255,255,255,0.2);
    }

    /* Card Styling */
    .custom-card { background: var(--white); border-radius: 15px; padding: 30px; height: 100%; border: 1px solid var(--petal-glaze); box-shadow: 0 4px 15px rgba(0,0,0,0.05); }

    /* Schedule Card Styling */
    .schedule-card { border-radius: 10px; overflow: hidden; border: none; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: 0.3s; height: 100%; }
    .schedule-card:hover { transform: translateY(-5px); }
    .schedule-header { background-color: var(--dusty-orchid); color: white; padding: 10px; font-weight: bold; text-align: center; font-size: 1.1rem; }
    .schedule-body { padding: 15px; text-align: center; min-height: 100px; display: flex; flex-direction: column; justify-content: center; }
    .schedule-body h6 { margin: 0; font-weight: bold; }
    .schedule-body p { margin: 5px 0 0; font-size: 0.9rem; color: var(--text-dark); }
    
    /* Dark Mode Schedule Styling */
    .dark-theme .schedule-card { background-color: var(--sorbet-stem); }
    .dark-theme .schedule-header { background-color: var(--text-dark); color: var(--sorbet-stem); }
    .dark-theme .schedule-body p, .dark-theme .schedule-body h6 { color: var(--text-dark) !important; }

    /* Profile Layout */
    .profile-container { display: flex; align-items: center; gap: 40px; text-align: left; }
    .profile-image-box img { width: 250px; height: 250px; border-radius: 50%; object-fit: cover; border: 8px solid var(--sorbet-stem); }
    .profile-details h2 { color: var(--dusty-orchid); font-weight: bold; margin-bottom: 5px; }
    .profile-details .major { font-size: 1.2rem; font-weight: 500; border-bottom: 2px solid var(--petal-glaze); display: inline-block; margin-bottom: 20px; }
    .info-list { list-style: none; padding: 0; }
    .info-list li { margin-bottom: 10px; font-size: 1rem; }
    .info-list strong { width: 100px; display: inline-block; }

    section { padding: 80px 0; }

    /* Dark Mode Global */
    .dark-theme { background-color: #2D2426; color: #F3EEF1; }
    .dark-theme #home { background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('kupat.jpg'); background-size: cover; }
    .dark-theme .custom-card, .dark-theme .hero-section { background-color: #3D3436; color: #F3EEF1; border-color: #5A4A4A; }
    .dark-theme .hero-subtitle, .dark-theme .text-muted, .dark-theme .profile-details .major { color: #F3EEF1 !important; opacity: 0.8; }
    
    /* Contact Dark Mode Adjustment */
    #contact { transition: background-color 0.3s ease; }
    .dark-theme #contact { background-color: #2D2426 !important; }
    
    /* Perbaikan Font Gelap di Form Dark Mode */
    .form-control, .input-group-text { background-color: #f8f9fa; color: var(--text-dark); }
    .dark-theme .input-group-text, 
    .dark-theme .form-control { 
        background-color: #4D4446 !important; 
        color: #F3EEF1 !important; 
        border: none; 
    }
    .dark-theme .form-control::placeholder { color: #aaa !important; }
    .dark-theme .input-group-text i { color: #F3EEF1 !important; }

    @media (max-width: 768px) {
        .profile-container { flex-direction: column; text-align: center; }
        .info-list li { text-align: left; }
    }
    </style>
</head>
<body>

    <header class="hero-section text-center">
        <div class="container">
            <h1 class="hero-title">Daily Journal Celline</h1>
            <p class="hero-subtitle">I am a Informatics Engineering Student</p>
        </div>
    </header>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav mx-auto">
                    <a class="nav-link" href="#home">HOME</a>
                    <a class="nav-link" href="#gallery">GALLERY</a>
                    <a class="nav-link" href="#article">ARTICLE</a>
                    <a class="nav-link" href="#schedule">SCHEDULE</a>
                    <a class="nav-link" href="#profile">PROFILE</a> 
                    <a class="nav-link" href="#contact">CONTACT</a>
                    <a class="nav-link" href="login.php">LOGIN</a>
                </div>
            </div>
            
            <div class="ms-auto">
                <div id="theme-toggle">
                    <i id="theme-icon" class="fa-solid fa-moon"></i>
                </div>
            </div>
        </div>
    </nav>

    <section id="home">
        <div class="container">
            <div class="home-content">
                <h1>Catat Aktivitas,<br>Simpan Kenangan,<br>Setiap Hari</h1>
                <p>Rekam jejak langkahmu, mulai dari pencapaian besar sampai sekadar berhasil bangun pagi tepat waktu.</p>
                <div id="live-clock"></div> 
            </div>
        </div>
    </section>

    <div class="container">
       <section id="gallery">
    <div class="custom-card">
        <h2 class="text-center mb-4" style="color: var(--dusty-orchid);">Gallery</h2>
        <div class="row g-4">
            <?php 
            include "koneksi.php"; 
            include "view_gallery.php"; 
            ?>
        </div>
    </div>
</section>

        <?php
        include "koneksi.php";

        $limit = 4;

        $sql = "SELECT judul, isi, gambar, tanggal 
                FROM article 
                ORDER BY tanggal DESC 
                LIMIT ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        ?>

        <section id="article">
            <div class="custom-card">
                <h2 class="mb-4" style="color: var(--dusty-orchid);">
                    Recent Articles
                </h2>

                <div class="row">
                    <?php while ($row = $result->fetch_assoc()) : ?>
                        <div class="col-md-6 mb-3">
                            <div class="card h-100 border-0 shadow-sm p-3">

                                <?php if ($row['gambar'] != '' && file_exists("img/" . $row['gambar'])) : ?>
                                    <img src="img/<?= $row['gambar']; ?>" 
                                        class="card-img-top rounded mb-3"
                                        style="height:200px; object-fit:cover;">
                                <?php endif; ?>

                                <h5><?= htmlspecialchars($row['judul']); ?></h5>

                                <p class="small text-muted">
                                    <?= date("M d, Y", strtotime($row['tanggal'])); ?>
                                </p>

                                <p>
                                    <?= substr(strip_tags($row['isi']), 0, 100); ?>...
                                </p>

                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>


        <section id="schedule">
            <div class="custom-card">
                <h2 class="mb-5 text-center" style="color: var(--dusty-orchid); font-weight: bold;">Schedule</h2>
                <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
                    <div class="col">
                        <div class="card schedule-card">
                            <div class="schedule-header">SENIN</div>
                            <div class="schedule-body">
                                <h6>LIBUR</h6>
                                <p>Free Day</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card schedule-card">
                            <div class="schedule-header">SELASA</div>
                            <div class="schedule-body">
                                <h6>Basis Data</h6>
                                <p>07:00 - 09:30</p>
                                <hr>
                                <h6>Logika Informatika</h6>
                                <p>12:30 - 15:00</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card schedule-card">
                            <div class="schedule-header">RABU</div>
                            <div class="schedule-body">
                                <h6>Pemrograman Web</h6>
                                <p>08:40 - 10:20</p>
                                <hr>
                                <h6>Sistem Operasi</h6>
                                <p>12:30 - 15:00</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card schedule-card">
                            <div class="schedule-header">KAMIS</div>
                            <div class="schedule-body">
                                <h6>Struktur Data</h6>
                                <p>07:00 - 09:30</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card schedule-card">
                            <div class="schedule-header">JUMAT</div>
                            <div class="schedule-body">
                                <h6>Bhs Inggris</h6>
                                <p>10:20 - 12:00</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card schedule-card">
                            <div class="schedule-header">SABTU</div>
                            <div class="schedule-body">
                                <h6>LIBUR</h6>
                                <p>Free Day</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="profile">
            <div class="custom-card">
                <div class="profile-container">
                    <div class="profile-image-box">
                        <img src="img/formal.jpg" alt="Profile">
                    </div>
                    <div class="profile-details">
                        <h2>Joycellind Callula Samantha Valeryan</h2>
                        <span class="major">Mahasiswa Teknik Informatika</span>
                        <ul class="info-list">
                            <li><strong>Major</strong>: Informatics Engineering</li>
                            <li><strong>NIM</strong>: A11.2024.15761</li>
                            <li><strong>Email</strong>: 111202415761@mhs.dinus.ac.id</li>
                            <li><strong>Phone</strong>: +62 821 3415 6681</li>
                            <li><strong>Address</strong>: Jl. Imam Bonjol No.207, Pendrikan Kidul, Kec. Semarang Tengah, Kota Semarang, Jawa Tengah 50131</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: var(--dusty-orchid);">Contact Me</h2>
            <p style="opacity: 0.8;">Mari berdiskusi atau sekadar menyapa! Saya akan merespon secepat mungkin.</p>
            <hr class="mx-auto" style="width: 50px; height: 3px; background-color: var(--sorbet-stem); border: none; opacity: 1;">
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <div class="p-4 custom-card h-100" style="border-top: 5px solid var(--sorbet-stem);">
                    <h4 class="fw-bold mb-4">Informasi Kontak</h4>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: var(--petal-glaze); color: white; border-radius: 12px;">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <p class="mb-0 small opacity-75">Lokasi</p>
                            <p class="mb-0 fw-bold">Semarang Tengah, Jawa Tengah</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-4">
                        <div class="me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: var(--sorbet-stem); color: var(--text-dark); border-radius: 12px;">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <p class="mb-0 small opacity-75">Email</p>
                            <p class="mb-0 fw-bold">111202415761@mhs.dinus.ac.id</p>
                        </div>
                    </div>

                    <hr style="opacity: 0.1;">

                    <div class="mt-4">
                        <p class="fw-bold mb-3">Quick Response:</p>
                        <div class="d-grid gap-2 d-md-block">
                            <a href="https://wa.me/6282134156681" target="_blank" class="btn btn-success rounded-pill px-4 me-md-2 mb-2 shadow-sm border-0" style="background-color: #25D366;">
                                <i class="fa-brands fa-whatsapp me-2"></i>WhatsApp
                            </a>
                            <a href="mailto:111202415761@mhs.dinus.ac.id" class="btn btn-outline-danger rounded-pill px-4 mb-2 shadow-sm">
                                <i class="fa-solid fa-paper-plane me-2"></i>Email Me
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-4 custom-card" style="border-top: 5px solid var(--dusty-orchid);">
                    <form action="proses_pesan.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text border-0"><i class="fa-solid fa-user"></i></span>
                                <input type="text" name="nama" class="form-control border-0 py-2" style="border-radius: 0 10px 10px 0;" placeholder="Siapa nama Anda?" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email / Kontak</label>
                            <div class="input-group">
                                <span class="input-group-text border-0"><i class="fa-solid fa-link"></i></span>
                                <input type="text" name="kontak" class="form-control border-0 py-2" style="border-radius: 0 10px 10px 0;" placeholder="Email atau WhatsApp Anda" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pesan Anda</label>
                            <textarea name="pesan" class="form-control border-0" rows="4" style="border-radius: 15px;" placeholder="Tuliskan sesuatu untuk saya..." required></textarea>
                        </div>
                        <button type="submit" name="kirim" class="btn w-100 text-white fw-bold py-3 shadow-sm mt-2" style="background-color: var(--dusty-orchid); border-radius: 15px; transition: 0.3s;">
                            KIRIM PESAN <i class="fa-solid fa-paper-plane ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="mt-5 shadow-sm overflow-hidden border border-white border-4" style="border-radius: 25px;">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.2260321566!2d110.4065651744882!3d-6.982626368378345!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708b493da4c93d%3A0x1999818302062639!2sUniversitas%20Dian%20Nuswantoro!5e0!3m2!1sid!2sid!4v1705200000000!5m2!1sid!2sid" 
                width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>
    </div>

    <footer class="text-center py-4 mt-5 bg-white border-top">
        <p>© 2026 Celline - Teknik Informatika UDINUS</p>
    </footer>

    <script>
        function updateTime() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
            document.getElementById('live-clock').innerText = now.toLocaleDateString('id-ID', options);
        }
        setInterval(updateTime, 1000);
        updateTime();

        const themeToggle = document.getElementById('theme-toggle');
        const themeIcon = document.getElementById('theme-icon');

        function setTheme(theme) {
            if (theme === 'dark') {
                document.body.classList.add('dark-theme');
                themeIcon.classList.replace('fa-moon', 'fa-sun');
                localStorage.setItem('theme', 'dark');
            } else {
                document.body.classList.remove('dark-theme');
                themeIcon.classList.replace('fa-sun', 'fa-moon');
                localStorage.setItem('theme', 'light');
            }
        }

        themeToggle.onclick = () => {
            const isDark = document.body.classList.contains('dark-theme');
            setTheme(isDark ? 'light' : 'dark');
        };

        // Load saved theme
        if(localStorage.getItem('theme') === 'dark') setTheme('dark');
    </script>
</body>
</html>