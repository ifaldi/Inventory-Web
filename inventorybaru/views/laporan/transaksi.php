<?php
require_once __DIR__ . '/../layout/header.php';

if ($_SESSION['user']['id_role'] == 1) {
    require_once __DIR__ . '/../layout/sidebar_admin.php';
} else {
    require_once __DIR__ . '/../layout/sidebar_pimpinan.php';
}

// =======================
// AMBIL FILTER
// =======================
$groupFilter = $_GET['group'] ?? 'month';

// =======================
// GROUPING LOGIC
// =======================
$grouped = [];

if (!empty($transaksi)) {

    foreach ($transaksi as $t) {

        if ($groupFilter === 'week') {
            $key   = date('o-W', strtotime($t['created_at']));
            $label = 'Minggu ke-' . date('W Y', strtotime($t['created_at']));
        } else {
            $key   = date('Y-m', strtotime($t['created_at']));
            $label = date('F Y', strtotime($t['created_at']));
        }

        $grouped[$key]['label'] = $label;
        $grouped[$key]['data'][] = $t;
    }

    krsort($grouped);
}
?>

<main class="main-content">

<h1>Laporan Transaksi</h1>
<p class="subtitle">Ringkasan dan detail transaksi inventori</p>

<!-- FILTER -->
<div class="panel filter-panel">
    <form method="GET">

        <input type="hidden" name="page" value="laporan_transaksi">

        <!-- PENTING: supaya export & reload tetap konsisten -->
        <input type="hidden" name="group" value="<?= $groupFilter ?>">

        <div class="filter-grid">

            <!-- KATEGORI -->
            <div class="filter-item">
                <label>Kategori Barang</label>
                <select name="id_kategori">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($kategoriList as $k): ?>
                        <option value="<?= $k['id_kategori']; ?>"
                            <?= (isset($_GET['id_kategori']) && $_GET['id_kategori'] == $k['id_kategori']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($k['nama_kategori']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- JENIS -->
            <div class="filter-item">
                <label>Jenis Transaksi</label>
                <select name="id_jenis_transaksi">
                    <option value="">Semua Jenis</option>
                    <?php foreach ($jenisList as $j): ?>
                        <option value="<?= $j['id_jenis_transaksi']; ?>"
                            <?= (isset($_GET['id_jenis_transaksi']) && $_GET['id_jenis_transaksi'] == $j['id_jenis_transaksi']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($j['nama_jenis']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- GROUPING -->
            <div class="filter-item">
                <label>Grouping</label>
                <select name="group">
                    <option value="month" <?= $groupFilter === 'month' ? 'selected' : '' ?>>Bulanan</option>
                    <option value="week" <?= $groupFilter === 'week' ? 'selected' : '' ?>>Mingguan</option>
                </select>
            </div>

        </div>

        <div class="filter-actions">

            <button type="submit" class="btn-primary">
                Terapkan Filter
            </button>

            <a href="?page=laporan_transaksi" class="btn-secondary">
                Reset
            </a>

            <div class="export-actions">
                <button type="submit" name="page" value="export_transaksi" class="btn-outline">
                    Ekspor Excel
                </button>
            </div>

        </div>

    </form>
</div>

<!-- ===================== -->
<!-- TAMPILAN DATA -->
<!-- ===================== -->

<?php if (empty($grouped)): ?>

    <div class="panel">
        <p style="text-align:center;">Tidak ada data transaksi</p>
    </div>

<?php else: ?>

    <?php if ($groupFilter === 'month'): ?>

        <!-- MODE BULANAN (COLLAPSIBLE) -->
        <?php foreach ($grouped as $key => $g): ?>
            <?php $id = 'group-' . md5($key); ?>

            <div class="panel month-group">

                <div class="month-header" onclick="toggleGroup('<?= $id ?>')">
                    📁 <?= htmlspecialchars($g['label']) ?>
                </div>

                <div id="<?= $id ?>" class="month-content" style="display:none;">

                    <table class="simple-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($g['data'] as $t): ?>
                            <tr>
                                <td><?= date('Y-m-d', strtotime($t['created_at'])) ?></td>
                                <td><?= htmlspecialchars($t['nama_barang']) ?></td>
                                <td><?= htmlspecialchars($t['nama_kategori']) ?></td>
                                <td><?= htmlspecialchars($t['nama_jenis']) ?></td>
                                <td><?= $t['jumlah'] ?></td>
                                <td><?= htmlspecialchars($t['keterangan']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>

                </div>
            </div>
        <?php endforeach; ?>

    <?php else: ?>

        <!-- MODE MINGGUAN (LANGSUNG TABEL) -->
        <div class="panel">
            <table class="simple-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>

                <?php foreach ($grouped as $g): ?>
                    <?php foreach ($g['data'] as $t): ?>
                        <tr>
                            <td><?= date('Y-m-d', strtotime($t['created_at'])) ?></td>
                            <td><?= htmlspecialchars($t['nama_barang']) ?></td>
                            <td><?= htmlspecialchars($t['nama_kategori']) ?></td>
                            <td><?= htmlspecialchars($t['nama_jenis']) ?></td>
                            <td><?= $t['jumlah'] ?></td>
                            <td><?= htmlspecialchars($t['keterangan']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>

                </tbody>
            </table>
        </div>

    <?php endif; ?>

<?php endif; ?>

</main>

<!-- JS -->
<script>
function toggleGroup(id) {
    const el = document.getElementById(id);
    if (!el) return;

    el.style.display = (el.style.display === 'none') ? 'block' : 'none';
}
</script>

<!-- CSS -->
<style>
.month-header {
    cursor: pointer;
    padding: 12px;
    background: #eaeaea;
    border-radius: 6px;
    font-weight: bold;
    margin-bottom: 5px;
}
.month-content {
    margin-top: 10px;
}
</style>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>