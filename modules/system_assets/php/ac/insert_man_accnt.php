<?php 

$ini_path = "../../";
require_once "../../../../core/php/database.php";
//$ref_number = 0;
$sql = "INSERT INTO accounts(account_name, reference_number, balance, status, id_account_type) VALUES('$account_name', '$reference_number', '$balance', 1, $id_account_type)";

if(mysqli_query($conn, $sql)){
    $response["success"] = 1;
    
}else{
    $response["success"] = 0;
    $response["message"] = "Oops...an error occured while creating your account. Please try again.";
}

echo json_encode($response);
?>