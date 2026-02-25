<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="/test/public/assets/css/admin.css">
<link rel="stylesheet" href="/test/public/assets/css/admin-plans.css">

</head>
<body>

<div class="navbar">
    <div>Admin Dashboard</div>
    <div>
        Welcome, <?= $_SESSION['user_name']; ?> |
        <a href="/test/public/logout">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Subscription Plans</h2>
    <a href="/test/public/admin/plans/add" class="btn btn-create">+ Create Plan</a>
    <br>
    <table>
        <thead>
            <tr>
                <th>Sr. No.</th>
                <th>ID</th>
                <th>Plan Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Status</th>
                <th>Expiry Date</th>
                <th>Actions</th>

            </tr>
        </thead>
        <tbody>
        <?php if(!empty($plans)): ?>
    <?php $number = 1; // Initialize serial number ?>
    <?php foreach($plans as $plan): ?>
        <tr>
            <td><?= $number; ?></td> <!-- Serial number -->
            <td><?= $plan['id']; ?></td>
            <td><?= $plan['name']; ?></td>
            <td><?= $plan['description']; ?></td>
            <td>₹<?= number_format($plan['price'], 2); ?></td>                
            <td><?= $plan['duration']; ?></td>
            <td>
                <span class="status-<?= strtolower($plan['status']); ?>">
                <?= $plan['status']; ?>
                </span>
            </td>
            <td><?= $plan['expiry_date']; ?></td>
            <td>
                <a href="/test/public/admin/plans/view?id=<?= $plan['id']; ?>" class="btn btn-view">View</a>
                <a href="/test/public/admin/plans/edit?id=<?= $plan['id']; ?>" class="btn btn-edit">Edit</a>
                <button class="btn btn-delete delete-btn" data-id="<?= $plan['id']; ?>"> Delete</button>          
            </td>
        </tr>
    <?php $number++; endforeach; ?>
<?php else: ?>
    <tr><td colspan="9">No plans found.</td></tr>
<?php endif; ?>
        </tbody>
    </table>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="/test/public/assets/js/admin.js"></script>

</body>
</html>