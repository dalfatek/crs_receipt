<?php

//INCLUDE DATABASE
include_once '../../../../core/php/session_server.php';
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$err = false;
$err_msg = "";

//echo "dassssssssss";

$sqlAccounts = "SELECT id_account FROM accounts";
$queryAccounts = mysqli_query($conn, $sqlAccounts);
while($row = mysqli_fetch_assoc($queryAccounts)){
    
    $acc_id = $row["id_account"];
    $sqlSelectBalances = "SELECT id_account, amount, balance, status FROM invoices WHERE id_account = $acc_id";
    $queryBalances = mysqli_query($conn, $sqlSelectBalances);
    if(mysqli_num_rows($queryBalances) > 0){
        $amt_inv = 0;
        $amt_bal = 0;
        while ($row2 = mysqli_fetch_assoc($queryBalances)){
            if($row2["status"] == 1){
                $amt_inv += (double)$row2["amount"];
                $amt_bal += (double)$row2["balance"];
            }
        }

        echo "amount: $amt_inv <br>";
        echo "balance: $amt_bal <br>";
        
        $account_balance = $amt_inv - $amt_bal;
        echo "acc balance: $account_balance <br>";
        $sqlUpdateBalance = "UPDATE accounts SET balance = $account_balance WHERE id_account = $acc_id";
        if(!mysqli_query($conn, $sqlUpdateBalance)){
            $err = true;
            $err_msg = "An error occurred while updating the balance of the account. Please contact your system administrator to fix this issue.";
            break;
        }
    }
    
    
}
if($err)
    echo $err_msg;


?>