$(document).ready(function(){
    loadReportModals();
    
    $("#frm_payment_report").submit(function(e){
        e.preventDefault();
        openPaymentReport();
    });
    
    $("#frm_payment_excel_report").submit(function(e){
        e.preventDefault();
        openPaymentExcelReport();
    });
    
    $("#frm_statement_report").submit(function(e){
        e.preventDefault();
        if($("#acc_id_report").val() == "" || $("#acc_id_report").val()==0){
            toast_notification("Error!", "Search for an account first and try again!", "top-right", 3);
            return;
        }
        openStatementReport();
    });
    
    $("#frm_cashier_report").submit(function(e){
        e.preventDefault();
        if($("#cashier_id_report").val() == "" || $("#cashier_id_report").val()==0){
            toast_notification("Error!", "Search for a cashier first and try again!", "top-right", 3);
            return;
        }
        openCashierReport();
    });
    
    $("#reportStatementModal").on("hidden.bs.modal", function(){
        $("#search_account").val("");
        $("#acc_id_report").val("");
    });
    
    $('#scrollable-dropdown-menu-report .typeahead').typeahead({
        limit: 10,
        alignWidth: true,
        fitToElement: true,
        source: function(query, process){
            return $.getJSON("./system_assets/php/data/typeahead_accounts.php", {query: query}, function(response){
                process(response);
            });
        },
        displayText: function(item) {
            return "("+item.ref_num+") "+item.name+"("+item.acc_type+") ";
        },
        afterSelect: function(item) {
            $("#acc_id_report").val(item.id);
        }
    });
    
    $('#scrollable-dropdown-menu-report-cashier .typeahead').typeahead({
        limit: 10,
        alignWidth: true,
        fitToElement: true,
        source: function(query, process){
            return $.getJSON("./system_assets/php/data/typeahead_cashier.php", {query: query}, function(response){
                process(response);
            });
        },
        displayText: function(item) {
            return item.name+"("+item.type+") ";
        },
        afterSelect: function(item) {
            $("#cashier_id_report").val(item.id);
            $("#cashier_name_report").val(item.name);
        }
    });
    
    
    
});

function loadReportModals(){
    
    let html = "";
    
    //***************************//
    //***** PAYMENT PDF REPORT ******//
    //***************************//
    html += '<div id="reportPaymentModal" class="modal fade" role="dialog">';
    html += '<div class="modal-dialog">';
    html += '<div class="modal-content">';
    html += '<div class="modal-header">';
    html += '<h4 class="modal-title">Payment PDF Report</h4>';
    html += '<button type="button" class="close" data-dismiss="modal">&times;</button>';
    html += '</div>';
    html += '<form id="frm_payment_report">';
    html += '<div class="modal-body">';
    html += '<div class="row">';
    html += '<div class="form-group col-md-12">';
    html += '<label for="date_1" class="control-label">Initial Date</label>';
    html += '<input type="date" class="form-control" id="date_1" name="date1" required>';
    html += '<small class="form-control-feedback"> <i>Starting date of payments to be included in the report.</i> </small>';
    html += '</div>';
    html += '<div class="form-group col-md-12">';
    html += '<label for="date_2" class="control-label">Final Date</label>';
    html += '<input type="date" class="form-control" id="date_2" name="date2"  required>';
    html += '<small class="form-control-feedback"> <i>Ending date of payments that will included in the report.</i> </small>';
    html += '</div>';
    html += '</div>';
    html += '</div>';
    html += '<div class="modal-footer">';
    html += '<button type="submit" class="btn btn-primary waves-effect text-left" >Search</button>';
    html += '</div>';
    html += '</form>';
    html += '</div>';
    html += '</div>';
    html += '</div>';
    
    //***************************//
    //*** PAYMENT EXCEL REPORT **//
    //***************************//
    html += '<div id="reportPaymentExcelModal" class="modal fade" role="dialog">';
    html += '<div class="modal-dialog">';
    html += '<div class="modal-content">';
    html += '<div class="modal-header">';
    html += '<h4 class="modal-title">Payment Excel Report</h4>';
    html += '<button type="button" class="close" data-dismiss="modal">&times;</button>';
    html += '</div>';
    html += '<form id="frm_payment_excel_report">';
    html += '<div class="modal-body">';
    html += '<div class="row">';
    html += '<div class="form-group col-md-12">';
    html += '<label for="date_1" class="control-label">Initial Date</label>';
    html += '<input type="date" class="form-control" id="date_1" name="date1" required>';
    html += '<small class="form-control-feedback"> <i>Starting date of payments to be included in the report.</i> </small>';
    html += '</div>';
    html += '<div class="form-group col-md-12">';
    html += '<label for="date_2" class="control-label">Final Date</label>';
    html += '<input type="date" class="form-control" id="date_2" name="date2"  required>';
    html += '<small class="form-control-feedback"> <i>Ending date of payments that will included in the report.</i> </small>';
    html += '</div>';
    html += '</div>';
    html += '</div>';
    html += '<div class="modal-footer">';
    html += '<button type="submit" class="btn btn-primary waves-effect text-left" >Search</button>';
    html += '</div>';
    html += '</form>';
    html += '</div>';
    html += '</div>';
    html += '</div>';
    
    //***************************//
    //**** STATEMENT REPORT *****//
    //***************************//
    html += '<div id="reportStatementModal" class="modal fade" role="dialog">';
    html += '<div class="modal-dialog">';
    html += '<div class="modal-content">';
    html += '<div class="modal-header">';
    html += '<h4 class="modal-title">Statement</h4>';
    html += '<button type="button" class="close" data-dismiss="modal">&times;</button>';
    html += '</div>';
    html += '<form id="frm_statement_report">';
    html += '<div class="modal-body">';
    html += '<div class="row">';
    html += '<div class="form-group col-md-12">';
    html += '<label for="user_fname" class="control-label">Search Account</label>';
    html += '<div id="scrollable-dropdown-menu-report">';
    html += '<input id="search_account" class="form-control typeahead" placeholder="Provide Account name/Reference #." autocomplete="off">';
    html += '<input type="hidden" id="acc_id_report" name="id">';
    html += '</div>';
    html += '</div>';
    html += '</div>';
    html += '</div>';
    html += '<div class="modal-footer">';
    html += '<button type="submit" class="btn btn-primary waves-effect text-left" >Search</button>';
    html += '</div>';
    html += '</form>';
    html += '</div>';
    html += '</div>';
    html += '</div>';
    
    //***************************//
    //****** CASHIER REPORT *****//
    //***************************//
    html += '<div id="reportCashierModal" class="modal fade" role="dialog">';
    html += '<div class="modal-dialog">';
    html += '<div class="modal-content">';
    html += '<div class="modal-header">';
    html += '<h4 class="modal-title">Cashier Sales Report</h4>';
    html += '<button type="button" class="close" data-dismiss="modal">&times;</button>';
    html += '</div>';
    html += '<form id="frm_cashier_report">';
    html += '<div class="modal-body">';
    html += '<div class="row">';
    html += '<div class="form-group col-md-12">';
    html += '<label for="user_fname" class="control-label">Search Cashier</label>';
    html += '<div id="scrollable-dropdown-menu-report-cashier">';
    html += '<input id="search_account" class="form-control typeahead" placeholder="Provide Cashier Name." autocomplete="off">';
    html += '<input type="hidden" id="cashier_id_report" name="id">';
    html += '<input type="hidden" id="cashier_name_report" name="name">';
    html += '</div>';
    html += '</div>';
    html += '<div class="form-group col-md-12">';
    html += '<label for="date_1" class="control-label">Initial Date</label>';
    html += '<input type="date" class="form-control" id="date_1" name="date1" required>';
    html += '<small class="form-control-feedback"> <i>Starting date of payments to be included in the report.</i> </small>';
    html += '</div>';
    html += '<div class="form-group col-md-12">';
    html += '<label for="date_2" class="control-label">Final Date</label>';
    html += '<input type="date" class="form-control" id="date_2" name="date2"  required>';
    html += '<small class="form-control-feedback"> <i>Ending date of payments that will included in the report.</i> </small>';
    html += '</div>';
    html += '</div>';
    html += '</div>';
    html += '<div class="modal-footer">';
    html += '<button type="submit" class="btn btn-primary waves-effect text-left" >Search</button>';
    html += '</div>';
    html += '</form>';
    html += '</div>';
    html += '</div>';
    html += '</div>';
    
    $("body").append(html);
    
}

function openPaymentReport(){
    
    let data = $("#frm_payment_report").serialize();
    let url = "system_assets/php/reports/payments_report.php?"+data;
    window.open(url, "_blank").focus();
    
}

function openPaymentExcelReport(){
    
    let data = $("#frm_payment_excel_report").serialize();
    let url = "system_assets/php/reports/payments_excel_report.php?"+data;
    window.open(url, "_blank").focus();
    
}

function openStatementReport(){
    let data = $("#frm_statement_report").serialize();
    let url = "system_assets/php/reports/statement_report.php?"+data;
    window.open(url, "_blank").focus();
}

function openCashierReport(){
    let data = $("#frm_cashier_report").serialize();
    let url = "system_assets/php/reports/cashier_report.php?"+data;
    window.open(url, "_blank").focus();
}