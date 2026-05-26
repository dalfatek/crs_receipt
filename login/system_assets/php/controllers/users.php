<?php

extract($_POST);

//TEST VARIABLES
//$opt = 1;
//$username = "javier.pech24@gmail.com";
//$password = "JKPP0623";

switch($opt){
    case 1://LOGIN CASE
        include_once '../ac/login.php';
        break;
    case 2://RECOVER CASE
        include_once '../ac/recover.php';
        break;
    case 3://CONFIRM SECURITY CODE CASE
        include_once '../ac/confirmSecurityCode.php';
        break;
    case 4://UPDATE PASSWORD CASE
        include_once '../ac/updatePassword.php';
        break;
}

?>