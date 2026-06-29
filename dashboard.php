<?php
// Memulai session
session_start();

// Cek apakah user sudah login, kalau belum lempar ke halaman login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - BelajarKuy</title>
    <!-- Menghubungkan file CSS -->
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
            <a href="kursus.php">Kursus</a>
            <a href="logout.php" onclick="return confirm('Apakah anda yakin ingin logout?')">Logout</a>
        </nav>
    </header>

    <!-- KONTEN DASHBOARD -->
    <section class="tabel-section">
        <h2>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h2>
        <p>Ini adalah halaman dashboard BelajarKuy. Silakan kelola data kursus di sini.</p>

        <!-- Menu pilihan -->
        <div class="card-container" style="margin-top: 30px;">
            <div class="card">
                <h3>Data Kursus</h3>
                <p>Lihat semua daftar kursus yang tersedia.</p>
                <a href="kursus.php" class="tombol" style="display:inline-block; margin-top:10px;">Lihat Kursus</a>
            </div>
            <div class="card">
                <h3>Tambah Kursus</h3>
                <p>Tambahkan kursus baru ke dalam sistem.</p>
                <a href="tambah.php" class="tombol" style="display:inline-block; margin-top:10px;">Tambah</a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p><strong>BelajarKuy</strong> - Platform Kursus Online Indonesia</p>
        <p>&copy; 2025 BelajarKuy. Hak cipta dilindungi.</p>
    </footer>

</body>

</html>