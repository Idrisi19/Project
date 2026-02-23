<?php
//session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /test/public/login");
    exit();
}

// Prevent browser cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

class UserController
{
    public function __construct()
    {
        session_start();

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
            header("Location: /test/public/login");
            exit();
        }
    }

    public function dashboard()
    {
        require __DIR__ . '/../views/user/dashboard.php';
    }

}
?>