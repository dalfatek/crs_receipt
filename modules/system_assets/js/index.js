let url = "./system_assets/php/controllers/index.php";

$(document).ready(function(){
    
    loadInvoices();
    loadPayments();
    loadEarnings();
});

function loadInvoices(){
    $.get(url,{opt:1}, function(jsonResponse){
        let arr = JSON.parse(jsonResponse);
        let invoices = arr["data"];
        let html = "";
        
        if (invoices.length>0){
            html += '<div class="table-responsive">';
            html += '<table class="table table-hover">';
            html += '<thead>';
            html += '<tr>';
            html += '<th>#</th>';
            html += '<th>Invoice</th>';
            html += '<th>Date</th>';
            html += '<th class="text-right">Amount</th>';
            html += '</tr>';
            html += '</thead>';
            html += '<tbody>';
            
            for(let i = 0; i < invoices.length; i++ ){
                html += '<tr>';
                html += '<td>'+invoices[i].id+'</td>';
                html += '<td>'+invoices[i].title+'</td>';
                html += '<td>'+invoices[i].date+'</td>';
                html += '<td align="right">$'+invoices[i].amt+'</td>';
                html += '</tr>';
            }
            
            html += '</tbody>';
            html += '</table>';
            html += '</div>';
        }else{
            html = '<h4 class="card-subtitle">No Invoices registered in system :/</h4>';
        }
        
        $("#invoices_table_cont").html(html);
        
    });
}

function loadPayments(){
    $.get(url,{opt:2}, function(jsonResponse){
        let arr = JSON.parse(jsonResponse);
        let payments = arr["data"];
        let html = "";
        
        if (payments.length>0){
            html += '<div class="table-responsive">';
            html += '<table class="table table-hover">';
            html += '<thead>';
            html += '<tr>';
            html += '<th>#</th>';
            html += '<th>Date</th>';
            html += '<th>Method</th>';
            html += '<th class="text-right">Amount</th>';
            html += '</tr>';
            html += '</thead>';
            html += '<tbody>';
            
            for(let i = 0; i < payments.length; i++ ){
                html += '<tr>';
                html += '<td>'+payments[i].no+'</td>';
                html += '<td>'+payments[i].date+'</td>';
                html += '<td>'+payments[i].method+'</td>';
                html += '<td align="right">$'+payments[i].amtr+'</td>';
                html += '</tr>';
            }
            
            html += '</tbody>';
            html += '</table>';
            html += '</div>';
        }else{
            html = '<h4 class="card-subtitle">No Payments registered in system :/</h4>';
        }
        $("#payments_table_cont").html(html);
    });
}

function loadEarnings(){
    $.get(url,{opt:3}, function(jsonResponse){
        let response = JSON.parse(jsonResponse);
        $("#earnings_this_month").html("$"+response["cmonth"]);
        $("#earnings_last_month").html("$"+response["lm1"]);
    });
}