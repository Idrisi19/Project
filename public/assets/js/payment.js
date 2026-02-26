$(document).ready(function(){

    $('.btn-cancel').click(function(){
        window.location.href = "/test/public/user/dashboard";
    });

    // Use correct form ID
    $('#paymentForm').submit(function(e){
        e.preventDefault(); // stop normal form submit

        let formData = $(this).serialize();

        $.ajax({
            url: '/test/public/user/pay-submit',
            type: 'POST',
            data: formData,
            success: function(response){
                let res = response;
                try { res = JSON.parse(response); } catch(e){}

                if(res.status === 'success'){
                    $('.message')
                        .removeClass('error')
                        .addClass('success')
                        .html("Payment Successful!");

                    setTimeout(function(){
                        window.location.href = "/test/public/user/dashboard";
                    }, 1500);

                } else {
                    $('.message')
                        .removeClass('success')
                        .addClass('error')
                        .html(res.msg || 'Payment failed!');
                }
            },
            error: function(){
                $('.message')
                    .removeClass('success')
                    .addClass('error')
                    .html("AJAX Error!");
            }
        });
    });

});