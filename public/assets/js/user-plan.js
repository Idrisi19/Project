$(document).ready(function() {

    // SUBSCRIBE
    $(document).on('click', '.btn-plan-subscribe', function() {
        let planId = $(this).data('plan-id');
        $.post('/test/public/user/subscribe', { id: planId }, function(response) {
            if (response.trim() === "Subscribed") {
                location.reload();
            } else {
                alert(response);
            }
        }).fail(function() {
            alert("Something went wrong.");
        });
    });

    // CANCEL SUBSCRIPTION
    $(document).on('click', '.btn-subscription-cancel', function() {
        let subId = $(this).data('sub-id');
        if (!confirm("Are you sure you want to cancel this subscription?")) return;

        $.post('/test/public/user/cancelSubscription', { sub_id: subId }, function(response) {
            if (response.trim() === "Cancelled") {
                location.reload();
            } else {
                alert(response);
            }
        }).fail(function() {
            alert("Something went wrong.");
        });
    });

    // VIEW SUBSCRIPTION
    $(document).on('click', '.btn-subscription-view', function() {
        let subId = $(this).data('sub-id');
        $.post('/test/public/user/getSubscriptionDetails', { sub_id: subId }, function(response) {
            $('#modalData').html(response);
            $('#subscriptionModal').fadeIn();
        }).fail(function() {
            alert("Unable to load subscription details.");
        });
    });

    // CLOSE MODAL
    $(document).on('click', '.close', function() {
        $('#subscriptionModal').fadeOut();
    });

    // Close modal when clicking outside content
    $(window).click(function(e) {
        if ($(e.target).is('#subscriptionModal')) {
            $('#subscriptionModal').fadeOut();
        }
    });

});