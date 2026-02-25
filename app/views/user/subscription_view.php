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

<?php if($sub['status'] = 'Active'): ?>
    <button type="button" id="payButton" data-plan-id="<?= $sub['plan_id'] ?>">Pay Now</button>
<?php endif; ?>
<button type="button" class="back-btn" id="backButton">Back</button></div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="/test/public/assets/js/user-plan.js"></script>

</body>
</html>