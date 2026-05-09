<?php

require_once __DIR__ . '/../config/database.php';

class PengadaanModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // Ambil semua pengadaan
    public function getAll()
    {
        return $this->db->query("
            SELECT *
            FROM pengadaan
            ORDER BY tahun DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil pengadaan berdasarkan ID
    public function findById(int $id)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM pengadaan WHERE id_pengadaan = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Cek duplikat kombinasi nama + tahun (opsional exclude ID untuk update)
    public function isDuplicate(string $nama, int $tahun, int $excludeId = 0): bool
    {
        if ($excludeId > 0) {
            $stmt = $this->db->prepare("
                SELECT 1
                FROM pengadaan
                WHERE nama_pengadaan = ?
                AND tahun = ?
                AND id_pengadaan != ?
            ");
            $stmt->execute([$nama, $tahun, $excludeId]);
        } else {
            $stmt = $this->db->prepare("
                SELECT 1
                FROM pengadaan
                WHERE nama_pengadaan = ?
                AND tahun = ?
            ");
            $stmt->execute([$nama, $tahun]);
        }

        return (bool) $stmt->fetch();
    }

    // Insert pengadaan baru
    public function insert(int $tahun, string $nama, string $keterangan): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO pengadaan
            (tahun, nama_pengadaan, keterangan, created_at)
            VALUES (?, ?, ?, NOW())
        ");
        return $stmt->execute([$tahun, $nama, $keterangan]);
    }

    // Update pengadaan
    public function update(int $id, int $tahun, string $nama, string $keterangan): bool
    {
        $stmt = $this->db->prepare("
            UPDATE pengadaan
            SET tahun = ?, nama_pengadaan = ?, keterangan = ?
            WHERE id_pengadaan = ?
        ");
        return $stmt->execute([$tahun, $nama, $keterangan, $id]);
    }
}
