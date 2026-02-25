<?php
require_once __DIR__ . '/../../models/UserSubscription.php';
require_once __DIR__ . '/../../models/Plan.php';

$planModel = new Plan();
$plans = $planModel->getAllActivePlans();

$subModel = new UserSubscription();
$userSubs = $subModel->getByUserId($_SESSION['user_id']);

// Map plan_id => subscription
$subscriptions = [];
foreach ($userSubs as $sub) {
    $subscriptions[$sub['plan_id']] = $sub;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="/test/public/assets/css/user-dashboard.css">
</head>
<body>
    <div class="navbar">
        <div>User Dashboard</div>
        <div>Welcome, <?= $_SESSION['user_name'] ?> | <a href="/test/public/logout">Logout</a></div>
    </div>

    <div class="container">
        <h2>Available Subscription Plans</h2>

        <?php if (!empty($plans)): ?>
            <?php foreach ($plans as $plan): ?>
                <div class="plan-card">
                    <h3><?= $plan['name'] ?></h3>
                    <p><?= $plan['description'] ?></p>
                    <p><strong>Price:</strong> ₹<?= number_format($plan['price'], 2) ?></p>
                    <p><strong>Duration:</strong> <?= $plan['duration'] ?></p>

                    <?php 
                    $sub = $subscriptions[$plan['id']] ?? null;
                    if (!$sub): ?>
                        <button class="btn btn-subscribe" data-plan-id="<?= $plan['id'] ?>">Subscribe</button>

                    <?php elseif ($sub['status'] === 'Pending'): ?>
                        <button class="btn btn-pay" data-plan-id="<?= $plan['id'] ?>" data-sub-id="<?= $sub['id'] ?>">Pay Now</button>

                    <?php elseif ($sub['status'] === 'Active'): ?>
                        <a href="#" class="btn btn-view" data-sub-id="<?= $sub['id'] ?>">View Subscription</a>
                        <button class="btn btn-cancel" data-sub-id="<?= $sub['id'] ?>">Cancel</button>

                    <?php elseif ($sub['status'] === 'Expired'): ?>
                        <span class="status-expired">Expired</span>

                    <?php elseif ($sub['status'] === 'Cancelled'): ?>
                        <span class="status-cancelled">Cancelled</span>

                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No subscription plans available.</p>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/test/public/assets/js/user-plan.js"></script>
</body>
</html>