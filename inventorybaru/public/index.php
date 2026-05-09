<?php

require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/DashboardController.php';
require_once __DIR__ . '/../app/controllers/BarangController.php';
require_once __DIR__ . '/../app/controllers/PurchaseOrderController.php';
require_once __DIR__ . '/../app/controllers/TransaksiStokController.php';
require_once __DIR__ . '/../app/controllers/LaporanController.php';
require_once __DIR__ . '/../app/controllers/UserController.php';
require_once __DIR__ . '/../app/controllers/VendorController.php';
require_once __DIR__ . '/../app/controllers/KategoriController.php';
require_once __DIR__ . '/../app/controllers/ProgramPengadaanController.php';
require_once __DIR__ . '/../app/controllers/SearchController.php';

require_once __DIR__ . '/../app/core/Middleware.php';

$action = $_GET['action'] ?? '';
$page   = $_GET['page'] ?? '';


// Cegah akses tanpa login (kecuali action login)
if ($action !== 'login') {
    Middleware::auth(); // tambahkan ini
}

switch ($action) {
    case 'login':
        (new AuthController())->login();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;
}

switch ($page) {
    case 'dashboard_admin':
        (new DashboardController())->admin();
        break;

    case 'laporan_stok_petugas':
        (new LaporanController())->stokPetugas();
        break;
    // case 'dashboard_petugas':
    //     (new DashboardController())->petugas();
    //     break;

    case 'dashboard_pimpinan':
        (new DashboardController())->pimpinan();
        break;

    case 'search':
        (new SearchController())->index();
        break;

    case 'search_result':
        (new SearchController())->index();
        break;

    // =======================
    // MASTER BARANG (ADMIN)
    // =======================
    case 'master_barang':
        (new BarangController())->index();
        break;

    case 'barang_tambah':
        (new BarangController())->create();
        break;

    case 'barang_simpan':
        (new BarangController())->store();
        break;

    case 'barang_edit':
        (new BarangController())->edit($_GET['id'] ?? 0);
        break;

    case 'barang_update':
        (new BarangController())->update();
        break;

    case 'barang_nonaktif':
        (new BarangController())->nonaktif($_GET['id'] ?? 0);
        break;

    case 'barang_aktifkan':
        (new BarangController())->aktifkan($_GET['id'] ?? 0);
        break;

    // =======================
    // LAPORAN
    // =======================
    case 'laporan_transaksi':
        (new LaporanController())->transaksi();
        break;

    case 'laporan_stok':
        (new LaporanController())->stok();
        break;

    case 'export_transaksi':
        (new LaporanController())->exportTransaksi();
        break;

    case 'export_stok':
        (new LaporanController())->exportStok();
        break;


    // case 'laporan_stok':
    //     require_once __DIR__ . '/../views/laporan/stok.php';
    //     break;

    // =======================
    // POUCHASE ORDER
    // =======================
    // case 'po':
    //     (new PurchaseOrderController())->index();
    //     break;

    case 'po_admin':
        (new PurchaseOrderController())->indexAdmin();
        break;

    case 'po_pimpinan':
        (new PurchaseOrderController())->indexPimpinan();
        break;

    case 'po_buat':
        (new PurchaseOrderController())->create();
        break;

    case 'po_simpan':
        (new PurchaseOrderController())->store();
        break;

    case 'po_detail':
        (new PurchaseOrderController())->detail($_GET['id'] ?? 0);
        break;

    case 'po_detail_tambah':
        (new PurchaseOrderController())->addDetail();
        break;

    case 'po_detail_hapus':
        (new PurchaseOrderController())->hapusDetail();
        break;

    case 'po_detail_edit':
        require_once __DIR__ . '/../app/controllers/PurchaseOrderController.php';
        (new PurchaseOrderController())->editDetail();
        break;

    case 'po_detail_update':
        require_once __DIR__ . '/../app/controllers/PurchaseOrderController.php';
        (new PurchaseOrderController())->updateDetail();
        break;

    case 'po_realisasi':
        (new PurchaseOrderController())->realisasi();
        break;

    case 'po_detail_simpan':
        (new PurchaseOrderController())->storeDetail();
        break;

    case 'po_edit':
        (new PurchaseOrderController())->edit($_GET['id'] ?? 0);
        break;

    case 'po_update':
        (new PurchaseOrderController())->update();
        break;

    case 'po_hapus':
        (new PurchaseOrderController())->hapus($_GET['id'] ?? 0);
        break;

    case 'po_kirim':
        (new PurchaseOrderController())->kirim();
        break;

    // transaksi
    case 'transaksi':
        require_once __DIR__ . '/../views/transaksi/index.php';
        break;

    case 'transaksi_stok':
        (new TransaksiStokController())->index();
        break; 

    case 'transaksi_simpan':
        (new TransaksiStokController())->store();
        break;

    // user management    
    case 'user':
        require_once __DIR__ . '/../app/controllers/UserController.php';
        (new UserController())->index();
        break;

    case 'user_create':
        (new UserController())->create();
        break;

    case 'user_store':
        (new UserController())->store();
        break;

    case 'user_edit':
        (new UserController())->edit();
        break;

    case 'user_update':
        (new UserController())->update();
        break;

    case 'user_toggle':
        (new UserController())->toggle();
        break;


    // =====================
    // VENDOR
    // =====================
    case 'vendor':
        require_once __DIR__ . '/../app/controllers/VendorController.php';
        (new VendorController())->index();
        break;

    case 'vendor_create':
        // require_once __DIR__ . '/../app/controllers/VendorController.php';
        (new VendorController())->create();
        break;

    case 'vendor_store':
        // require_once __DIR__ . '/../app/controllers/VendorController.php';
        (new VendorController())->store();
        break;

    case 'vendor_edit':
        // require_once __DIR__ . '/../app/controllers/VendorController.php';
        (new VendorController())->edit();
        break;

    case 'vendor_update':
        // require_once __DIR__ . '/../app/controllers/VendorController.php';
        (new VendorController())->update();
        break;

    case 'vendor_toggle':
        // require_once __DIR__ . '/../app/controllers/VendorController.php';
        (new VendorController())->toggle();
        break;


    // =====================
    // KATEGORI BARANG
    // =====================
    case 'kategori':
        require_once __DIR__ . '/../app/controllers/KategoriController.php';
        (new KategoriController())->index();
        break;

    case 'kategori_tambah':
        require_once __DIR__ . '/../app/controllers/KategoriController.php';
        (new KategoriController())->tambah();
        break;

    case 'kategori_store':
        require_once __DIR__ . '/../app/controllers/KategoriController.php';
        (new KategoriController())->store();
        break;

    case 'kategori_edit':
        require_once __DIR__ . '/../app/controllers/KategoriController.php';
        (new KategoriController())->edit();
        break;

    case 'kategori_update':
        require_once __DIR__ . '/../app/controllers/KategoriController.php';
        (new KategoriController())->update();
        break;

    case 'kategori_status':
        require_once __DIR__ . '/../app/controllers/KategoriController.php';
        (new KategoriController())->status();
        break;

    // =====================
    // PENGADAAN (PROGRAM)
    /// =====================
    case 'program_pengadaan':
        require_once __DIR__ . '/../app/controllers/ProgramPengadaanController.php';
        (new ProgramPengadaanController())->index();
        break;

    case 'pengadaan_tambah':
        require_once __DIR__ . '/../app/controllers/ProgramPengadaanController.php';
        (new ProgramPengadaanController())->tambah();
        break;

    case 'pengadaan_store':
        require_once __DIR__ . '/../app/controllers/ProgramPengadaanController.php';
        (new ProgramPengadaanController())->store();
        break;

    case 'pengadaan_edit':
        require_once __DIR__ . '/../app/controllers/ProgramPengadaanController.php';
        (new ProgramPengadaanController())->edit();
        break;

    case 'pengadaan_update':
        require_once __DIR__ . '/../app/controllers/ProgramPengadaanController.php';
        (new ProgramPengadaanController())->update();
        break;

    default:
        header('Location: login.php');
        exit;
}



