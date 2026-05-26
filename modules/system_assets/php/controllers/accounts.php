<?php
//LOG FULLY REGISTERED
extract($_POST);
extract($_GET);

switch($opt){
    case 1://LOAD ACCOUNTS
        include_once '../data/get_accounts.php';
        break;
    case 2://LOAD ACCOUNT TYPES
        include_once '../data/get_account_types.php';
        break;
    case 3://INSERT A MANUAL ACCOUNT
        include_once '../ac/insert_man_accnt.php';
        break;
    case 4://SYNC WITH CRS
        include_once '../ac/sync_crs.php';
        break;
    case 5://INSERT SELECTED STUDENTS TO RECEIPT SYS
        include_once '../ac/insert_sync_crs.php';
        break;
    case 6://LOAD TRANSACTIONS BY ACCOUNT
        include_once '../data/load_account_transactions.php';
        break;
    case 7://LOAD INVOICES BY ACCOUNT
        include_once '../data/load_account_invoices.php';
        break;;
    case 8://UPDATE ACCOUNT DETAILS
        include_once '../ac/update_account.php';
        break;
    case 9://LOAD METHOD OF PAYMENTS
        include_once '../data/get_method_of_payment.php';
        break;
    case 10://NEW PAYMENT
        include_once '../ac/new_payment.php';
        break;
    case 11://LOAD INVOICE DETAILS
        include_once '../data/get_invoice_details.php';
        break;
}

?>