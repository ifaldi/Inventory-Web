<?php
require_once __DIR__ . '/../layout/header.php';

if ($_SESSION['user']['id_role'] == 1) {
    require_once __DIR__ . '/../layout/sidebar_admin.php';
} else {
    require_once __DIR__ . '/../layout/sidebar_pimpinan.php';
}

$filterKategori = $_GET['kategori'] ?? '';
$filterStatus   = $_GET['status'] ?? '';

$STOK_MIN = 3;
?>

<main class="main-content">

<h1>Laporan Stok Barang</h1>
<p class="subtitle">Kondisi stok barang terkini</p>

<!-- FILTER -->
<div class="panel filter-panel">
    <form method="GET">

        <div class="filter-grid">

            <div class="filter-item">
                <label>Kategori Barang</label>
                <select name="kategori">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($kategoriList as $k): ?>
                        <option value="<?= $k['nama_kategori'] ?>"
                            <?= ($filterKategori === $k['nama_kategori']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($k['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-item">
                <label>Status Stok</label>
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="safe"    <?= $filterStatus==='safe'?'selected':'' ?>>Aman</option>
                    <option value="warning" <?= $filterStatus==='warning'?'selected':'' ?>>Hampir Habis</option>
                    <option value="danger"  <?= $filterStatus==='danger'?'selected':'' ?>>Kritis</option>
                </select>
            </div>

        </div>

        <div class="filter-actions">

            <!-- FILTER -->
            <button 
                type="submit" 
                name="page" 
                value="laporan_stok" 
                class="btn-primary">
                Terapkan Filter
            </button>

            <a href="?page=laporan_stok" class="btn-secondary">
                Reset
            </a>

            <!-- EXPORT -->
            <div class="export-actions">
                <button 
                    type="submit" 
                    name="page" 
                    value="export_stok" 
                    class="btn-outline">
                    Ekspor Excel
                </button>
            </div>

        </div>

    </form>
</div>

<!-- TABLE -->
<div class="panel">
<table class="simple-table">
<thead>
<tr>
    <th>Nama Barang</th>
    <th>Kategori</th>
    <th>Lokasi</th>
    <th>Stok</th>
    <th>Status</th>
</tr>
</thead>
<tbody>

<?php foreach ($stok as $s): ?>

<?php
    if ($s['stok_akhir'] < $STOK_MIN) {
        $status = 'danger';
        $label  = 'Kritis';
    } elseif ($s['stok_akhir'] == $STOK_MIN) {
        $status = 'warning';
        $label  = 'Hampir Habis';
    } else {
        $status = 'safe';
        $label  = 'Aman';
    }

    if ($filterKategori && $filterKategori !== $s['nama_kategori']) {
        continue;
    }

    if ($filterStatus && $filterStatus !== $status) {
        continue;
    }
?>

<tr>
    <td><?= htmlspecialchars($s['nama_barang']) ?></td>
    <td><?= htmlspecialchars($s['nama_kategori']) ?></td>
    <td><?= htmlspecialchars($s['lokasi']) ?></td>
    <td><?= $s['stok_akhir'] ?></td>
    <td>
        <span class="status <?= $status ?>">
            <?= $label ?>
        </span>
    </td>
</tr>

<?php endforeach; ?>

</tbody>
</table>
</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>