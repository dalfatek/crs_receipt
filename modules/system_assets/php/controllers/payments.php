<?php
extract($_POST);
extract($_GET);

switch($opt){
    case 1://LOAD PAYMENTS
        include_once '../data/load_payments.php';
        break;
    case 2://LOAD PAYMENTS DATE
        include_once '../data/load_payments_date.php';
        break;
    case 3://LOAD PAYMENTS DATE
        include_once '../ac/cancel_payment.php';
        break;
    case 4://LOAD PAYMENTS DATE
        include_once '../ac/delete_payment.php';
        break;
}

?>