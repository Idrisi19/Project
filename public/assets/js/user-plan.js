$(document).ready(function() {

    // Subscribe button click
    $(".btn-subscribe").click(function() {
        let planId = $(this).data("plan-id");

        $.ajax({
            url: "/test/public/user/subscribe",
            type: "POST",
            data: { plan_id: planId },
            dataType: "json",
            success: function(response) {
                if (response.status === "created") {
                    alert("Subscription created. OTP sent to your email.");
                    // Replace button with Pay Now
                    $(`.btn-subscribe[data-plan-id=${planId}]`)
                        .removeClass("btn-subscribe")
                        .addClass("btn-pay")
                        .text("Pay Now")
                        .attr("data-sub-id", response.sub_id);
                } else if (response.status === "already") {
                    alert("You already have an active subscription for this plan.");
                } else {
                    alert(response.msg);
                }
            },
            error: function() {
                alert("Failed to create subscription.");
            }
        });
    });

    // Pay Now button click → redirect to payment_form.php
    $(document).on('click', '.btn-pay', function() {
    let subId = $(this).data('sub-id');

    $.ajax({
        url: '/test/public/user/pay',
        method: 'POST',
        data: { sub_id: subId },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'otp_sent') {
                // redirect to payment form page
                window.location.href = '/test/public/user/payment-form?sub_id=' + subId;
            } else {
                alert(response.msg || "OTP sending failed.");
            }
        },
        error: function() {
            alert("Payment request failed.");
        }
    });
});

});