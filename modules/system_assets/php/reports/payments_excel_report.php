<?php
//error_reporting(E_ALL);
//ini_set('display_errors', 1);
include_once '../../../../core/php/session_server.php';

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';
include_once '../../../../core/php/functions.php';
require '../../../../core/php/PHPExcel/Classes/PHPExcel.php';

$date1 = $_GET["date1"];
$d1txt = getDateShort($date1);
$date2 = $_GET["date2"];
$d2txt = getDateShort($date2);
$filename = "payments_".$date1."_to_".$date2;
$pay_no = 0;
$sql = "SELECT payments.*, payment_methods.method, CONCAT(users.f_name,' ',users.m_name,' ',users.l_name) AS user, accounts.reference_number
FROM payments
INNER JOIN payment_methods ON payment_methods.id_payment_method = payments.id_payment_method
INNER JOIN users ON users.id_user = payments.id_user
INNER JOIN invoices ON invoices.id_invoice = payments.id_invoice
INNER JOIN accounts ON accounts.id_account = invoices.id_account
WHERE DATE(payments.date_created) BETWEEN '$date1' AND '$date2'
ORDER BY payments.payment_no ASC";
$query = mysqli_query($conn, $sql);
$objPHPExcel = new PHPExcel();
$objPHPExcel->setActiveSheetIndex(0);

$initRow = 1;

$objPHPExcel->getActiveSheet()->SetCellValue("A$initRow", "Payment #");
$objPHPExcel->getActiveSheet()->SetCellValue("B$initRow", "Invoice #");
$objPHPExcel->getActiveSheet()->SetCellValue("C$initRow", "Date");
$objPHPExcel->getActiveSheet()->SetCellValue("D$initRow", "Receptor");
$objPHPExcel->getActiveSheet()->SetCellValue("E$initRow", "Cashier");
$objPHPExcel->getActiveSheet()->SetCellValue("F$initRow", "Method");
$objPHPExcel->getActiveSheet()->SetCellValue("G$initRow", "Amount");
$objPHPExcel->getActiveSheet()->SetCellValue("H$initRow", "Status");

$initRow = 2;
while($row = mysqli_fetch_assoc($query)){
    $objPHPExcel->getActiveSheet()->SetCellValue("A$initRow", $row["payment_no"]);
    $objPHPExcel->getActiveSheet()->SetCellValue("B$initRow", $row["id_invoice"]);
    $objPHPExcel->getActiveSheet()->SetCellValue("C$initRow", getDateTimeShort($row["date_created"]));
    $objPHPExcel->getActiveSheet()->SetCellValue("D$initRow", $row["receptor_name"]);
    $objPHPExcel->getActiveSheet()->SetCellValue("E$initRow", $row["user"]);
    $objPHPExcel->getActiveSheet()->SetCellValue("F$initRow", $row["method"]);
    $objPHPExcel->getActiveSheet()->SetCellValue("G$initRow", "$".$row["amount_received"]);
    if($row["status"] == 1)
        $objPHPExcel->getActiveSheet()->SetCellValue("H$initRow", "ACTIVE");
    else
        $objPHPExcel->getActiveSheet()->SetCellValue("H$initRow", "CANCELED");
    $initRow++;
}

$objPHPExcel->getActiveSheet()->getColumnDimension("A")->setWidth(10);
$objPHPExcel->getActiveSheet()->getColumnDimension("B")->setWidth(10);
$objPHPExcel->getActiveSheet()->getColumnDimension("C")->setWidth(18);
$objPHPExcel->getActiveSheet()->getColumnDimension("D")->setWidth(25);
$objPHPExcel->getActiveSheet()->getColumnDimension("E")->setWidth(18);
$objPHPExcel->getActiveSheet()->getColumnDimension("F")->setWidth(10);
$objPHPExcel->getActiveSheet()->getColumnDimension("G")->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension("H")->setWidth(9);

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment/filename='".$filename."'");
header("Cache-Control: max-age=0"); 

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
?>