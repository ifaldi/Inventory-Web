<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../models/KategoriModel.php';

class KategoriController
{
    private $model;

    public function __construct()
    {
        $this->model = new KategoriModel();
    }

    // ===============================
    // LIST
    // ===============================
    public function index()
    {
        Middleware::role([1]);

        $kategori = $this->model->getAll();

        require __DIR__ . '/../../views/kategori/index.php';
    }

    // ===============================
    // FORM TAMBAH
    // ===============================
    public function tambah()
    {
        Middleware::role([1]);
        require __DIR__ . '/../../views/kategori/tambah.php';
    }

    // ===============================
    // SIMPAN
    // ===============================
    public function store()
    {
        Middleware::role([1]);

        $nama = $_POST['nama_kategori'] ?? '';

        // normalisasi input
        $nama = strtoupper(preg_replace('/\s+/', ' ', trim($nama)));

        if ($nama === '') {
            die('Nama kategori wajib diisi');
        }

        if ($this->model->isDuplicate($nama)) {
            echo "<script>
                    alert('Kategori sudah ada');
                    window.history.back();
                </script>";
            exit;
        }

        $this->model->insert($nama);

        header('Location: index.php?page=kategori');
        exit;
    }

    // ===============================
    // FORM EDIT
    // ===============================
    public function edit()
    {
        Middleware::role([1]);

        $id = (int) ($_GET['id'] ?? 0);

        $kategori = $this->model->findById($id);

        if (!$kategori) {
            die('Kategori tidak ditemukan');
        }

        require __DIR__ . '/../../views/kategori/edit.php';
    }

    // ===============================
    // UPDATE
    // ===============================
    public function update()
    {
        Middleware::role([1]);

        $id   = (int) ($_POST['id_kategori'] ?? 0);
        $nama = $_POST['nama_kategori'] ?? '';

        // normalisasi input
        $nama = strtoupper(preg_replace('/\s+/', ' ', trim($nama)));

        if ($id <= 0 || $nama === '') {
            die('Data tidak valid');
        }

        if ($this->model->isDuplicate($nama, $id)) {
            echo "<script>
                    alert('Kategori sudah ada');
                    window.history.back();
                </script>";
            exit;
        }

        $this->model->update($id, $nama);

        header('Location: index.php?page=kategori');
        exit;
    }

    // ===============================
    // AKTIF / NONAKTIF
    // ===============================
    public function status()
    {
        Middleware::role([1]);

        $id = (int) ($_GET['id'] ?? 0);

        $this->model->toggleStatus($id);

        header('Location: index.php?page=kategori');
        exit;
    }
}