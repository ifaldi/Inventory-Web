<h3>Barang</h3>
<?php if (!empty($data['barang'])): ?>
    <?php foreach ($data['barang'] as $b): ?>
        <div><?= htmlspecialchars($b['nama_barang']) ?></div>
    <?php endforeach; ?>
<?php else: ?>
    <div>Tidak ada hasil</div>
<?php endif; ?>