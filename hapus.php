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

// Menghapus data kursus berdasarkan id
$query = "DELETE FROM kursus WHERE id='$id'";
mysqli_query($koneksi, $query);

// Kembali ke halaman kursus setelah hapus
header("Location: kursus.php");
exit();
?>