<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Plan</title>
    <link rel="stylesheet" href="/test/public/assets/css/admin-plans.css">
</head>
<body>

<div class="plan-card">
    <h2><?= htmlspecialchars($plan['name']) ?></h2>
    <p><strong>Description:</strong> <?= htmlspecialchars($plan['description']) ?></p>
    <p><strong>Price:</strong> ₹<?= number_format($plan['price'], 2) ?></p>
    <p><strong>Duration:</strong> <?= htmlspecialchars($plan['duration']) ?></p>
    <p><strong>Status:</strong> <?= htmlspecialchars($plan['status']) ?></p>
    <p><strong>Created At:</strong> <?= htmlspecialchars($plan['created_at']) ?></p>
    <p><strong>Updated At:</strong> <?= htmlspecialchars($plan['updated_at']) ?></p>
    <p><strong>Expiry Date:</strong> <?= $plan['expiry_date'] ?? 'No expiry' ?></p>
<button type="button" class="back-btn" id="backButton">Back</button></div>

</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</html>