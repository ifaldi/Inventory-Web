<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_admin.php';
?>

<!-- <?php var_dump($user); ?> -->

<main class="main-content">

    <h1>Edit User</h1>

    <div class="panel">

        <form method="POST" action="index.php?page=user_update">

            <input type="hidden" name="id_user" value="<?= $userData ['id_user'] ?>">

            <div class="form-group">
                <label>Username</label>
                <input 
                    type="text" 
                    name="username" 
                    value="<?= htmlspecialchars($userData ['username']) ?>" 
                    required
                >
            </div>

            <div class="form-group">
                <label>Password (Kosongkan jika tidak diubah)</label>
                <input 
                    type="password" 
                    name="password" 
                    placeholder="Password minimal 6 karakter"
                >
            </div>

            <!-- <div class="form-group">
                <label>Role</label>
                <input 
                    type="text" 
                    value="<?= htmlspecialchars($userData ['nama_role'] ?? '') ?>" 
                    disabled
                >
                <small>Role tidak dapat diubah melalui halaman ini.</small>
            </div> -->


            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

                <a href="index.php?page=user" class="btn-secondary">
                    Batal
                </a>
            </div>

        </form>

    </div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>