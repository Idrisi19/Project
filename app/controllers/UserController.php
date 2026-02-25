<?php
require_once __DIR__ . '/../models/Plan.php';
require_once __DIR__ . '/../models/UserSubscription.php';
require_once __DIR__ . '/../core/Mailer.php'; // your SMTP mailer

class UserController
{
    // Dashboard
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

        require __DIR__ . '/../views/user/dashboard.php';
    }

    // Subscribe via AJAX
    public function subscribe()
    {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['status'=>'error','msg'=>'Access denied']);
            exit();
        }

        $planId = $_POST['plan_id'] ?? null;
        if (!$planId) {
            echo json_encode(['status'=>'error','msg'=>'Plan ID missing']);
            exit();
        }

        $planModel = new Plan();
        $plan = $planModel->getById($planId);

        if (!$plan || $plan['status'] !== 'Active') {
            echo json_encode(['status'=>'error','msg'=>'Plan not available']);
            exit();
        }

        $subModel = new UserSubscription();
        $subId = $subModel->create([
            'user_id' => $_SESSION['user_id'],
            'plan_id' => $planId,
            'start_date' => date("Y-m-d"),
            'expiry_date' => ($plan['duration'] === 'Monthly') ? date("Y-m-d", strtotime("+1 month")) : date("Y-m-d", strtotime("+1 year"))
        ]);

        // Generate OTP and store in session for this subscription
        $_SESSION['payment_otp_'.$subId] = rand(1000, 9999);

        // Send OTP via SMTP
        $mailer = new Mailer();
        $mailer->send($_SESSION['user_email'], "Your Payment OTP", "Your OTP is: " . $_SESSION['payment_otp_'.$subId]);

        echo json_encode(['status'=>'created','sub_id'=>$subId]);
        exit();
    }


    // Show payment form
    public function paymentForm()
    {
        if (!isset($_SESSION['user_id'])) exit("Access denied");

        $subId = $_GET['sub_id'] ?? null;
        if (!$subId) exit("Subscription missing");

        require __DIR__ . '/../views/user/payment_form.php';
    }

    // Open payment form (AJAX)
   // Send OTP via email
        public function pay()
{
    header('Content-Type: application/json');

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status'=>'error','msg'=>'Access denied']);
        exit();
    }

    $subId = $_POST['sub_id'] ?? null;
    if (!$subId) {
        echo json_encode(['status'=>'error','msg'=>'Subscription missing']);
        exit();
    }

    // Make sure email exists
    if (!isset($_SESSION['user_email'])) {
        echo json_encode(['status'=>'error','msg'=>'User email not found']);
        exit();
    }

    // Generate OTP
    $_SESSION['payment_otp_'.$subId] = rand(1000, 9999);

    try {
        $mailer = new Mailer();
        $mailer->send($_SESSION['user_email'], "Your Payment OTP", "Your OTP is: " . $_SESSION['payment_otp_'.$subId]);
    } catch (Exception $e) {
        echo json_encode(['status'=>'error','msg'=>'OTP sending failed: ' . $e->getMessage()]);
        exit();
    }

    echo json_encode(['status'=>'otp_sent']);
    exit();
}

    // Handle form submission
    public function paySubmit()
    {
        header('Content-Type: application/json');

        $subId      = $_POST['sub_id'] ?? null;
        $cardNumber = $_POST['card_number'] ?? null;
        $expiry     = $_POST['expiry'] ?? null;
        $ccv        = $_POST['ccv'] ?? null;
        $otp        = $_POST['otp'] ?? null;

        if (!$subId || !$cardNumber || !$expiry || !$ccv || !$otp) {
            echo json_encode(['status'=>'error','msg'=>'All fields are required']);
            exit();
        }

        // Validate card number
        if (!preg_match('/^\d{12}$/', $cardNumber)) {
            echo json_encode(['status'=>'error','msg'=>'Card number must be 12 digits']);
            exit();
        }

        // Validate CCV
        if (!preg_match('/^\d{3}$/', $ccv)) {
            echo json_encode(['status'=>'error','msg'=>'CCV must be 3 digits']);
            exit();
        }

        // Validate OTP
        if (!isset($_SESSION['payment_otp_'.$subId]) || $_SESSION['payment_otp_'.$subId] != $otp) {
            echo json_encode(['status'=>'error','msg'=>'Invalid OTP']);
            exit();
        }

        // OTP correct → mark subscription as paid
        $subModel = new UserSubscription();
        $subModel->updateStatus($subId, 'Done');

        // Remove OTP from session
        unset($_SESSION['payment_otp_'.$subId]);

        echo json_encode(['status'=>'success']);
        exit();
    }

    // Cancel Subscription
    public function cancelSubscription()
    {
        if (!isset($_SESSION['user_id'])) exit("Access denied");

        $subId = $_POST['sub_id'] ?? null;
        if (!$subId) exit("Subscription ID missing");

        $subModel = new UserSubscription();
        $subModel->cancel($subId, $_SESSION['user_id']);

        echo "success";
        exit();
    }

    // Logout
    public function logout()
    {
        session_start();
        session_destroy();
        header("Location: /test/public/login");
        exit();
    }
}
?>