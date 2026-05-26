<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$data = array();
$sql="SELECT users.*, user_type.user_type
FROM users
INNER JOIN user_type ON user_type.id_user_type = users.id_user_type";
$query = mysqli_query($conn, $sql);

if(mysqli_num_rows($query)>0){
    
    while($row = mysqli_fetch_assoc($query)){
        array_push($data, array("id_u" => $row["id_user"], "fn_u" => $row["f_name"], "mn_u" => $row["m_name"], "ln_u" => $row["l_name"], "email_u" => $row["email"], "img_u" => $row["img"], "idtype_u" => $row["id_user_type"], "type_u" => $row["user_type"], "status_u" => $row["status"] ));
    }
    
    $response["success"] = 1;
    $response["data"] = $data;
}else{
    $response["success"] = 0;
    $response["message"] = "Users could not be loaded. Please contact your system administrator to fix this issue.";
}

echo json_encode($response);

?>