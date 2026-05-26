<?php

//include_once "functions.php";

//SESSION TIME LIMIT - 30 Minutes
//$SESSION_TIME_LIMIT = 1;
session_start();

if (!isset($_SESSION['user_id_rec'])) {
    $response["success"] = 0;
    $response["session_err"] = 1;
    $response["message"] = "Session expired, please log in again!";
    echo json_encode($response);
    exit;
}

?>