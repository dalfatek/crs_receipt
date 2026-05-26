<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/functions.php';
include_once '../../../../core/php/database.php';

$data = array();
$sql="SELECT invoices.id_invoice, invoices.title, invoices.amount, invoices.balance, invoices.date_created, invoices.status, CONCAT(users.f_name, ' ', users.l_name) AS user, accounts.account_name
FROM invoices
INNER JOIN users ON users.id_user = invoices.id_user
INNER JOIN accounts ON accounts.id_account = invoices.id_account
WHERE invoices.id_account = $id
ORDER BY invoices.id_invoice DESC";
$query = mysqli_query($conn, $sql);

if(mysqli_num_rows($query)>0){
    
    while($row = mysqli_fetch_assoc($query)){
        array_push($data, array("id_in" => $row["id_invoice"], "title" => $row["title"], "amt" => $row["amount"], "bal" => $row["balance"], "date" => getDateTimeShort($row["date_created"]), "by" => $row["user"], "status" => $row["status"], "account" => $row["account_name"] ));
    }
}
$response["data"] = $data;
//$response["res"] = $sql;

echo json_encode($response);

?>