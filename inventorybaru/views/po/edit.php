<?php
require_once __DIR__ . '/../layout/header.php';
if ($_SESSION['user']['id_role'] == 1) {
    require_once __DIR__ . '/../layout/sidebar_admin.php';
} else {
    require_once __DIR__ . '/../layout/sidebar_pimpinan.php';
}
?>

<main class="main-content">

<h1>Edit Purchase Order</h1>

<div class="panel form-panel">

<form method="POST"
      action="/inventorybaru/public/index.php?page=po_update">

    <input type="hidden" name="id_po" value="<?= $po['id_po'] ?>">

    <div class="form-group">
        <label>Nomor PO</label>
        <input type="text"
               name="nomor_po"
               value="<?= htmlspecialchars($po['nomor_po']) ?>"
               required>
    </div>

    <div class="form-group">
        <label>Tanggal PO</label>
        <input type="date"
               name="tanggal_po"
               value="<?= htmlspecialchars($po['tanggal_po']) ?>"
               disabled>
    </div>

    <div class="form-group">
        <label>Vendor</label>
        <select name="id_vendor" required>

            <?php foreach ($vendor as $v): ?>

                <option value="<?= $v['id_vendor'] ?>"
                    <?= $v['id_vendor'] == $po['id_vendor'] ? 'selected' : '' ?>>

                    <?= htmlspecialchars($v['nama_vendor']) ?>

                </option>

            <?php endforeach; ?>

        </select>
    </div>

    <div class="form-group">
        <label>Pengadaan</label>
        <select name="id_pengadaan" required>

            <?php foreach ($pengadaan as $p): ?>

                <option value="<?= $p['id_pengadaan'] ?>"
                    <?= $p['id_pengadaan'] == $po['id_pengadaan'] ? 'selected' : '' ?>>

                    <?= htmlspecialchars($p['nama_pengadaan']) ?>
                    (<?= $p['tahun'] ?>)

                </option>

            <?php endforeach; ?>

        </select>
    </div>

    <div class="form-actions">

        <button type="submit" class="btn btn-primary">
            Update PO
        </button>

        <a href="/inventorybaru/public/index.php?page=po_admin"
           class="btn btn-outline">
            Batal
        </a>

    </div>

</form>

</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>