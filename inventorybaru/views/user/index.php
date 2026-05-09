<?php
require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar_admin.php';
?>

<main class="main-content">

    <h1>Manajemen User</h1>

    <a href="index.php?page=user_create" class="btn-primary">
        + Tambah User
    </a>

    <div class="panel">
        <table class="simple-table">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>

            <?php if (!empty($users)): ?>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($u['username']) ?>

                            <?php if ($u['id_user'] == $_SESSION['user']['id_user']): ?>
                                <small>(Anda)</small>
                            <?php endif; ?>
                        </td>

                        <td><?= htmlspecialchars($u['nama_role']) ?></td>

                        <td>
                            <?php if ($u['is_active']): ?>
                                <span style="color: green; font-weight: bold;">
                                    Aktif
                                </span>
                            <?php else: ?>
                                <span style="color: red; font-weight: bold;">
                                    Nonaktif
                                </span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <a href="index.php?page=user_edit&id=<?= $u['id_user'] ?>">
                                Edit
                            </a>

                            <?php if ($u['id_user'] != $_SESSION['user']['id_user']): ?>
                                |
                                <a href="index.php?page=user_toggle&id=<?= $u['id_user'] ?>"
                                   onclick="return confirm('Ubah status user ini?')">
                                    <?= $u['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center;">
                        Data user kosong
                    </td>
                </tr>
            <?php endif; ?>

            </tbody>
        </table>
    </div>

</main>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>