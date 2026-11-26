<?php
// logout.php - Logout Pengguna (Sesuai Logika Versi MVC)
session_start();
session_unset();
session_destroy();

session_start();
$_SESSION['success'] = "Anda berhasil logout.";

header("Location: index.php");
exit;
