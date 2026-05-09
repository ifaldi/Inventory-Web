<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_admin.php';
?>

<main class="main-content">

<h1>Edit Kategori Barang</h1>

<div class="panel form-panel">

<form method="post" action="index.php?page=kategori_update">

    <input type="hidden"
           name="id_kategori"
           value="<?= $kategori['id_kategori'] ?>">

    <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text"
               name="nama_kategori"
               value="<?= htmlspecialchars($kategori['nama_kategori']) ?>"
               required>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="index.php?page=kategori" class="btn btn-outline">
            Batal
        </a>
    </div>

</form>

</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
