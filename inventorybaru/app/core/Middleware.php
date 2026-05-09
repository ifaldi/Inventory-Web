<?php

require_once __DIR__ . '/Session.php';

class Middleware
{
    public static function auth()
    {
        // Cegah akses via tombol Back setelah logout
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
        header("Expires: 0");

        Session::checkTimeout();
        $user = Session::get('user');

        if (!$user) {
            header('Location: /inventorybaru/public/login.php'); // fix path
            exit;
        }
    }

    public static function role($allowedRoles = [])
    {
        self::auth();

        $userRole = Session::get('user')['id_role'];

        if (!in_array($userRole, $allowedRoles)) {
            http_response_code(403);
            echo 'Akses ditolak';
            exit;
        }
    }
}