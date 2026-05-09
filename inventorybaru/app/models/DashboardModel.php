<?php

require_once __DIR__ . '/../config/database.php';

class DashboardModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // Total barang aktif
    public function getTotalBarang(): int
    {
        return (int) $this->db->query("
            SELECT COUNT(*) FROM barang WHERE is_active = 1
        ")->fetchColumn();
    }

    // Total stok dari transaksi terakhir tiap barang
    public function getTotalStok(): int
    {
        return (int) $this->db->query("
            SELECT SUM(stok_sesudah) FROM (
                SELECT id_barang, MAX(id_transaksi) last_trx
                FROM transaksi_stok
                GROUP BY id_barang
            ) t
            JOIN transaksi_stok ts ON ts.id_transaksi = t.last_trx
        ")->fetchColumn();
    }

    // Barang dengan stok kritis (<= 3)
    public function getStokKritis(): array
    {
        return $this->db->query("
            SELECT b.id_barang, b.nama_barang, b.lokasi,
                ts.stok_sesudah, b.stok_minimum
            FROM barang b
            JOIN (
                SELECT id_barang, MAX(id_transaksi) last_trx
                FROM transaksi_stok
                GROUP BY id_barang
            ) t ON b.id_barang = t.id_barang
            JOIN transaksi_stok ts ON ts.id_transaksi = t.last_trx
            WHERE ts.stok_sesudah <= 3
            AND b.is_active = 1
        ")->fetchAll();
    }

    // Total transaksi hari ini
    public function getTransaksiHariIni(): int
    {
        return (int) $this->db->query("
            SELECT COUNT(*) FROM transaksi_stok
            WHERE DATE(created_at) = CURDATE()
        ")->fetchColumn();
    }

    // Tren transaksi 6 bulan terakhir (untuk pimpinan)
    public function getTrenTransaksi(): array
    {
        return $this->db->query("
            SELECT 
                DATE_FORMAT(created_at, '%Y-%m') as bulan,
                COUNT(*) as total
            FROM transaksi_stok
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY bulan ASC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }
}
