<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_users"; // Ganti sesuai nama DB yang kamu buat

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>