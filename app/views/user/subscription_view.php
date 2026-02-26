<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Subscription</title>
    <link rel="stylesheet" href="/test/public/assets/css/subscription.css">

</head>
<body>

<h2><?= htmlspecialchars($sub['plan_name']) ?> Subscription Details</h2>

<p><strong>Price:</strong> ₹<?= number_format($sub['price'], 2) ?></p>
<p><strong>Start Date:</strong> <?= htmlspecialchars($sub['start_date']) ?></p>
<p><strong>Expiry Date:</strong> <?= htmlspecialchars($sub['expiry_date']) ?></p>
<p><strong>Status:</strong> <?= htmlspecialchars($sub['status']) ?></p>

<?php if($sub['status'] === 'Pending'): ?>
    <a href="/test/public/user/payment-form?sub_id=<?= $sub['id'] ?>" class="btn btn-pay">
        Pay Now
    </a>
<?php endif; ?>

<br><br>
        <button type="button" class="btn-back" onclick="window.location.href='/test/public/user/dashboard';">Back to Dashboard</button>

</body>
</html>