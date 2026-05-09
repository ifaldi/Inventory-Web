<?php

require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/BarangModel.php';
require_once __DIR__ . '/../models/KategoriModel.php';

class BarangController
{
    private $model;
    private $kategoriModel;

    public function __construct()
    {
        Middleware::role([1]); // ADMIN ONLY
        $this->model        = new BarangModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $barang = $this->model->getAll();

        require __DIR__ . '/../../views/barang/index.php';
    }

    public function create()
    {
        $kategori = $this->kategoriModel->getActive();
        $lokasi   = $this->model->getDistinctLokasi();
        $satuan   = $this->model->getDistinctSatuan();

        require __DIR__ . '/../../views/barang/form.php';
    }

    public function store()
    {
        $nama = trim($_POST['nama_barang']);
        $nama = preg_replace('/\s+/', ' ', $nama);
        $nama = mb_strtoupper($nama, 'UTF-8');

        if ($this->model->isDuplicate($nama)) {
            echo "<script>
                    alert('Barang sudah ada');
                    window.history.back();
                </script>";
            exit;
        }

        $this->model->insert(
            $nama,
            (int) $_POST['id_kategori'],
            mb_strtoupper(trim($_POST['lokasi']), 'UTF-8'),
            mb_strtoupper(trim($_POST['satuan']), 'UTF-8'),
            (int) $_POST['stok_minimum']
        );

        header('Location: /inventorybaru/public/index.php?page=master_barang');
        exit;
    }

    public function edit($id)
    {
        $barang   = $this->model->findById((int) $id);
        $kategori = $this->kategoriModel->getActive();
        $lokasi   = $this->model->getDistinctLokasi();
        $satuan   = $this->model->getDistinctSatuan();

        require __DIR__ . '/../../views/barang/form.php';
    }

    public function update()
    {
        $nama   = mb_strtoupper(preg_replace('/\s+/', ' ', trim($_POST['nama_barang'])), 'UTF-8');
        $lokasi = mb_strtoupper(preg_replace('/\s+/', ' ', trim($_POST['lokasi'])), 'UTF-8');
        $satuan = mb_strtoupper(preg_replace('/\s+/', ' ', trim($_POST['satuan'])), 'UTF-8');
        $id     = (int) $_POST['id_barang'];

        if ($this->model->isDuplicate($nama, $id)) {
            echo "<script>
                    alert('Barang sudah ada');
                    window.history.back();
                </script>";
            exit;
        }

        $this->model->update(
            $id,
            $nama,
            (int) $_POST['id_kategori'],
            $lokasi,
            $satuan,
            (int) $_POST['stok_minimum']
        );

        header('Location: /inventorybaru/public/index.php?page=master_barang');
        exit;
    }

    public function nonaktif($id)
    {
        $this->model->nonaktif((int) $id);

        header('Location: /inventorybaru/public/index.php?page=master_barang');
        exit;
    }

    public function aktifkan($id)
    {
        $this->model->aktifkan((int) $id);

        header('Location: /inventorybaru/public/index.php?page=master_barang');
        exit;
    }
}