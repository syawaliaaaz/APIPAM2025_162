<?php
include 'config.php';

$id = $_POST['id'];
$status = $_POST['status'];$sql = "UPDATE bookings SET status = '$status' WHERE id = '$id'";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success", "message" => "Status berhasil diupdate"]);
} else {
    echo json_encode(["status" => "error", "message" => "Gagal update status"]);
}
?>