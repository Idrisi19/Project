<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
        <link rel="stylesheet" href="/test/public/assets/css/auth.css"></head>
<body>

<div class="register-box">
    <h2>Create Account</h2>

    <form id="registerForm">
        <input type="hidden" name="csrf" value="<?= Csrf::generate(); ?>">

        <div class="form-group">
            <input type="text" name="name" placeholder="Full Name" required>
        </div>

        <div class="form-group">
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="form-group">
            <input type="text" name="mobile" placeholder="Mobile" required>
        </div>

        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit">Register</button>

        <div class="message"></div>
    </form>
    <p style="text-align:center;margin-top:10px;">
        Already have an account?
        <a href="/test/public/login">Login</a>
    </p>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="/test/public/assets/js/auth.js"></script>

</body>
</html>