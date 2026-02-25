<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Plans</title>
    <link rel="stylesheet" href="/test/public/assets/css/admin-plans.css">
</head>
<body>
    <h2>Edit Subscription Plan</h2>

<form id="editPlanForm">
    <div>
        <label>Plan Name</label><br>
        <input type="text" name="name" value="<?= $plan['name'] ?>" required>
    </div>
    <div>
        <label>Description</label><br>
        <textarea name="description"><?= $plan['description'] ?></textarea>
    </div>
    <div>
        <label>Price</label><br>
        <input type="number" step="0.01" name="price" value="<?= $plan['price'] ?>" required>
    </div>
    <div>
        <label>Duration</label><br>
        <select name="duration" required>
            <option value="Monthly" <?= $plan['duration']=='Monthly'?'selected':'' ?>>Monthly</option>
            <option value="Yearly" <?= $plan['duration']=='Yearly'?'selected':'' ?>>Yearly</option>
        </select>
    </div>
    <div>
    <label>Expiry Date</label><br>
        <input type="date" name="expiry_date" value="<?= $plan['expiry_date'] ?>" required>
    </div>
    <div>
        <label>Status</label><br>
        <select name="status" required>
            <option value="Active" <?= $plan['status']=='Active'?'selected':'' ?>>Active</option>
            <option value="Inactive" <?= $plan['status']=='Inactive'?'selected':'' ?>>Inactive</option>
        </select>
    </div>
    <div>
        <button type="submit">Update Plan</button>
    </div>
</form>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="/test/public/assets/js/admin.js"></script>

</body>
</html>