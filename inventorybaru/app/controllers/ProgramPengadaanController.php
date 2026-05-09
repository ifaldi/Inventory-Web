<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../models/PengadaanModel.php';

class ProgramPengadaanController
{
    private $model;

    public function __construct()
    {
        $this->model = new PengadaanModel();
    }

    // ===============================
    // LIST
    // ===============================
    public function index()
    {
        Middleware::role([1]);

        $pengadaan = $this->model->getAll();

        require __DIR__ . '/../../views/pengadaan/index.php';
    }

    // ===============================
    // FORM TAMBAH
    // ===============================
    public function tambah()
    {
        Middleware::role([1]);
        require __DIR__ . '/../../views/pengadaan/tambah.php';
    }

    // ===============================
    // SIMPAN
    // ===============================
    public function store()
    {
        Middleware::role([1]);

        $tahun = (int) ($_POST['tahun'] ?? 0);
        $nama  = mb_strtoupper(preg_replace('/\s+/', ' ', trim($_POST['nama_pengadaan'])), 'UTF-8');
        $ket   = mb_strtoupper(preg_replace('/\s+/', ' ', trim($_POST['keterangan'])), 'UTF-8');

        if ($tahun <= 0 || $nama === '') {
            die('Data tidak lengkap');
        }

        if ($this->model->isDuplicate($nama, $tahun)) {
            echo "<script>
                    alert('Pengadaan dengan nama yang sama sudah ada di tahun tersebut');
                    window.history.back();
                </script>";
            exit;
        }

        $this->model->insert($tahun, $nama, $ket);

        header('Location: index.php?page=program_pengadaan');
        exit;
    }

    // ===============================
    // FORM EDIT
    // ===============================
    public function edit()
    {
        Middleware::role([1]);

        $id = (int) ($_GET['id'] ?? 0);

        $pengadaan = $this->model->findById($id);

        if (!$pengadaan) {
            die('Data tidak ditemukan');
        }

        require __DIR__ . '/../../views/pengadaan/edit.php';
    }

    // ===============================
    // UPDATE
    // ===============================
    public function update()
    {
        Middleware::role([1]);

        $id    = (int) ($_POST['id_pengadaan'] ?? 0);
        $tahun = (int) ($_POST['tahun'] ?? 0);
        $nama  = mb_strtoupper(preg_replace('/\s+/', ' ', trim($_POST['nama_pengadaan'])), 'UTF-8');
        $ket   = mb_strtoupper(preg_replace('/\s+/', ' ', trim($_POST['keterangan'])), 'UTF-8');

        if ($id <= 0 || $tahun <= 0 || $nama === '') {
            die('Data tidak valid');
        }

        if ($this->model->isDuplicate($nama, $tahun, $id)) {
            echo "<script>
                    alert('Pengadaan dengan nama yang sama sudah ada di tahun tersebut');
                    window.history.back();
                </script>";
            exit;
        }

        $this->model->update($id, $tahun, $nama, $ket);

        header('Location: index.php?page=program_pengadaan');
        exit;
    }
}