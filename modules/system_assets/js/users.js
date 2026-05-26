let url = "./system_assets/php/controllers/users.php";
$(document).ready(function(){
    loadUsers();
    loadUserType();
    
    $("#btn_show_reset_password").click(function(){
        let input = $("#reset_password").attr("type");
        if(input == "password")
            $("#reset_password").attr("type", "text");
        else
            $("#reset_password").attr("type", "password");
    });
    
    $("#btn_show_reset_confirm").click(function(){
        let input = $("#reset_confirm_password").attr("type");
        if(input == "password")
            $("#reset_confirm_password").attr("type", "text");
        else
            $("#reset_confirm_password").attr("type", "password");
    });
    
    //CLICK LISTENERS
    $(document).on("click", ".btn-status", function(){
        updateUserStatus($(this).attr("data-id"), $(this).attr("data-status"))
    });
    
    $(document).on("click", ".btn-edit", function(){
        $("#edit_user_fname").val($(this).attr("data-fname"));
        $("#edit_user_mname").val($(this).attr("data-mname"));
        $("#edit_user_lname").val($(this).attr("data-lname"));
        $("#edit_user_type").val($(this).attr("data-type"));
        $("#edit_user_email").val($(this).attr("data-email"));
        $("#edit_id_user").val($(this).attr("data-id"));
//        updateUserStatus($(this).attr("data-id"), $(this).attr("data-status"));
        $("#edit_user_modal").modal("show");
    });
    
    $(document).on("click", ".btn-password", function(){
        $("#id_user_reset").val($(this).attr("data-id"));
//        updateUserStatus($(this).attr("data-id"), $(this).attr("data-status"));
        $("#reset_password_modal").modal("show");
    });
    
    //FORM SUBMITS;
    $("#frm_new_user").submit(function(e){
        e.preventDefault();
        newUser();
    });
    
    $("#frm_edit_user").submit(function(e){
        e.preventDefault();
        editUser();
    });
    
    $("#frm_reset_password").submit(function(e){
        e.preventDefault();
        updatePassword();
    });
    
});

function loadUsers(){
    
    $.get(url, {opt: 1}, function(jsonResponse){
        
        let serverResponse = JSON.parse(jsonResponse);
        
        if(serverResponse["success"] == 1){
            
            let users = serverResponse["data"];
            let html = '<div class="table-responsive">';
            html += '<table class="table table-hover">';
            html += '<thead>';
            html += '<tr>';
            html += '<th class="text-center">User</th>';
            html += '<th>Name</th>';
            html += '<th>Email</th>';
            html += '<th>Type</th>';
            html += '<th>Status</th>';
            html += '<th>Options</th>';
            html += '</tr>';
            html += '</thead>';
            html += '<tbody>';
                                    
            users.forEach(function(item, index){
                
                html += '<tr>';
                html += '<td align="center"><div class="user-img"><img class="img-circle" src="../core/images/'+item.img_u+'" width="45" alt="'+item.fn_u+'"/></div></td>';
                html += '<td>'+item.fn_u+' '+item.mn_u+' '+item.ln_u+'</td>';
                html += '<td>'+item.email_u+'</td>';
                html += '<td>'+item.type_u+'</td>';
                if(item.status_u == 1)
                    html += '<td>Active</td>';
                else
                    html += '<td>Inactive</td>';
                html += '<td>';
                if(item.idtype_u != 1){
                    html += '<div class="btn-group" role="group">';

                    if(item.status_u == 1)
                        html += '<button class="btn btn-outline-danger btn-sm btn-status" data-id="'+item.id_u+'" data-status="0"><i class="fas fa-power-off" title="Deactivate User"></i></button>';
                    else
                        html += '<button class="btn btn-outline-info btn-sm btn-status" data-id="'+item.id_u+'" data-status="1"><i class="fas fa-power-off" title="Activate User"></i></button>';
                    html += '<button class="btn btn-secondary btn-sm btn-edit" data-id="'+item.id_u+'" data-fname="'+item.fn_u+'" data-mname="'+item.mn_u+'" data-lname="'+item.ln_u+'" data-email="'+item.email_u+'" data-type="'+item.idtype_u+'"><i class="fas fa-edit"></i></button>';
                    html += '<button class="btn btn-secondary btn-sm btn-password" data-id="'+item.id_u+'"><i class="fas fa-key"></i></button>';
    //                html += '<button class="btn btn-outline-danger btn-sm" data-id="'+item.id_u+'"><i class="fas fa-trash"></i></button>';
                    html += '</div>';
                }
                html += '</td>';
                html += '</tr>';
                
            });
                        
            html += '</tbody>';
            html += '</table>';
            html += '</div>';
            
            $("#users_content").html(html);
            showData();
            
        }else{
            handleError(jsonResponse);
        }
    });
}

function loadUserType(){
    $.post(url, {opt: 2}, function(jsonResponse){
        let serverResponse = JSON.parse(jsonResponse);
        if(serverResponse["success"] == 1){
            let uTypeData = serverResponse["data"];
            let html = "<option selected disabled>Select User Type</option>";
            uTypeData.forEach(function(uType, index){
                html += "<option value='"+uType.id_u+"'>"+uType.u_type+"</option>";
            });
            $("#user_type").html(html);
            $("#edit_user_type").html(html);
        }else{
            handleError(jsonResponse);
        }
    });
}

function updateUserStatus(id, status){
    showLoading();
    $.post(url, {opt: 3, id: id, status: status}, function(jsonResponse){
        let serverResponse = JSON.parse(jsonResponse);
        if(serverResponse["success"] == 1){
            loadUsers();
        }else{
            handleError(jsonResponse);
            showData();
        }
    });
}

function newUser(){
    if(validateNewUser()){
        toast_notification("Action!", "Attempting to create new user, please wait.", "top-right", 1);
        showLoading();
        let postData = $("#frm_new_user").serialize()+"&opt=4";
        $.post(url, postData, function(jsonResponse){

            let serverResponse = JSON.parse(jsonResponse);
            if(serverResponse["success"] == 1){
                toast_notification("Success!", "New user created succesfully!", "top-right", 0);
                $("#new_user_modal").modal("hide");
                loadUsers();
            }else{
                handleError(jsonResponse);
                showData();
            }

        });
    }
    
}

function validateNewUser(){
    
    if($("#user_password").val() != $("#confirm_password").val()){
        toast_notification("Error!", "Password mismatch! Verify that the passwords coincide and try again", "top-right", 3);
        return false;
    }
    return true;
    
}

function updatePassword(){
    if($("#reset_password").val() != $("#reset_confirm_password").val()){
        toast_notification("Error!", "Password mismatch! Verify that the passwords coincide and try again", "top-right", 3);
        return;
    }
    
    toast_notification("Action!", "Attempting to update user password, please wait.", "top-right", 1);
    let postData = $("#frm_reset_password").serialize()+"&opt=5";
    $.post(url, postData, function(jsonResponse){
        let serverResponse = JSON.parse(jsonResponse);
        if(serverResponse["success"] == 1){
            toast_notification("Success!", "Password updated successfully!", "top-right", 0);
            $("#reset_password_modal").modal("hide");
        }else{
            handleError(jsonResponse);
        }
    });
}

function showLoading(){
    $("#loading_div").slideDown("fast");
    $("#users_content").slideUp("fast");
}

function showData(){
    $("#loading_div").slideUp("fast", function(){
        $("#users_content").slideDown("fast");
    });
}

function editUser(){
    toast_notification("Action!", "Attempting to edit the user's information, please wait.", "top-right", 1);
    showLoading();
    let postData = $("#frm_edit_user").serialize()+"&opt=6";
    $.post(url, postData, function(jsonResponse){

        let serverResponse = JSON.parse(jsonResponse);
        if(serverResponse["success"] == 1){
            toast_notification("Success!", "User information edited succesfully!", "top-right", 0);
            $("#edit_user_modal").modal("hide");
            loadUsers();
        }else{
            handleError(jsonResponse);
            showData();
        }

    });
}