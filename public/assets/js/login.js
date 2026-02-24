$(document).ready(function(){
    $("#loginForm").submit(function(e){
    e.preventDefault();

    $.ajax({
        url: "/test/public/login",
        type: "POST",
        data: $(this).serialize(),
        success: function(response){

            if(response === "ADMIN_LOGIN"){

                $(".message").removeClass("error").addClass("success");
                $(".message").html("Admin Login Successful");

                setTimeout(function(){
                    window.location.href = "/test/public/admin/dashboard";
                },1500);

            } 
            else if(response === "USER_LOGIN"){

                $(".message").removeClass("error").addClass("success");
                $(".message").html("Login Successful");

                setTimeout(function(){
                    window.location.href = "/test/public/user/dashboard";
                },1500);

            } 
            else {

                $(".message").removeClass("success").addClass("error");
                $(".message").html(response);
            }
        }
    });
});
});