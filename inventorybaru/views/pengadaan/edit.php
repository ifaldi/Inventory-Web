<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_admin.php';
?>

<main class="main-content">

<h1>Edit Program Pengadaan</h1>

<div class="panel form-panel">

<form method="post" action="index.php?page=pengadaan_update">

    <input type="hidden"
           name="id_pengadaan"
           value="<?= $pengadaan['id_pengadaan'] ?>">

    <div class="form-group">
        <label>Tahun</label>
        <input type="number"
               name="tahun"
               value="<?= $pengadaan['tahun'] ?>"
               required>
    </div>

    <div class="form-group">
        <label>Nama Pengadaan</label>
        <input type="text"
               name="nama_pengadaan"
               value="<?= htmlspecialchars($pengadaan['nama_pengadaan']) ?>"
               required>
    </div>

    <div class="form-group">
        <label>Keterangan</label>
        <textarea name="keterangan"
                  rows="4"
                  required><?= htmlspecialchars($pengadaan['keterangan']) ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="index.php?page=program_pengadaan" class="btn btn-outline">
            Batal
        </a>
    </div>

</form>

</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
