<?php

//INCLUDE DATABASE
include_once '../../../../core/php/session_server.php';
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$err = false;
$err_msg = "";
$addmsg = "";

//$userID = $_SESSION['user_id'];

mysqli_autocommit($conn, FALSE);

if(trim($inv_desc) == "")
    $inv_desc = "No Description";

$sql = "INSERT INTO invoices( title, description, amount, balance, id_user, id_account) VALUES('$inv_title', '$inv_desc', $total, 0, ".$_SESSION['user_id_rec'].", $acc_id)";

if(mysqli_query($conn, $sql)){
    
    $id_invoice = mysqli_insert_id($conn);
    
    if(sizeof($inv_item_name)>0){
    
        foreach($inv_item_name as $index=>$name){
//            array_push($response, $name);
            
            $desc = $inv_item_desc[$index];
            $qty = $inv_item_qty[$index];
            $price = $inv_item_price[$index];
            
            $sqlItem = "INSERT INTO invoice_details(item, description, quantity, price, id_invoice) VALUES('".$name."', '".$desc."', ".$qty.", ".$price.", $id_invoice)";
//            array_push($response, $sqlItem);
            if(!mysqli_query($conn, $sqlItem)){
                $err = true;
                $err_msg = "An error occurred while recording the items of the invoice. Please contact your system administrator to fix this issue.";
                break;
            }
        }
    
    
//        $addmsg = "mutliple";
    }else{
        $sqlItem = "INSERT INTO invoice_details(item, description, quantity, price, id_invoice) VALUES('".$inv_item_name ."', '".$inv_item_desc."', ".$inv_item_qty.", ".$inv_item_price.", $id_invoice)";
        if(!mysqli_query($conn, $sqlItem)){
            $err = true;
            $err_msg = "An error occurred while registering the item of the invoice. Please contact your system administrator to fix this issue.";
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
    $err_msg = "An error occurred while creating the new invoice. Please contact your system administrator to fix this issue. 111 $sql";
}

//$response["add"] = $addmsg;
if(!$err){
    mysqli_commit($conn);
    $response["success"] = 1;
}else{
    mysqli_rollback($conn);
    $response["success"] = 0;
    $response["message"] = $err_msg;
}


//$response["message"] = $userID;


echo json_encode($response);

?>