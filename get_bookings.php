<?php
include 'config.php';

// Ambil parameter ownerEmail dari aplikasi Android
$ownerEmail = $_GET['ownerEmail'];

if ($ownerEmail == "ALL") {
    // Jika yang minta adalah DOKTER, ambil SEMUA booking dari SEMUA user
    $sql = "SELECT b.id, p.name as petName, b.date, b.status, b.notes 
            FROM bookings b 
            JOIN pets p ON b.petId = p.id 
            ORDER BY b.id DESC";
} else {
    // Jika yang minta adalah USER biasa, ambil yang miliknya saja
    $sql = "SELECT b.id, p.name as petName, b.date, b.status, b.notes 
            FROM bookings b 
            JOIN pets p ON b.petId = p.id 
            WHERE p.ownerEmail = '$ownerEmail' 
            ORDER BY b.id DESC";
}

$result = mysqli_query($conn, $sql);
$bookings = [];

while($row = mysqli_fetch_assoc($result)) {
    $bookings[] = $row;
}

echo json_encode($bookings);
?>