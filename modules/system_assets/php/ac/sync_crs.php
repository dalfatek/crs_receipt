<?php

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/sync_db.php';
$ini_path = "../../";
include_once '../../../../core/php/database.php';

$crs_students = array();
$crsRec_accounts = array();
$data = array();
$num_acc_tomove=0;
$St_ID=0;
$found=false;

$sql = "SELECT id_school_student,first_name,second_name,last_name,status FROM students WHERE status = 1";

$query = mysqli_query($syn_conn, $sql);
$accCount_crs=mysqli_num_rows($query);//count total acc in crs sys

if(mysqli_num_rows($query)>0){
    
    while($row = mysqli_fetch_assoc($query)){
        $St_name = $row["first_name"]." ".$row["second_name"]." ".$row["last_name"];
        array_push($crs_students, array("id_sch_st" => $row["id_school_student"], "st_name" => $St_name));
    }
    
     $Receiptsql = "SELECT reference_number,account_name FROM accounts WHERE status = 1";
    $verify_query = mysqli_query($conn, $Receiptsql);
    if(mysqli_num_rows($verify_query)>0){
        while($vrow = mysqli_fetch_assoc($verify_query)){
            array_push($crsRec_accounts, array("acc_ref_num" => $vrow["reference_number"],"acc_name" => $vrow["account_name"])); 
        }
    }
    $response["success"] = 1;
    
  foreach($crs_students as $index=>$student){
     $found = false;
     $St_ID = $student['id_sch_st'];
     $St_name = $student['st_name'] ;
      foreach($crsRec_accounts as $index2=>$account){
          $Acc_ID = $account['acc_ref_num'];
            if($St_ID==$Acc_ID){
                $found = true;
                break;
            }//end inner foreach
        
      }//end outer foreach
      if(!$found){
            array_push($data, array("id_sch_st" => $St_ID, "st_name" => $St_name));
        }//end if
  }
}
else{
    $response["success"] = 0;
    $response["message"] = "Ooops! We found some issues trying to connect to CRS";
}
$response["data"] = $data;

echo json_encode($response);
?>