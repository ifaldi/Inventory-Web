<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../models/UserModel.php';

class UserController
{
    private $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    // ===============================
    // LIST USER
    // ===============================
    public function index()
    {
        Middleware::role([1]);

        $users = $this->model->getAll();

        require __DIR__ . '/../../views/user/index.php';
    }

    // ===============================
    // FORM TAMBAH
    // ===============================
    public function create()
    {
        Middleware::role([1]);

        $roles = $this->model->getAllRoles();

        require __DIR__ . '/../../views/user/create.php';
    }

    // ===============================
    // SIMPAN USER BARU
    // ===============================
    public function store()
    {
        Middleware::role([1]);

        $username = strtolower(preg_replace('/\s+/', ' ', trim($_POST['username'] ?? '')));
        $password = $_POST['password'] ?? '';
        $role     = (int) ($_POST['id_role'] ?? 0);

        if ($username === '' || $password === '' || $role === 0) {
            echo "<script>
                    alert('Data tidak lengkap');
                    window.history.back();
                </script>";
            exit;
        }

        if (!preg_match('/^[a-z0-9_]{4,20}$/', $username)) {
            echo "<script>
                    alert('Username minimal 4 karakter, hanya huruf kecil, angka, underscore');
                    window.history.back();
                </script>";
            exit;
        }

        if (strlen($password) < 6) {
            echo "<script>
                    alert('Password minimal 6 karakter');
                    window.history.back();
                </script>";
            exit;
        }

        if ($this->model->isUsernameTaken($username)) {
            echo "<script>
                    alert('Username sudah digunakan');
                    window.history.back();
                </script>";
            exit;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $this->model->insert($username, $hashedPassword, $role);

        header('Location: index.php?page=user');
        exit;
    }

    // ===============================
    // FORM EDIT
    // ===============================
    public function edit()
    {
        Middleware::role([1]);

        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            die('ID user tidak valid');
        }

        $userData = $this->model->findById($id);

        require __DIR__ . '/../../views/user/edit.php';
    }

    // ===============================
    // UPDATE USER
    // ===============================
    public function update()
    {
        Middleware::role([1]);

        $id       = (int) ($_POST['id_user'] ?? 0);
        $username = strtolower(preg_replace('/\s+/', ' ', trim($_POST['username'] ?? '')));
        $password = $_POST['password'] ?? '';

        if ($id <= 0 || $username === '') {
            echo "<script>alert('Data tidak valid'); window.history.back();</script>";
            exit;
        }

        if (!preg_match('/^[a-z0-9_]{4,20}$/', $username)) {
            echo "<script>alert('Username minimal 4 karakter, huruf kecil, angka, underscore'); window.history.back();</script>";
            exit;
        }

        if ($this->model->isUsernameTaken($username, $id)) {
            echo "<script>alert('Username sudah digunakan'); window.history.back();</script>";
            exit;
        }

        if ($password !== '') {
            if (strlen($password) < 6) {
                echo "<script>alert('Password minimal 6 karakter'); window.history.back();</script>";
                exit;
            }
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $this->model->updateUsernamePassword($id, $username, $hashedPassword);
        } else {
            $this->model->updateUsername($id, $username);
        }

        header('Location: index.php?page=user');
        exit;
    }

    // ===============================
    // AKTIF / NONAKTIF USER
    // ===============================
    public function toggle()
    {
        Middleware::role([1]);

        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            echo "<script>alert('ID tidak valid'); window.history.back();</script>";
            exit;
        }

        if ($id === (int) $_SESSION['user']['id_user']) {
            echo "<script>alert('Tidak bisa menonaktifkan akun sendiri'); window.history.back();</script>";
            exit;
        }

        $this->model->toggle($id);

        header('Location: index.php?page=user');
        exit;
    }
}