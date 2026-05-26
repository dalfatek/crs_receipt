<?php

include_once '../../../../core/php/session_server.php';
//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$sql = "UPDATE invoices SET status = 0, balance = 0.00 WHERE id_invoice = $id";
if(mysqli_query($conn, $sql)){
    $sql2 = "UPDATE payments SET status = 0 WHERE id_invoice = $id";
    if(mysqli_query($conn, $sql2))
        $response["success"] = 1;
    else{
        $response["success"] = 0;
        $response["message"] = "An error occurred while canceling the registered payments of the invoice. Please contact your system administrator to fix this issue.";
    }
}else{
    $response["success"] = 0;
    $response["message"] = "An error occurred while canceling the invoice. Please contact your system administrator to fix this issue.";
}



echo json_encode($response);

?>