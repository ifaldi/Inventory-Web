<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_pimpinan.php';
?>

<main class="main-content">

<h1>Detail Purchase Order</h1>

    <div class="panel po-info-card">
        <div class="po-info-grid">
            <div>
                <small>No Purchase Order</small>
                <strong><?= htmlspecialchars($po['nomor_po']) ?></strong>
            </div>

            <div>
                <small>Tanggal</small>
                <strong><?= htmlspecialchars($po['tanggal_po']) ?></strong>
            </div>

            <div>
                <small>Status</small>
                <span class="status <?= strtoupper(str_replace(' ', '-', $po['status_po'])) ?>">
                    <?= strtoupper(htmlspecialchars($po['status_po'])) ?>
                </span>
            </div>
        </div>

        <?php if ($po['status_po'] === 'DIREALISASI'): ?>
            <div class="po-info-note success">
                PO ini telah direalisasi. Stok barang sudah masuk ke sistem.
            </div>

        <?php elseif ($po['status_po'] === 'MENUNGGU REALISASI'): ?>
            <div class="po-info-note warning">
                PO ini siap direalisasi oleh admin.
            </div>

        <?php elseif ($po['status_po'] === 'DRAFT'): ?>
            <div class="po-info-note info">
                PO ini masih dalam keadaan draft.
            </div>

        <?php elseif ($po['status_po'] === 'DITOLAK'): ?>
            <div class="po-info-note error">
                PO ini telah ditolak.
            </div>    

        <?php else: ?>
            <div class="po-info-note info">
                Status tidak dikenali.
            </div>
        <?php endif; ?>
    </div>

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

    <?php endif; ?>


<div class="panel">
    <h2>Daftar Barang</h2>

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
                    <?php 
                        $total = $d['jumlah'] * $d['harga_satuan'];
                        $grandTotal += $total;
                    ?>
                    <td>
                        Rp <?= number_format($total, 0, ',', '.') ?>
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
                        -
                    <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4"><strong>Total Keseluruhan</strong></td>
                <td><strong>Rp <?= number_format($grandTotal, 0, ',', '.') ?></strong></td>
            </tr>
        </tfoot>
    </table>

        <?php if ($po['status_po'] === 'DRAFT'): ?>

        <div style="margin-top:20px;">
            <form method="POST"
                action="/inventorybaru/public/index.php?page=po_kirim"
                style="display:inline-block;">
                
                <input type="hidden" name="id_po" value="<?= $po['id_po'] ?>">
                
                <button type="submit"
                        class="btn-primary"
                        onclick="return confirm('Kirim PO untuk direalisasi?')">
                    Kirim ke Realisasi
                </button>
            </form>
        </div>

    <?php endif; ?>
</div>


</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
 