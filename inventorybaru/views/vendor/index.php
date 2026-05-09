<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_admin.php';
?>

<main class="main-content">

<div class="page-header">
    <h1>Manajemen Vendor</h1>
    <a href="index.php?page=vendor_create" class="btn btn-primary">
        + Tambah Vendor
    </a>
</div>

<div class="panel">
<table class="simple-table">
<thead>
<tr>
    <th>Nama Vendor</th>
    <th>Alamat</th>
    <th>Kontak</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php if (!empty($vendors)): ?>
    <?php foreach ($vendors as $v): ?>
    <tr class="<?= !$v['is_active'] ? 'row-inactive' : '' ?>">
        <td><?= htmlspecialchars($v['nama_vendor']) ?></td>
        <td><?= htmlspecialchars($v['alamat']) ?></td>
        <td><?= htmlspecialchars($v['kontak']) ?></td>
        <td><?= $v['is_active'] ? 'Aktif' : 'Nonaktif' ?></td>
        <td>
            <a href="index.php?page=vendor_edit&id=<?= $v['id_vendor'] ?>">
                Edit
            </a> |
            <a href="index.php?page=vendor_toggle&id=<?= $v['id_vendor'] ?>">
                <?= $v['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
<tr>
    <td colspan="5">Belum ada vendor</td>
</tr>
<?php endif; ?>

</tbody>
</table>
</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
