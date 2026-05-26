<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$data = array();

mysqli_set_charset($conn,"utf8");

$sql = "SELECT accounts.*, account_type.account_type FROM accounts 
INNER JOIN account_type ON account_type.id_account_type = accounts.id_account_type
WHERE (accounts.account_name LIKE '%".$query."%' OR accounts.reference_number LIKE '%".$query."%')  AND accounts.status=1";
$query = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($query)){
    array_push($data, array("id"=>$row["id_account"], "name"=>$row["account_name"], "ref_num"=>$row["reference_number"], "balance"=>$row["balance"], "acc_type"=>$row["account_type"]));
}

echo json_encode($data);

?>