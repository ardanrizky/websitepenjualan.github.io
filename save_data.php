<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$tanggal  = trim($_POST['tanggal'] ?? '');
$produk   = trim($_POST['produk'] ?? '');
$kategori = trim($_POST['kategori'] ?? '');
$jumlah   = (int)($_POST['jumlah'] ?? 0);
$harga    = (int)($_POST['harga'] ?? 0);

if ($tanggal === '' || $produk === '' || $kategori === '' || $jumlah <= 0 || $harga <= 0) {
    die('Data input tidak valid.');
}

$total = $jumlah * $harga;

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO penjualan (tanggal, produk, kategori, jumlah, harga, total) VALUES (?, ?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param($stmt, "sssiii", $tanggal, $produk, $kategori, $jumlah, $harga, $total);
mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

header('Location: index.php');
exit;
?>