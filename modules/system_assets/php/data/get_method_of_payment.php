<?php

include_once '../../../../core/php/session_server.php';
//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$data = array();
$sql = "SELECT * FROM payment_methods ORDER BY method ASC";
$query = mysqli_query($conn, $sql);
while($row = mysqli_fetch_assoc($query)){
    array_push($data, array("id"=>$row["id_payment_method"], "method" => $row["method"]));
}

$response["data"] = $data;
//$response["message"] = "This is an example.";


echo json_encode($response);

?>