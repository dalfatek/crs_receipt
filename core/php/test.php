<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once "functions.php";
//echo "das";
//$amount = 220020.20;
$amt = 100000000000;

//for($i = 0; $i < 10000000; $i++){
    
    echo $amt." = ".getMoneyWords2($amt)."<br/>";
//    $amt += 10;
//}




//$dollarsString."DOLLARS ";
//print_r();


//echo $digits;
//echo $amount."<br/>";
//echo $dollarsString."DOLLARS AND ".$centsString;
?>