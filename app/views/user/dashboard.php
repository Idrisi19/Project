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
        <div>
            Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?> |
            <a href="/test/public/logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>Available Subscription Plans</h2>

        <?php if (!empty($plans)): ?>
            
            <?php foreach ($plans as $plan): ?>

    <div class="plan-card">
        <h3><?= htmlspecialchars($plan['name']) ?></h3>
        <p><?= htmlspecialchars($plan['description']) ?></p>
        <p><strong>Price:</strong> ₹<?= number_format($plan['price'], 2) ?></p>
        <p><strong>Duration:</strong> <?= htmlspecialchars($plan['duration']) ?></p>

        <?php 
            $sub = $subscriptions[$plan['id']] ?? null;
        ?>

        <!-- IF USER HAS NO SUBSCRIPTION -->
        <?php if (!$sub): ?>

            <form method="POST" action="/test/public/user/subscribe" style="display:inline;">
                <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                <button type="submit" class="btn btn-subscribe">Subscribe</button>
            </form>

        <!-- IF SUBSCRIPTION IS PENDING -->
        <?php elseif ($sub['status'] === 'Pending'): ?>

            <button type="button" class="btn btn-pay"
                    onclick="window.location.href='/test/public/user/payment-form?sub_id=<?= $sub['id'] ?>'">
                Pay Now
            </button>

        <!-- IF SUBSCRIPTION IS ACTIVE -->
        <?php elseif ($sub['status'] === 'Done'): ?>

            <a href="/test/public/user/subscription/view?sub_id=<?= $sub['id'] ?>" 
               class="btn btn-view">View Subscription</a>

            <form method="POST" action="/test/public/user/cancel-subscription" style="display:inline;">
                <input type="hidden" name="sub_id" value="<?= $sub['id'] ?>">
                <button type="submit" class="btn btn-cancel">Cancel</button>
            </form>

        <!-- IF SUBSCRIPTION IS EXPIRED -->
        <?php elseif ($sub['status'] === 'Expired'): ?>

            <span class="status-expired">Expired</span>
            <form method="POST" action="/test/public/user/subscribe" style="display:inline; margin-left:10px;">
                <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                <button type="submit" class="btn btn-subscribe">Subscribe Again</button>
            </form>

        <!-- IF SUBSCRIPTION IS CANCELLED -->
        <?php elseif ($sub['status'] === 'Cancelled'): ?>

            <span class="status-cancelled">Cancelled</span>
            <form method="POST" action="/test/public/user/subscribe" style="display:inline; margin-left:10px;">
                <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                <button type="submit" class="btn btn-subscribe">Subscribe Again</button>
            </form>

        <?php endif; ?>

    </div>

<?php endforeach; ?>

        <?php else: ?>

            <p>No subscription plans available.</p>

        <?php endif; ?>
    </div>

</body>
</html>