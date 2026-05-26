<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$password = md5($password);

$sqlCheck = "SELECT * FROM users WHERE email = '$email' AND id_user != $id";
$queryCheck = mysqli_query($conn, $sqlCheck);
if(mysqli_num_rows($queryCheck) == 0){
    $sql = "UPDATE users set f_name= '$f_name', m_name='$m_name', l_name='$l_name', email='$email', id_user_type='$u_type' WHERE id_user = $id";
    if(mysqli_query($conn, $sql))
        $response["success"] = 1;
    else{
        $response["success"] = 0;
        $response["message"] = "An error occurred while editing the information of the user. Please contact your system administrator to fix this issue.";
    }
}else{
    $response["success"] = 0;
    $response["message"] = "This email already exists, please enter a valid email.";
}

echo json_encode($response);

?>