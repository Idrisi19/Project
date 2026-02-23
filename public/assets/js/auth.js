
$(document).ready(function(){
    $("#registerForm").submit(function(e) {
    e.preventDefault();

    $.ajax({
        url: "/test/public/register",
        type: "POST",
        data: $(this).serialize(),
        success: function(response) {

    if(response === "OTP_SENT") {
        window.location.href = "/test/public/verify";
    } else {
        $(".message").html(response);
    }
    }
    });
});
});