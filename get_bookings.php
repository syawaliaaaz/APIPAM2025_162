<?php
include 'config.php';

// Pastikan parameter ownerEmail ada
if (!isset($_GET['ownerEmail'])) {
    echo json_encode(["error" => "Parameter ownerEmail tidak ditemukan"]);
    exit;
}

$ownerEmail = $_GET['ownerEmail'];

// 1. Gunakan Prepared Statement untuk mencegah SQL Injection
$sql = "SELECT b.id, p.name as petName, b.date, b.status, b.notes 
        FROM bookings b 
        JOIN pets p ON b.petId = p.id 
        WHERE p.ownerEmail = ?";

$stmt = mysqli_prepare($conn, $sql);

// 2. Bind parameter (s = string)
mysqli_stmt_bind_param($stmt, "s", $ownerEmail);

// 3. Eksekusi query
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$bookings = [];

while($row = mysqli_fetch_assoc($result)) {
    $bookings[] = $row;
}

// 4. Set header agar browser tahu ini adalah JSON
header('Content-Type: application/json');
echo json_encode($bookings);

// Tutup statement
mysqli_stmt_close($stmt);
?>