$(document).ready(function(){
        // ============================================================== 
    // Login Hide Loader and Reveal Content
    // ============================================================== 
    $(function () {
//        CHECK FOR SESSIONS FIRST
        $.getJSON("./core/php/session_client.php", {}, function(response){
       
           if(response.logged == 1){
                window.location.replace("modules/index.html");
           }else{
               //IF NO SESSIONS
                if (localStorage.u_name && localStorage.u_pass){
                    //CHECK FOR LOCAL STORAGE "REMEMBER ME"
                    $("#username_txt").val(localStorage.u_name);
//                    $("#password_txt").val(localStorage.u_pass);
                    
                    //IF USER CHECKED "REMEMBER ME" BUT DIDNT LOG OUT THEN LOGIN
                    if(localStorage.login == 1){
                        $("#password_txt").val(localStorage.u_pass);
                        login();
                    }
                    else//IF USER LOGGED OUT BUT CHECKED "REMEMBER ME" THEN DISPLAY LOGIN WITH CREDS
                        $(".preloader").fadeOut();
                }else{
                    //IF NO SESSIONS PRESENT THEN SHOW LOGIN
                    $(".preloader").fadeOut();
                }
           }
       });
    });
    
    // ============================================================== 
    // Login Recover Password 
    // ============================================================== 
    $('#to-recover').on("click", function () {
        $("#loginform").slideUp();
        $("#recoverform").fadeIn();
    });
    
    // ============================================================== 
    // Login Recover Password Back
    // ============================================================== 
    $('#back-recover').on("click", function () {
        $("#loginform").slideDown();
        $("#recoverform").fadeOut();
    });

    // ============================================================== 
    // Open confirm password form
    // ============================================================== 
    $('#recoverBtn').on("click", function () {
        $("#recoverform").slideDown();
        $("#SecCodeForm").fadeOut();
    });
    
    $("#loginform").submit(function(e){
        e.preventDefault();
        login();
    });
    $("#recoverform").submit(function(e){
        e.preventDefault();
        recovery();  
    });
//    $("#SecCodeForm").submit(function(e){
//        e.preventDefault();
//        //recovery();
//    });
});

function login(){
    
    $("#username_txt").attr("readonly", true);
    $("#password_txt").attr("readonly", true);
    $("#login_btn").hide("fast");
    
    var data = $("#loginform").serialize()+"&opt=1";
    
    $.post("./login/system_assets/php/controllers/users.php", data, function(data){
        var response = JSON.parse(data);
        
        $("#username_txt").attr("readonly", false);
        $("#password_txt").attr("readonly", false);
        
        //console.log("Success Value: "+response.success);
        if(response.success == 1){
            toast_notification("Sucess!", "Nice, you will be redirected shortly.", "top-right", 0);
            
            //CHECK FOR REMEMBER ME CHECKBOX
            if($("#checkbox-remember").is(':checked')){
                localStorage.ur_name = $("#username_txt").val();
                localStorage.ur_pass = $("#password_txt").val();
                localStorage.login = 1;
            }
            
            //REDIRECT AFTER 3 seconds
            setTimeout(function(){ 
                window.location.replace("modules/index.html");
                                 
            }, 3000);
            $("#login_btn").show("fast");            
        }else{
            toast_notification("Error!", response.message, "top-right", 3);
            $(".preloader").fadeOut();
            $("#login_btn").show("fast");
        }
        
    });
    
}

function recovery(){
    
    var data=$("#recoverform").serialize()+"&opt=2";
    $.post("./login/system_assets/php/controllers/users.php",data,function(data){
        
        var response=JSON.parse(data);

        if(response.success==1){
            toast_notification("Success!", "Check your e-mail for forwarded instructions", "top-right", 0);
            $('#recoverform').trigger("reset");
            $('#back-recover').click();
        }else{
            toast_notification("Error!", response.message, "top-right", 3);
        }
    });
}
