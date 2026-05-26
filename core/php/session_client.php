<?php

$response = array();
session_start();

if (isset($_SESSION['user_id_rec']) && !is_null($_SESSION['user_id_rec']))
{
    $response["uid"] = $_SESSION["user_id_rec"];
    $response["uname"] = $_SESSION["user_name_rec"];
    $response["uemail"] = $_SESSION["user_email_rec"];
    $response["uimg"] = $_SESSION["user_img_rec"];
    $response["uidtype"] = $_SESSION["id_user_type_rec"];
    $response["utype"] = $_SESSION["user_type_rec"];
    $response["logged"] = 1;
}else{
//    session_destroy();
    $response["logged"] = 0;
}

echo json_encode($response);


?>