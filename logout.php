<?php
// Memulai session
session_start();

// Menghapus semua data session
session_destroy();

// Kembali ke halaman index
header("Location: index.php");
exit();
?>
