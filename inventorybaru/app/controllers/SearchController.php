<?php

require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../config/database.php';

class SearchController
{
    private $db;

    public function __construct()
    {
        // Pastikan user login
        if (!Session::get('user')) {
            header('Location: /inventorybaru/public/login.php');
            exit;
        }

        $this->db = Database::getInstance()->getConnection();
    }

    public function index()
    {
        $keyword = trim($_GET['keyword'] ?? '');

        if ($keyword === '') {
            // Redirect sesuai role, jangan hardcode admin
            $user = Session::get('user');

            switch ($user['id_role']) {
                case 1:
                    header('Location: /inventorybaru/public/index.php?page=dashboard_admin');
                    break;
                case 2:
                    header('Location: /inventorybaru/public/index.php?page=dashboard_petugas');
                    break;
                case 3:
                    header('Location: /inventorybaru/public/index.php?page=dashboard_pimpinan');
                    break;
            }
            exit;
        }

        // Batasi hasil biar tidak berat
        $stmt = $this->db->prepare("
            SELECT * FROM barang 
            WHERE nama_barang LIKE :keyword
            LIMIT 20
        ");

        $stmt->execute([
            'keyword' => "%$keyword%"
        ]);

        $barang = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Bungkus dalam array supaya konsisten
        $data = [
            'keyword' => $keyword,
            'barang'  => $barang
        ];

        // require __DIR__ . '/../../views/layout/result.php';
        // require __DIR__ . '/../views/layout/result.php';
        // require __DIR__ . '/../views/search/result.php';
        require __DIR__ . '/../../views/search/result.php';
        // require __DIR__ . '/../views/search/result.php';

    }
}