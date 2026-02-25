<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/test/public/assets/css/password.css">

    <title>Reset Password</title>
</head>
<body>
    <div class="form-box">
        <h2>Reset Password</h2>
        <form method="POST" action="/test/public/reset-password">
            <input type="hidden" name="csrf" value="<?= Csrf::generate(); ?>">

            <div class="form-group">
                <input type="text" name="otp" placeholder="Enter OTP" required>
            </div>

            <div class="form-group">
                <input type="password" name="password" placeholder="New Password" required>
            </div>

            <button type="submit">Reset Password</button>
        </form>
    </div>
</body>
</html>