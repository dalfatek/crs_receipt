<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
//INCLUDE DATABASE
include_once '../../../../core/php/session_server.php';
$ini_path = "../../";
include_once '../../../../core/php/database.php';
include_once '../../../../core/php/functions.php';

mysqli_set_charset($conn,"utf8");

$currentMonth = date("Y-m");
$lastM1 = date("Y-m", strtotime("-1 month"));
//$test = date("Y-m-d", strtotime("-1 month"));
$lastM2 = date("Y-m", strtotime("-2 month"));
$lastM3 = date("Y-m", strtotime("-3 month"));
$lastM4 = date("Y-m", strtotime("-4 month"));
$lastM5 = date("Y-m", strtotime("-5 month"));
$lastM6 = date("Y-m", strtotime("-6 month"));
$lastM7 = date("Y-m", strtotime("-7 month"));
$lastM8 = date("Y-m", strtotime("-8 month"));
$lastM9 = date("Y-m", strtotime("-9 month"));
$lastM10 = date("Y-m", strtotime("-10 month"));
$lastM11 = date("Y-m", strtotime("-11 month"));

$data = array();

$sqlCurrent = "SELECT SUM(amount_received) AS AMT 
FROM payments
WHERE date_created BETWEEN date('$currentMonth-1') AND date('$currentMonth-31')";

$sqlLM1 = "SELECT SUM(amount_received) AS AMT 
FROM payments
WHERE date_created BETWEEN date('$lastM1-1') AND date('$lastM1-29')";

$sqlLM2 = "SELECT SUM(amount_received) AS AMT 
FROM payments
WHERE date_created BETWEEN date('$lastM2-1') AND date('$lastM2-31')";

$sqlLM3 = "SELECT SUM(amount_received) AS AMT 
FROM payments
WHERE date_created BETWEEN date('$lastM3-1') AND date('$lastM3-31')";

$sqlLM4 = "SELECT SUM(amount_received) AS AMT 
FROM payments
WHERE date_created BETWEEN date('$lastM4-1') AND date('$lastM4-31')";

$sqlLM5 = "SELECT SUM(amount_received) AS AMT 
FROM payments
WHERE date_created BETWEEN date('$lastM5-1') AND date('$lastM5-31')";

$sqlLM6 = "SELECT SUM(amount_received) AS AMT 
FROM payments
WHERE date_created BETWEEN date('$lastM6-1') AND date('$lastM6-31')";

$sqlLM7 = "SELECT SUM(amount_received) AS AMT 
FROM payments
WHERE date_created BETWEEN date('$lastM7-1') AND date('$lastM7-31')";

$sqlLM8 = "SELECT SUM(amount_received) AS AMT 
FROM payments
WHERE date_created BETWEEN date('$lastM8-1') AND date('$lastM8-31')";

$sqlLM9 = "SELECT SUM(amount_received) AS AMT 
FROM payments
WHERE date_created BETWEEN date('$lastM9-1') AND date('$lastM9-31')";

$sqlLM10 = "SELECT SUM(amount_received) AS AMT 
FROM payments
WHERE date_created BETWEEN date('$lastM10-1') AND date('$lastM10-31')";

$sqlLM11 = "SELECT SUM(amount_received) AS AMT 
FROM payments
WHERE date_created BETWEEN date('$lastM11-1') AND date('$lastM11-31')";

$queryCurrent = mysqli_query($conn, $sqlCurrent);
$queryLM1 = mysqli_query($conn, $sqlLM1);
$queryLM2 = mysqli_query($conn, $sqlLM2);
$queryLM3 = mysqli_query($conn, $sqlLM3);
$queryLM4 = mysqli_query($conn, $sqlLM4);
$queryLM5 = mysqli_query($conn, $sqlLM5);
$queryLM6 = mysqli_query($conn, $sqlLM6);
$queryLM7 = mysqli_query($conn, $sqlLM7);
$queryLM8 = mysqli_query($conn, $sqlLM8);
$queryLM9 = mysqli_query($conn, $sqlLM9);
$queryLM10 = mysqli_query($conn, $sqlLM10);
$queryLM11 = mysqli_query($conn, $sqlLM11);

$rowCurr = mysqli_fetch_assoc($queryCurrent);
$rowLM1 = mysqli_fetch_assoc($queryLM1);
$rowLM2 = mysqli_fetch_assoc($queryLM2);
$rowLM3 = mysqli_fetch_assoc($queryLM3);
$rowLM4 = mysqli_fetch_assoc($queryLM4);
$rowLM5 = mysqli_fetch_assoc($queryLM5);
$rowLM6 = mysqli_fetch_assoc($queryLM6);
$rowLM7 = mysqli_fetch_assoc($queryLM7);
$rowLM8 = mysqli_fetch_assoc($queryLM8);
$rowLM9 = mysqli_fetch_assoc($queryLM9);
$rowLM10 = mysqli_fetch_assoc($queryLM10);
$rowLM11 = mysqli_fetch_assoc($queryLM11);

$response["cmonth"] = number_format((float)$rowCurr["AMT"], 2, '.', ',');
$response["lm1"] = number_format((float)$rowLM1["AMT"], 2, '.', ',');
$response["lm2"] = number_format((float)$rowLM2["AMT"], 2, '.', ',');
$response["lm3"] = number_format((float)$rowLM3["AMT"], 2, '.', ',');
$response["lm4"] = number_format((float)$rowLM4["AMT"], 2, '.', ',');
$response["lm5"] = number_format((float)$rowLM5["AMT"], 2, '.', ',');
$response["lm6"] = number_format((float)$rowLM6["AMT"], 2, '.', ',');
$response["lm7"] = number_format((float)$rowLM7["AMT"], 2, '.', ',');
$response["lm8"] = number_format((float)$rowLM8["AMT"], 2, '.', ',');
$response["lm9"] = number_format((float)$rowLM9["AMT"], 2, '.', ',');
$response["lm10"] = number_format((float)$rowLM10["AMT"], 2, '.', ',');
$response["lm11"] = number_format((float)$rowLM11["AMT"], 2, '.', ',');
//$response["sql"] = $test;

echo json_encode($response);

?>