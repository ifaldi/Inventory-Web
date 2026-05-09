<?php

require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/DashboardModel.php';

class DashboardController
{
    private $model;

    public function __construct()
    {
        $this->model = new DashboardModel();
    }

    public function admin()
    {
        Middleware::role([1]);

        $totalBarang      = $this->model->getTotalBarang();
        $totalStok        = $this->model->getTotalStok();
        $stokKritis       = $this->model->getStokKritis();
        $transaksiHariIni = $this->model->getTransaksiHariIni();

        require __DIR__ . '/../../views/dashboard/admin.php';
    }

    public function petugas()
    {
        Middleware::role([2]);
        require __DIR__ . '/../../views/dashboard/petugas.php';
    }

    public function pimpinan()
    {
        Middleware::role([3]);

        $totalBarang      = $this->model->getTotalBarang();
        $totalStok        = $this->model->getTotalStok();
        $stokKritis       = $this->model->getStokKritis();
        $trenTransaksi    = $this->model->getTrenTransaksi();
        $transaksiHariIni = $this->model->getTransaksiHariIni();

        require __DIR__ . '/../../views/dashboard/pimpinan.php';
    }
}