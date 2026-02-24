<?php
require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/Plan.php';

class AdminController
{
    // Admin Dashboard - shows plans summary
    public function dashboard()
    {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: /test/public/login");
            exit();
        }

        $planModel = new Plan();
        $plans = $planModel->getAll(); // get all plans

        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    // List all plans
    public function plans()
    {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            die("Access denied");
        }

        $planModel = new Plan();
        $plans = $planModel->getAll();

        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    // Add new plan
    public function addPlan()
    {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            die("Access denied");
        }

        $planModel = new Plan();
        $plans = $planModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? 0;
            $duration = $_POST['duration'] ?? 'Monthly';
            $status = $_POST['status'] ?? 'Inactive';
            $expiry_date = $_POST['expiry_date'];
            
            $planModel->create([
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'duration' => $duration,
                'status' => $status,
                'expiry_date' => $expiry_date
        ]);

            header("Location: /test/public/admin/plans");
            exit();
        }

        require_once __DIR__ . '/../views/admin/plans/add.php';
    }
    //view plans
    public function viewPlan()
{
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        die("Access denied");
    }

    $id = $_GET['id'] ?? null;
    if (!$id) {
        die("Plan ID missing");
    }

    $planModel = new Plan();
    $plan = $planModel->getById($id);

    if (!$plan) {
        die("Plan not found");
    }

    require_once __DIR__ . '/../views/admin/plans/view.php';
}

    // Edit plan
    public function editPlan()
    {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            die("Access denied");
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            die("Plan ID missing");
        }

        $planModel = new Plan();
        $plan = $planModel->getById($id);

        if (!$plan) {
            die("Plan not found");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? $plan['name'];
            $description = $_POST['description'] ?? $plan['description'];
            $price = $_POST['price'] ?? $plan['price'];
            $duration = $_POST['duration'] ?? $plan['duration'];
            $status = $_POST['status'] ?? $plan['status'];
            $expiry_date = $_POST['expiry_date'] ?? $plan['expiry_date'];

            $planModel->update($id, [
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'duration' => $duration,
                'status' => $status,
                'expiry_date' => $expiry_date
            ]);

            header("Location: /test/public/admin/plans");
            exit();
        }

        require_once __DIR__ . '/../views/admin/plans/edit.php';
    }

    // Delete plan
    public function deletePlan()
    {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            die("Access denied");
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            die("Plan ID missing");
        }

        $planModel = new Plan();
        $planModel->delete($id);

        // Redirect back to plans list
        header("Location: /test/public/admin/plans");
        exit();
    }
}
?>