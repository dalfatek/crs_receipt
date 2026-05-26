<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$sql = "UPDATE accounts SET account_name='$account_name', reference_number='$reference_number', id_account_type=$id_account_type WHERE id_account=$id";
if(mysqli_query($conn, $sql))
    $response["success"] = 1;
else{
    $response["success"] = 0;
    $response["message"] = "An error occured while updating the details of the account, please try again.";
}

echo json_encode($response);

?>