<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Session.php';

class AuthController
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /inventorybaru/public/login.php');
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            Session::flash('error', 'Username dan password wajib diisi');
            header('Location: /inventorybaru/public/login.php');
            exit;
        }

        $stmt = $this->db->prepare("
            SELECT u.*, r.nama_role
            FROM users u
            JOIN roles r ON u.id_role = r.id_role
            WHERE u.username = :username
            AND u.is_active = 1
            LIMIT 1
        ");

        $stmt->execute(['username' => $username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            Session::flash('error', 'Username atau password salah');
            header('Location: /inventorybaru/public/login.php');
            exit;
        }

        if (!password_verify($password, $user['password'])) {
            Session::flash('error', 'Username atau password salah');
            header('Location: /inventorybaru/public/login.php');
            exit;
        }

        // Login sukses
        Session::set('user', [
            'id_user'  => $user['id_user'],
            'username' => $user['username'],
            'id_role'  => $user['id_role'],
            'role'     => $user['nama_role']
        ]);

        switch ($user['id_role']) {
            case 1:
                header('Location: /inventorybaru/public/index.php?page=dashboard_admin');
                break;
            case 2:
                header('Location: /inventorybaru/public/index.php?page=dashboard_petugas');
                break;
            case 3:
                header('Location: /inventorybaru/public/index.php?page=dashboard_pimpinan');
                break;
            default:
                Session::destroy();
                header('Location: /inventorybaru/public/login.php');
        }

        exit;
    }

    public function logout()
    {
        Session::destroy();
        header('Location: /inventorybaru/public/login.php');
        exit;
    }
}