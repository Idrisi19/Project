
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Create Subscription Plan</h2>

<form method="POST" action="/test/public/admin/store-plan">
    <input type="text" name="plan_name" placeholder="Plan Name" required><br><br>

    <textarea name="description" placeholder="Description"></textarea><br><br>

    <input type="number" step="0.01" name="price" placeholder="Price" required><br><br>

    <select name="duration">
        <option value="monthly">Monthly</option>
        <option value="yearly">Yearly</option>
    </select><br><br>

    <select name="status">
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
    </select><br><br>

    <button type="submit">Create Plan</button>
</form>

<hr>

<h2>All Plans</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Price</th>
    <th>Duration</th>
    <th>Status</th>
</tr>

<?php foreach($plans as $plan): ?>
<tr>
    <td><?= $plan['plan_name'] ?></td>
    <td><?= $plan['price'] ?></td>
    <td><?= $plan['duration'] ?></td>
    <td><?= $plan['status'] ?></td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
