<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../models/LaporanModel.php';

class LaporanController
{
    private $model;

    public function __construct()
    {
        $this->model = new LaporanModel();
    }

    /*
    |------------------------------------------------------------------
    | GROUPING FUNCTION (LOGIKA PRESENTASI, TETAP DI CONTROLLER)
    |------------------------------------------------------------------
    */
    private function groupTransaksi(array $data, string $mode = 'month'): array
    {
        $grouped = [];

        foreach ($data as $t) {

            if ($mode === 'week') {
                $key   = date('o-W', strtotime($t['created_at']));
                $label = 'Minggu ke-' . date('W Y', strtotime($t['created_at']));
            } else {
                $key   = date('Y-m', strtotime($t['created_at']));
                $label = date('F Y', strtotime($t['created_at']));
            }

            $grouped[$key]['label']  = $label;
            $grouped[$key]['data'][] = $t;
        }

        krsort($grouped);
        return $grouped;
    }

    /*
    |------------------------------------------------------------------
    | VIEW STOK (ADMIN & PIMPINAN)
    |------------------------------------------------------------------
    */
    public function stok()
    {
        Middleware::role([1, 3]);

        $stok         = $this->model->getStokData();
        $kategoriList = $this->model->getKategoriList();

        require __DIR__ . '/../../views/laporan/stok.php';
    }

    /*
    |------------------------------------------------------------------
    | VIEW STOK (PETUGAS)
    |------------------------------------------------------------------
    */
    public function stokPetugas()
    {
        Middleware::role([2]);

        $stok         = $this->model->getStokData();
        $kategoriList = $this->model->getKategoriList();

        require __DIR__ . '/../../views/laporan/stok_petugas.php';
    }

    /*
    |------------------------------------------------------------------
    | VIEW TRANSAKSI
    |------------------------------------------------------------------
    */
    public function transaksi()
    {
        Middleware::role([1, 3]);

        $start    = $_GET['start_date'] ?? null;
        $end      = $_GET['end_date'] ?? null;
        $kategori = $_GET['id_kategori'] ?? null;
        $jenis    = $_GET['id_jenis_transaksi'] ?? null;
        $group    = $_GET['group'] ?? 'month';

        $transaksi        = $this->model->getTransaksiData($start, $end, $kategori, $jenis, $group);
        $transaksiGrouped = $this->groupTransaksi($transaksi, $group);
        $kategoriList     = $this->model->getKategoriList();
        $jenisList        = $this->model->getJenisList();

        require __DIR__ . '/../../views/laporan/transaksi.php';
    }

    /*
    |------------------------------------------------------------------
    | EXPORT TRANSAKSI
    |------------------------------------------------------------------
    */
    public function exportTransaksi()
    {
        Middleware::role([1, 3]);

        $start    = $_GET['start_date'] ?? null;
        $end      = $_GET['end_date'] ?? null;
        $kategori = $_GET['id_kategori'] ?? null;
        $jenis    = $_GET['id_jenis_transaksi'] ?? null;
        $group    = $_GET['group'] ?? 'month';

        $data = $this->model->getTransaksiData($start, $end, $kategori, $jenis, $group);

        if ($group === 'week') {
            $grouped = [
                [
                    'label' => '7 Hari Terakhir',
                    'data'  => $data
                ]
            ];
        } else {
            $grouped = $this->groupTransaksi($data, $group);
        }

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=laporan_transaksi.xls");

        echo "Tanggal\tBarang\tKategori\tJenis\tJumlah\tKeterangan\n";

        foreach ($grouped as $g) {
            echo strtoupper($g['label']) . "\n";

            foreach ($g['data'] as $t) {
                echo implode("\t", [
                    $t['created_at'],
                    $t['nama_barang'],
                    $t['nama_kategori'],
                    $t['nama_jenis'],
                    $t['jumlah'],
                    $t['keterangan']
                ]) . "\n";
            }

            echo "\n";
        }

        exit;
    }

    /*
    |------------------------------------------------------------------
    | EXPORT STOK
    |------------------------------------------------------------------
    */
    public function exportStok()
    {
        Middleware::role([1, 3]);

        $data = $this->model->getStokData();

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=laporan_stok.xls");

        echo "Barang\tKategori\tLokasi\tStok Akhir\n";

        foreach ($data as $row) {
            echo implode("\t", [
                $row['nama_barang'],
                $row['nama_kategori'],
                $row['lokasi'],
                $row['stok_akhir']
            ]) . "\n";
        }

        exit;
    }
}