<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Plans</title>
    <link rel="stylesheet" href="/test/public/assets/css/admin-plans.css">
</head>
<body>
    <h2>Add New Subscription Plan</h2>

<form id="createPlanForm">
    <div>
        <label>Plan Name</label><br>
        <input type="text" name="name" value="" required>
    </div>
    <div>
        <label>Description</label><br>
        <textarea name="description"></textarea>
    </div>
    <div>
        <label>Price</label><br>
        <input type="number" step="0.01" name="price" required>
    </div>
    <div>
        <label>Duration</label><br>
        <select name="duration" required>
            <option value="Monthly">Monthly</option>
            <option value="Yearly">Yearly</option>
        </select>
    </div>
    <div>
        <label>Expiry Date</label><br>
        <input type="date" name="expiry_date" required>
    </div>
    <div>
        <label>Status</label><br>
        <select name="status" required>
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
        </select>
    </div>
    <div>
        <button type="submit">Add Plan</button>
    </div>
</form>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="/test/public/assets/js/admin.js"></script>

</body>
</html>