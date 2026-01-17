<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sobatvet_db"; // Pastikan nama database ini sama di phpMyAdmin

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>