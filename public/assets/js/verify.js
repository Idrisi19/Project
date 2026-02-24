$(document).ready(function(){
    $("#verifyForm").submit(function(e){
    e.preventDefault();

    $.ajax({
        url: "/test/public/verify",
        type: "POST",
        data: $(this).serialize(),
        success: function(response){

            if(response === "VERIFIED"){
                $(".message").removeClass("error").addClass("success");
                $(".message").html("Account Verified Successfully");

                setTimeout(function(){
                    window.location.href = "/test/public/login";
                },1500);

            } else {
                $(".message").removeClass("success").addClass("error");
                $(".message").html(response);
            }
        }
    });
});
});