<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_admin.php';

/* Kelompokkan PO berdasarkan tahun */
$groupedPO = [];

foreach ($po as $p) {

    $tahun = date('Y', strtotime($p['tanggal_po']));

    $groupedPO[$tahun][] = $p;
}
?>

<main class="main-content">

<h1>Purchase Order</h1>

<a class="btn-primary"
   href="/inventorybaru/public/index.php?page=po_buat">
   + Buat PO
</a>

<?php foreach ($groupedPO as $tahun => $listPO): ?>

    <div class="panel po-year-section">
        <h2>📁 Tahun <?= htmlspecialchars($tahun) ?></h2>

        <table class="simple-table">
            <thead>
            <tr>
                <th style="width:18%">No PO</th>
                <th style="width:10%">Tanggal</th>
                <th style="width:30%">Vendor</th>
                <th style="width:22%">Pengadaan</th>
                <th style="width:12%">Status</th>
                <th style="width:8%">Aksi</th>
            </tr>
            </thead>
            <tbody>

            <?php foreach ($listPO as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['nomor_po']) ?></td>
                    <td><?= htmlspecialchars($p['tanggal_po']) ?></td>
                    <td><?= htmlspecialchars($p['nama_vendor']) ?></td>
                    <td><?= htmlspecialchars($p['nama_pengadaan']) ?></td>
                    <td>
                        <span class="status <?= strtoupper(str_replace(' ', '-', $p['status_po'])) ?>">
                            <?= strtoupper(htmlspecialchars($p['status_po'])) ?>
                        </span>
                    </td>
                    <td>
                        <a href="/inventorybaru/public/index.php?page=po_detail&id=<?= $p['id_po'] ?>" title="Detail">
                            <i class="fa-solid fa-eye"></i>
                        </a>

                        <a href="/inventorybaru/public/index.php?page=po_edit&id=<?= $p['id_po'] ?>" title="Edit">
                            <i class="fa-solid fa-pen"></i>
                        </a>

                        <a href="/inventorybaru/public/index.php?page=po_hapus&id=<?= $p['id_po'] ?>"
                        onclick="return confirm('Yakin ingin menghapus PO ini?')"
                        title="Hapus">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>
    </div>

<?php endforeach; ?>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
