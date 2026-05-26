<?php

//INCLUDE DATABASE
include_once '../../../../core/php/session_server.php';
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$err = false;
$err_msg = "";

$starting = 246;

$sql = "SELECT invoices.id_invoice, invoices.title, invoices.description, invoices.amount, invoice_details.id_invoice_detail 
FROM invoices
LEFT JOIN invoice_details ON invoice_details.id_invoice = invoices.id_invoice
WHERE invoice_details.id_invoice_detail IS NULL";
$query = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($query)){
    $id_invoice = $row["id_invoice"];
    $item = $row["title"];
    $desc = $row["description"];
    $amt = $row["amount"];
    $sqlInsert = "INSERT INTO invoice_details (item, description, quantity, price, id_invoice) VALUES('$item', '$desc', 1, $amt, $id_invoice)";
//    if(!mysqli_query($conn, $sqlInsert)){
//        echo "error: $sqlInsert";
//        break;
//    }
    echo $sqlInsert."<br>";
}

?>