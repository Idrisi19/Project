<?php
require_once __DIR__ . '/../../models/UserSubscription.php';
$subModel = new UserSubscription();
$userSubs = $subModel->getByUserId($_SESSION['user_id']);

$activeSubscriptions = [];
foreach($userSubs as $sub){
    if($sub['status'] === 'Active'){
        $activeSubscriptions[$sub['plan_id']] = $sub['id'];
    }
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

    <?php if(!empty($plans)): ?>
        <?php foreach($plans as $plan): ?>
            <div class="plan-card">
                <h3><?= $plan['name'] ?></h3>
                <p><?= $plan['description'] ?></p>
                <p><strong>Price:</strong> ₹<?= number_format($plan['price'],2) ?></p>
                <p><strong>Duration:</strong> <?= $plan['duration'] ?></p>
                <p><strong>Status:</strong> <?= $plan['status'] ?></p>

                <?php if(isset($activeSubscriptions[$plan['id']])): ?>
                    <a href="/test/public/user/subscription/view?sub_id=<?= $activeSubscriptions[$plan['id']] ?>" class="btn btn-view">
                        View Subscription
                    </a>
                <?php else: ?>
                    <a href="/test/public/user/subscribe?plan_id=<?= $plan['id'] ?>" class="btn btn-subscribe">Subscribe</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No subscription plans available.</p>
    <?php endif; ?>
</div>
</body>
</html>