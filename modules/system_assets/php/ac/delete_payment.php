<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$sql = "DELETE FROM payments WHERE id_payment = $id";
if(mysqli_query($conn, $sql))
    $response["success"] = 1;
else{
    $response["success"] = 0;
    $response["message"] = "An error occurred while deleting the payment, please try again.";
}

echo json_encode($response);

?>