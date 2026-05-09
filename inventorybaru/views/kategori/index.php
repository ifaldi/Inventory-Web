<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_admin.php';
?>

<main class="main-content">

<div class="page-header">
    <h1>Kategori Barang</h1>
    <a href="index.php?page=kategori_tambah" class="btn btn-primary">
        + Tambah Kategori
    </a>
</div>

<div class="panel">
<table class="simple-table">
<thead>
<tr>
    <th>Nama Kategori</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php foreach ($kategori as $k): ?>
<tr class="<?= !$k['is_active'] ? 'row-inactive' : '' ?>">
    <td><?= htmlspecialchars($k['nama_kategori']) ?></td>
    <td><?= $k['is_active'] ? 'Aktif' : 'Nonaktif' ?></td>
    <td>
        <a href="index.php?page=kategori_edit&id=<?= $k['id_kategori'] ?>">

            Edit
        </a> |
        <a href="index.php?page=kategori_status&id=<?= $k['id_kategori'] ?>"
           onclick="return confirm('Edit status kategori ini?')">
           <?= $k['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
        </a>
    </td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
