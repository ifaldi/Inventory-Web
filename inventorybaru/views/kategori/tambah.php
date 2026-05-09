<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_admin.php';
?>

<main class="main-content">

<h1>Tambah Kategori Barang</h1>

<div class="panel form-panel">

<form method="post" action="index.php?page=kategori_store">

    <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text"
               name="nama_kategori"
               placeholder="Masukkan nama kategori"
               required>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            Simpan
        </button>

        <a href="index.php?page=kategori" class="btn btn-outline">
            Batal
        </a>
    </div>

</form>

</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
