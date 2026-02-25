<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
// This file expects $subId and $planId variables from UserController->pay()
?>

<link rel="stylesheet" href="/test/public/assets/css/payment.css">

<div class="payment-overlay">
    <div class="payment-form-container">
        <h2>Payment</h2>
        <p>Enter card details for plan ID: <?= htmlspecialchars($planId) ?></p>

        <form id="dummyPaymentForm">
            <input type="hidden" name="sub_id" value="<?= htmlspecialchars($subId) ?>">

            <label>Card Number</label>
            <input type="text" name="card_number" maxlength="12" placeholder="123456789012" required>

            <label>Expiry (MM/YY)</label>
            <input type="text" name="expiry" maxlength="5" placeholder="12/25" required>

            <label>CCV</label>
            <input type="text" name="ccv" maxlength="3" placeholder="123" required>

            <label>OTP sent to your email</label>
            <input type="text" name="otp" maxlength="4" placeholder="Enter OTP" required>

            <button type="submit" class="btn-pay-now">Pay Now</button>
            <button type="button" class="btn-cancel">Cancel</button>

            <div class="payment-message"></div>
        </form>
    </div>
</div>

<script>
$(document).ready(function(){
    // Close overlay
    $('.btn-cancel').click(function(){
        $('.payment-overlay').remove();
    });

    // Submit dummy payment form
    $('#dummyPaymentForm').submit(function(e){
        e.preventDefault();

        let formData = $(this).serialize();

        $.ajax({
            url: '/test/public/user/pay-submit',
            type: 'POST',
            data: formData,
            success: function(response){
                let res = response;
                try { res = JSON.parse(response); } catch(e){}

                if(res.status === 'success'){
                    $('.payment-message').removeClass('error').addClass('success').html("Payment Successful!");
                    setTimeout(function(){ location.reload(); }, 1500);
                } else {
                    $('.payment-message').removeClass('success').addClass('error').html(res.msg || 'Payment failed!');
                }
            },
            error: function(){
                $('.payment-message').removeClass('success').addClass('error').html("AJAX Error!");
            }
        });
    });
});
</script>
</body>
</html>