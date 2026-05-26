<?php 

$ini_path = "../../";
require_once "../../../../core/php/database.php";

$array=json_decode($_POST['info'], true);

foreach($array as $row) {
     $query .= "INSERT INTO `accounts` set `reference_number`  = '".$row['stid']."',`account_name`  = '".$row['name']."',`balance` = 0,`status` = 1,`id_account_type` = 1;"; 
}
if(mysqli_multi_query($conn, $query)) {
   $response["success"] = 1;
} else {
    $response["success"] = 0;
    $response["message"] = "Oops...an error occured while creating your account. Please try again.";
}

$response["message"] =$query;
echo json_encode($response);
?>