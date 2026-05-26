<?php
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$sqlAccounts = "SELECT id_account FROM accounts";
$queryAccounts = mysqli_query($conn, $sqlAccounts);
while($row = mysqli_fetch_assoc($queryAccounts)){
    
    $id_acc = $row["id_account"];
    
    $sqlInvoices = "SELECT amount, balance FROM invoices WHERE id_account = $id_acc";
    $queryInvoices = mysqli_query($conn, $sqlInvoices);
    if(mysqli_num_rows($queryInvoices) > 0){
        
        while($row2 = mysqli_fetch_assoc($queryInvoices)){
            $newBal = $row2["amount"] - $row2["balance"];
            $updateAcc = "UPDATE accounts SET balance = $newBal WHERE id_account = $id_acc";
            echo "<p>UPDATING BAL FOR $id_acc: $newBal</p>";
//            if(!mysqli_query($conn, $updateAcc))
//                echo "An error occurred acc $id_acc";
        }
        
    }else{
        
    }
}

?>