<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="/test/public/assets/css/auth.css">
</head>
<body>

<div class="register-box">
    <h2>Login</h2>

    <form id="loginForm">
        <input type="hidden" name="csrf" value="<?= Csrf::generate(); ?>">

        <div class="form-group">
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <p style="text-align:center;margin-top:10px;">
            <a href="/test/public/forgot-password">Forgot Password?</a>
        </p>

        <button type="submit">Login</button>

        <div class="message"></div>
    </form>

    <p style="text-align:center;margin-top:10px;">
        Don't have an account?
        <a href="/test/public/register">Register</a>
    </p>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="/test/public/assets/js/login.js"></script>

</body>
</html>