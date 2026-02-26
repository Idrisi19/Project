<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="/test/public/assets/css/payment.css">

    <title>Payment</title>
</head>
<body>
<div class="payment-box">
    <h2>Secure Payment</h2>

    <form id="paymentForm">
        <input type="hidden" name="sub_id" value="<?= $subId ?>">

        <div class="form-group">
            <label>Card Number</label>
            <input type="text" name="card_number" placeholder="1234 5678 9012" maxlength="12" required>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Expiry (MM/YY)</label>
                <input type="text" name="expiry" placeholder="12/25" maxlength="5" required>
            </div>
            <div class="form-group">
                <label>CCV</label>
                <input type="text" name="ccv" placeholder="123" maxlength="3" required>
            </div>
        </div>

        <div class="form-group">
            <label>OTP sent to your email</label>
            <input type="text" name="otp" placeholder="Enter OTP" maxlength="4" required>
        </div>

        <button type="submit">Pay Now</button>
        <button type="button" class="btn-cancel" onclick="window.location.href='/test/public/user/dashboard';">Cancel</button>

        <div class="message"></div>
    </form>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="/test/public/assets/js/payment.js"></script>
</body>
</html>