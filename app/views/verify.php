<?php require_once __DIR__ . '/../core/Csrf.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
    <link rel="stylesheet" href="/test/public/assets/css/auth.css">
</head>
<body>

<div class="register-box">
    <h2>Email Verification</h2>

    <form id="verifyForm">
        <input type="hidden" name="csrf" value="<?= Csrf::generate(); ?>">

        <div class="form-group">
            <input type="text" name="otp" placeholder="Enter 6 Digit OTP" required>
        </div>

        <button type="submit">Verify</button>

        <div class="message"></div>
    </form>

    <p style="text-align:center;margin-top:10px;">
        Back to <a href="/test/public/login">Login</a>
    </p>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="/test/public/assets/js/verify.js"></script>

</body>
</html>