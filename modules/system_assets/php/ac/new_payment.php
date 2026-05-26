<?php

include_once '../../../../core/php/session_server.php';
//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$err = false;
$err_msg = "";
$id_payment = 0;
$new_date = $date." ".date("H:i:s");
mysqli_autocommit($conn, FALSE);

$sqlGetNo = "SELECT payment_no FROM payments ORDER BY payment_no DESC LIMIT 1";
$queryGetNo = mysqli_query($conn, $sqlGetNo);
$rowNo = mysqli_fetch_assoc($queryGetNo);
$newNo = ((int)$rowNo["payment_no"])+1;

$sql = "INSERT INTO payments(payment_no, amount_received, previous_balance, current_balance, id_invoice, check_number, id_payment_method, id_user, receptor_name, date_created) VALUES($newNo, $received, $amt_due, $amt_bal, $id_invoice, '', $method, ".$_SESSION['user_id_rec'].",'$rec_name', '$new_date')";

if(mysqli_query($conn, $sql)){
    $id_payment = mysqli_insert_id($conn);
    $sql2 = "UPDATE invoices SET balance = (balance + $received) WHERE id_invoice=$id_invoice";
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
        $err_msg = "An error occurred while updating the balances of the invoice. Please contact your system administrator to fix this issue.";
    }
    
}else{
    $err = true;
    $err_msg = "An error occurred while registering the new payment to the system. Please contact your system administrator to fix this issue.";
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