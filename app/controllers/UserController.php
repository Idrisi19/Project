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

    $subModel = new UserSubscription();
    $data = $subModel->getPlansWithSubscriptions($_SESSION['user_id']);

    $plans = $data['plans'];
    $subscriptions = $data['subscriptions'];

    require __DIR__ . '/../views/user/dashboard.php';
    }

    // Subscribe
  public function subscribe()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: /test/public/login");
        exit();
    }

    $planId = $_POST['plan_id'] ?? null;
    if (!$planId) {
        header("Location: /test/public/user/dashboard");
        exit();
    }

    $planModel = new Plan();
    $plan = $planModel->getById($planId);

    if (!$plan || $plan['status'] !== 'Active') {
        header("Location: /test/public/user/dashboard");
        exit();
    }

    $subModel = new UserSubscription();
    
    // Create subscription and get the new ID
    $subId = $subModel->create([
        'user_id' => $_SESSION['user_id'],
        'plan_id' => $planId,
        'start_date' => date("Y-m-d"),
        'expiry_date' => ($plan['duration'] === 'Monthly') 
            ? date("Y-m-d", strtotime("+1 month")) 
            : date("Y-m-d", strtotime("+1 year"))
    ]);

    // Redirect directly to payment form for this subscription
    header("Location: /test/public/user/payment-form?sub_id=" . $subId);
    exit();
}


    // Show payment form
   public function paymentForm()
{
    if (!isset($_SESSION['user_id'])) exit("Access denied");

    $subId = $_GET['sub_id'] ?? null;
    if (!$subId) exit("Subscription missing");

    $subModel = new UserSubscription();
    $subscription = $subModel->getById($subId, $_SESSION['user_id']);

    if (!$subscription) exit("Invalid subscription");

    $planId = $subscription['plan_id'];

    // Generate OTP
    $_SESSION['payment_otp_'.$subId] = rand(1000, 9999);

    // Send OTP (STATIC METHOD)
    Mailer::sendOtp(
        $_SESSION['user_email'],
        $_SESSION['payment_otp_'.$subId]
    );

    require __DIR__ . '/../views/user/payment_form.php';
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

    public function viewSubscription()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: /test/public/login");
        exit();
    }

    $subId = $_GET['sub_id'] ?? null;

    if (!$subId) {
        header("Location: /test/public/user/dashboard");
        exit();
    }

    $subModel = new UserSubscription();

    // Get subscription for logged-in user only
    $sub = $subModel->getById($subId, $_SESSION['user_id']);

    if (!$sub) {
        header("Location: /test/public/user/dashboard");
        exit();
    }

    require __DIR__ . '/../views/user/subscription_view.php';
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