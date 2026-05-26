<?php

include_once '../../../../core/php/session_server.php';
//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';
include_once '../../../../core/php/functions.php';

$today = date("Y-m-d");
//$today = "2020-02-19";
$data = array();

$sql="SELECT payments.id_payment, payments.payment_no, payments.amount_received, payments.check_number, payments.receptor_name, payments.date_created, payments.status, CONCAT(users.f_name, ' ', users.l_name)AS user, payment_methods.id_payment_method, payment_methods.method
FROM payments
INNER JOIN payment_methods ON payment_methods.id_payment_method = payments.id_payment_method
INNER JOIN users ON users.id_user =  payments.id_user
WHERE date(payments.date_created) = '$today'";
$query = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($query)){
    array_push($data, array("id_p" => $row["id_payment"], "no" => $row["payment_no"], "amt_r" => $row["amount_received"], "chk_no" => $row["check_number"], "rec_n" => $row["receptor_name"], "date" => getDateTimeShort($row["date_created"]), "date_o" => $row["date_created"], "status" => $row["status"], "user" => $row["user"], "id_met" => $row["id_payment_method"], "method" => $row["method"]));
}
    
$response["success"] = 0;
$response["data"] = $data;
$response["sql"] = $sql;

echo json_encode($response);

?>