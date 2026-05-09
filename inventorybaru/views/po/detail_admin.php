<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_admin.php';
?>

<main class="main-content">

<h1>Detail PO: <?= htmlspecialchars($po['nomor_po']) ?></h1>

<p>
    Status:
    <span class="status <?= strtolower($po['status_po']) ?>">
        <?= htmlspecialchars($po['status_po']) ?>
    </span>
</p>

<?php if (
    in_array($_SESSION['user']['id_role'], [1, 3]) &&
    strtoupper(trim($po['status_po'])) === 'DRAFT'
): ?>

<form method="POST"
    action="/inventorybaru/public/index.php?page=po_detail_tambah"
    class="form-inline">

    <input type="hidden" name="id_po" value="<?= $po['id_po'] ?>">

    <div class="form-group barang">
        <label>Barang</label>
        <select name="id_barang" required>
            <option value="">-- Pilih Barang --</option>
            <?php foreach ($barang as $b): ?>
                <option value="<?= $b['id_barang'] ?>">
                    <?= htmlspecialchars($b['nama_barang']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group kecil">
        <label>Jumlah</label>
        <input type="number"
            name="jumlah"
            min="1"
            step="1"
            required>
    </div>

    <div class="form-group kecil">
        <label>Harga</label>
        <input type="number"
            name="harga_satuan"
            min="0"
            step="1"
            placeholder="Rp"
            required>
    </div>

    <div class="form-group tombol">
        <label>&nbsp;</label>
        <button type="submit" class="btn-primary">Tambah</button>
    </div>

</form>

<?php else: ?>
    <div class="po-info-note info">
        Detail PO tidak dapat diubah karena status bukan Draft.
    </div>
<?php endif; ?>


<div class="panel">
    <table class="simple-table">
    <thead>
    <tr>
        <th>Barang</th>
        <th>Jumlah</th>
        <th>Satuan</th>
        <th>Harga Satuan</th>
        <th>Total</th>
        <th>Aksi</th>
    </tr>
    </thead>
    <tbody>
    <?php $grandTotal = 0; ?>
    <?php foreach ($detail as $d): ?>
    <tr>
        <td><?= htmlspecialchars($d['nama_barang']) ?></td>
        <td><?= $d['jumlah'] ?></td>
        <td><?= htmlspecialchars($d['satuan']) ?></td>
        <td>Rp <?= number_format($d['harga_satuan'], 0, ',', '.') ?></td>
        <td>
            Rp <?= number_format($d['jumlah'] * $d['harga_satuan'], 0, ',', '.') ?>
        </td>
        <td>
            
        <?php if (
            in_array($_SESSION['user']['id_role'], [1, 3]) &&
            strtoupper(trim($po['status_po'])) === 'DRAFT'
        ): ?>
            <a href="/inventorybaru/public/index.php?page=po_detail_edit&id=<?= $d['id_po_detail'] ?>"
            class="btn-warning">
            Edit
            </a>

            <a href="/inventorybaru/public/index.php?page=po_detail_hapus&id=<?= $d['id_po_detail'] ?>"
            class="btn-danger"
            onclick="return confirm('Hapus barang ini dari PO?')">
            Hapus
            </a>
        <?php else: ?>
        <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>

    </tbody>

    </table>

    <?php if (
        $_SESSION['user']['id_role'] === 1 &&
        strtoupper(trim($po['status_po'])) === 'MENUNGGU REALISASI'
    ): ?>
        <form method="POST"
            action="/inventorybaru/public/index.php?page=po_realisasi"
            style="margin-top:20px;">
            <input type="hidden" name="id_po" value="<?= $po['id_po'] ?>">
            <button type="submit"
                    class="btn-success"
                    onclick="return confirm('Realisasikan PO ini? Stok akan bertambah.')">
                Realisasi PO
            </button>
        </form>
    <?php endif; ?>

</div>




</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
