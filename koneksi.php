<?php
$host = "localhost";
$user = "level1_user";
$pass = "password"; // Sesuaikan dengan password yang kamu buat di MySQL
$db   = "level1_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
