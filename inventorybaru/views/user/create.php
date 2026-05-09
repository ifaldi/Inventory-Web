<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_admin.php';
?>

<main class="main-content">

    <h1>Tambah User</h1>

    <div class="panel form-panel">

        <form method="POST" action="index.php?page=user_store">

            <div class="form-group">
                <label>Username</label>
                <input 
                    type="text" 
                    name="username" 
                    required
                    placeholder="4-20 karakter (huruf/angka/underscore)"
                >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input 
                    type="password" 
                    name="password" 
                    required
                    placeholder="Minimal 6 karakter"
                >
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="id_role" required>
                    <option value="">-- Pilih Role --</option>
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= $r['id_role'] ?>">
                            <?= htmlspecialchars($r['nama_role']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Status</label>
                <input type="text" value="Aktif" disabled>
                <small>User otomatis aktif saat dibuat.</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="index.php?page=user" class="btn btn-outline">
                    Batal
                </a>
            </div>

        </form>

    </div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>