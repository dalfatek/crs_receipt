<?php

include_once '../../../../core/php/session_server.php';
//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$err = false;
$err_msg = "";
$id_payment = 0;

$sqlSelectInvoice = "SELECT id_invoice FROM payments WHERE id_payment = $id";
$queryData= mysqli_query($conn, $sqlSelectInvoice);
$rowD = mysqli_fetch_assoc($queryData);
$id_invoice = $rowD["id_invoice"];

$sql = "UPDATE payments SET status = 0 WHERE id_payment = $id";
if(mysqli_query($conn, $sql)){
    
//    $sqlSelectInvoiceBalance = "SELECT amount FROM invoices WHERE id_invoice = $id_invoice";
//    $queryInvBal = mysqli_query($conn, $sqlSelectInvoiceBalance);
//    $row = mysqli_fetch_assoc($queryInvBal);
//    $balance = $row["amount"];
    $amount = 0;
    $sqlSelectPayments = "SELECT amount_received FROM payments WHERE id_invoice = $id_invoice AND status = 1";
    $querySelectPayments = mysqli_query($conn, $sqlSelectPayments);
    while($row = mysqli_fetch_assoc($querySelectPayments)){
        $amount += (double)$row["amount_received"];
    }
    
//    $newInvBal = $balance - $amount;
    
    $sql2 = "UPDATE invoices SET balance = $amount WHERE id_invoice = $id_invoice";
    if(mysqli_query($conn, $sql2)){
        $sqlSelectAccount = "SELECT id_account FROM invoices WHERE id_invoice=$id_invoice";
        $queryAccount = mysqli_query($conn, $sqlSelectAccount);
        $row = mysqli_fetch_assoc($queryAccount);
        $id_acc = $row["id_account"];
        $account_balance = 0;
        $amt_inv = 0.00;
        $amt_bal = 0.00;
        
        $sqlSelectBalances = "SELECT amount, balance FROM invoices WHERE id_account = $id_acc";
        $queryBalances = mysqli_query($conn, $sqlSelectBalances);
        if(mysqli_num_rows($queryBalances) > 0){
            while ($row2 = mysqli_fetch_assoc($queryBalances)){
                $amt_inv += (double)$row2["amount"];
                $amt_bal += (double)$row2["balance"];
            }

            $account_balance = $amt_inv - $amt_bal;
            $sqlUpdateBalance = "UPDATE accounts SET balance = $account_balance WHERE id_account = $id_acc";
            if(!mysqli_query($conn, $sqlUpdateBalance)){
                $err = true;
                $err_msg = "An error occurred while updating the balance of the account. Please contact your system administrator to fix this issue.";
            }
        }else{
            $err = true;
            $err_msg = "An error occurred while retrieving the payments and balances of the acount. Please contact your system administrator to fix this issue.";
        }
        
    }else{
        $err = true;
        $err_msg = "An error occurred while updating the balance of the invoice. Please contact your system administrator to fix this issue. $sqlSelectPayments";
    }
    
}else{
    $err = true;
    $err_msg = "An error occurred while canceling the payment. Please contact your system administrator to fix this issue.";
}

if(!$err){
    mysqli_commit($conn);
//    mysqli_rollback($conn);
    $response["success"] = 1;
    $response["idp"] = $id_payment;
}else{
    mysqli_rollback($conn);
    $response["success"] = 0;
    $response["message"] = $err_msg;
}

echo json_encode($response);

?>