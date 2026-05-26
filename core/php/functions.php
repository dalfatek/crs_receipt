<?php

$ones = array("ZERO", "ONE", "TWO", "THREE", "FOUR", "FIVE", "SIX", "SEVEN", "EIGHT", "NINE");
$tens1 = array("TEN", "ELEVEN", "TWELVE", "THIRTEEN", "FOURTEEN", "FIFTEEN", "SIXTEEN", "SEVENTEEN", "EIGHTEEN", "NINETEEN");
$tens2 = array("TWENTY", "THIRTY", "FORTY", "FIFTHY", "SIXTHY", "SEVENTY", "EIGHTY", "NINETY");

function getMoneyWords($amount){
    $amount_arr = explode(".",$amount);
    
    $dollars_array = str_split($amount_arr[0]);
    $cents_array = array();
    if(sizeof($amount_arr)>1)
        $cents_array = str_split($amount_arr[1]);
    
    $length = sizeof($dollars_array);
    $lengthCents = sizeof($cents_array);
    $word = "";
    //DOLLARS CATEGORY HERE
    for($i = 0; $i < $length; $i++){
        if($length-$i == 2){
            $word.= getDigitValue($dollars_array[$i].$dollars_array[$i+1], ($length-$i));
            break;
        }else{
            $word.= getDigitValue($dollars_array[$i], ($length-$i))." ";
        }
    }
    
    if($amount >= 2)
        $word .= " DOLLARS";
    else
        $word .= " DOLLAR";
    
    //CENTS CATEGORY HERE
    if($lengthCents > 0)
        $word .= " AND ";
    for($i = 0; $i < $lengthCents; $i++){
        if($lengthCents-$i == 2){
            $word.= getDigitValue($cents_array[$i].$cents_array[$i+1], ($lengthCents-$i));
            break;
        }else{
            $word.= getDigitValue($cents_array[$i], ($lengthCents-$i))." ";
        }
    }
    if($lengthCents > 0){
//        if($cents_array[1] > 1)
            $word .= " CENTS";
//        else
//            $word .= " CENT";
        
    }
    return $word;
}

function getDigitValue($number, $place){
    global $tens2;
    global $tens1;
    global $ones;
    $number = (int)$number;
    if($place == 4){
        return getDigitValue($number, 1)." THOUSAND";
    }else if($place == 3){
        return getDigitValue($number, 1)." HUNDRED";
    }else if($place == 2){//ONES AND TWENTYS
        
        if($number >= 20){
            $split_array = str_split($number);
            $val = $tens2[($split_array[0]-2)];
            if($split_array[1] != 0)
                $val .= " ".getDigitValue($split_array[1], 1);
            return $val;
        }else if($number >= 10){
            return $tens1[($number-10)];
        }else{
            return $ones[$number];
        }
        
    }if($place == 1){
        return $ones[$number];
    }
        
}

function getMoneyWords2($amount){
    
    global $tens2;
    global $tens1;
    global $ones;
    
    $amt_arr = explode(".",(float)$amount);
    $numbers_raw_arr = $amt_arr[0];
    if(sizeof($amt_arr) == 1)
        $cents_raw_arr = "00";
    else
        $cents_raw_arr = $amt_arr[1];
    //print_r($amt_arr);

    $centsString = "";
    $dollarsString = "";

    //* * * * * * * * * * * * * * * * *
    //* *        CENTS WORK         * *
    //* * * * * * * * * * * * * * * * *
    $cents_arr = str_split($cents_raw_arr);
    //CORRECTIONS: 0 DIGIT BECOMES ""
    if(sizeof($cents_arr) == 1){
        array_push($cents_arr, 0);
    }

    if(sizeof($cents_arr) == 0){
        array_push($cents_arr, 0);
        array_push($cents_arr, 0);
    }

    if($cents_arr[1] == "")
        $cents_arr[1] = 0;
    if($cents_arr[0] == "")
        $cents_arr[0] = 0;

    if($cents_arr[0] >= 2 ){
        $centsString .= $tens2[$cents_arr[0]-2];
    }else if($cents_arr[0] == 1){
        $centsString .= $tens1[$cents_arr[1]];
    }

    if($cents_arr[0] > 1 && $cents_arr[1] != 0){
        $centsString .= " ". $ones[$cents_arr[1]];
    }

    if($cents_arr[0] < 1 ){
        $centsString .= " ". $ones[$cents_arr[1]];
    }

    $centsString .= " CENTS";
    //* * * * * * * * * * * * * * * * *
    //* *    END OF CENTS WORK      * *
    //* * * * * * * * * * * * * * * * *


    //* * * * * * * * * * * * * * * * *
    //* *       DOLLARS WORK        * *
    //* * * * * * * * * * * * * * * * *
    $doll_arr = str_split($numbers_raw_arr);
    $doll_arr_rev = array();
    $doll_arr_sep = array();
    $doll_arr_word = array();
    $doll_arr_rev_word = array();
    $digits = sizeof($doll_arr);

    for($i = ($digits-1), $counter = 0; $i >= 0; $i--, $counter++){
        $doll_arr_rev[$counter] = $doll_arr[$i];
    }

    //SEPARTAE THE DIGITS BY GROUPS OF 3
    for($i = 0; $i < $digits; $i++){
        $newNum = 0;
        if(array_key_exists(($i+2), $doll_arr_rev)){
            $newNum = $doll_arr_rev[($i+2)].$doll_arr_rev[($i+1)].$doll_arr_rev[($i)];
            $i+=2;
        }else if(array_key_exists(($i+1), $doll_arr_rev)){
            $newNum = $doll_arr_rev[($i+1)].$doll_arr_rev[($i)];
            $i+=1;
        }else{
            $newNum = $doll_arr_rev[($i)];
        }

        array_push($doll_arr_sep, $newNum);
    }

    //print_r($doll_arr_sep);

    //BEGIN TO PROCESS DIGITS
    for($i = 0; $i < sizeof($doll_arr_sep); $i++){
        $empty = true;
        $temp_arr = str_split($doll_arr_sep[$i]);
        $temp_digits = sizeof($temp_arr);
        $temp_word = "";
        if($temp_digits == 3){
            //DEALING WITH HUNDREDS
            if($temp_arr[0] != 0){
                $temp_word .= $ones[$temp_arr[0]]." HUNDRED ";
                $empty = false;
            }

            if($temp_arr[1] == "")
                $temp_arr[1] = 0;
            if($temp_arr[2] == "")
                $temp_arr[2] = 0;

            if($temp_arr[1] >= 2 ){
                $temp_word .= $tens2[$temp_arr[1]-2];
                $empty = false;
            }else if($temp_arr[1] == 1){
                $temp_word .= $tens1[$temp_arr[2]];
                $empty = false;
            }

            if($temp_arr[1] != 1 && $temp_arr[2] != 0){
                $temp_word .= " ". $ones[$temp_arr[2]];
                $empty = false;
            }

        }
        else if($temp_digits == 2){
            //DEALING WITH TENS
            if($temp_arr[0] == "")
                $temp_arr[0] = 0;
            if($temp_arr[1] == "")
                $temp_arr[1] = 0;

            if($temp_arr[0] >= 2 ){
                $temp_word .= $tens2[$temp_arr[0]-2];
                $empty = false;
            }else if($temp_arr[0] == 1){
                $temp_word .= $tens1[$temp_arr[1]];
                $empty = false;
            }

            if($temp_arr[0] != 1 && $temp_arr[1] != 0){
                $temp_word .= " ". $ones[$temp_arr[1]];
                $empty = false;
            }
        }else{
            //DEALING WITH ONES
            $temp_word .= " ". $ones[$temp_arr[0]];
            $empty = false;
        }

        if($i == 1 && !$empty)
            $temp_word .=" THOUSAND";
        else if($i == 2 && !$empty)
            $temp_word .=" MILLION";
        else if($i == 3 && !$empty)
            $temp_word .=" BILLION";
        array_push($doll_arr_word, $temp_word);

    }
    //print_r($doll_arr_word);
    //REVERSE WORDING
    $doll_arr_word_size = sizeof($doll_arr_word);
    for($i = 0, $counter = $doll_arr_word_size; $i < $doll_arr_word_size; $i++, $counter--){
        $doll_arr_rev_word[$i] = $doll_arr_word[$counter-1];
    }

    //STORE WORDING
    for($i = 0; $i < sizeof($doll_arr_rev_word); $i++){
        $dollarsString .= $doll_arr_rev_word[$i]." ";
    }
    
    return $dollarsString."DOLLARS AND ".$centsString;
    
}

function getDateShort($date){
    
    $dateArr = explode("-", $date);
    $newDate = $dateArr[2]."/".getMonthShort($dateArr[1])."/".$dateArr[0];
    return $newDate;
}

function getDateTimeShort($datetime){
    $temp_d = explode(" ", $datetime);
    $dateArr = explode("-", $temp_d[0]);
    $timeArr = explode(":", $temp_d[1]);
    
    $newDate = $dateArr[2]."/".getMonthShort($dateArr[1])."/".$dateArr[0]." ".$timeArr[0].":".$timeArr[1];
    return $newDate;
}

function getDateTimeLong($datetime){
    $temp_d = explode(" ", $datetime);
    $dateArr = explode("-", $temp_d[0]);
    $timeArr = explode(":", $temp_d[1]);
    $newDate = $dateArr[2]."/".getMonthLong($dateArr[1])."/".$dateArr[0]." ".$timeArr[0].":".$timeArr[1];
    return $newDate;
}

function getDayOfWeek($dateTime){
    
    $day = date('w', strtotime($dateTime));
    
    switch($day){
        case 0:
            return "Sunday";
            break;
        case 1:
            return "Monday";
            break;
        case 2:
            return "Tuesday";
            break;
        case 3:
            return "Wednesday";
            break;
        case 4:
            return "Thursday";
            break;
        case 5:
            return "Friday";
            break;
        case 6:
            return "Saturday";
            break;
    }
}

function getMonthShort($month){
    switch($month){
        case 1:
            return "Jan";
            break;

        case 2:
            return "Feb";
            break;
        case 3:
            return "Mar";
            break;
        case 4:
            return "Apr";
            break;
        case 5:
            return "May";
            break;
        case 6:
            return "Jun";
            break;
        case 7:
            return "Jul";
            break;
        case 8:
            return "Aug";
            break;
        case 9:
            return "Sep";
            break;
        case 10:
            return "Oct";
            break;
        case 11:
            return "Nov";
            break;
        case 12:
            return "Dec";
            break;
        default:
            return "";
            break;

    }
}

function getMonthLong($month){
    switch($month){
        case 1:
            return "January";
            break;

        case 2:
            return "February";
            break;
        case 3:
            return "March";
            break;
        case 4:
            return "April";
            break;
        case 5:
            return "May";
            break;
        case 6:
            return "June";
            break;
        case 7:
            return "July";
            break;
        case 8:
            return "August";
            break;
        case 9:
            return "September";
            break;
        case 10:
            return "October";
            break;
        case 11:
            return "November";
            break;
        case 12:
            return "December";
            break;
        default:
            return "";
            break;

    }
}

?>