<?php
include 'config.php';

$name = $_POST['name'];
$type = $_POST['type'];
$breed = $_POST['breed'];
$age = $_POST['age'];
$ownerEmail = $_POST['ownerEmail'];

$sql = "INSERT INTO pets (name, type, breed, age, ownerEmail) VALUES ('$name', '$type', '$breed', '$age', '$ownerEmail')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success", "message" => "Hewan berhasil ditambahkan"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal menambahkan hewan"]);
}
?>