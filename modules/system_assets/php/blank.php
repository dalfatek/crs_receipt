<?php

include_once '../../../../core/php/session_server.php';
//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';


$response["success"] = 0;
$response["message"] = "This is an example.";


echo json_encode($response);

?>