<?php

$ini_path .= "../../../../../db_core/config_crs.ini";
$config = parse_ini_file($ini_path, true, INI_SCANNER_RAW);

$response = array();
$syn_conn = mysqli_connect("localhost", $config["database"]["username"], $config["database"]["password"], $config["database"]["db"]);

if (!$syn_conn) {
//    die("Connection failed: " . mysqli_connect_error());
    $response["success"] = 0;
    $response["message"] = "Unsuccessful attempt to connect database!";
    echo json_encode($response);
    exit;
}
?>