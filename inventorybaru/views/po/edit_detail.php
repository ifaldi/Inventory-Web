<?php
require_once __DIR__ . '/../layout/header.php';
if ($_SESSION['user']['id_role'] == 1) {
    require_once __DIR__ . '/../layout/sidebar_admin.php';
} else {
    require_once __DIR__ . '/../layout/sidebar_pimpinan.php';
}
?>

<main class="main-content">

<h1>Edit Detail PO</h1>

<div class="panel form-panel">

<form method="POST"
      action="/inventorybaru/public/index.php?page=po_detail_update">

    <input type="hidden" name="id_po_detail" value="<?= $detail['id_po_detail'] ?>">

    <div class="form-group">
        <label>Barang</label>
        <input type="text"
               value="<?= htmlspecialchars($detail['nama_barang']) ?>"
               disabled>
    </div>

    <div class="form-group">
        <label>Satuan</label>
        <input type="text"
               value="<?= htmlspecialchars($detail['satuan']) ?>"
               disabled>
    </div>

    <div class="form-group">
        <label>Jumlah</label>
        <input type="number"
               name="jumlah"
               min="1"
               step="1"
               value="<?= $detail['jumlah'] ?>"
               required>
    </div>

    <div class="form-group">
        <label>Harga Satuan (Rp)</label>
        <input type="number"
               name="harga_satuan"
               min="0"
               step="1"
               value="<?= $detail['harga_satuan'] ?>"
               required>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>

        <a href="/inventorybaru/public/index.php?page=po_detail&id=<?= $detail['id_po'] ?>"
           class="btn btn-outline">
            Batal
        </a>
    </div>

</form>

</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>