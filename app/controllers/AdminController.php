<?php
require_once __DIR__ . '/../models/Admin.php';

class AdminController
{
    public function dashboard()
    {
        session_start();

        // Protect route for admin only
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: /test/public/login");
            exit();
        }

        $adminModel = new Admin();
        $plans = $adminModel->getAllPlans(); // returns array

        // Load view
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }
}
?>