let url = './system_assets/php/controllers/invoices.php';
let item_no = 2;
let item_no_edit = 2;
var date=new Date()
current_date = date.toISOString().slice(0,10);

$(document).ready(function(){
    //-------------------------- INITIAL LOADING -----------------------------------------
    //-------------------------- INITIAL LOADING -----------------------------------------
    loadInvoices();
    loadMethodOfPayment();
    $('#date_payment').val(current_date);
    
    
    $('#scrollable-dropdown-menu .typeahead').typeahead({
        limit: 10,
        alignWidth: true,
        fitToElement: true,
        source: function(query, process){
            return $.getJSON(url, {query: query, opt:1}, function(response){
                process(response);
            });
        },
        displayText: function(item) {
            return "("+item.ref_num+") "+item.name+"("+item.acc_type+") ";
        },
        afterSelect: function(item) {
            $("#ivn_acc_id").val(item.id);
        }
    });
    
    //-------------------------- ON CHANGE LISTENERS -------------------------------------
    //-------------------------- ON CHANGE LISTENERS -------------------------------------
    $(document).on("change keyup paste", ".update_price", function(){
        updatePrice($(this).attr("data-no"));
    });
    $(document).on("change keyup paste", ".update_price_edit", function(){
        updatePriceEdit($(this).attr("data-no"));
    });
    
    $(document).on("change keyup paste", "#amt_rec", function(){
        
        let amtRec = $("#amt_rec").val();
        
        if(isNaN(amtRec))
            amtRec = 0;
        
        let balance = $("#amt_due").val() - amtRec;
        
        $("#amt_bal_text").val("$ "+balance.toFixed(2));
        $("#amt_bal").val(balance);
    });
    
    $(document).on("change keyup paste", "#amt_rec_edit", function(){
        
        let amtRec = $("#amt_rec_edit").val();
        
        if(isNaN(amtRec))
            amtRec = 0;
        
        let balance = $("#amt_due_edit").val() - amtRec;
        
        $("#amt_bal_text_edit").val("$ "+balance.toFixed(2));
        $("#amt_bal_edit").val(balance);
    });
    
    //-------------------------- ON CLICK LISTENERS --------------------------------------
    //-------------------------- ON CLICK LISTENERS --------------------------------------
    $("#btn_new_item").click(function(){
        newItem();
    });
    
    $("#btn_new_item_edit").click(function(){
        newItem2();
    });
    
    $("#btn_new_payment").click(function(){
        $("#new_payment_modal").modal("show");
    });
    
    $(document).on("click", ".btn-payment", function(){
        let balance = parseFloat($(this).attr("data-total")) - parseFloat($(this).attr("data-balance"));
        $("#id_invoice_payment").val($(this).attr("data-id"));
        $("#payment_rec_name").val($(this).attr("data-account"));
        $("#amt_due_text").val("$ "+balance.toFixed(2));
        $("#amt_due").val(balance);
        resetModalNewPayment();
        loadPayments($(this).attr("data-id"));
    });
    
    $(document).on("click", ".btn-payment-edit", function(){
        
        $("#id_payment_edit").val($(this).attr("data-id"));
        $("#payment_rec_name_edit").val($(this).attr("data-person"));
        $("#amt_rec_edit").val($(this).attr("data-amtr"));
        $("#amt_due_text_edit").val($(this).attr("data-amtp"));
        $("#amt_due_edit").val($(this).attr("data-amtp"));
        $("#amt_bal_text_edit").val($(this).attr("data-amtb"));
        $("#amt_bal_edit").val($(this).attr("data-amtb"));
        $("#meth_pay_edit").val($(this).attr("data-method"));
        $("#date_payment_edit").val($(this).attr("data-date"));
            

        $("#edit_payment_modal").modal("show");
    });
    
    $(document).on("click", ".btn-edit", function(){
        
        $("#edit_id_invoice").val($(this).attr("data-id"));
        $("#edit_search_account").val($(this).attr("data-account"));
        $("#edit_inv_title").val($(this).attr("data-title"));
        $("#edit_inv_desc").val($(this).attr("data-desc"));
        $("#edit_invoice_total").html("$"+$(this).attr("data-total"));
        $("#edit_invoice_total_input").val($(this).attr("data-total"));
        loadInvoiceDetails($(this).attr("data-id"));

        console.log($(this).attr("data-total"));
        
        $("#edit_invoice_modal").modal("show");
    });
    
    $(document).on("click", ".btn-del-item-edit", function(){
        $('#tr_new_edit_'+$(this).attr("data-no")).hide("slow", function(){
            $('#tr_new_edit_'+$(this).attr("data-no")).remove();
            let total = 0;
            $('#edit_inv_items > tr').each(function(index, tr) { 
                total += parseFloat($("#inv_item_input_subtotal_edit_"+$(this).attr("data-no")).val());

            });
            $("#edit_invoice_total").html("$"+total.toFixed(2));
            $("#edit_invoice_total_input").val(total);
        });
    });
    
    $(document).on("click", ".btn-cancel-invoice", function(){
        let id = $(this).attr("data-id");
        $.confirm({
            theme: 'supervan',
            icon: 'fas fa-warning',
            title: 'Cancel Invoice',
            content: 'Are you sure you want to CANCEL this invoice? This action CANNOT BE UNDONE.',
            type: 'red',
            typeAnimated: true,
            animationBounce: 2,
            columnClass: 'col-md-6 col-md-offset-6',
            buttons: {
                Yes: function () {
                    cancelInvoice(id);
                },
                No: function () {
                    
                }
            }
        });
    });
    
    $(document).on("click", ".btn-cancel-payment", function(){
        let id = $(this).attr("data-id");
        $.confirm({
            theme: 'supervan',
            icon: 'fas fa-warning',
            title: 'Cancel Invoice',
            content: 'Are you sure you want to CANCEL this payment? This action CANNOT BE UNDONE.',
            type: 'red',
            typeAnimated: true,
            animationBounce: 2,
            columnClass: 'col-md-6 col-md-offset-6',
            buttons: {
                Yes: function () {
                    cancelPayment(id);
                },
                No: function () {
                    
                }
            }
        });
        
    });
    
    //-------------------------- FORM SUBMITS -------------------------------------------
    //-------------------------- FORM SUBMITS -------------------------------------------
    $("#frm_new_invoice").submit(function(e){
        e.preventDefault();
        newInvoice();
    });
    
    $("#frm_edit_invoice").submit(function(e){
        e.preventDefault();
        editInvoice();
    });
    
    $("#frm_new_payment").submit(function(e){
        e.preventDefault();
        newPayment();
    });
    
    $("#frm_edit_payment").submit(function(e){
        e.preventDefault();
        editPayment();
    });
    
    $("#frm_invoice_search").submit(function(e){
        e.preventDefault();
        searchInvoices();
    });
    
    //-------------------------- MODAL EVENTS -------------------------------------------
    //-------------------------- MODAL EVENTS -------------------------------------------
    $('#new_invoice_modal').on('hidden.bs.modal', function () {
        resetModalNewInvoice();
    })
    $('#new_payment_modal').on('hidden.bs.modal', function () {
        resetModalNewPayment();
    })
});

function loadInvoices(){
    toast_notification("Action!", "Loading Invoices, please wait.", "top-right", 1);
    $.get(url, {opt:3}, function(jsonResponse){
          
        let serverResponse = JSON.parse(jsonResponse);
        let invoiceData = serverResponse["data"];
        let html = "";
        if(invoiceData.length > 0){
            html += '<div class="table-responsive">';
            html += '<table id="tbl_invoices" class="table table-hover">';
            html += '<thead>';
            html += '<tr>';
            html += '<th class="text-center">Invoice No.</th>';
            html += '<th>Details</th>';
            html += '<th class="text-center">Date</th>';
            html += '<th class="text-center">Account</th>';
            html += '<th class="text-center">Issued By</th>';
//            html += '<th>Amount</th>';
            html += '<th class="text-center">Balance</th>';
            html += '<th class="text-center">Status</th>';
            html += '<th class="text-center">Options</th>';
            html += '</tr>';
            html += '</thead>';
            html += '<tbody>';
            
            for(let i = 0; i < invoiceData.length; i++){
                
                let color = "green";
                if(parseFloat(invoiceData[i].amt) > parseFloat(invoiceData[i].bal))
                    color = "red";
                
                html += '<tr>';
                html += '<td align="center">'+invoiceData[i].id+'</td>';
                html += '<td><h6>'+invoiceData[i].title+'</h6><small class="text-muted">'+invoiceData[i].desc+'</small></td>';
                html += '<td class="text-center">'+invoiceData[i].date+'</td>';
                html += '<td class="text-center">'+invoiceData[i].acc+'</td>';
                html += '<td class="text-center">'+invoiceData[i].user+'</td>';
//                html += '<td>$'+invoiceData[i].amt+'</td>';
                html += '<td class="text-center" style="color:'+color+'">$'+invoiceData[i].bal+'/$'+invoiceData[i].amt+'</td>';
                if(invoiceData[i].status == 1)
                    html += '<td class="text-center">Active</td>';
                else
                    html += '<td class="text-center">Canceled</td>';
                html += '<td align="center">';
                html += '<div class="btn-group" role="group">';
                if(invoiceData[i].status == 1)
                    html += '<button type="button" class="btn btn-sm btn-outline-secondary btn-edit" title="Edit" data-id="'+invoiceData[i].id+'" data-total="'+invoiceData[i].amt+'" data-account="'+invoiceData[i].acc+'" data-title="'+invoiceData[i].title+'" data-desc="'+invoiceData[i].desc+'"><i class="fas fa-edit"></i></button>';
//                    if(parseFloat(invoiceData[i].amt) > parseFloat(invoiceData[i].bal))
                html += '<button type="button" class="btn btn-sm btn-outline-info btn-payment" title="Payments" data-id="'+invoiceData[i].id+'" data-total="'+invoiceData[i].amt+'" data-balance="'+invoiceData[i].bal+'" data-account="'+invoiceData[i].acc+'"><i class="far fa-money-bill-alt"></i></button>';
                if(invoiceData[i].status == 1)
                    html += '<button type="button" class="btn btn-sm btn-outline-danger btn-cancel-invoice" data-id="'+invoiceData[i].id+'" title="Cancel Invoice"><i class="fas fa-ban"></i></button>';
                
                html += '</div>';
                html += '</td>';
                html += '</tr>';
                
            }
            
            html += '</tbody>';
            html += '</table>';
            html += '</div>';
        }else{
            html += "<h5 class='card-subtitle'>No invoices for today :( try making a search or create a new invoice.</h5>"
        }
        
        $("#invoice_content").html(html);
        $("#tbl_invoices").dataTable({"order": [[ 0, "desc" ]]});
        $("#loading_div").slideUp("fast");
        $("#invoice_content").slideDown("fast");
        
    });
}

function searchInvoices(){
    toast_notification("Action!", "Searching for invoices, please wait.", "top-right", 1);
    let data = $("#frm_invoice_search").serialize()+"&opt=10"
    $.get(url, data, function(jsonResponse){
          
        let serverResponse = JSON.parse(jsonResponse);
        let invoiceData = serverResponse["data"];
        let html = "";
        if(invoiceData.length > 0){
            html += '<div class="table-responsive">';
            html += '<table id="tbl_invoices" class="table table-hover">';
            html += '<thead>';
            html += '<tr>';
            html += '<th class="text-center">Invoice No.</th>';
            html += '<th>Details</th>';
            html += '<th class="text-center">Date</th>';
            html += '<th class="text-center">Account</th>';
            html += '<th class="text-center">Issued By</th>';
//            html += '<th>Amount</th>';
            html += '<th class="text-center">Balance</th>';
            html += '<th class="text-center">Status</th>';
            html += '<th class="text-center">Options</th>';
            html += '</tr>';
            html += '</thead>';
            html += '<tbody>';
            
            for(let i = 0; i < invoiceData.length; i++){
                
                let color = "green";
                if(parseFloat(invoiceData[i].amt) > parseFloat(invoiceData[i].bal))
                    color = "red";
                
                html += '<tr>';
                html += '<td align="center">'+invoiceData[i].id+'</td>';
                html += '<td><h6>'+invoiceData[i].title+'</h6><small class="text-muted">'+invoiceData[i].desc+'</small></td>';
                html += '<td class="text-center">'+invoiceData[i].date+'</td>';
                html += '<td class="text-center">'+invoiceData[i].acc+'</td>';
                html += '<td class="text-center">'+invoiceData[i].user+'</td>';
//                html += '<td>$'+invoiceData[i].amt+'</td>';
                html += '<td class="text-center" style="color:'+color+'">$'+invoiceData[i].bal+'/$'+invoiceData[i].amt+'</td>';
                if(invoiceData[i].status == 1)
                    html += '<td class="text-center">Active</td>';
                else
                    html += '<td class="text-center">Canceled</td>';
                html += '<td align="center">';
                html += '<div class="btn-group" role="group">';
                if(invoiceData[i].status == 1)
                    html += '<button type="button" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="fas fa-edit"></i></button>';
//                    if(parseFloat(invoiceData[i].amt) > parseFloat(invoiceData[i].bal))
                html += '<button type="button" class="btn btn-sm btn-outline-info btn-payment" title="Payments" data-id="'+invoiceData[i].id+'" data-total="'+invoiceData[i].amt+'" data-balance="'+invoiceData[i].bal+'" data-account="'+invoiceData[i].acc+'"><i class="far fa-money-bill-alt"></i></button>';
                if(invoiceData[i].status == 1)
                    html += '<button type="button" class="btn btn-sm btn-outline-danger btn-cancel-invoice" data-id="'+invoiceData[i].id+'" title="Cancel Invoice"><i class="fas fa-ban"></i></button>';
                
                html += '</div>';
                html += '</td>';
                html += '</tr>';
                
            }
            
            html += '</tbody>';
            html += '</table>';
            html += '</div>';
        }else{
            html += "<h5 class='card-subtitle'>No invoices for today :( try making a search or create a new invoice.</h5>"
        }
        
        $("#invoice_content").html(html);
        $("#tbl_invoices").dataTable({"order": [[ 0, "desc" ]]});
        $("#loading_div").slideUp("fast");
        $("#invoice_content").slideDown("fast");
        
        $("#search_invoice_modal").modal("hide");
        
    });
}

function loadMethodOfPayment(){
    $.get(url, {opt: 5}, function(jsonResponse){
        
        let serverResponse = JSON.parse(jsonResponse);
        let methodData = serverResponse["data"];
        let options = "<option value='0'>Select Method of Payment</option>";
        for(let i = 0; i < methodData.length; i++){
            options+="<option value='"+methodData[i].id+"'>"+methodData[i].method+"</option>";
        }
        $("#meth_pay").html(options);
        $("#meth_pay_edit").html(options);
    });
}

function updatePrice(no){
    
    
    let price = parseFloat($("#inv_item_price_"+no).val());
    if(isNaN(price))
        price = 0;
    let qty = parseInt($("#inv_item_qty_"+no).val());
    if(isNaN(qty))
        qty = 0;
    let subtotal = parseFloat( price * qty );
    $("#inv_item_input_subtotal_"+no).val(subtotal);
    $("#inv_item_subtotal_"+no).html("$"+subtotal.toFixed(2));
    
    let total = 0;
    $('#inv_items > tr').each(function(index, tr) { 
        total += parseFloat($("#inv_item_input_subtotal_"+$(this).attr("data-no")).val());
        
    });
    $("#invoice_total").html("$"+total.toFixed(2));
    $("#invoice_total_input").val(total);
}

function updatePriceEdit(no){
    
    let price = parseFloat($("#inv_item_price_edit_"+no).val());
    if(isNaN(price))
        price = 0;
    let qty = parseInt($("#inv_item_qty_edit_"+no).val());
    if(isNaN(qty))
        qty = 0;
    let subtotal = parseFloat( price * qty );
    $("#inv_item_input_subtotal_edit_"+no).val(subtotal);
    $("#inv_item_subtotal_edit_"+no).html("$"+subtotal.toFixed(2));
    
    let total = 0;
    $('#edit_inv_items > tr').each(function(index, tr) { 
        total += parseFloat($("#inv_item_input_subtotal_edit_"+$(this).attr("data-no")).val());
        
    });
    $("#edit_invoice_total").html("$"+total.toFixed(2));
    $("#edit_invoice_total_input").val(total);
}

function newItem(){
    
    let html = "<tr id='tr_new_"+item_no+"' data-no='"+item_no+"'>";
    html += '<td><input class="form-control" id="inv_item_name_'+item_no+'" name="inv_item_name[]"/></td>';
    html += '<td><textarea class="form-control" id="inv_item_desc_'+item_no+'" name="inv_item_desc[]"></textarea></td>';
    html += '<td><input class="form-control update_price number text-center" data-no="'+item_no+'" id="inv_item_qty_'+item_no+'" name="inv_item_qty[]"/></td>';
    html += '<td><input class="form-control update_price number text-center" data-no="'+item_no+'" id="inv_item_price_'+item_no+'" name="inv_item_price[]"/></td>';
    html += '<td class="text-right" id="inv_item_subtotal_'+item_no+'">$0.00</td>';
    html += '<input type="hidden" name="subtotal[]" id="inv_item_input_subtotal_'+item_no+'"/>';
    html+="</tr>";
    
    item_no++;
    $("#inv_items").append(html);
    
}

function newItem2(){
    let html = "<tr id='tr_new_edit_"+item_no_edit+"' data-no='"+item_no_edit+"'>";
    html += '<td><input class="form-control" id="inv_item_name_edit_'+item_no_edit+'" name="inv_item_name[]"/></td>';
    html += '<td><textarea class="form-control" id="inv_item_desc_edit_'+item_no_edit+'" name="inv_item_desc[]"></textarea></td>';
    html += '<td><input class="form-control update_price_edit number text-center" data-no="'+item_no_edit+'" id="inv_item_qty_edit_'+item_no_edit+'" name="inv_item_qty[]"/></td>';
    html += '<td><input class="form-control update_price_edit number text-center" data-no="'+item_no_edit+'" id="inv_item_price_edit_'+item_no_edit+'" name="inv_item_price[]"/></td>';
    html += '<td class="text-right" id="inv_item_subtotal_edit_'+item_no_edit+'">$0.00</td>';
    if(item_no_edit > 1)
        html += '<td><button type="button" class="btn btn-sm btn-outline-danger btn-del-item-edit" data-no="'+item_no_edit+'"><i class="fas fa-trash"></i></button></td>'
    html += '<input type="hidden" name="subtotal[]" id="inv_item_input_subtotal_edit_'+item_no_edit+'"/>';
    html+="</tr>";
    
    item_no_edit++;
    $("#edit_inv_items").append(html);
}

function resetModalNewInvoice(){
    $("#search_account").val("");
    $("#ivn_acc_id").val("");
    $("#inv_title").val("");
    $("#inv_desc").val("");
    let html = '<tr data-no="1">';
    html += '<td><input class="form-control" id="inv_item_name_1" name="inv_item_name"/></td>';
    html += '<td><textarea class="form-control" id="inv_item_desc_1" name="inv_item_desc"></textarea></td>';
    html += '<td><input class="form-control update_price number text-center" data-no="1" id="inv_item_qty_1" name="inv_item_qty"/></td>';
    html += '<td><input class="form-control update_price number text-center" data-no="1" id="inv_item_price_1" name="inv_item_price"/></td>';
    html += '<td class="text-right" id="inv_item_subtotal_1">$0.00</td>';
    html += '<input type="hidden" name="subtotal[]" id="inv_item_input_subtotal_1"/>';
    html += '</tr>';
    $("#inv_items").html(html);
}

function resetModalNewPayment(){
//    $("#frm_new_payment").trigger("reset");
    $("#amt_rec").val(0);
    $("#amt_bal_text").val($("#amt_due_text").val());
//    $("#amt_rec").trigger("keyup");
}

function newInvoice(){
    
    toast_notification("Action!", "Attempting to create invoice, please wait.", "top-right", 1);
    let postData = $("#frm_new_invoice").serialize()+"&opt=2";
    $.post(url, postData, function(jsonResponse){
        
        let serverResponse = JSON.parse(jsonResponse)
        if(serverResponse["success"] == 1){
            $("#new_invoice_modal").modal("hide");
            $("#invoice_content").slideUp("fast");
            $("#loading_div").slideDown("fast");
            loadInvoices();
        }else{
            handleError(jsonResponse);
        }
        
    });
}

function editInvoice(){
    
    toast_notification("Action!", "Attempting to edi invoice, please wait.", "top-right", 1);
    let postData = $("#frm_edit_invoice").serialize()+"&opt=11";
    $.post(url, postData, function(jsonResponse){
        
        let serverResponse = JSON.parse(jsonResponse)
        if(serverResponse["success"] == 1){
            $("#edit_invoice_modal").modal("hide");
            $("#invoice_content").slideUp("fast");
            $("#loading_div").slideDown("fast");
            loadInvoices();
        }else{
            handleError(jsonResponse);
        }
        
    });
}

function loadPayments(id){
    toast_notification("Action!", "Attempting to load payments, please wait.", "top-right", 1);
    $("#btn_new_payment").attr("data-id", id);
    $("#payments_modal").modal("show");
    $.get(url, {opt:4, id:id}, function(jsonResponse){
        let serverResponse = JSON.parse(jsonResponse);
        let paymentData = serverResponse["data"];
        let html = "";
        
        if(paymentData.length > 0){
            
            
            html += '<div class="table-responsive">';
            html += '<table class="table table-hover">';
            html += '<thead>';
            html += '<tr>';
            html += '<th style="text-align:center;">No.</th>';
//            html += '<th>Transaction</th>';
            html += '<th>PrevBal.</th>';
            html += '<th>Recieved</th>';
            html += '<th>NewBal.</th>';
            html += '<th>Method</th>';
            html += '<th>Details</th>';
            html += '<th>Cashier</th>';
            html += '<th style="text-align:center;">Date</th>';
            html += '<th style="text-align:center;">Status</th>';
            html += '<th style="text-align:center;">Actions</th>';
            html += '</tr>';
            html += '</thead>';
            html += '<tbody>';
            for(let i = 0; i < paymentData.length; i++ ){
                html += '<tr>';
                html += '<td align="center">'+paymentData[i].no+'</td>';
//                html += '<td><h5>Amt. Recieved:</h5>$'+paymentData[i].amtr+'<br/><h5>Prev. Balance:</h5>$'+paymentData[i].prevb+'<br/><h5>New Balance:</h5>$'+paymentData[i].currb+'<br/></td>';
                html += '<td>$'+paymentData[i].prevb+'</td>';
                html += '<td>$'+paymentData[i].amtr+'</td>';
                html += '<td>$'+paymentData[i].currb+'</td>';
                html += '<td>'+paymentData[i].method+'</td>';
                html += '<td>';
                html += '<h5>Receptor:</h5>'+paymentData[i].recp;
                html += '</td>';
                html += '<td>'+paymentData[i].by+'</td>';
                html += '<td align="center">'+paymentData[i].date+'</td>';
                if(paymentData[i].status == 1)
                    html += '<td align="center" style="color:green;">Active</td>';
                else
                    html += '<td align="center" style="color:red;">Canceled</td>';
                html += '<td align="center">';
                html += '<div class="btn-group" role="group">';
                html += '<a href="./system_assets/php/reports/receipt_generator.php?id='+paymentData[i].id+'" target="_blank" type="button" class="btn btn-sm btn-secondary"><i class="fas fa-print"></i></a>';
                if(paymentData[i].status == 1){
                    html += '<button type="button" class="btn btn-sm btn-outline-info btn-payment-edit" data-id="'+paymentData[i].id+'" data-person="'+paymentData[i].recp+'" data-amtr="'+paymentData[i].amtr+'" data-amtp="'+paymentData[i].prevb+'" data-amtb="'+paymentData[i].currb+'" data-method="'+paymentData[i].id_method+'" data-date="'+paymentData[i].date_o+'"><i class="fas fa-edit"></i></button>';
                    html += '<button type="button" class="btn btn-sm btn-outline-danger btn-cancel-payment" data-id="'+paymentData[i].id+'"><i class="fas fa-ban"></i></button>';
                }
//                else{
//                    html += '<i>Actions Unavailable</i>';
//                }
                    html += '</div>';
                html += '</td>';
                html += '</tr>';
            }
            html += '</tbody>';
            html += '</table>';
            html += '</div>';
            
        }else{
            html += "<h5 class='card-subtitle'>No payments registered for the current invoice.</h5>"
        }
        $("#payments_container").html(html);
        $("#payments_modal").modal("show");
    });
}

function newPayment(){
    
    if($("#amt_rec").val() < 1){
        toast_notification("Warning!", "Amount received must be at least $1.00.", "top-right", 3);
        $("#amt_rec").focus();
        return;
    }
    
    if($("#meth_pay").val() == 0){
        toast_notification("Warning!", "You must select a method of payment.", "top-right", 3);
        $("#meth_pay").focus();
        return;
    }
    
    toast_notification("Action!", "Attempting to register payment, please wait...", "top-right", 1);
    let postData = $("#frm_new_payment").serialize()+"&opt=6";
    $.post(url, postData, function(jsonResponse){
        
        let serverResponse = JSON.parse(jsonResponse);
        if(serverResponse["success"] == 1){
            $("#new_payment_modal").modal("hide");
            $("#payments_modal").modal("hide");
            loadInvoices();
            window.open("./system_assets/php/reports/receipt_generator.php?id="+serverResponse["idp"], '_blank').focus();
        }else{
            handleError(jsonResponse);
        }
    });
}

function cancelInvoice(id){
    toast_notification("Action!", "Attempting to cancel invoice, please wait...", "top-right", 1);
    $.post(url, {opt:7, id:id}, function(jsonResponse){
        
        let serverResponse = JSON.parse(jsonResponse);
        if(serverResponse["success"] == 1){
            toast_notification("Action!", "Invoice has been canceled successfully!", "top-right", 0);
            loadInvoices();
        }else{
            handleError(jsonResponse);
        }
    });
}

function cancelPayment(id){
    toast_notification("Action!", "Attempting to cancel payment, please wait...", "top-right", 1);
    $.post(url, {opt:8, id:id}, function(jsonResponse){
        
        let serverResponse = JSON.parse(jsonResponse);
        if(serverResponse["success"] == 1){
            toast_notification("Action!", "Payment has been canceled successfully!", "top-right", 0);
            $("#payments_modal").modal("hide");
            loadInvoices();
        }else{
            handleError(jsonResponse);
        }
    });
}

function editPayment(){
    toast_notification("Action!", "Attempting to update payment details, please wait...", "top-right", 1);
    let postData = $("#frm_edit_payment").serialize()+"&opt=9";
    $.post(url, postData, function(jsonResponse){
        
        let serverResponse = JSON.parse(jsonResponse);
        if(serverResponse["success"] == 1){
            toast_notification("Action!", "Payment has been canceled successfully!", "top-right", 0);
            loadInvoices();
            $("#edit_payment_modal").modal("hide");
            $("#payments_modal").modal("hide");
        }else{
            
            handleError(jsonResponse);
        }
        
    });
}

function loadInvoiceDetails(id){
    toast_notification("Action!", "Loading details, please wait...", "top-right", 1);
    $("#invoice_details_modal").modal("show");
    $.post('./system_assets/php/controllers/accounts.php', {opt: 11, id: id}, function(jsonResponse){
        
        let serverResponse = JSON.parse(jsonResponse);
        let details = serverResponse.data;
        let html = "";
        
        for(let i = 0; i < details.length; i++){
                
            let price = parseFloat(details[i].price)
            let subtotal = price * parseFloat(details[i].qty);
            html += '<tr id="tr_new_edit_'+(i+1)+'" data-no="'+(i+1)+'">';
            html += '<td><input class="form-control" id="inv_item_name_edit_'+(i+1)+'" name="inv_item_name[]" value="'+details[i].item+'"/></td>';
            html += '<td><textarea class="form-control" id="inv_item_desc_edit_'+(i+1)+'" name="inv_item_desc[]">'+details[i].desc+'</textarea></td>';
            html += '<td><input class="form-control update_price_edit number text-center" data-no="'+(i+1)+'" id="inv_item_qty_edit_'+(i+1)+'" name="inv_item_qty[]" value="'+details[i].qty+'"/></td>';
            html += '<td><input class="form-control update_price_edit number text-center" data-no="'+(i+1)+'" id="inv_item_price_edit_'+(i+1)+'" name="inv_item_price[]" value="'+price.toFixed(2)+'"/></td>';
            html += '<td class="text-right" id="inv_item_subtotal_edit_'+(i+1)+'">$'+subtotal.toFixed(2)+'</td>';
            if(i > 0)
                html += '<td><button type="button" class="btn btn-sm btn-outline-danger btn-del-item-edit" data-no="'+(i+1)+'"><i class="fas fa-trash"></i></button></td>'
            html += '<input type="hidden" name="subtotal[]" id="inv_item_input_subtotal_edit_'+(i+1)+'" value="'+subtotal+'"/>';
            html += '</tr>';
            item_no_edit++;
        }
        
        
        $("#edit_inv_items").slideUp("fast", function(){
            $("#edit_inv_items").html(html);
            $("#edit_inv_items").slideDown("fast");
        });
    });
}