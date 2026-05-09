<?php

require_once __DIR__ . '/../config/database.php';

class VendorModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // Ambil semua vendor
    public function getAll()
    {
        return $this->db->query("
            SELECT id_vendor, nama_vendor, alamat, kontak, is_active
            FROM vendor
            ORDER BY nama_vendor ASC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil vendor berdasarkan ID
    public function findById(int $id)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM vendor WHERE id_vendor = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Cek duplikat nama vendor (opsional exclude ID untuk update)
    public function isDuplicate(string $nama, int $excludeId = 0): bool
    {
        if ($excludeId > 0) {
            $stmt = $this->db->prepare("
                SELECT COUNT(*) 
                FROM vendor 
                WHERE UPPER(nama_vendor) = ?
                AND id_vendor != ?
            ");
            $stmt->execute([$nama, $excludeId]);
        } else {
            $stmt = $this->db->prepare("
                SELECT COUNT(*) 
                FROM vendor 
                WHERE UPPER(nama_vendor) = ?
            ");
            $stmt->execute([$nama]);
        }

        return $stmt->fetchColumn() > 0;
    }

    // Insert vendor baru
    public function insert(string $nama, string $alamat, string $kontak): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO vendor (nama_vendor, alamat, kontak, is_active, created_at)
            VALUES (?, ?, ?, 1, NOW())
        ");
        return $stmt->execute([$nama, $alamat, $kontak]);
    }

    // Update vendor
    public function update(int $id, string $nama, string $alamat, string $kontak): bool
    {
        $stmt = $this->db->prepare("
            UPDATE vendor
            SET nama_vendor = ?, alamat = ?, kontak = ?
            WHERE id_vendor = ?
        ");
        return $stmt->execute([$nama, $alamat, $kontak, $id]);
    }

    // Toggle aktif / nonaktif
    public function toggle(int $id): bool
    {
        $stmt = $this->db->prepare("
            UPDATE vendor
            SET is_active = IF(is_active = 1, 0, 1)
            WHERE id_vendor = ?
        ");
        return $stmt->execute([$id]);
    }
}
