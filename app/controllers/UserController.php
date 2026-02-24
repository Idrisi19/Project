<?php
require_once __DIR__ . '/../models/Plan.php';
require_once __DIR__ . '/../models/UserSubscription.php';

class UserController
{
    public function dashboard()
    {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
            header("Location: /test/public/login");
            exit();
        }

        $planModel = new Plan();
        $plans = $planModel->getAllActivePlans();

        $subModel = new UserSubscription();
        $userSubs = $subModel->getByUserId($_SESSION['user_id']);

        // Build active subscriptions map: plan_id => subscription_id
        $activeSubscriptions = [];
        foreach($userSubs as $sub){
            if($sub['status'] === 'Active'){
                $activeSubscriptions[$sub['plan_id']] = $sub['id'];
            }
        }

        require __DIR__ . '/../views/user/dashboard.php';
    }

    public function subscribe()
    {
        if(!isset($_SESSION['user_id'])) exit("Access denied");

        $planId = $_GET['plan_id'] ?? null;
        if(!$planId) exit("Plan ID missing");

        $subModel = new UserSubscription();
        if($subModel->hasActiveSubscription($_SESSION['user_id'], $planId)){
            exit("Already subscribed");
        }

        $planModel = new Plan();
        $plan = $planModel->getById($planId);
        if(!$plan || $plan['status'] !== 'Active') exit("Plan not available");

        $startDate = date("Y-m-d");
        $expiryDate = ($plan['duration'] == 'Monthly') ? date("Y-m-d", strtotime("+1 month")) : date("Y-m-d", strtotime("+1 year"));

        $subModel->create([
            'user_id' => $_SESSION['user_id'],
            'plan_id' => $planId,
            'start_date' => $startDate,
            'expiry_date' => $expiryDate
        ]);

        header("Location: /test/public/user/dashboard");
        exit();
    }

    public function viewSubscription()
    {
        if(!isset($_SESSION['user_id'])) exit("Access denied");

        $subId = $_GET['sub_id'] ?? null;
        if(!$subId) exit("Invalid subscription ID");

        $subModel = new UserSubscription();
        // Correct method: get subscription by ID for this user
        $sub = $subModel->getById($subId, $_SESSION['user_id']);

        if(!$sub) exit("Subscription not found");

        require __DIR__ . '/../views/user/subscription_view.php';
    }

    public function logout()
    {
        session_start();
        session_destroy();
        header("Location: /test/public/login");
        exit();
    }
}
?>