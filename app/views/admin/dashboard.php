<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="/test/public/assets/css/admin.css">
</head>
<body>

<div class="navbar">
    <div>Admin Dashboard</div>
    <div>
        Welcome, <?php echo $_SESSION['user_name']; ?> |
        <a href="/test/public/logout">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Subscription Plans</h2>
    <a href="/test/public/admin/create_plan" class="btn btn-create">+ Create Plan</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Plan Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Duration</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php if(!empty($plans)): ?>
            <?php foreach($plans as $plan): ?>
            <tr>
                <td><?php echo $plan['id']; ?></td>
                <td><?php echo $plan['name']; ?></td>
                <td><?php echo $plan['description']; ?></td>
                <td><?php echo $plan['price']; ?></td>
                <td><?php echo $plan['duration']; ?></td>
                <td><?php echo $plan['status']; ?></td>
                <td>
                    <a href="/test/public/admin/edit_plan?id=<?php echo $plan['id']; ?>" class="btn btn-edit">Edit</a>
                    <a href="/test/public/admin/delete_plan?id=<?php echo $plan['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7">No plans found.</td></tr>
        <?php endif; ?>

    </table>
</div>

</body>
</html>