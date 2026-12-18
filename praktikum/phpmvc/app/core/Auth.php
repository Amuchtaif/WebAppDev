<?php

class Auth
{
    // Memeriksa apakah user sudah login
    public static function check()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/login/index');
            exit;
        }
    }

    // Memeriksa role user
    public static function role($role)
    {
        self::check();

        if ($_SESSION['role'] !== $role) {
            header('Location: ' . BASEURL . '/login/index');
            exit;
        }
    }
}