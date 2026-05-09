<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_admin.php';
?>

<main class="main-content">

<h1>Edit Vendor</h1>

<div class="panel form-panel">

<form method="post" action="index.php?page=vendor_update">

    <input type="hidden" name="id_vendor"
           value="<?= $vendor['id_vendor'] ?>">

    <div class="form-group">
        <label>Nama Vendor</label>
        <input type="text"
               name="nama_vendor"
               value="<?= htmlspecialchars($vendor['nama_vendor']) ?>"
               required>
    </div>

    <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat"
                  rows="3"
                  required><?= htmlspecialchars($vendor['alamat']) ?></textarea>
    </div>

    <div class="form-group">
        <label>Kontak</label>
        <input type="text"
               name="kontak"
               value="<?= htmlspecialchars($vendor['kontak']) ?>"
               required>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="index.php?page=vendor" class="btn btn-outline">
            Batal
        </a>
    </div>

</form>

</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
