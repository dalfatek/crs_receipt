<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$data = array();
$custCounter=0;
$stCounter=0;
$totCounter=0;
$venCounter=0;
//CHECK IF THERE IS ALREADY INFORMATION INSERTED
$sql = "SELECT ac.id_account, ac.account_name, ac.reference_number, ac.balance, ac.status, accT.account_type, accT.id_account_type FROM accounts ac INNER JOIN account_type accT ON accT.id_account_type = ac.id_account_type WHERE ac.status = 1 ORDER BY ac.date_created ASC";

mysqli_set_charset($conn,"utf8");

$query = mysqli_query($conn, $sql);

if(mysqli_num_rows($query)>0){

    while($row = mysqli_fetch_assoc($query)){
        array_push($data, array("id_acc" => $row["id_account"], "acc_name" => $row["account_name"], "ref_num" => $row["reference_number"], "balance" => $row["balance"], "status" => $row["status"], "acc_type" => $row["account_type"], "id_acc_type" => $row["id_account_type"]));
        
        if($row["account_type"]=="Student"){$stCounter++;}
        if($row["account_type"]=="Customer"){$custCounter++;}
        if($row["account_type"]=="Vendor"){$venCounter++;}
        $totCounter++;
    }
    
    $response["success"] = 1;
    $response["data"] = $data;
    $response["totcount"] = $totCounter;
    $response["stcount"] = $stCounter;
    $response["cuscount"] = $custCounter;
    $response["vencount"] = $venCounter;
}else{
    $response["success"] = 0;
    $response["message"] = "Students users could not be loaded, please contact your system administrator to fix this issue.";
}

echo json_encode($response);

?>