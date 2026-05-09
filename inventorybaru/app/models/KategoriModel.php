<?php

require_once __DIR__ . '/../config/database.php';

class KategoriModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // Ambil semua kategori
    public function getAll()
    {
        return $this->db->query("
            SELECT * FROM kategori_barang
            ORDER BY nama_kategori ASC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil kategori aktif saja
    public function getActive()
    {
        return $this->db->query("
            SELECT * FROM kategori_barang
            WHERE is_active = 1
            ORDER BY nama_kategori ASC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil kategori berdasarkan ID
    public function findById(int $id)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM kategori_barang WHERE id_kategori = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Cek duplikat nama kategori (opsional exclude ID untuk update)
    public function isDuplicate(string $nama, int $excludeId = 0): bool
    {
        if ($excludeId > 0) {
            $stmt = $this->db->prepare("
                SELECT id_kategori
                FROM kategori_barang
                WHERE nama_kategori = ?
                AND id_kategori != ?
            ");
            $stmt->execute([$nama, $excludeId]);
        } else {
            $stmt = $this->db->prepare("
                SELECT id_kategori
                FROM kategori_barang
                WHERE nama_kategori = ?
            ");
            $stmt->execute([$nama]);
        }

        return (bool) $stmt->fetch();
    }

    // Insert kategori baru
    public function insert(string $nama): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO kategori_barang (nama_kategori, is_active)
            VALUES (?, 1)
        ");
        return $stmt->execute([$nama]);
    }

    // Update kategori
    public function update(int $id, string $nama): bool
    {
        $stmt = $this->db->prepare("
            UPDATE kategori_barang
            SET nama_kategori = ?
            WHERE id_kategori = ?
        ");
        return $stmt->execute([$nama, $id]);
    }

    // Toggle aktif / nonaktif
    public function toggleStatus(int $id): bool
    {
        $stmt = $this->db->prepare("
            UPDATE kategori_barang
            SET is_active = IF(is_active = 1, 0, 1)
            WHERE id_kategori = ?
        ");
        return $stmt->execute([$id]);
    }
}
