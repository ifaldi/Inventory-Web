<?php
$isEdit = isset($barang);
$action = $isEdit ? 'barang_update' : 'barang_simpan';
?>

<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_admin.php';
?>

<main class="main-content">

<h1><?= $isEdit ? 'Edit' : 'Tambah' ?> Barang</h1>

<div class="panel form-panel">

<form method="POST"
      action="/inventorybaru/public/index.php?page=<?= $action ?>">

<?php if ($isEdit): ?>
<input type="hidden" name="id_barang" value="<?= $barang['id_barang'] ?>">
<?php endif; ?>

    <div class="form-group">
        <label>Nama Barang</label>
        <input type="text"
               name="nama_barang"
               value="<?= $barang['nama_barang'] ?? '' ?>"
               required>
    </div>

    <div class="form-group">
        <label>Kategori</label>
        <select name="id_kategori" required>
            <?php foreach ($kategori as $k): ?>
            <option value="<?= $k['id_kategori'] ?>"
                <?= isset($barang) && $barang['id_kategori']==$k['id_kategori'] ? 'selected' : '' ?>>
                <?= $k['nama_kategori'] ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Lokasi</label>

        <input type="text"
            name="lokasi"
            list="list_lokasi"
            value="<?= $barang['lokasi'] ?? '' ?>"
            placeholder="Pilih atau ketik lokasi"
            required>

        <datalist id="list_lokasi">
            <?php foreach ($lokasi as $l): ?>
                <option value="<?= htmlspecialchars($l['lokasi']) ?>">
            <?php endforeach; ?>
        </datalist>

    </div>

    <div class="form-group">
        <label>Satuan</label>

        <input type="text"
            name="satuan"
            list="list_satuan"
            value="<?= $barang['satuan'] ?? '' ?>"
            placeholder="Pilih atau ketik satuan"
            required>

        <datalist id="list_satuan">
            <?php foreach ($satuan as $s): ?>
                <option value="<?= htmlspecialchars($s['satuan']) ?>">
            <?php endforeach; ?>
        </datalist>

    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            Simpan
        </button>

        <a href="/inventorybaru/public/index.php?page=master_barang"
           class="btn btn-outline">
            Batal
        </a>
    </div>

</form>

</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>