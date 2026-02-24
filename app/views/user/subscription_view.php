<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Subscription</title>
</head>
<body>
    <h2><?= $sub['plan_name'] ?> Subscription Details</h2>
<p><strong>Price:</strong> ₹<?= $sub['price'] ?></p>
<p><strong>Start Date:</strong> <?= $sub['start_date'] ?></p>
<p><strong>Expiry Date:</strong> <?= $sub['expiry_date'] ?></p>
<p><strong>Status:</strong> <?= $sub['status'] ?></p>

<?php if($sub['status'] != 'Active'): ?>
    <a href="/test/public/user/subscribe?plan_id=<?= $sub['plan_id'] ?>" class="btn btn-subscribe">Subscribe</a>
<?php endif; ?>

<a href="/test/public/user/dashboard" class="btn btn-back">Back to Dashboard</a>
</body>
</html>