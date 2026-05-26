<?php
//error_reporting(E_ALL);
//ini_set('display_errors', 1);
include_once '../../../../core/php/session_server.php';

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';
include_once '../../../../core/php/functions.php';
include_once '../../../../core/php/dompdf/lib/html5lib/Parser.php';
include_once '../../../../core/php/dompdf/src/Autoloader.php';
Dompdf\Autoloader::register();

$id = $_GET["id"];
$pay_no = 0;
$sql = "SELECT payments.*, payment_methods.method, CONCAT(users.f_name,' ',users.m_name,' ',users.l_name) AS user, invoices.title, invoices.description, accounts.reference_number
FROM payments
INNER JOIN payment_methods ON payment_methods.id_payment_method = payments.id_payment_method
INNER JOIN users ON users.id_user = payments.id_user
INNER JOIN invoices ON invoices.id_invoice = payments.id_invoice
INNER JOIN accounts ON accounts.id_account = invoices.id_account
WHERE payments.id_payment = $id";
$query = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($query);

$pay_no = $row["payment_no"];
$status = $row["status"];
$amount = $row["amount_received"];
$method = $row["method"];
$receptor = $row["receptor_name"];
$cashier = $row["user"];
$invoice_title = $row["title"];
$invoice_desc = $row["description"];
$ref_num = $row["reference_number"];

$date_created = $row["date_created"];
$date_arr1 = explode(" ",$date_created);
$date_arr2 = explode("-",$date_arr1[0]);
$day = $date_arr2[2];
$month = $date_arr2[1];
$year = $date_arr2[0];

//var_dump($date_arr2);

//$amount = 1211;
//$method = "Cash";
$amount_text = getMoneyWords2($amount);
//echo $amount_text;

//for($i = 0; $i < 9999; $i++){
//$i = "1.00";
//    echo $i." = ".getMoneyWords((double)$i)."<br/>";
//    break;
//}

$html = "<html>";
$html .= "<head>";
$html .= "<style>

#watermark {
    position: fixed;
    bottom:   12.6cm;
    left:     4.5cm;
    width:    12cm;
    height:   12cm;
    z-index:  -1000;
}


#watermark img{
    opacity: 0.15;
}
#watermark2 {
    position: fixed;
    bottom:   0.1cm;
    left:     4.5cm;
    width:    12cm;
    height:   12cm;
    z-index:  -1000;
}

#watermark2 img{
    opacity: 0.15;
}

#void {
    position: fixed;
    bottom:   19.6cm;
    left:     2.5cm;
    width:    12cm;
    height:   12cm;
    z-index:  10;
    font-size:250px;
    color: #8B0000;
    opacity: 0.5;
}

#void2{
    position: fixed;
    bottom:   7.13cm;
    left:     2.5cm;
    width:    12cm;
    height:   12cm;
    z-index:  10;
    font-size:250px;
    color: #8B0000;
    opacity: 0.5;
}

.container{
    border-style: solid;
    border-width: 2px;
    border-color: #006EA5;
    width:100%;
    height: 450px;
    
}

.wrapper{
    width: 100%;
    height: 75px;
    margin:0;
    padding:0;
    border: 0;
    margin-top:10px;
    overflow:auto;
}

.wrapper2{
    width: 100%;
    height: 50px;
    margin:0;
    padding:0;
    border: 0;
    overflow:auto;
}

.wrapper3{
    width: 100%;
    height: 80px;
    margin:0;
    padding:0;
    border: 0;
    overflow:auto;
}

.wrapper4{
    width: 100%;
    height: 50px;
    margin:0;
    padding:0;
    border: 0;
    overflow:auto;
    margin-top:20px;
    text-align:center;
}
.wrapper5{
    width: 100%;
    height: 50px;
    margin:0;
    padding:0;
    border: 0;
    overflow:auto;
    margin-top:20px;
    text-align:center;
}
.wrapper6{
    width: 100%;
    height: 13px;
    margin:0;
    padding:0;
    border: 0;
    overflow:auto;
    margin-top:40px;
    text-align:center;
}

.leftDiv, .rightDiv{
    width: 275px;
    height: 50px;
    float: left;
    display: inline-block;
    overflow:auto;
}


.leftDiv2, .rightDiv2{
    width: 359px;
    height: 50px;
    float: left;
    display: inline-block;
    overflow:auto;
}

.leftDiv3, .rightDiv3{
    width: 357px;
    height: 80px;
    float: left;
    display: inline-block;
    overflow:auto;
    margin-right:10px;
}


.leftDiv5, .rightDiv5{
    width: 358px;
    height: 80px;
    float: left;
    display: inline-block;
    overflow:auto;
}

.centerDiv{
    width: 170px;
    height: 75px;
    float: left;
    display: inline-block;
}


.box-payment{
    background-color: #004576;
    text-align: center;
    padding-top: 7px;
    font-size: 27px;
    width: 276px;
    height: 45px;
    color: white;
}

.bars{
    width: 276px;
    height: 20px;
}

.box-date{
    border-style: solid;
    border-width: 1px;
    border-color: #006EA5;
    height: 45px;
    width: 50px;
}

.box-receipt{
    border-style: solid;
    border-width: 1px;
    border-color: #006EA5;
    height: 45px;
    width: 200px;
    margin-left:160px;
}

.box-price{
    border-style: solid;
    border-width: 1px;
    border-color: #006EA5;
    height: 80px;
    width: 180px;
    margin-left:100px;
}

.box-price-letters{
    border-bottom: 1px solid #006EA5;
    height: 50px;
    width: 520px;
    margin-left:100px;
    color:#004576;
    font-size: 14px;
}


.box-cashier{
    height: 80px;
    width: 120px;
    margin-left:50px;
}

.box-stamp{
    height: 80px;
    width: 120px;
    margin-left:185px;
}

.box-date-head{
    background-color:#C9C9C7;
    width:50px;
    height:15px; 
    text-align:center;
    font-size:10px;
    border-bottom: 1px solid #006EA5;
}

.box-date-body{
    background-color:#F0F0F0;
    width:50px;
    height:30px;
    color:#595959;
    text-align:center;
    font-size:23px;
    border-bottom: 1px solid #006EA5;
}

.box-receipt-head{
    background-color:#C9C9C7;
    width:200px;
    height:15px; 
    text-align:center;
    font-size:10px;
    border-bottom: 1px solid #006EA5;
}

.box-receipt-body{
    background-color:#F0F0F0;
    width:200px;
    height:30px;
    color:red;
    text-align:center;
    font-size:23px;
    border-bottom: 1px solid #006EA5;
}

.box-price-head{
    background-color:#C9C9C7;
    width:180px;
    height:20px; 
    text-align:center;
    font-size:13px;
    border-bottom: 1px solid #006EA5;
}

.box-price-body{
    background-color:#F0F0F0;
    width:180px;
    height:40px;
    color:#004576;
    text-align:center;
    font-size:30px;
    border-bottom: 1px solid #006EA5;
}
.box-price-footer{
    background-color:#F3F4DD;
    width:180px;
    height:20px;
    text-align:center;
    font-size:16px;
    border-bottom: 1px solid #006EA5;
}

.box-cashier-head{
    border-bottom: 1px solid #006EA5;
    height: 50px;
    width: 180px;
    color:#004576;
    font-size: 20px;
}

.box-stamp-head{
    border-bottom: 1px solid #006EA5;
    height: 50px;
    width: 120px;
    color:#004576;
    font-size: 20px;
}

.wrapper6-red{
    background-color: #C91F24;
    width:100%;
    height:3px;
}

.wrapper6-blue{
    background-color: #003E83;
    width:100%;
    height:9px;
    color:#C4C3D0;
    font-size:6px;
}

</style>";
$html .= "</head>";
$html .= "<body>";
$html .= "<div class='container'>";
$html .= '<div id="watermark">';
$html .= '<img src="../../../../core/images/logo.jpg" width="80%" />';
$html .= '</div>';
//ROW NUMBER 1 LOGOS AND PAYMEN RECEIPT
$html .= "<div class='wrapper'>";
$html .= "<div class='leftDiv'>";
$html .= "<div style='display:inline-block;vertical-align:top;margin-right:5px;margin-left:5px;'>";
$html .= "<img src='../../../../core/images/logo.jpg' width='70px;'/>";
$html .= "</div>";
$html .= "<div style='display:inline-block;'>";
$html .= '<p style="font-size: 13px; margin-top:30px; font-weight: bold;">Centro Escolar Mexico Junior College</p>';
$html .= '<p style="font-size: 9px; margin-top:-14px;">San Roman Village</p>';
$html .= '<p style="font-size: 9px; margin-top:-14px;">Phone: +501 423-3132</p>';
$html .= '<p style="font-size: 9px; margin-top:-14px;">E-mail: cemjc07@yahoo.com</p>';
$html .= "</div>";
$html .= "</div>";//----LEFT DIV
$html .= "<div class='centerDiv'>";
$html .= "<div style='display:inline-block;vertical-align:top;margin-right:5px;'>";
$html .= "<img class='imgCoat' src='../../../../core/images/coat_of_arms.jpg' style='margin-left:40px;' width='70px;'/>";
$html .= "</div>";
$html .= "</div>";//----CENTER DIV
$html .= "<div class='rightDiv'>";
$html .= "<div>";//CONTAINER TOP BOX
$html .= "<div class='box-payment'>";//TOP-BO
$html .= "Payment Receipt";
$html .= "</div>";//----TOP-BOX
$html .= "<img class='bars' src='../../../../core/images/bars.png'/>";
$html .= "</div>";//----RIGHT DIV
$html .= "</div>";//----WRAPPER


//ROW #2
$html .= "<br/><br/><br/><br/><br/>";
$html .= "<div class='wrapper2'>";
$html .= "<div class='leftDiv2'>";
$html .= "<div class='box-date' style='display:inline-block;vertical-align:top;margin-left:20px;'>";
$html .= "<div class='box-date-head'>";
$html .= "Day";
$html .= "</div>";
$html .= "<div class='box-date-body'>";
$html .= $day;
$html .= "</div>";
$html .= "</div>";//----BOX DATE
$html .= "<div class='box-date' style='display:inline-block;vertical-align:top; margin-left:5px;'>";
$html .= "<div class='box-date-head'>";
$html .= "Month";
$html .= "</div>";
$html .= "<div class='box-date-body'>";
$html .= $month;
$html .= "</div>";
$html .= "</div>";//----BOX DATE
$html .= "<div class='box-date' style='display:inline-block;vertical-align:top; margin-left:5px;'>";
$html .= "<div class='box-date-head'>";
$html .= "Year";
$html .= "</div>";
$html .= "<div class='box-date-body'>";
$html .= $year;
$html .= "</div>";
$html .= "</div>";//----BOX DATE
$html .= "</div>";//----LEFT DIV 2
$html .= "<div class='rightDiv2'>";
$html .= "<div class='box-receipt'>";
$html .= "<div class='box-receipt-head'>";
$html .= "Receipt Number";
$html .= "</div>";
$html .= "<div class='box-receipt-body'>";
$html .= $pay_no;
$html .= "</div>";
$html .= "</div>";//----BOX RECEIPT
$html .= "</div>";//----RIGHT DIV 2
$html .= "</div>";//----WRAPPER

//ROW 3
$html .= "<br/>";
$html .= "<div class='wrapper3'>";
$html .= "<div class='leftDiv3' style='color:#004576;'>";
$html .= "<div style='display:inline-block;vertical-align:top; margin-left:25px;'>";
$html .= "<p style='font-size:14px;margin-top:1px;'>Received From:</p>";
$html .= "</div>";
$html .= "<div style='display:inline-block;vertical-align:top; margin-left:5px;'>";
$html .= "<p style='margin-top:0px;'><b>$receptor</b>($ref_num)</p>";
$html .= "<p style='margin-top:-15px;font-size:14px;'>$invoice_title</p>";
$html .= "<p style='margin-top:-15px;font-size:13px;'>$invoice_desc</p>";
$html .= "</div>";
$html .= "</div>";//----LEFT DIV
$html .= "<div class='rightDiv3'>";
$html .= "<div class='box-price'>";
$html .= "<div class='box-price-head'>";
$html .= "Amount";
$html .= "</div>";
$html .= "<div class='box-price-body'>";
$html .= "$".number_format((float)$amount, 2, '.', ',');
$html .= "</div>";
$html .= "<div class='box-price-footer'>";
$html .= $method;
$html .= "</div>";
$html .= "</div>";
$html .= "</div>";//----RIGHT DIV
$html .= "</div>";//----WRAPPER
//ROW 4
$html .= "<div class='wrapper4'>";
$html .= "<div class='box-price-letters'>";
$html .= "<br/>".$amount_text;
$html .= "</div>";//----BOX
$html .= "</div>";//----WRAPPER

//ROW 5
$html .= "<div class='wrapper5'>";
$html .= "<div class='leftDiv5'>";
$html .= "<div class='box-cashier'>";
$html .= "<div class='box-cashier-head'>";
$html .= "</div>";//----box cashier head
$html .= "<div style='text-align:center;'>$cashier</div>";
$html .= "</div>";//----box cashier
$html .= "</div>";//----LEFT DIV
$html .= "<div class='rightDiv5'>";
$html .= "<div class='box-stamp'>";
$html .= "<div class='box-stamp-head'>";
$html .= "</div>";//----box cashier head
$html .= "<div style='text-align:center;'>Stamp</div>";
$html .= "</div>";//----box cashier
$html .= "</div>";//----RIGHT DIV
$html .= "</div>";//----WRAPPER
//ROW 6
$html .= "<div class='wrapper6'>";
$html .= "<div class='wrapper6-red'>";
$html .= "</div>";//----WRAPPER
$html .= "<div class='wrapper6-blue'>";
for($i = 0; $i < 19; $i++)
    $html .= 'Belize CEMJC ';
$html .= "</div>";//----WRAPPER
$html .= "<div class='wrapper6-red'>";
$html .= "</div>";//----WRAPPER
$html .= "</div>";//----WRAPPER
if($status == 0){
    $html .= '<div id="void">';
    $html .= '<h5>VOID</h5>';
    $html .= '</div>';
}
$html .= "</div>";//----CONTAINER



$html .= "<br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>";
$html .= "<div class='container'>";
$html .= '<div id="watermark2">';
$html .= '<img src="../../../../core/images/logo.jpg" width="80%" />';
$html .= '</div>';
//ROW NUMBER 1 LOGOS AND PAYMEN RECEIPT
$html .= "<div class='wrapper'>";
$html .= "<div class='leftDiv'>";
$html .= "<div style='display:inline-block;vertical-align:top;margin-right:5px;margin-left:5px;'>";
$html .= "<img src='../../../../core/images/logo.jpg' width='70px;'/>";
$html .= "</div>";
$html .= "<div style='display:inline-block;'>";
$html .= '<p style="font-size: 13px; margin-top:30px; font-weight: bold;">Centro Escolar Mexico Junior College</p>';
$html .= '<p style="font-size: 9px; margin-top:-14px;">San Roman Village</p>';
$html .= '<p style="font-size: 9px; margin-top:-14px;">Phone: +501 423-3132</p>';
$html .= '<p style="font-size: 9px; margin-top:-14px;">E-mail: cemjc07@yahoo.com</p>';
$html .= "</div>";
$html .= "</div>";//----LEFT DIV
$html .= "<div class='centerDiv'>";
$html .= "<div style='display:inline-block;vertical-align:top;margin-right:5px;'>";
$html .= "<img class='imgCoat' src='../../../../core/images/coat_of_arms.jpg' style='margin-left:40px;' width='70px;'/>";
$html .= "</div>";
$html .= "</div>";//----CENTER DIV
$html .= "<div class='rightDiv' style='margin-right:5px;'>";
$html .= "<div>";//CONTAINER TOP BOX
$html .= "<div class='box-payment'>";//TOP-BO
$html .= "Payment Receipt";
$html .= "</div>";//----TOP-BOX
$html .= "<img class='bars' src='../../../../core/images/bars.png'/>";
$html .= "</div>";//----RIGHT DIV
$html .= "</div>";//----WRAPPER


//ROW #2
$html .= "<br/><br/><br/><br/><br/>";
$html .= "<div class='wrapper2'>";
$html .= "<div class='leftDiv2'>";
$html .= "<div class='box-date' style='display:inline-block;vertical-align:top;margin-left:20px;'>";
$html .= "<div class='box-date-head'>";
$html .= "Day";
$html .= "</div>";
$html .= "<div class='box-date-body'>";
$html .= $day;
$html .= "</div>";
$html .= "</div>";//----BOX DATE
$html .= "<div class='box-date' style='display:inline-block;vertical-align:top; margin-left:5px;'>";
$html .= "<div class='box-date-head'>";
$html .= "Month";
$html .= "</div>";
$html .= "<div class='box-date-body'>";
$html .= $month;
$html .= "</div>";
$html .= "</div>";//----BOX DATE
$html .= "<div class='box-date' style='display:inline-block;vertical-align:top; margin-left:5px;'>";
$html .= "<div class='box-date-head'>";
$html .= "Year";
$html .= "</div>";
$html .= "<div class='box-date-body'>";
$html .= $year;
$html .= "</div>";
$html .= "</div>";//----BOX DATE
$html .= "</div>";//----LEFT DIV 2
$html .= "<div class='rightDiv2'>";
$html .= "<div class='box-receipt'>";
$html .= "<div class='box-receipt-head'>";
$html .= "Receipt Number";
$html .= "</div>";
$html .= "<div class='box-receipt-body'>";
$html .= $pay_no;
$html .= "</div>";
$html .= "</div>";//----BOX RECEIPT
$html .= "</div>";//----RIGHT DIV 2
$html .= "</div>";//----WRAPPER

//ROW 3
$html .= "<br/>";
$html .= "<div class='wrapper3'>";
$html .= "<div class='leftDiv3' style='color:#004576;'>";
$html .= "<div style='display:inline-block;vertical-align:top; margin-left:25px;'>";
$html .= "<p style='font-size:14px;margin-top:1px;'>Received From:</p>";
$html .= "</div>";
$html .= "<div style='display:inline-block;vertical-align:top; margin-left:5px; margin-right:5px;'>";
$html .= "<p style='margin-top:0px;'><b>$receptor</b>($ref_num)</p>";
$html .= "<p style='margin-top:-15px;font-size:14px;'>$invoice_title</p>";
$html .= "<p style='margin-top:-15px;font-size:13px;'>$invoice_desc</p>";
$html .= "</div>";
$html .= "</div>";//----LEFT DIV
$html .= "<div class='rightDiv3'>";
$html .= "<div class='box-price'>";
$html .= "<div class='box-price-head'>";
$html .= "Amount";
$html .= "</div>";
$html .= "<div class='box-price-body'>";
$html .= "$".number_format((float)$amount, 2, '.', ',');
$html .= "</div>";
$html .= "<div class='box-price-footer'>";
$html .= $method;
$html .= "</div>";
$html .= "</div>";
$html .= "</div>";//----RIGHT DIV
$html .= "</div>";//----WRAPPER
//ROW 4
$html .= "<div class='wrapper4'>";
$html .= "<div class='box-price-letters'>";
$html .= "<br/>".$amount_text;
$html .= "</div>";//----BOX
$html .= "</div>";//----WRAPPER

//ROW 5
$html .= "<div class='wrapper5'>";
$html .= "<div class='leftDiv5'>";
$html .= "<div class='box-cashier'>";
$html .= "<div class='box-cashier-head'>";
$html .= "</div>";//----box cashier head
$html .= "<div style='text-align:center;'>$cashier</div>";
$html .= "</div>";//----box cashier
$html .= "</div>";//----LEFT DIV
$html .= "<div class='rightDiv5'>";
$html .= "<div class='box-stamp'>";
$html .= "<div class='box-stamp-head'>";
$html .= "</div>";//----box cashier head
$html .= "<div style='text-align:center;'>Stamp</div>";
$html .= "</div>";//----box cashier
$html .= "</div>";//----RIGHT DIV
$html .= "</div>";//----WRAPPER
//ROW 6
$html .= "<div class='wrapper6'>";
$html .= "<div class='wrapper6-red'>";
$html .= "</div>";//----WRAPPER
$html .= "<div class='wrapper6-blue'>";
for($i = 0; $i < 19; $i++)
    $html .= 'Belize CEMJC ';
$html .= "</div>";//----WRAPPER
$html .= "<div class='wrapper6-red'>";
$html .= "</div>";//----WRAPPER
$html .= "</div>";//----WRAPPER
if($status == 0){
    $html .= '<div id="void2">';
    $html .= '<h5>VOID</h5>';
    $html .= '</div>';
}
$html .= "</div>";//----CONTAINER
$html .= "</body>";
$html .= "</html>";//CLOSE HTML


use Dompdf\Dompdf;
$dompdf = new Dompdf();

$dompdf->loadHtml(utf8_decode($html));
// (Optional) Setup the paper size and orientation
$dompdf->setPaper('LETTE', 'portrait');
// Render the HTML as PDF
$dompdf->render();
// Output the generated PDF to Browser
//$dompdf->stream($documentName);
$dompdf->stream($documentName, array("Attachment" => false));

?>