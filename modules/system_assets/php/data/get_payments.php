<?php

include_once '../../../../core/php/session_server.php';
//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';
include_once '../../../../core/php/functions.php';

$data = array();
$sql = "SELECT payments.*, payment_methods.method, CONCAT(users.f_name,' ',users.m_name,' ',users.l_name) AS user
FROM payments 
INNER JOIN payment_methods ON payment_methods.id_payment_method = payments.id_payment_method
INNER JOIN users ON users.id_user = payments.id_user
WHERE payments.id_invoice = $id
ORDER BY payments.date_created DESC";
$query = mysqli_query($conn, $sql);
while($row = mysqli_fetch_assoc($query)){
    $date_arr = explode(" ",$row["date_created"]);
    array_push($data, array("id" => $row["id_payment"], "no" => $row["payment_no"], "amtr" => $row["amount_received"], "prevb" => $row["previous_balance"], "currb" => $row["current_balance"], "chkno" => $row["check_number"], "method" => $row["method"], "id_method" => $row["id_payment_method"], "by" => $row["user"], "recp" => $row["receptor_name"], "date" => getDateTimeShort($row["date_created"]), "date_o" =>$date_arr[0], "status" => $row["status"]));
}

$response["success"] = 1;
$response["data"] = $data;
//$response["message"] = "This is an example.";


echo json_encode($response);

?>