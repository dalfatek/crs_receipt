<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$sql = "UPDATE users SET status=$status WHERE id_user=$id";
if(mysqli_query($conn, $sql))
    $response["success"] = 1;
else{
    $response["success"] = 0;
    $response["message"] = "An error occured while updating the user status, please try again.";
}

echo json_encode($response);

?>