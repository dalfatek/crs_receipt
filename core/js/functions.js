var colors = ["success", "info", "warning", "error"];

$(document).ready(function() {
    //'number' CLASS FOR HANDLING NUMBERS ONLY
  $(document).on("keydown", ".number", function(e){
      var key   = e.keyCode ? e.keyCode : e.which;

        if (!( [8, 9, 13, 27, 46, 110, 190].indexOf(key) !== -1 ||
         (key == 65 && ( e.ctrlKey || e.metaKey  ) ) || 
         (key >= 35 && key <= 40) ||
         (key >= 48 && key <= 57 && !(e.shiftKey || e.altKey)) ||
         (key >= 96 && key <= 105)
       )) e.preventDefault();
  });
})

function toast_notification(heading, text, position, icon){
    //position: top-right
    //icon: 0 success, 1 info, 2 warning, 3 error
    $.toast({
            heading: heading,
            text: text,
            position: position,
            loaderBg:'#ff6849',
            icon: colors[icon],
            hideAfter: 5000, 
            stack: 6
    });
}

function handleError(data){

    var response = JSON.parse(data);

    //IF SESSION EXPIRED, redirect
    if(response.session_err == 1){
        toast_notification("Error!", "Your session has expired, redirecting shortly...", "top-right", 3);
        //REDIRECT AFTER 3 seconds
        setTimeout(function(){ 
            //IF STUDENT
            window.location.replace("../");
        }, 3000);
    }else{
        toast_notification("Error!", response.message, "top-right", 3);
    }

}