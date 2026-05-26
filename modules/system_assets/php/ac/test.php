<?php
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$today = date("Y-m-d");
echo $today;
//$sql = "SELECT id_payment, payment_no FROM payments";
//$query = mysqli_query($conn, $sql);
//
//while($row = mysqli_fetch_assoc($query)){
//    echo "<p>".$row["id_payment"].": ".$row["payment_no"]."</p>";
////    $sqlUpd = "UPDATE payments SET payment_no = ".$row["id_payment"]." WHERE id_payment = ".$row["id_payment"];
////    echo $sqlUpd;
//    mysqli_query($conn, $sqlUpd);
//}

?>