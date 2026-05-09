<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../models/TransaksiStokModel.php';
require_once __DIR__ . '/../models/BarangModel.php';

class TransaksiStokController
{
    private $model;
    private $barangModel;

    public function __construct()
    {
        $this->model      = new TransaksiStokModel();
        $this->barangModel = new BarangModel();
    }

    public function index()
    {
        Middleware::role([1, 2]);

        $filter = $_GET['filter'] ?? 'week';

        $barang = $this->barangModel->getActive();
        $rows   = $this->model->getTransaksi($filter);

        // Grouping bulanan (logika presentasi, tetap di controller)
        $transaksiGrouped = [];
        foreach ($rows as $r) {
            $key = date('F Y', strtotime($r['created_at']));
            $transaksiGrouped[$key][] = $r;
        }

        $transaksi = $rows;

        require __DIR__ . '/../../views/transaksi/index.php';
    }

    public function store()
    {
        Middleware::role([1, 2]);

        $jenis    = $_POST['jenis'] ?? '';
        $idBarang = (int) ($_POST['id_barang'] ?? 0);
        $jumlah   = (int) ($_POST['jumlah'] ?? 0);
        $ket      = trim($_POST['keterangan'] ?? '');

        if (!$jenis || $idBarang <= 0 || $jumlah <= 0 || $ket === '') {
            die('Data tidak valid');
        }

        if (!$this->model->isJenisValid($jenis)) {
            die('Jenis transaksi tidak valid');
        }

        $idJenis     = $this->model->getIdJenis($jenis);
        $stokSebelum = $this->model->getStokAkhir($idBarang);
        $sisaPinjam  = $this->model->getSisaPinjam($idBarang);

        if ($jenis === 'Dikembalikan') {
            if ($sisaPinjam <= 0) {
                die('Barang ini tidak sedang dipinjam');
            }
            if ($jumlah > $sisaPinjam) {
                die('Jumlah pengembalian melebihi jumlah barang yang dipinjam');
            }
        }

        if (in_array($jenis, ['Keluar', 'Dipinjam']) && $stokSebelum < $jumlah) {
            die('Stok tidak mencukupi');
        }

        $stokSesudah = match ($jenis) {
            'Keluar', 'Dipinjam' => $stokSebelum - $jumlah,
            'Dikembalikan'       => $stokSebelum + $jumlah
        };

        $this->model->insert(
            $idBarang,
            $idJenis,
            $jumlah,
            $stokSebelum,
            $stokSesudah,
            $ket,
            (int) $_SESSION['user']['id_user']
        );

        header('Location: /inventorybaru/public/index.php?page=transaksi_stok');
        exit;
    }
}