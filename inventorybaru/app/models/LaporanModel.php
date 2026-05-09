<?php

require_once __DIR__ . '/../config/database.php';

class LaporanModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // Ambil data stok akhir semua barang aktif
    public function getStokData()
    {
        return $this->db->query("
            SELECT 
                b.nama_barang,
                k.nama_kategori,
                b.lokasi,
                IFNULL(SUM(
                    CASE
                        WHEN jt.nama_jenis = 'Masuk' THEN t.jumlah
                        WHEN jt.nama_jenis IN ('Keluar','Dipinjam') THEN -t.jumlah
                        WHEN jt.nama_jenis = 'Dikembalikan' THEN t.jumlah
                        ELSE 0
                    END
                ), 0) AS stok_akhir
            FROM barang b
            JOIN kategori_barang k ON b.id_kategori = k.id_kategori
            LEFT JOIN transaksi_stok t ON b.id_barang = t.id_barang
            LEFT JOIN jenis_transaksi jt ON t.id_jenis_transaksi = jt.id_jenis_transaksi
            WHERE b.is_active = 1
            GROUP BY b.id_barang
            ORDER BY b.nama_barang
        ")->fetchAll();
    }

    // Ambil data transaksi dengan filter dinamis
    public function getTransaksiData(?string $start, ?string $end, ?string $kategori, ?string $jenis, string $group)
    {
        $where  = [];
        $params = [];

        if (!$start && !$end) {
            if ($group === 'week') {
                $where[] = "t.created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            }
        }

        if ($start) {
            $where[] = "DATE(t.created_at) >= ?";
            $params[] = $start;
        }

        if ($end) {
            $where[] = "DATE(t.created_at) <= ?";
            $params[] = $end;
        }

        if ($kategori) {
            $where[] = "b.id_kategori = ?";
            $params[] = $kategori;
        }

        if ($jenis) {
            $where[] = "jt.id_jenis_transaksi = ?";
            $params[] = $jenis;
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $stmt = $this->db->prepare("
            SELECT
                t.created_at,
                b.nama_barang,
                k.nama_kategori,
                jt.nama_jenis,
                t.jumlah,
                t.keterangan
            FROM transaksi_stok t
            JOIN barang b ON t.id_barang = b.id_barang
            JOIN kategori_barang k ON b.id_kategori = k.id_kategori
            JOIN jenis_transaksi jt ON t.id_jenis_transaksi = jt.id_jenis_transaksi
            $whereSql
            ORDER BY t.created_at DESC
        ");

        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Ambil daftar kategori aktif (untuk filter dropdown)
    public function getKategoriList()
    {
        return $this->db->query("
            SELECT id_kategori, nama_kategori
            FROM kategori_barang
            WHERE is_active = 1
        ")->fetchAll();
    }

    // Ambil semua jenis transaksi (untuk filter dropdown)
    public function getJenisList()
    {
        return $this->db->query("
            SELECT id_jenis_transaksi, nama_jenis
            FROM jenis_transaksi
        ")->fetchAll();
    }
}
