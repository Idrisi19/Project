<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/test/public/assets/css/password.css">

    <title>Forgot Password</title>
</head>
    <body>
    <div class="form-box">
        <h2>Forgot Password</h2>
        <form method="POST" action="/test/public/forgot-password">
            <input type="hidden" name="csrf" value="<?= Csrf::generate(); ?>">

            <div class="form-group">
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <button type="submit">Send OTP</button>
        </form>
    </div>
</body>
</html>