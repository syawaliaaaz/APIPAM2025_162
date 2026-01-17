<?php
include 'config.php';
$ownerEmail = $_GET['ownerEmail'];

$sql = "SELECT * FROM pets WHERE ownerEmail = '$ownerEmail'";
$result = mysqli_query($conn, $sql);
$pets = [];

while($row = mysqli_fetch_assoc($result)) {
    $pets[] = $row;
}

echo json_encode($pets);
?>