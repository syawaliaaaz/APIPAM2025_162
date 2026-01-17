<?php
include 'config.php';$petId = $_POST['petId'];
$date = $_POST['date'];
$notes = $_POST['notes'];

$sql = "INSERT INTO bookings (petId, date, notes, status) VALUES ('$petId', '$date', '$notes', 'Pending')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success", "message" => "Booking berhasil dibuat"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal membuat booking"]);
}
?>
