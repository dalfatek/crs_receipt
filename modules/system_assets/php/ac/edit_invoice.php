<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';
mysqli_autocommit($conn, FALSE);

$err = false;
$err_msg = "";

$sqlAcc = "SELECT id_account FROM invoices WHERE id_invoice = $id";
$queryAcc = mysqli_query($conn, $sqlAcc);
$trow = mysqli_fetch_assoc($queryAcc);
$acc_id = $trow["id_account"];

$sql = "UPDATE invoices SET title='$inv_title', description='$inv_desc', amount=$total WHERE id_invoice=$id";
if(mysqli_query($conn, $sql)){
    
    $sqlDelete = "DELETE FROM invoice_details WHERE id_invoice = $id";
    if(mysqli_query($conn, $sqlDelete)){
        if(sizeof($inv_item_name)>0){
            foreach($inv_item_name as $index=>$name){
                $desc = $inv_item_desc[$index];
                $qty = $inv_item_qty[$index];
                $price = $inv_item_price[$index];

                $sqlItem = "INSERT INTO invoice_details(item, description, quantity, price, id_invoice) VALUES('".$name."', '".$desc."', ".$qty.", ".$price.", $id)";
    //            array_push($response, $sqlItem);
                if(!mysqli_query($conn, $sqlItem)){
                    $err = true;
                    $err_msg = "An error occurred while recording the items of the invoice. Please contact your system administrator to fix this issue.";
                    break;
                }
            }
        }else{
            if(isset($inv_item_name)){
                
                $sqlItem = "INSERT INTO invoice_details(item, description, quantity, price, id_invoice) VALUES('".$inv_item_name ."', '".$inv_item_desc."', ".$inv_item_qty.", ".$inv_item_price.", $id)";
                if(!mysqli_query($conn, $sqlItem)){
                    $err = true;
                    $err_msg = "An error occurred while registering the item of the invoice. Please contact your system administrator to fix this issue. $sqlItem";
                }
            }
        }
        $sqlSelectBalances = "SELECT amount, balance FROM invoices WHERE id_account = $acc_id AND status = 1";
        $queryBalances = mysqli_query($conn, $sqlSelectBalances);
        if(mysqli_num_rows($queryBalances) > 0){
            while ($row2 = mysqli_fetch_assoc($queryBalances)){
                $amt_inv += (double)$row2["amount"];
                $amt_bal += (double)$row2["balance"];
            }
            $account_balance = $amt_inv - $amt_bal;
            $sqlUpdateBalance = "UPDATE accounts SET balance = $account_balance WHERE id_account = $acc_id";
            if(!mysqli_query($conn, $sqlUpdateBalance)){
                $err = true;
                $err_msg = "An error occurred while updating the balance of the account. Please contact your system administrator to fix this issue.";
            }
        }
    }else{
        $err = true;
        $err_msg = "An error occured while replacing the details of the invoice, please try again.";
    }
}else{
    
    $err = true;
    $err_msg = "An error occured while updating the invoice, please try again.";
    
}

if(!$err){
    mysqli_commit($conn);
    $response["success"] = 1;
}else{
    mysqli_rollback($conn);
    $response["success"] = 0;
    $response["message"] = $err_msg;
}

echo json_encode($response);

?>