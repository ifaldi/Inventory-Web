<?php
require_once __DIR__ . '/../../app/core/Session.php';
$user = Session::get('user');
?>

<div class="sidebar-footer">

    <div class="profile-card">
        <div class="profile-avatar">
            <?= strtoupper(substr($user['username'], 0, 1)) ?>
        </div>

        <div class="profile-info">
            <div class="profile-name">
                <?= htmlspecialchars($user['username']) ?>
            </div>
            <div class="profile-role">
                <?= htmlspecialchars($user['role']) ?>
            </div>
        </div>
    </div>

    <a href="/inventorybaru/public/logout.php" class="logout-link">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>Log out</span>
    </a>

</div>