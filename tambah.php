<?php
// Memulai session
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Menghubungkan ke database
include 'koneksi.php';

// Mengecek apakah form sudah dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Mengambil data dari form
    $nama_kursus = $_POST['nama_kursus'];
    $kategori = $_POST['kategori'];
    $durasi = $_POST['durasi'];
    $harga = $_POST['harga'];

    // Menyimpan data ke database
    $query = "INSERT INTO kursus (nama_kursus, kategori, durasi, harga) VALUES ('$nama_kursus', '$kategori', '$durasi', '$harga')";
    mysqli_query($koneksi, $query);

    // Kembali ke halaman kursus
    header("Location: kursus.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Kursus - BelajarKuy</title>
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
            <a href="dashboard.php">Dashboard</a>
            <a href="kursus.php">Kursus</a>
            <a href="logout.php" onclick="return confirm('Apakah anda yakin ingin logout?')">Logout</a>
        </nav>
    </header>

    <!-- FORM TAMBAH KURSUS -->
    <section class="form-section">
        <h2>Tambah Kursus Baru</h2>
        <p>Isi formulir berikut untuk menambahkan kursus baru.</p>

        <!-- Form tambah kursus -->
        <form method="POST">
            <label>Nama Kursus</label>
            <input type="text" name="nama_kursus" placeholder="Masukkan nama kursus">

            <label>Kategori</label>
            <input type="text" name="kategori" placeholder="Masukkan kategori">

            <label>Durasi</label>
            <input type="text" name="durasi" placeholder="Contoh: 10 Jam">

            <label>Harga</label>
            <input type="text" name="harga" placeholder="Contoh: Rp 150.000">

            <button type="submit">Simpan</button>
            <!-- Tombol batal kembali ke halaman kursus -->
            <a href="kursus.php" style="margin-top:10px; display:inline-block;">Batal</a>
        </form>
    </section>

    <!-- FOOTER -->
    <footer>
        <p><strong>BelajarKuy</strong> - Platform Kursus Online Indonesia</p>
        <p>&copy; 2025 BelajarKuy. Hak cipta dilindungi.</p>
    </footer>

</body>

</html>