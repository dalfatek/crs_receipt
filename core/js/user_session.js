var uidtype;

$(document).ready(function(){
    loadSessions();
    $(".logout-btn").click(function(){
        logout();
    });
});

function loadSessions(){
    
    $.post("../core/php/session_client.php", {}, function(jsonResponse){
        
        let sessionData = JSON.parse(jsonResponse);
        
        if(sessionData["logged"] == 1){
            uidtype = sessionData["uidtype"];
            $(".u-name").html(sessionData["uname"]);
            $(".u-email").html(sessionData["uemail"]);
            loadMenu();
        }else{
            
            toast_notification("Session Error!", "Your session has expired, redirecting shortly.", "top-right", 3);
            setTimeout(function(){ 
                window.location.replace("../");
            }, 3000);            
        }
        $(".preloader").fadeOut();
    });
    
}

function logout(){
    alert("das");
    $.post("../php/logout.php", {}, function(){
        toast_notification("Logging Out!", "Redirecting shortly.", "top-right", 3);
        localStorage.login = 0;
            setTimeout(function(){ 
                window.location.replace("../");
            }, 3000); 
    });
}