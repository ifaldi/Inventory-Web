<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_pimpinan.php';
?>

<main class="main-content">

    <h1>Dashboard Pimpinan</h1>
    <p class="subtitle">Ringkasan kondisi inventori</p>

    <!-- RINGKASAN -->
    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-title">Total Stok Aktif</div>
            <div class="summary-value"><?= (int)$totalStok ?></div>
        </div>

        <div class="summary-card warning">
            <div class="summary-title">Barang Stok Kritis</div>
            <div class="summary-value"><?= count($stokKritis) ?></div>
        </div>

        <div class="summary-card">
            <div class="summary-title">Transaksi Hari Ini</div>
            <div class="summary-value"><?= (int)$transaksiHariIni ?></div>
        </div>

        <div class="summary-card">
            <div class="summary-title">Total Master Barang</div>
            <div class="summary-value"><?= (int)$totalBarang ?></div>
        </div>

    </div>

    <!-- grafik -->
    <div class="panel">
    <h2>Tren Transaksi (6 Bulan Terakhir)</h2>

    <canvas id="chartTransaksi" height="100"></canvas>

    <script>
        const trenTransaksi = <?= json_encode($trenTransaksi) ?>;
    </script>


    <!-- BARANG HAMPIR HABIS -->
    <div class="panel">
        <h2>Barang Hampir Habis (≤ 3)</h2>

        <?php if (empty($stokKritis)): ?>
            <p class="empty-state">Tidak ada barang dengan stok kritis.</p>
        <?php else: ?>
            <table class="simple-table">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Lokasi</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stokKritis as $b): ?>
                        <tr>
                            <td><?= htmlspecialchars($b['nama_barang']) ?></td>
                            <td><?= htmlspecialchars($b['lokasi']) ?></td>
                            <td class="status danger"><?= (int)$b['stok_sesudah'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>