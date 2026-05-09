<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_admin.php';
?>

<main class="main-content">

<h1>Master Barang</h1>

<a class="btn-primary"
   href="/inventorybaru/public/index.php?page=barang_tambah">
   + Tambah Barang
</a>

<div class="panel">
<table class="simple-table">
<thead>
<tr>
    <th>Nama</th>
    <th>Kategori</th>
    <th>Lokasi</th>
    <th>Stok</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php foreach ($barang as $b): ?>
<tr class="<?= !$b['is_active'] ? 'row-inactive' : '' ?>">
    <td><?= htmlspecialchars($b['nama_barang']) ?></td>
    <td><?= $b['nama_kategori'] ?></td>
    <td><?= $b['lokasi'] ?></td>
    <td><?= $b['stok'] ?></td>
    <td><?= $b['is_active'] ? 'Aktif' : 'Nonaktif' ?></td>
    <td>
        <a href="/inventorybaru/public/index.php?page=barang_edit&id=<?= $b['id_barang'] ?>">
            Edit
        </a>

        <?php if ($b['is_active']): ?>
            | <a href="/inventorybaru/public/index.php?page=barang_nonaktif&id=<?= $b['id_barang'] ?>"
                onclick="return confirm('Nonaktifkan barang ini?')">
                Nonaktifkan
            </a>
        <?php else: ?>
            | <a href="/inventorybaru/public/index.php?page=barang_aktifkan&id=<?= $b['id_barang'] ?>"
                onclick="return confirm('Aktifkan kembali barang ini?')">
                Aktifkan
            </a>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
