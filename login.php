<?php
// Memulai session agar data login bisa disimpan
session_start();

// Menghubungkan ke database
include 'koneksi.php';

// Mengecek apakah form sudah dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Mengambil data yang diisi di form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Mencari data username dan password di database
    $query = "SELECT * FROM user WHERE username='$username' AND password='$password'";
    $hasil = mysqli_query($koneksi, $query);

    // Jika username dan password cocok
    if (mysqli_num_rows($hasil) > 0) {
        // Simpan username di session
        $_SESSION['username'] = $username;
        // Pindah ke halaman dashboard
        header("Location: dashboard.php");
    } else {
        // Jika tidak cocok, tampilkan pesan error
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login - BelajarKuy</title>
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
            <a href="login.php">Login</a>
        </nav>
    </header>

    <!-- FORM LOGIN -->
    <section class="login-container">
        <h2>Masuk ke Akun Kamu</h2>
        <p>Selamat datang kembali! Silakan login untuk melanjutkan.</p>

        <!-- Menampilkan pesan error jika login gagal -->
        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <!-- Form login, method POST agar data tidak terlihat di URL -->
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username">

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password">

            <button type="submit">Masuk</button>
        </form>
    </section>

    <!-- FOOTER -->
    <footer>
        <p><strong>BelajarKuy</strong> - Platform Kursus Online Indonesia</p>
        <p>&copy; 2025 BelajarKuy. Hak cipta dilindungi.</p>
    </footer>

</body>

</html>