<?php

include_once '../../../../core/php/session_server.php';
//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$new_date = $date." ".date("H:i:s");

$sql = "UPDATE payments SET amount_received=$received, previous_balance=$amt_due, current_balance=$amt_bal, id_payment_method=$method, receptor_name='$rec_name', date_created='$new_date' WHERE id_payment = $id_payment";

if(mysqli_query($conn, $sql))
    $response["success"] = 1;
else{
    $response["success"] = 0;
    $response["message"] = "An error occurred while updating the information of the payment, please contact your system administrator to fix this issue.";
}


echo json_encode($response);

?>