<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_wisata";

// Membuat koneksi database
$conn = mysqli_connect($host, $user, $pass, $db);

// Memeriksa koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>