<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$data = array();

$sql="SELECT * FROM account_type";

$query = mysqli_query($conn, $sql);

if(mysqli_num_rows($query)>0){

    while($row = mysqli_fetch_assoc($query)){
        
        array_push($data, array("id_a_t" => $row["id_account_type"], "account_type" => $row["account_type"]));
    }
    
    $response["success"] = 1;
    $response["data"] = $data;
}else{
    $response["success"] = 0;
    $response["message"] = "Account types could not be loaded. Please contact your system administrator to fix this issue.";
}

echo json_encode($response);

?>