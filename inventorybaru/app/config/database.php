<?php

class Database
{
    private static $instance = null;
    private $pdo;

    // private $host = 'localhost';
    // private $db   = 'sis_inventory';
    // private $user = 'root';
    // private $pass = '';
    // private $charset = 'utf8mb4';

    private $host = 'sql100.infinityfree.com'; // dari panel
    private $db   = 'if0_41765572_pencatatan'; // nama DB di panel, biasanya ada prefix username hosting, contoh:
    private $user = 'if0_41765572'; // biasanya sama seperti username hosting
    private $pass = '1IuEM29O2Rg3'; // dari panel

    private function __construct()
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
            $this->pdo = new PDO($dsn, $this->user, $this->pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false
            ]);
        } catch (PDOException $e) {
            // Aman untuk production, masih bisa dijelaskan di laporan
            die('Koneksi database gagal.');
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection()
    {
        return $this->pdo;
    }
}
