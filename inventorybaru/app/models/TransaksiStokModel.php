<?php

require_once __DIR__ . '/../config/database.php';

class TransaksiStokModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // Mapping nama jenis ke ID jenis transaksi
    // Masuk (1) dikelola lewat realisasi PO, bukan form manual
    private array $mapJenis = [
        'Keluar'       => 2,
        'Dipinjam'     => 3,
        'Dikembalikan' => 4
    ];

    public function isJenisValid(string $jenis): bool
    {
        return isset($this->mapJenis[$jenis]);
    }

    public function getIdJenis(string $jenis): int
    {
        return $this->mapJenis[$jenis];
    }

    // Ambil transaksi dengan filter mingguan atau tahunan
    public function getTransaksi(string $filter = 'week'): array
    {
        if ($filter === 'week') {
            $where = "YEARWEEK(t.created_at, 1) = YEARWEEK(CURDATE(), 1)";
        } else {
            $where = "t.created_at >= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)";
        }

        $stmt = $this->db->query("
            SELECT 
                t.created_at,
                b.nama_barang,
                jt.nama_jenis,
                t.jumlah,
                t.stok_sebelum,
                t.stok_sesudah,
                t.keterangan
            FROM transaksi_stok t
            JOIN barang b ON t.id_barang = b.id_barang
            JOIN jenis_transaksi jt ON t.id_jenis_transaksi = jt.id_jenis_transaksi
            WHERE $where
            ORDER BY t.created_at DESC
        ");

        return $stmt->fetchAll();
    }

    // Hitung stok akhir barang berdasarkan semua transaksi
    public function getStokAkhir(int $idBarang): int
    {
        $stmt = $this->db->prepare("
            SELECT IFNULL(SUM(
                CASE
                    WHEN jt.nama_jenis = 'Masuk' THEN t.jumlah
                    WHEN jt.nama_jenis IN ('Keluar','Dipinjam') THEN -t.jumlah
                    WHEN jt.nama_jenis = 'Dikembalikan' THEN t.jumlah
                    ELSE 0
                END
            ), 0)
            FROM transaksi_stok t
            JOIN jenis_transaksi jt ON t.id_jenis_transaksi = jt.id_jenis_transaksi
            WHERE t.id_barang = ?
        ");
        $stmt->execute([$idBarang]);
        return (int) $stmt->fetchColumn();
    }

    // Hitung sisa barang yang sedang dipinjam
    public function getSisaPinjam(int $idBarang): int
    {
        $stmt = $this->db->prepare("
            SELECT IFNULL(SUM(
                CASE 
                    WHEN jt.nama_jenis = 'Dipinjam' THEN t.jumlah
                    WHEN jt.nama_jenis = 'Dikembalikan' THEN -t.jumlah
                    ELSE 0
                END
            ), 0) AS sisa_pinjam
            FROM transaksi_stok t
            JOIN jenis_transaksi jt ON t.id_jenis_transaksi = jt.id_jenis_transaksi
            WHERE t.id_barang = ?
        ");
        $stmt->execute([$idBarang]);
        return (int) $stmt->fetchColumn();
    }

    // Simpan transaksi stok
    public function insert(int $idBarang, int $idJenis, int $jumlah, int $stokSebelum, int $stokSesudah, string $keterangan, int $idUser): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO transaksi_stok
            (id_barang, id_jenis_transaksi, jumlah,
            stok_sebelum, stok_sesudah, keterangan, id_user)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $idBarang,
            $idJenis,
            $jumlah,
            $stokSebelum,
            $stokSesudah,
            $keterangan,
            $idUser
        ]);
    }
}
