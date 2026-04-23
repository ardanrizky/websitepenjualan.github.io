<?php
require_once 'koneksi.php';

header('Content-Type: application/json; charset=utf-8');

$result = mysqli_query($conn, "SELECT * FROM penjualan ORDER BY id ASC");

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);

mysqli_close($conn);
?>