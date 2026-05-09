<?php

require_once __DIR__ . '/../config/database.php';

class BarangModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // Ambil semua barang beserta stok terakhir dari transaksi
    public function getAll()
    {
        return $this->db->query("
            SELECT b.id_barang, b.nama_barang, k.nama_kategori,
                   b.lokasi, b.stok_minimum, b.is_active,
                   COALESCE(ts.stok_sesudah, 0) AS stok
            FROM barang b
            JOIN kategori_barang k ON b.id_kategori = k.id_kategori
            LEFT JOIN (
                SELECT id_barang, MAX(id_transaksi) last_trx
                FROM transaksi_stok
                GROUP BY id_barang
            ) t ON b.id_barang = t.id_barang
            LEFT JOIN transaksi_stok ts ON ts.id_transaksi = t.last_trx
            ORDER BY b.nama_barang
        ")->fetchAll();
    }

    // Ambil barang berdasarkan ID
    public function findById(int $id)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM barang WHERE id_barang = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Ambil daftar lokasi yang sudah pernah ada (untuk dropdown)
    public function getDistinctLokasi()
    {
        return $this->db->query("
            SELECT DISTINCT lokasi
            FROM barang
            ORDER BY lokasi
        ")->fetchAll();
    }

    // Ambil daftar satuan yang sudah pernah ada (untuk dropdown)
    public function getDistinctSatuan()
    {
        return $this->db->query("
            SELECT DISTINCT satuan
            FROM barang
            ORDER BY satuan
        ")->fetchAll();
    }

    // Cek duplikat nama barang (opsional exclude ID untuk update)
    public function isDuplicate(string $nama, int $excludeId = 0): bool
    {
        if ($excludeId > 0) {
            $stmt = $this->db->prepare("
                SELECT 1
                FROM barang
                WHERE nama_barang = ?
                AND id_barang != ?
            ");
            $stmt->execute([$nama, $excludeId]);
        } else {
            $stmt = $this->db->prepare("
                SELECT 1
                FROM barang
                WHERE nama_barang = ?
            ");
            $stmt->execute([$nama]);
        }

        return (bool) $stmt->fetch();
    }

    // Insert barang baru
    public function insert(string $nama, int $idKategori, string $lokasi, string $satuan, int $stokMinimum): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO barang
            (nama_barang, id_kategori, lokasi, satuan, stok_minimum)
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$nama, $idKategori, $lokasi, $satuan, $stokMinimum]);
    }

    // Update barang
    public function update(int $id, string $nama, int $idKategori, string $lokasi, string $satuan, int $stokMinimum): bool
    {
        $stmt = $this->db->prepare("
            UPDATE barang SET
            nama_barang = ?,
            id_kategori = ?,
            lokasi = ?,
            satuan = ?,
            stok_minimum = ?
            WHERE id_barang = ?
        ");
        return $stmt->execute([$nama, $idKategori, $lokasi, $satuan, $stokMinimum, $id]);
    }

    // Set nonaktif
    public function nonaktif(int $id): bool
    {
        $stmt = $this->db->prepare("
            UPDATE barang SET is_active = 0 WHERE id_barang = ?
        ");
        return $stmt->execute([$id]);
    }

    // Set aktif
    public function aktifkan(int $id): bool
    {
        $stmt = $this->db->prepare("
            UPDATE barang SET is_active = 1 WHERE id_barang = ?
        ");
        return $stmt->execute([$id]);
    }

    // Ambil barang aktif saja (dipakai controller lain seperti transaksi, PO)
    public function getActive()
    {
        return $this->db->query("
            SELECT id_barang, nama_barang
            FROM barang
            WHERE is_active = 1
            ORDER BY nama_barang
        ")->fetchAll();
    }
}
