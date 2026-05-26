<?php
//LOG FULLY REGISTERED
extract($_POST);
extract($_GET);

switch($opt){
    case 1://LOAD ACCOUNTS
        include_once '../data/get_invoices_latest.php';
        break;
    case 2://LOAD ACCOUNT TYPES
        include_once '../data/get_payments_latest.php';
        break;
    case 3://GET EARNINGS COUNT
        include_once '../data/get_earnings.php';
        break;
}

?>