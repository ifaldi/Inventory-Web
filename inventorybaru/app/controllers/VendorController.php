<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../models/VendorModel.php';

class VendorController
{
    private $model;

    public function __construct()
    {
        $this->model = new VendorModel();
    }

    // ===============================
    // LIST VENDOR
    // ===============================
    public function index()
    {
        Middleware::role([1]); // admin only

        $vendors = $this->model->getAll();

        require __DIR__ . '/../../views/vendor/index.php';
    }

    // ===============================
    // FORM TAMBAH
    // ===============================
    public function create()
    {
        Middleware::role([1]);
        require __DIR__ . '/../../views/vendor/create.php';
    }

    // ===============================
    // SIMPAN
    // ===============================
    public function store()
    {
        Middleware::role([1]);

        $nama   = $_POST['nama_vendor'] ?? '';
        $alamat = $_POST['alamat'] ?? '';
        $kontak = $_POST['kontak'] ?? '';

        // normalisasi input
        $nama   = strtoupper(preg_replace('/\s+/', ' ', trim($nama)));
        $alamat = preg_replace('/\s+/', ' ', trim($alamat));
        $kontak = preg_replace('/\s+/', ' ', trim($kontak));

        // cek vendor duplikat
        if ($this->model->isDuplicate($nama)) {
            echo "<script>
                    alert('Vendor sudah terdaftar');
                    window.history.back();
                </script>";
            exit;
        }

        $this->model->insert($nama, $alamat, $kontak);

        header('Location: index.php?page=vendor');
        exit;
    }

    // ===============================
    // FORM EDIT
    // ===============================
    public function edit()
    {
        Middleware::role([1]);

        $id = (int) ($_GET['id'] ?? 0);

        $vendor = $this->model->findById($id);

        if (!$vendor) {
            die('Vendor tidak ditemukan');
        }

        require __DIR__ . '/../../views/vendor/edit.php';
    }

    // ===============================
    // UPDATE
    // ===============================
    public function update()
    {
        Middleware::role([1]);

        $id     = (int) ($_POST['id_vendor'] ?? 0);
        $nama   = $_POST['nama_vendor'] ?? '';
        $alamat = $_POST['alamat'] ?? '';
        $kontak = $_POST['kontak'] ?? '';

        // normalisasi input
        $nama   = strtoupper(preg_replace('/\s+/', ' ', trim($nama)));
        $alamat = preg_replace('/\s+/', ' ', trim($alamat));
        $kontak = preg_replace('/\s+/', ' ', trim($kontak));

        if ($id <= 0 || $nama === '') {
            die('Data tidak valid');
        }

        // cek vendor duplikat (exclude ID sendiri)
        if ($this->model->isDuplicate($nama, $id)) {
            echo "<script>
                    alert('Vendor sudah terdaftar');
                    window.history.back();
                </script>";
            exit;
        }

        $this->model->update($id, $nama, $alamat, $kontak);

        header('Location: index.php?page=vendor');
        exit;
    }

    // ===============================
    // TOGGLE AKTIF / NONAKTIF
    // ===============================
    public function toggle()
    {
        Middleware::role([1]);

        $id = (int) ($_GET['id'] ?? 0);

        $this->model->toggle($id);

        header('Location: index.php?page=vendor');
        exit;
    }
}