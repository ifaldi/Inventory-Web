<?php

class Session
{
    private static $timeout = 1800; // 30 menit

    public static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function checkTimeout()
    {
        self::start();

        if (isset($_SESSION['last_activity'])) {
            if ((time() - $_SESSION['last_activity']) > self::$timeout) {
                session_unset();
                session_destroy();
                header('Location: /inventorybaru/public/login.php');
                exit;
            }
        }

        $_SESSION['last_activity'] = time();
    }

    public static function set($key, $value)
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function get($key)
    {
        self::start();
        return $_SESSION[$key] ?? null;
    }

    public static function destroy()
    {
        // Jangan panggil self::start() di sini!
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
    }

    public static function flash($key, $message)
    {
        self::start();
        $_SESSION['flash'][$key] = $message;
    }

    public static function getFlash($key)
    {
        self::start();
        if (isset($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
        return null;
    }
}