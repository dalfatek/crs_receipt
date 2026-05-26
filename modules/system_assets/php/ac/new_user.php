<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$password = md5($password);

$sqlCheck = "SELECT * FROM users WHERE email = '$email'";
$queryCheck = mysqli_query($conn, $sqlCheck);
if(mysqli_num_rows($queryCheck) == 0){
    $sql = "INSERT INTO users (f_name, m_name, l_name, email, password, img, id_user_type) VALUES('$f_name', '$m_name', '$l_name', '$email', '$password', 'default.jpg', $u_type)";
    if(mysqli_query($conn, $sql))
        $response["success"] = 1;
    else{
        $response["success"] = 0;
        $response["message"] = "An error occurred while creating the new user. Please contact your system administrator to fix this issue.";
    }
}else{
    $response["success"] = 0;
    $response["message"] = "This email already exists, please enter a valid email.";
}

echo json_encode($response);

?>