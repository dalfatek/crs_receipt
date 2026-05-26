<?php
//error_reporting(E_ALL);
//ini_set('display_errors', 1);
//include_once '../../../../core/php/session_server.php';

//INCLUDE DATABASE
$ini_path = "../../";
include_once '../../../../core/php/database.php';
include_once '../../../../core/php/functions.php';
include_once '../../../../core/php/dompdf/lib/html5lib/Parser.php';
include_once '../../../../core/php/dompdf/src/Autoloader.php';
Dompdf\Autoloader::register();

$id = $_GET["id"];
$pay_no = 0;

$sqlAccount = "SELECT accounts.*, account_type.account_type
FROM accounts 
INNER JOIN account_type ON account_type.id_account_type = accounts.id_account_type
WHERE accounts.id_account = $id";
$queryAccount = mysqli_query($conn, $sqlAccount);
$rowAcc = mysqli_fetch_assoc($queryAccount);
$acc_name = $rowAcc["account_name"];
$acc_ref = $rowAcc["reference_number"];
$acc_bal = $rowAcc["balance"];
$acc_type = $rowAcc["account_type"];
$acc_status = $rowAcc["status"];

$sqlInvoices = "SELECT invoices.id_invoice, invoices.title, invoices.description, invoices.amount, invoices.balance, invoices.date_created, invoices.status, invoice_details.id_invoice_detail, invoice_details.item, invoice_details.description AS item_desc, invoice_details.quantity, invoice_details.price, payments.payment_no, payments.amount_received, payments.date_created AS payment_date, payments.status AS payment_status
FROM invoices
LEFT JOIN invoice_details ON invoice_details.id_invoice = invoices.id_invoice
LEFT JOIN payments ON payments.id_invoice = invoices.id_invoice
LEFT JOIN payment_methods ON payment_methods.id_payment_method = payments.id_payment_method
WHERE invoices.id_account=$id";
$queryInvoices = mysqli_query($conn, $sqlInvoices);
$invoices = array();
while($row = mysqli_fetch_assoc($queryInvoices)){
    
    $invoiceIndex = 0;
    $invoiceFound = false;
    
    for($i = 0; $i < sizeof($invoices); $i++){
        $tempInvoice = $invoices[$i];
        if($tempInvoice["id"] == $row["id_invoice"]){
            $invoiceIndex = $i;
            $invoiceFound = true;
            break;
        }
    }
    if(!$invoiceFound){
        array_push($invoices, array("id" => $row["id_invoice"], "title" => $row["title"], "desc" => $row["description"], "amt" => $row["amount"], "bal" => $row["balance"], "date" => $row["date_created"], "status" => $row["status"], "details" => array(), "payments" => array()));
        $invoiceIndex = sizeof($invoices)-1;
    }
    
    $invoiceItem = $invoices[$invoiceIndex];
    $payments = $invoiceItem["payments"];
    $details = $invoiceItem["details"];
    //*****************************
    ///////////////PROCESS PAYMENTS
    //*****************************
    if(!is_null($row["payment_no"])){
        $paymentFound = false;
        for($x = 0; $x < sizeof($payments); $x++){
            $tempPayment = $payments[$x];
            if($tempPayment["no"] == $row["payment_no"]){
                $paymentFound = true;
                break;
            }   
        }
        if(!$paymentFound){
            array_push($payments, array("no" => $row["payment_no"], "amt" => $row["amount_received"], "date" => $row["payment_date"], "status" => $row["payment_status"]));
        }
    }
    //*****************************
    ////////////////PROCESS DETAILS
    //*****************************
    if(!is_null($row["id_invoice_detail"])){        
        $detailFound = false;
        for($y = 0; $y < sizeof($details); $y++){
            $tempDetail = $details[$y];
            if($tempDetail["id"] == $row["id_invoice_detail"]){
                $detailFound = true;
                break;
            }
        }
        if(!$detailFound){
            array_push($details, array("id" => $row["id_invoice_detail"], "item" => $row["item"], "desc" => $row["item_desc"], "qty" => $row["quantity"], "price" => $row["price"]));
        }
    }
    
    $invoiceItem["payments"] = $payments;
    $invoiceItem["details"] = $details;
    $invoices[$invoiceIndex] = $invoiceItem;
}

//echo json_encode($invoices);

$html = "<html>";
$html .= "<head>";
$html .= "<style>
#watermark {
    position: fixed;
    bottom:   1.6cm;
    left:     1.5cm;
    width:    20cm;
    height:   20cm;
    z-index:  -1000;
}
#watermark img{
    opacity: 0.15;
}
body{
    border-style: solid;
    border-width: 2px;
    border-color:#035B96;
}
#header{
    margin-top:-22px;
    background-color:#035B96;
    color:#FFFFFF;
    height:25px;
    text-align:center;
}
#container{
    padding-top:-25px;
    padding-left:5px;
    padding-right:5px;
    
}

#mainTable{
    margin-top:10px;
    border-top: 1px solid black;
    border-bottom: 1px solid black;
}

#acc_cont{
    margin-top:10px;
    border: 1px solid black;
    border-radius: 10px;
    padding:10px;
}

table, td, th{
    font-size: 12px;
}

.pt{
    padding-top:15px;
}

.bt{
    border-top: 1px solid black;
}

.bb{
    border-bottom: 1px solid #035B96;
}

.bb2{
    border-bottom: 1px solid black;
}

.bl{
    border-left: 1px solid #035B96;
}
.bl2{
    border-left: 1px solid black;
}
.br{
    border-right: 1px solid black;
}

.red{
    background-color:#FF9999;
}

.title{
    font-size: 16px !important;
    background-color:#A7DBFE;
}

.subtitle{
    color: #666666
}  

.center{
    text-align:center;
}

footer {
    position: fixed; 
    bottom: -60px; 
    left: 0px; 
    right: 0px;
    height: 50px; 

    /** Extra personal styles **/
    
    color: #555555;
    text-align: center;
    line-height: 35px;
    font-size: 10px;
}
</style>";
$html .= "</head>";
$html .= "<body>";
$html .= "<footer>GENERATED BY CRS &copy; ".date("Y")."</footer>";
$html .= '<div id="watermark">';
$html .= '<img src="../../../../core/images/logo.png" width="80%" />';
$html .= '</div>';//WATERMARK
$html .= "<div id='header'>";
$html .= '<h5 style="padding-top:5px;">CRS STATEMENT</h5>';
$html .= '</div>';//HEADER
$html .= "<div id='container'>";

$html .= "<div id='acc_cont'>";
$html .= "<table cellspacing='0px;' width='100%' id='acc_table'>";
$html .= "<thead>";
$html .= "<tr>";
$html .= "<th class='bb2 center'>ACCOUNT</th>";
$html .= "<th class='bb2 center'>TYPE</th>";
$html .= "<th class='bb2 center'>BALANCE</th>";
$html .= "<th class='bb2 center'>STATUS</th>";
$html .= "</tr>";
$html .= "</thead>";
$html .= "<tbody>";
$html .= "<tr>";
$html .= "<td align='center'>$acc_name</td>";
$html .= "<td align='center'>$acc_type</td>";
if($acc_bal > 0)
    $html .= "<td style='color:red' align='center'>$$acc_bal</td>";
else
    $html .= "<td style='color:green' align='center'>$$acc_bal</td>";
if($acc_status == 1)
    $html .= "<td align='center' style='color:green'>Active</td>";
else
    $html .= "<td align='center' style='color:red'>Active</td>";
$html .= "<tr>";
$html .= "</tbody>";
$html .= "</table>";
$html .= "</div>";

//TABLE FOR INVOICES AND PAYMENTS
$html .= '<table id="mainTable" cellspacing="0px" width="100%">';
$html .= '<tbody>';
for($i = 0; $i < sizeof($invoices); $i++){
    $invoice = $invoices[$i];
    $payments = $invoice["payments"];
    $details = $invoice["details"];
    $totalPayments = 0;
    $totalInvoice = 0;
    //*************************************
    //DISPLAY INVOICE HEADER
    //*************************************
    $html .= '<tr class="title">';//ROW 1 TITLE
    $html .= '<td class="pt bb2 bl2" width="50%">No: '.$invoice["id"].'</td>';
    $color = "color:red";
    if((float)$invoice["bal"] >= (float)$invoice["amt"])
        $color = "color:green";
    $html .= '<td class="pt bb2 br" width="50%" align="right"><span style="'.$color.'">$'.$invoice["bal"].'</span>/$'.$invoice["amt"].'</td>';
    $html .= '</tr>';//ROW 1 TITLE END
    
    $html .= '<tr class="subtitle">';//ROW 2 SUBTITLE
    $html .= '<td width="50%" class="bb ">'.$invoice["title"].', '.$invoice["desc"].'</td>';
    $color = "color:green";
    $html .= '<td width="50%" class="bb" align="right">'.getDateTimeShort($invoice["date"]).'</td>';
    $html .= '</tr>';//ROW 2 SUBTITTLE END
    //*************************************
    //DISPLAY DETAILS AND PAYMENTS
    //*************************************
    $html .= '<tr>';
    $html .= '<td valign="top">';
    //DISPLAY DETAILS HERE
    $html .= '<table cellspacing="0px" width="100%">';
    $html .= '<thead>';
    $html .= '<tr>';
    $html .= '<th class="center bb">ITEM</th>';
    $html .= '<th class="center bb">DESCRIPTION</th>';
    $html .= '<th class="center bb">QTY</th>';
    $html .= '<th class="center bb">PRICE</th>';
    $html .= '<th class="center bb">SUBTOTAL</th>';
    $html .= '</tr>';
    $html .= '</thead>';
    $html .= '<tbody>';
    for($x = 0; $x < sizeof($details); $x++){
        $detail = $details[$x];
        $subtotalIn = $detail["qty"]*$detail["price"];
        $totalInvoice += $subtotalIn;
        $html .= '<tr>';
        $html .= '<td>'.$detail["item"].'</td>';
        $html .= '<td>'.$detail["desc"].'</td>';
        $html .= '<td align="center">'.$detail["qty"].'</td>';
        $html .= '<td align="center">$'.$detail["price"].'</td>';
        $html .= '<td align="center">$'.number_format($subtotalIn, 2, '.', ',').'</td>';
        $html .= '</tr>';
    }
    $html .= '</tbody>';
    $html .= '</table>';
    $html .= '</td>';
    $html .= '<td class="bl" valign="top">';
    //DISPLAY PAYMENTS
    
        //DISPLAY DETAILS HERE
    $html .= '<table cellspacing="0px" width="100%">';
    $html .= '<thead>';
    $html .= '<tr>';
    $html .= '<th class="center bb">NO</th>';
    $html .= '<th class="center bb">DATE</th>';
    $html .= '<th class="center bb">STATUS</th>';
    $html .= '<th class="center bb">AMT</th>';
    $html .= '</tr>';
    $html .= '</thead>';
    $html .= '<tbody>';
    if(sizeof($payments) < 1){
        $html .= '<tr><td colspan="4" align="center"><i>NO PAYEMENTS REGISTERED</i></td></tr>';
    }else{
        for($x = 0; $x < sizeof($payments); $x++){
            $payment = $payments[$x];
            if($payment["status"] == 1){
                $html .= '<tr>';
                $totalPayments += (float)$payment["amt"];
            }
            else
                $html .= '<tr class="red">';
            $html .= '<td align="center"><span style="color:red">'.$payment["no"].'</span></td>';
            $html .= '<td align="center">'.getDateTimeShort($payment["date"]).'</td>';
            if($payment["status"] == 1)
                $html .= '<td align="center"><span style="color:green">ACTIVE</span></td>';
            else
                $html .= '<td align="center"><span style="color:red">CANCELED</span></td>';
            $html .= '<td align="center">$'.$payment["amt"].'</td>';
            $html .= '</tr>';
            
            
        }
        
    }
    
    $html .= '</tbody>';
    $html .= '</table>';

    $html .= '</td>';
    $html .= '</tr>';
    $html .= '<tr>';
    $html .= '<td class="bb2" align="right" style="padding-right:15px;"><strong>Total Invoice: $'.number_format($totalInvoice, 2, '.', ',').'</strong></td>';
    $html .= '<td class="bb2 bl" align="right" style="padding-right:15px;"><strong>Total Payments: $'.number_format($totalPayments, 2, '.', ',').'</strong></td>';
    $html .= '</tr>';
}
$html .= '</tbody>';//TBODY
$html .= '</table>';//TABLE
$html .= '</div>';//CONTAINER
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
//echo $html;
?>