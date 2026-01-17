<?php
include 'config.php';

$name = $_POST['name'];$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];

// Cek apakah email sudah terdaftar
$check = "SELECT * FROM users WHERE email = '$email'";
$res = mysqli_query($conn, $check);

if (mysqli_num_rows($res) > 0) {
    echo json_encode(["status" => "error", "message" => "Email sudah terdaftar"]);
} else {
    $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "success", "message" => "Berhasil daftar"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal daftar"]);
    }
}
?>