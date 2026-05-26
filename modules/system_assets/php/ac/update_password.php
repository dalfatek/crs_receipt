<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$password = md5($password);

$sql = "UPDATE users SET password = '$password' WHERE id_user = $id_user";
if(mysqli_query($conn, $sql))
    $response["success"] = 1;
else{
    $response["success"] = 0;
    $response["message"] = "An error occurred while updating the password of the user. Please contact your system administrator to fix this issue.";
}


echo json_encode($response);

?>