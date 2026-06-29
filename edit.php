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

// Mengambil id kursus dari URL
$id = $_GET['id'];

// Mengambil data kursus berdasarkan id
$query = "SELECT * FROM kursus WHERE id='$id'";
$hasil = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($hasil);

// Mengecek apakah form sudah dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Mengambil data baru dari form
    $nama_kursus = $_POST['nama_kursus'];
    $kategori = $_POST['kategori'];
    $durasi = $_POST['durasi'];
    $harga = $_POST['harga'];

    // Mengupdate data di database
    $query = "UPDATE kursus SET nama_kursus='$nama_kursus', kategori='$kategori', durasi='$durasi', harga='$harga' WHERE id='$id'";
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
    <title>Edit Kursus - BelajarKuy</title>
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
            <a href="dashboard.php">Dashboard</a>
            <a href="kursus.php">Kursus</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <!-- FORM EDIT KURSUS -->
    <section class="form-section">
        <h2>Edit Kursus</h2>
        <p>Ubah data kursus yang ingin diedit.</p>

        <!-- Form edit, data lama sudah terisi otomatis -->
        <form method="POST">
            <label>Nama Kursus</label>
            <input type="text" name="nama_kursus" value="<?php echo $data['nama_kursus']; ?>">

            <label>Kategori</label>
            <input type="text" name="kategori" value="<?php echo $data['kategori']; ?>">

            <label>Durasi</label>
            <input type="text" name="durasi" value="<?php echo $data['durasi']; ?>">

            <label>Harga</label>
            <input type="text" name="harga" value="<?php echo $data['harga']; ?>">

            <button type="submit">Update</button>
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