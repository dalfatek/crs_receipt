<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/functions.php';
include_once '../../../../core/php/database.php';

$data = array();
$sql="SELECT payments.id_payment, payments.payment_no, payments.id_invoice, payments.amount_received, payment_methods.method, payments.receptor_name, payments.date_created, payments.status, CONCAT(users.f_name, ' ',users.l_name) AS user
FROM payments
INNER JOIN invoices ON invoices.id_invoice = payments.id_invoice
INNER JOIN payment_methods ON payment_methods.id_payment_method = payments.id_payment_method
INNER JOIN users ON users.id_user = payments.id_user
WHERE invoices.id_account = $id
ORDER BY payments.id_payment DESC";
$query = mysqli_query($conn, $sql);

if(mysqli_num_rows($query)>0){
    
    while($row = mysqli_fetch_assoc($query)){
        array_push($data, array("id_p" => $row["id_payment"], "no" => $row["payment_no"], "id_in" => $row["id_invoice"], "amt" => $row["amount_received"], "met" => $row["method"], "rec" => $row["receptor_name"], "date" => getDateTimeShort($row["date_created"]), "by" => $row["user"], "status" => $row["status"] ));
    }
}
$response["data"] = $data;

echo json_encode($response);

?>