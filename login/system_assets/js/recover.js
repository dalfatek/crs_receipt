$(document).ready(function(){
    
//    localStorage.removeItem("u_name");
//    localStorage.removeItem("u_pass");
//    localStorage.login = 0;
//    alert("hello");
//    checkSession();
//    "use strict";

    // ============================================================== 
    // Open confirm password form
    // ============================================================== 
    $('#recoverBtn').on("click", function () {
       
    });
    $('#recoverform').submit(function(e){
        e.preventDefault();
        updatePassword();
    });
    $("#SecCodeForm").submit(function(e){
        e.preventDefault();
        checkSecurityCode();
    });
});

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
function checkSecurityCode(){
   var data = $("#SecCodeForm").serialize()+"&opt=3";
    $.post("./system_assets/php/controllers/users.php",data,function(data){
        var response=JSON.parse(data);
        if(response.success==1){
                $("#recoverform").fadeIn();
                $("#SecCodeForm").slideUp();
                $("#hiddenUsername").val(response.User);
                $("#hiddencode").val(response.Code);
        }
        else{
            toast_notification("Error!", response.message, "top-right", 3);
        }
    });
}
function updatePassword(){
    var data = $("#recoverform").serialize()+"&opt=4";
    $.post("./system_assets/php/controllers/users.php",data,function(data){
        var response=JSON.parse(data);
        if(response.success==1){
               
            window.location.replace( "../");
        }
        else{
            toast_notification("Error!", response.message, "top-right", 3);
        }
    });
}