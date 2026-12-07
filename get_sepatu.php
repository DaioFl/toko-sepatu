<?php
header('Content-Type: application/json');
require 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM sepatu ORDER BY id DESC");
$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode($data);
?>