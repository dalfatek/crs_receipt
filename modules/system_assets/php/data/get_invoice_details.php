<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$data = array();
$sql="SELECT * FROM invoice_details WHERE id_invoice = $id";
$query = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($query)){
    array_push($data, array("id" => $row["id_invoice_detail"], "item" => $row["item"], "desc" => $row["description"], "qty" => $row["quantity"], "price" => $row["price"], "id_inv" => $id ));
}
    
$response["data"] = $data;

echo json_encode($response);

?>