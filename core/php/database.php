<?php
ini_set('display_errors','Off');
ini_set('error_reporting', E_ALL );
define('WP_DEBUG', false);
define('WP_DEBUG_DISPLAY', false);
$ini_path .= "../../../../../db_core/config_crs_receipt.ini";
$config = parse_ini_file($ini_path, true, INI_SCANNER_RAW);

$response = array();
$conn = mysqli_connect("localhost", $config["database"]["username"], $config["database"]["password"], $config["database"]["db"]);

if (!$conn) {
//    die("Connection failed: " . mysqli_connect_error());
    $response["success"] = 0;
    $response["message"] = "Connection to the server was unsuccesful!";
    echo json_encode($response);
    exit;
}
?>