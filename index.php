<?php
// Memulai session supaya bisa cek status login
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BelajarKuy - Platform Kursus Online</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- HEADER -->
    <header>
        <div class="logo">
            <span>BelajarKuy</span>
        </div>
        <nav>
            <a href="index.php">Beranda</a>

            <?php
            // Cek apakah sudah login atau belum
            // Kalau sudah login, tampilkan menu Dashboard dan Logout
            // Kalau belum login, tampilkan menu Login saja
            if (isset($_SESSION['username'])) {
            ?>
                <a href="dashboard.php">Dashboard</a>
                <!-- javascript konfirmasi sebelum logout -->
                <a href="logout.php" onclick="return confirm('Apakah anda yakin ingin logout?')">Logout</a>
            <?php
            } else {
            ?>
                <a href="login.php">Login</a>
            <?php
            }
            ?>
        </nav>
    </header>

    <!-- HERO SECTION -->
    <section class="hero">
        <h1>Belajar Skill Baru, Kapan Saja & Di Mana Saja</h1>
        <p>Platform kursus online terpercaya dengan ratusan materi dari instruktur berpengalaman. Mulai belajar sekarang dan tingkatkan karirmu!</p>
        <a href="kursus.php" class="tombol">Mulai Belajar</a>
    </section>

    <!-- KATEGORI KURSUS -->
    <section class="kategori">
        <h2>Kategori Kursus</h2>
        <p>Pilih kategori yang sesuai dengan minat dan kebutuhanmu.</p>

        <div class="card-container">
            <div class="card">
                <img src="assets/gambar1.png" alt="Teknologi">
                <h3>Teknologi & IT</h3>
                <p>Pemrograman, jaringan, keamanan siber, dan lainnya.</p>
            </div>
            <div class="card">
                <img src="assets/gambar2.png" alt="Desain">
                <h3>Desain Grafis</h3>
                <p>UI/UX, ilustrasi, foto editing, dan desain kreatif.</p>
            </div>
            <div class="card">
                <img src="assets/gambar3.png" alt="Bisnis">
                <h3>Bisnis & Marketing</h3>
                <p>Digital marketing, manajemen, dan kewirausahaan.</p>
            </div>
            <div class="card">
                <img src="assets/gambar4.png" alt="Bahasa">
                <h3>Bahasa</h3>
                <p>Inggris, Jepang, Mandarin, dan bahasa lainnya.</p>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p><strong>BelajarKuy</strong> - Platform Kursus Online Indonesia</p>
        <p>Email: info@belajarkuy.com | Telp: 0812-3456-7890</p>
        <p>&copy; 2025 BelajarKuy. Hak cipta dilindungi.</p>
    </footer>

</body>
</html>