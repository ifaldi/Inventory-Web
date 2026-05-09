<?php

require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/PurchaseOrderModel.php';
require_once __DIR__ . '/../models/BarangModel.php';

class PurchaseOrderController
{
    private $model;
    private $barangModel;

    public function __construct()
    {
        $this->model      = new PurchaseOrderModel();
        $this->barangModel = new BarangModel();
    }

    // ===============================
    // HELPER STATUS PO
    // ===============================
    private function isDraft(string $status): bool
    {
        return strtoupper(trim($status)) === 'DRAFT';
    }

    // ===============================
    // LIST ADMIN
    // ===============================
    public function indexAdmin()
    {
        Middleware::role([1]);

        $po = $this->model->getAll();
        require __DIR__ . '/../../views/po/index_admin.php';
    }

    // ===============================
    // LIST PIMPINAN
    // ===============================
    public function indexPimpinan()
    {
        Middleware::role([3]);

        $po = $this->model->getAll();
        require __DIR__ . '/../../views/po/index_pimpinan.php';
    }

    // ===============================
    // FORM BUAT PO
    // ===============================
    public function create()
    {
        Middleware::role([1, 3]);

        $vendor    = $this->model->getVendorAktif();
        $pengadaan = $this->model->getAllPengadaan();

        require __DIR__ . '/../../views/po/form.php';
    }

    // ===============================
    // SIMPAN PO
    // ===============================
    public function store()
    {
        Middleware::role([1, 3]);

        $nomor     = trim($_POST['nomor_po']);
        $tanggal   = $_POST['tanggal_po'];
        $idVendor  = (int) $_POST['id_vendor'];
        $idPengadaan = (int) $_POST['id_pengadaan'];
        $tahun     = date('Y', strtotime($tanggal));

        if ($this->model->isNomorDuplicate($nomor, $tahun)) {
            echo "<script>
                    alert('Nomor PO sudah ada di tahun yang sama');
                    window.history.back();
                </script>";
            exit;
        }

        $idPo = $this->model->insert($nomor, $tanggal, $idVendor, $idPengadaan);

        header("Location: /inventorybaru/public/index.php?page=po_detail&id=$idPo");
        exit;
    }

    // ===============================
    // DETAIL PO
    // ===============================
    public function detail($id)
    {
        Middleware::role([1, 3]);

        $id = (int) $id;

        $po = $this->model->findById($id);

        if (!$po) {
            die('PO tidak ditemukan');
        }

        $barang = $this->barangModel->getActive();
        $detail = $this->model->getDetail($id);

        if ($_SESSION['user']['id_role'] == 1) {
            require __DIR__ . '/../../views/po/detail_admin.php';
        } else {
            require __DIR__ . '/../../views/po/detail_pimpinan.php';
        }
    }

    // ===============================
    // TAMBAH DETAIL PO
    // ===============================
    public function addDetail()
    {
        Middleware::role([1, 3]);

        $idPo     = (int) ($_POST['id_po'] ?? 0);
        $idBarang = (int) ($_POST['id_barang'] ?? 0);
        $jumlah   = (int) ($_POST['jumlah'] ?? 0);
        $harga    = (int) ($_POST['harga_satuan'] ?? -1);

        if ($idPo <= 0 || $idBarang <= 0) {
            die('Data tidak valid');
        }

        $po = $this->model->findById($idPo);

        if (!$po || !$this->isDraft($po['status_po'])) {
            die('PO tidak dapat diubah');
        }

        if ($jumlah <= 0) {
            die('Jumlah tidak valid');
        }

        if ($harga < 0) {
            die('Harga tidak valid');
        }

        $this->model->insertDetail($idPo, $idBarang, $jumlah, $harga);

        header("Location: /inventorybaru/public/index.php?page=po_detail&id={$idPo}");
        exit;
    }

    // ===============================
    // HAPUS DETAIL PO
    // ===============================
    public function hapusDetail()
    {
        Middleware::role([1, 3]);

        $idDetail = (int) ($_GET['id'] ?? 0);

        if ($idDetail <= 0) {
            die('ID detail tidak valid');
        }

        $detail = $this->model->findDetailById($idDetail);

        if (!$detail || !$this->isDraft($detail['status_po'])) {
            die('PO tidak bisa diubah');
        }

        $this->model->deleteDetail($idDetail);

        header("Location: /inventorybaru/public/index.php?page=po_detail&id={$detail['id_po']}");
        exit;
    }

    // ===============================
    // FORM EDIT DETAIL PO
    // ===============================
    public function editDetail()
    {
        Middleware::role([1, 3]);

        $idDetail = (int) ($_GET['id'] ?? 0);

        if ($idDetail <= 0) {
            die('ID detail tidak valid');
        }

        $detail = $this->model->findDetailById($idDetail);

        if (!$detail || !$this->isDraft($detail['status_po'])) {
            die('PO tidak dapat diedit');
        }

        require __DIR__ . '/../../views/po/edit_detail.php';
    }

    // ===============================
    // UPDATE DETAIL PO
    // ===============================
    public function updateDetail()
    {
        Middleware::role([1, 3]);

        $idDetail = (int) ($_POST['id_po_detail'] ?? 0);
        $jumlah   = (int) ($_POST['jumlah'] ?? 0);
        $harga    = (int) ($_POST['harga_satuan'] ?? -1);

        if ($idDetail <= 0 || $jumlah <= 0 || $harga < 0) {
            die('Input tidak valid');
        }

        $detail = $this->model->findDetailById($idDetail);

        if (!$detail || !$this->isDraft($detail['status_po'])) {
            die('PO tidak dapat diedit');
        }

        $this->model->updateDetail($idDetail, $jumlah, $harga);

        header("Location: /inventorybaru/public/index.php?page=po_detail&id={$detail['id_po']}");
        exit;
    }

    // ===============================
    // KIRIM PO (PIMPINAN)
    // ===============================
    public function kirim()
    {
        Middleware::role([3]);

        $idPo = (int) ($_POST['id_po'] ?? 0);

        if ($idPo <= 0) {
            die('ID tidak valid');
        }

        $po = $this->model->findById($idPo);

        if (!$po || !$this->isDraft($po['status_po'])) {
            die('PO tidak bisa dikirim');
        }

        $this->model->updateStatus($idPo, 'MENUNGGU REALISASI');

        header("Location: /inventorybaru/public/index.php?page=po_detail&id=$idPo");
        exit;
    }

    // ===============================
    // REALISASI PO (ADMIN)
    // ===============================
    public function realisasi()
    {
        Middleware::role([1]);

        $idPo = (int) ($_POST['id_po'] ?? 0);

        if ($idPo <= 0) {
            die('ID PO tidak valid');
        }

        $po = $this->model->findById($idPo);

        if (!$po || $po['status_po'] !== 'MENUNGGU REALISASI') {
            die('PO tidak dapat direalisasi');
        }

        if (!$this->model->hasDetail($idPo)) {
            die('Detail PO kosong');
        }

        try {
            $this->model->realisasi($idPo, (int) $_SESSION['user']['id_user']);
        } catch (Exception $e) {
            die($e->getMessage());
        }

        header("Location: /inventorybaru/public/index.php?page=po_detail&id=$idPo");
        exit;
    }

    // ===============================
    // HAPUS PO
    // ===============================
    public function hapus($id)
    {
        Middleware::role([1, 3]);

        $id = (int) $id;

        if ($id <= 0) {
            die('ID PO tidak valid');
        }

        $po = $this->model->findById($id);

        if (!$po || !$this->isDraft($po['status_po'])) {
            die('PO hanya bisa dihapus saat status Draft');
        }

        if ($this->model->hasDetail($id)) {
            die('PO tidak bisa dihapus karena sudah memiliki detail');
        }

        $this->model->delete($id);

        if ($_SESSION['user']['id_role'] == 1) {
            header("Location: /inventorybaru/public/index.php?page=po_admin");
        } else {
            header("Location: /inventorybaru/public/index.php?page=po_pimpinan");
        }
        exit;
    }

    // ===============================
    // FORM EDIT PO
    // ===============================
    public function edit($id)
    {
        Middleware::role([1, 3]);

        $id = (int) $id;

        $po = $this->model->findById($id);

        if (!$po || !$this->isDraft($po['status_po'])) {
            die('PO tidak dapat diedit');
        }

        $vendor    = $this->model->getVendorAktif();
        $pengadaan = $this->model->getAllPengadaan();

        require __DIR__ . '/../../views/po/edit.php';
    }

    // ===============================
    // UPDATE PO
    // ===============================
    public function update()
    {
        Middleware::role([1, 3]);

        $id = (int) ($_POST['id_po'] ?? 0);

        if ($id <= 0) {
            die('ID PO tidak valid');
        }

        $po = $this->model->findById($id);

        if (!$po || !$this->isDraft($po['status_po'])) {
            die('PO tidak dapat diedit');
        }

        $this->model->update(
            $id,
            $_POST['nomor_po'],
            (int) $_POST['id_vendor'],
            (int) $_POST['id_pengadaan']
        );

        header("Location: /inventorybaru/public/index.php?page=po_detail&id=$id");
        exit;
    }
}