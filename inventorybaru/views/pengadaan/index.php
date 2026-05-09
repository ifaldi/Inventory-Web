<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_admin.php';
?>

<main class="main-content">

<div class="page-header">
    <h1>Pengadaan</h1>
    <a href="index.php?page=pengadaan_tambah" class="btn btn-primary">
        + Tambah Pengadaan
    </a>
</div>

<div class="panel">
<table class="simple-table">
<thead>
<tr>
    <th>Tahun</th>
    <th>Nama Pengadaan</th>
    <th>Keterangan</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php if (!empty($pengadaan)): ?>
    <?php foreach ($pengadaan as $p): ?>
    <tr>
        <td><?= $p['tahun'] ?></td>
        <td><?= htmlspecialchars($p['nama_pengadaan']) ?></td>
        <td>
        <?php
            $kata = explode(' ', $p['keterangan']);
            $chunks = array_chunk($kata, 10);
            echo implode('<br>', array_map(function($c){
                return implode(' ', $c);
            }, $chunks));
            ?>
        </td>
        <td>
            <a href="index.php?page=pengadaan_edit&id=<?= $p['id_pengadaan'] ?>">
                Edit
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
<tr>
    <td colspan="4">Belum ada data</td>
</tr>
<?php endif; ?>

</tbody>
</table>
</div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
