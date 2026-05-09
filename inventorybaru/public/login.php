<?php
require_once __DIR__ . '/../app/core/Session.php';

Session::start();

$user = Session::get('user');

if ($user) {
    switch ($user['id_role']) {
        case 1:
            header("Location: /inventorybaru/public/index.php?page=dashboard_admin");
            break;

        case 2:
            header("Location: /inventorybaru/public/index.php?page=laporan_stok_petugas");
            break;

        case 3:
            header("Location: /inventorybaru/public/index.php?page=dashboard_pimpinan");
            break;

        default:
            Session::destroy();
            header("Location: /inventorybaru/public/login.php");
            break;
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Inventory</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/inventorybaru/public/assets/css/login.css">
</head>
<body>

<div class="wrapper">
    <div class="login_box">

        <div class="login-header">
            <span>Login</span>
        </div>

        <?php require_once __DIR__ . '/../app/core/Session.php'; ?>

        <?php if ($msg = Session::getFlash('error')): ?>
            <div class="error-message">
                <?= htmlspecialchars($msg) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/inventorybaru/public/index.php?action=login">

            <div class="input_box">
                <input type="text"
                       name="username"
                       class="input-field"
                       required>
                <label class="label">Username</label>
                <i class="bx bx-user icon"></i>
            </div>

            <div class="input_box">
                <input type="password"
                       name="password"
                       class="input-field"
                       required>
                <label class="label">Password</label>
                <i class="bx bx-lock-alt icon"></i>
            </div>

            <div class="input_box">
                <input type="submit"
                       class="input-submit"
                       value="Login">
            </div>

        </form>

    </div>
</div>

</body>
</html>
