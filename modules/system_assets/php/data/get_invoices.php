<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
//error_reporting(E_ALL);
//ini_set('display_errors', 1);
//INCLUDE DATABASE
include_once '../../../../core/php/session_server.php';
$ini_path = "../../";
include_once '../../../../core/php/database.php';
include_once '../../../../core/php/functions.php';

mysqli_set_charset($conn,"utf8");

$data = array();
$sql = "SELECT invoices.id_invoice, invoices.title, invoices.description, invoices.amount, invoices.balance, invoices.date_created, invoices.status, accounts.account_name, CONCAT(users.f_name,' ', users.m_name, ' ', users.l_name) AS user_name
FROM invoices
INNER JOIN accounts ON accounts.id_account = invoices.id_account
INNER JOIN users ON users.id_user = invoices.id_user
ORDER BY invoices.date_created DESC LIMIT 500";

$query = mysqli_query($conn, $sql);
while($row = mysqli_fetch_assoc($query)){
    array_push($data, array("id" => $row["id_invoice"], "title" => $row["title"], "desc" => $row["description"], "amt" => $row["amount"], "bal" => $row["balance"], "date" => getDateTimeShort($row["date_created"]), "status" => $row["status"], "acc" => $row["account_name"], "user" => $row["user_name"]));
}

$response["data"] = $data;

$response["success"] = 0;
$response["message"] = "This is an example.";


echo json_encode($response);

?>