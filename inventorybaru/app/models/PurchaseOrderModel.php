<?php

require_once __DIR__ . '/../config/database.php';

class PurchaseOrderModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // Ambil semua PO
    public function getAll()
    {
        return $this->db->query("
            SELECT po.id_po,
                po.nomor_po,
                po.tanggal_po,
                YEAR(po.tanggal_po) AS tahun_po,
                v.nama_vendor,
                p.nama_pengadaan,
                po.status_po
            FROM purchase_order po
            JOIN vendor v ON po.id_vendor = v.id_vendor
            JOIN pengadaan p ON po.id_pengadaan = p.id_pengadaan
            ORDER BY YEAR(po.tanggal_po) DESC, po.nomor_po DESC
        ")->fetchAll();
    }

    // Ambil PO berdasarkan ID
    public function findById(int $id)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM purchase_order WHERE id_po = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Ambil detail PO (barang dalam PO)
    public function getDetail(int $idPo)
    {
        $stmt = $this->db->prepare("
            SELECT d.*, b.nama_barang, b.satuan
            FROM po_detail d
            JOIN barang b ON d.id_barang = b.id_barang
            WHERE d.id_po = ?
        ");
        $stmt->execute([$idPo]);
        return $stmt->fetchAll();
    }

    // Ambil satu baris detail PO berdasarkan ID detail
    public function findDetailById(int $idDetail)
    {
        $stmt = $this->db->prepare("
            SELECT d.*, b.nama_barang, b.satuan, po.id_po, po.status_po
            FROM po_detail d
            JOIN barang b ON d.id_barang = b.id_barang
            JOIN purchase_order po ON d.id_po = po.id_po
            WHERE d.id_po_detail = ?
            LIMIT 1
        ");
        $stmt->execute([$idDetail]);
        return $stmt->fetch();
    }

    // Cek apakah nomor PO sudah ada di tahun yang sama
    public function isNomorDuplicate(string $nomor, string $tahun): bool
    {
        $stmt = $this->db->prepare("
            SELECT 1
            FROM purchase_order
            WHERE nomor_po = ?
            AND YEAR(tanggal_po) = ?
        ");
        $stmt->execute([$nomor, $tahun]);
        return (bool) $stmt->fetch();
    }

    // Insert PO baru, return ID yang baru dibuat
    public function insert(string $nomor, string $tanggal, int $idVendor, int $idPengadaan): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO purchase_order
            (nomor_po, tanggal_po, id_vendor, id_pengadaan, status_po)
            VALUES (?, ?, ?, ?, 'DRAFT')
        ");
        $stmt->execute([$nomor, $tanggal, $idVendor, $idPengadaan]);
        return (int) $this->db->lastInsertId();
    }

    // Update header PO (nomor, vendor, pengadaan) - tanggal tidak diubah
    public function update(int $id, string $nomor, int $idVendor, int $idPengadaan): bool
    {
        $stmt = $this->db->prepare("
            UPDATE purchase_order
            SET nomor_po = ?, id_vendor = ?, id_pengadaan = ?
            WHERE id_po = ?
        ");
        return $stmt->execute([$nomor, $idVendor, $idPengadaan, $id]);
    }

    // Hapus PO
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM purchase_order WHERE id_po = ?
        ");
        return $stmt->execute([$id]);
    }

    // Insert detail PO
    public function insertDetail(int $idPo, int $idBarang, int $jumlah, int $harga): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO po_detail
            (id_po, id_barang, jumlah, harga_satuan)
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([$idPo, $idBarang, $jumlah, $harga]);
    }

    // Update detail PO
    public function updateDetail(int $idDetail, int $jumlah, int $harga): bool
    {
        $stmt = $this->db->prepare("
            UPDATE po_detail
            SET jumlah = ?, harga_satuan = ?
            WHERE id_po_detail = ?
        ");
        return $stmt->execute([$jumlah, $harga, $idDetail]);
    }

    // Hapus detail PO
    public function deleteDetail(int $idDetail): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM po_detail WHERE id_po_detail = ?
        ");
        return $stmt->execute([$idDetail]);
    }

    // Cek apakah PO punya detail
    public function hasDetail(int $idPo): bool
    {
        $stmt = $this->db->prepare("
            SELECT 1 FROM po_detail WHERE id_po = ? LIMIT 1
        ");
        $stmt->execute([$idPo]);
        return (bool) $stmt->fetch();
    }

    // Ubah status PO
    public function updateStatus(int $idPo, string $status): bool
    {
        $stmt = $this->db->prepare("
            UPDATE purchase_order
            SET status_po = ?
            WHERE id_po = ?
        ");
        return $stmt->execute([$status, $idPo]);
    }

    // Realisasi PO: update stok barang + catat transaksi stok (pakai transaction DB)
    public function realisasi(int $idPo, int $idUser): void
    {
        $details = $this->getDetail($idPo);

        $this->db->beginTransaction();

        try {
            foreach ($details as $d) {

                // Lock baris stok barang
                $stokStmt = $this->db->prepare("
                    SELECT stok FROM barang WHERE id_barang = ? FOR UPDATE
                ");
                $stokStmt->execute([$d['id_barang']]);
                $stokSebelum = (int) $stokStmt->fetchColumn();

                $stokSesudah = $stokSebelum + $d['jumlah'];

                // Update stok barang
                $this->db->prepare("
                    UPDATE barang SET stok = ? WHERE id_barang = ?
                ")->execute([$stokSesudah, $d['id_barang']]);

                // Catat ke transaksi stok
                $this->db->prepare("
                    INSERT INTO transaksi_stok
                    (id_barang, id_po, id_jenis_transaksi, jumlah,
                    stok_sebelum, stok_sesudah, keterangan, id_user)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ")->execute([
                    $d['id_barang'],
                    $idPo,
                    1,
                    $d['jumlah'],
                    $stokSebelum,
                    $stokSesudah,
                    'Realisasi PO',
                    $idUser
                ]);
            }

            // Ubah status PO
            $this->updateStatus($idPo, 'DIREALISASI');

            $this->db->commit();

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Ambil vendor aktif (untuk dropdown form PO)
    public function getVendorAktif()
    {
        return $this->db->query("
            SELECT * FROM vendor WHERE is_active = 1
        ")->fetchAll();
    }

    // Ambil semua pengadaan (untuk dropdown form PO)
    public function getAllPengadaan()
    {
        return $this->db->query("
            SELECT * FROM pengadaan
        ")->fetchAll();
    }
}
