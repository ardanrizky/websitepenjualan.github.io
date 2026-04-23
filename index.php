<?php
require_once 'koneksi.php';

$records = [];
$result = mysqli_query($conn, "SELECT * FROM penjualan ORDER BY id ASC");

while ($row = mysqli_fetch_assoc($result)) {
    $records[] = $row;
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjualan Minuman Kampus</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header class="hero">
            <div class="hero-text">
                <h1>Dashboard Penjualan Minuman Kampus</h1>
                <p>Simulasi UTS Praktikum Web Service - HTML, CSS, JS, PHP, MySQL</p>
            </div>
            <div class="hero-image">
                <img src="images/banner.png" alt="Banner Minuman Kampus">
            </div>
        </header>

        <section class="card">
            <h2>Form Input Penjualan</h2>
            <form action="save_data.php" method="post" class="form-grid">
                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" required>
                </div>

                <div class="form-group">
                    <label for="produk">Nama Produk</label>
                    <input type="text" id="produk" name="produk" placeholder="Contoh: Es Teh" required>
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Teh">Teh</option>
                        <option value="Kopi">Kopi</option>
                        <option value="Susu">Susu</option>
                        <option value="Jus">Jus</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="jumlah">Jumlah Terjual</label>
                    <input type="number" id="jumlah" name="jumlah" min="1" placeholder="Contoh: 12" required>
                </div>

                <div class="form-group">
                    <label for="harga">Harga Satuan</label>
                    <input type="number" id="harga" name="harga" min="1" placeholder="Contoh: 5000" required>
                </div>

                <div class="form-group full-width">
                    <button type="submit">Simpan Data</button>
                </div>
            </form>
        </section>

        <section class="card">
            <h2>Ringkasan Data</h2>
            <div class="summary-boxes">
                <div class="summary-item">
                    <h3>Total Transaksi</h3>
                    <p id="totalTransaksi">0</p>
                </div>
                <div class="summary-item">
                    <h3>Total Item Terjual</h3>
                    <p id="totalItem">0</p>
                </div>
                <div class="summary-item">
                    <h3>Total Omzet</h3>
                    <p id="totalOmzet">Rp 0</p>
                </div>
            </div>
        </section>

        <section class="card">
            <h2>Grafik Jumlah Terjual per Kategori</h2>
            <canvas id="barChart" width="900" height="400"></canvas>
        </section>

        <section class="card">
            <h2>Grafik Omzet per Produk</h2>
            <canvas id="pieChart" width="900" height="450"></canvas>
        </section>

        <section class="card">
            <h2>Tabel Penjualan</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($records) > 0): ?>
                            <?php foreach ($records as $i => $row): ?>
                                <tr>
                                    <td><?php echo $i + 1; ?></td>
                                    <td><?php echo htmlspecialchars($row['tanggal']); ?></td>
                                    <td><?php echo htmlspecialchars($row['produk']); ?></td>
                                    <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                                    <td><?php echo (int)$row['jumlah']; ?></td>
                                    <td>Rp <?php echo number_format((int)$row['harga'], 0, ',', '.'); ?></td>
                                    <td>Rp <?php echo number_format((int)$row['total'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="empty">Belum ada data penjualan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <script src="js/script.js"></script>
</body>
</html>