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

// Mengambil semua data kursus dari database
$query = "SELECT * FROM kursus";
$hasil = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kursus - BelajarKuy</title>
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
            <a href="tambah.php">Tambah Kursus</a>
            <a href="logout.php" onclick="return confirm('Apakah anda yakin ingin logout?')">Logout</a>
        </nav>
    </header>

    <!-- TABEL DATA KURSUS -->
    <section class="tabel-section">
        <h2>Daftar Kursus</h2>
        <p>Berikut adalah semua data kursus yang tersedia.</p>

        <!-- Tombol tambah kursus -->
        <a href="tambah.php" class="tombol" style="display:inline-block; margin-bottom:20px;">+ Tambah Kursus</a>

        <!-- Tabel data kursus -->
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kursus</th>
                    <th>Kategori</th>
                    <th>Durasi</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                // Menampilkan data kursus satu per satu
                while ($data = mysqli_fetch_assoc($hasil)) {
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $data['nama_kursus']; ?></td>
                        <td><?php echo $data['kategori']; ?></td>
                        <td><?php echo $data['durasi']; ?></td>
                        <td><?php echo $data['harga']; ?></td>
                        <td>
                            <!-- Tombol edit dan hapus -->
                            <a href="edit.php?id=<?php echo $data['id']; ?>">Edit</a> |
                            <a href="hapus.php?id=<?php echo $data['id']; ?>" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>

    <!-- FOOTER -->
    <footer>
        <p><strong>BelajarKuy</strong> - Platform Kursus Online Indonesia</p>
        <p>&copy; 2025 BelajarKuy. Hak cipta dilindungi.</p>
    </footer>

</body>

</html>