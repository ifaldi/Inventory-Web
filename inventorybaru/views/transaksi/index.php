<?php
require_once __DIR__ . '/../layout/header.php';

if ($_SESSION['user']['id_role'] == 1) {
    require_once __DIR__ . '/../layout/sidebar_admin.php';
} else {
    require_once __DIR__ . '/../layout/sidebar_petugas.php';
}

// 🔥 SAMAKAN DENGAN CONTROLLER
$group = $_GET['group'] ?? 'week';
?>

<main class="main-content">

<?php if (in_array($_SESSION['user']['id_role'], [1,2])): ?>
<div class="panel form-panel">
    <h3>Tambah Transaksi Stok</h3>

    <form method="POST"
          action="/inventorybaru/public/index.php?page=transaksi_simpan">

        <div class="form-group">
            <label>Jenis Transaksi</label>
            <select name="jenis" required>
                <option value="">-- Pilih --</option>
                <option value="Keluar">Keluar</option>
                <option value="Dipinjam">Dipinjam</option>
                <option value="Dikembalikan">Dikembalikan</option>
            </select>
        </div>

        <div class="form-group">
            <label>Barang</label>
            <select name="id_barang" required>
                <?php foreach ($barang as $b): ?>
                    <option value="<?= $b['id_barang'] ?>">
                        <?= htmlspecialchars($b['nama_barang']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="jumlah" min="1" required>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" rows="3" required></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Simpan
            </button>
        </div>

    </form>
</div>
<?php endif; ?>

<h2>Transaksi Stok</h2>

<!-- FILTER -->
<form method="GET" class="filter-bar">
    <input type="hidden" name="page" value="transaksi_stok">

    <div class="filter-group">
        <label>Filter:</label>
        <select name="group" onchange="this.form.submit()">
            <option value="week" <?= $group === 'week' ? 'selected' : '' ?>>Mingguan</option>
            <option value="month" <?= $group === 'month' ? 'selected' : '' ?>>Bulanan</option>
        </select>
    </div>
</form>

<?php if ($group === 'week'): ?>

<!-- ===================== -->
<!-- MODE MINGGUAN -->
<!-- ===================== -->

<div class="panel">
    <table class="simple-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Stok Sebelum</th>
                <th>Stok Sesudah</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>

        <?php if (empty($transaksi)): ?>
            <tr>
                <td colspan="7" style="text-align:center;">
                    Tidak ada data transaksi pada 7 hari terakhir
                </td>
            </tr>
        <?php endif; ?>

        <?php foreach ($transaksi as $t): ?>
            <tr>
                <td><?= date('d-m-Y', strtotime($t['created_at'])) ?></td>
                <td><?= htmlspecialchars($t['nama_barang']) ?></td>
                <td><?= htmlspecialchars($t['nama_jenis']) ?></td>
                <td><?= $t['jumlah'] ?></td>
                <td><?= $t['stok_sebelum'] ?></td>
                <td><?= $t['stok_sesudah'] ?></td>
                <td><?= htmlspecialchars($t['keterangan']) ?></td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>
</div>

<?php elseif ($group === 'month'): ?>

<!-- ===================== -->
<!-- MODE BULANAN (COLLAPSIBLE) -->
<!-- ===================== -->

<?php if (empty($transaksiGrouped)): ?>
    <div class="panel">
        <p style="text-align:center;">Tidak ada data transaksi</p>
    </div>
<?php endif; ?>

<?php foreach ($transaksiGrouped as $key => $groupData): 
    $id = md5($key);
?>
<div class="panel month-group">

    <!-- HEADER BULAN -->
    <div class="month-header"
         onclick="toggleMonth('<?= $id ?>')">
        📁 <?= htmlspecialchars($groupData['label']) ?>
    </div>

    <!-- ISI -->
    <div class="month-content"
         id="month-<?= $id ?>"
         style="display:none;">

        <table class="simple-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Stok Sebelum</th>
                    <th>Stok Sesudah</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>

            <?php foreach ($groupData['data'] as $t): ?>
                <tr>
                    <td><?= date('d-m-Y', strtotime($t['created_at'])) ?></td>
                    <td><?= htmlspecialchars($t['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($t['nama_jenis']) ?></td>
                    <td><?= $t['jumlah'] ?></td>
                    <td><?= $t['stok_sebelum'] ?></td>
                    <td><?= $t['stok_sesudah'] ?></td>
                    <td><?= htmlspecialchars($t['keterangan']) ?></td>
                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>

    </div>
</div>
<?php endforeach; ?>

<?php endif; ?>

<script>
function toggleMonth(id) {
    const el = document.getElementById('month-' + id);
    if (!el) return;

    el.style.display = (el.style.display === 'none') ? 'block' : 'none';
}
</script>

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

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>