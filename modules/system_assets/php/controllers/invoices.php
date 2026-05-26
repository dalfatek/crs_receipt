<?php
extract($_POST);
extract($_GET);

switch($opt){
    case 1://LOAD ACCOUNTS
        include_once '../data/typeahead_accounts.php';
        break;
    case 2://CREATE INVOICE
        include_once '../ac/new_invoice.php';
        break;
    case 3://LOAD INVOICE
        include_once '../data/get_invoices.php';
        break;
    case 4://LOAD PAYMENTS
        include_once '../data/get_payments.php';
        break;
    case 5://LOAD METHOD OF PAYMENTS
        include_once '../data/get_method_of_payment.php';
        break;
    case 6://NEW PAYMENT
        include_once '../ac/new_payment.php';
        break;
    case 7://CANCEL INVOICE
        include_once '../ac/cancel_invoice.php';
        break;
    case 8://CANCEL PAYMENT
        include_once '../ac/cancel_payment.php';
        break;
    case 9://EDIT PAYMENT
        include_once '../ac/edit_payment.php';
        break;
    case 10://SEARCH INVOICE
        include_once '../data/get_invoices_date.php';
        break;
    case 11://SEARCH INVOICE
        include_once '../ac/edit_invoice.php';
        break;
}

?>