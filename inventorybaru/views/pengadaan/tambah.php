<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_admin.php';           
?>

<main class="main-content">

<h1>Tambah Program Pengadaan</h1>

<div class="panel form-panel">

<form method="post" action="index.php?page=pengadaan_store">

    <div class="form-group">
        <label>Tahun</label>
        <input type="number"
               name="tahun"
               min="2000"
               max="2100"
               required>
    </div>

    <div class="form-group">
        <label>Nama Pengadaan</label>
        <input type="text"
               name="nama_pengadaan"
               placeholder="Contoh: Pengadaan Material"
               required>
    </div>

    <div class="form-group">
        <label>Keterangan</label>
        <textarea name="keterangan"
                  rows="4"
                  placeholder="Deskripsi singkat program pengadaan"
                  required></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            Simpan
        </button>

        <a href="index.php?page=program_pengadaan" class="btn btn-outline">
            Batal
        </a>
    </div>

</form>

</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
