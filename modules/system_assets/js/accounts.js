$(document).ready(function(){
    checkAll.checked = false;
    loadAccountTypes();
    loadMethodOfPayment();
    getAccounts();
    
    var date=new Date()
    current_date = date.toISOString().slice(0,10);
    $('#date_payment').val(current_date);
    
    $('body').tooltip({
        selector: '[data-toggle="tooltip"]'
    });
    
    //--////////////////////////////////////////\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
    //--/////////////////////////////////FORM SUBMITS\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
    $("#frm_new_account").submit(function(e){
        e.preventDefault();
        newManualAccount();
    });
    
    $("#frm_edit_account").submit(function(e){
        e.preventDefault();
        editAccount();
    });
    
    $("#frm_new_payment").submit(function(e){
        e.preventDefault();
        newPayment();
    });
    //--/////////////////////////////////FORM SUBMITS\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
    //--////////////////////////////////////////\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
    
    //--////////////////////////////////////////\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
    //--/////////////////////////////////BUTTON CLICKS\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
    $(document).on("click", ".NCust", function(){ 
        $("#new_account_modal").modal("show");
    });
    
    $(document).on("click", ".SyncStd", function(){ 
        $('#msg').removeAttr('hidden');
        $("#sync_modal").modal("show");
    });
    
    $(document).on("click", ".btn-edit-acc", function(){ 
        $("#edit_account_name").val($(this).attr("data-name"));
        $("#edit_reference_number").val($(this).attr("data-id-gen"));
        $("#edit_id_account_type").val($(this).attr("data-id-acc-type"));
        $("#edit_id_acc").val($(this).attr("data-id"));
        $("#edit_account_modal").modal("show");
    });
    
    $(document).on("click", ".btn-hist", function(){ 
        loadTransactionHist($(this).attr("data-id"));
    });
    
    $(document).on("click", ".btn-invoices", function(){ 
        loadInvoices($(this).attr("data-id"));
    });
    
    $(document).on("click", ".btn-details", function(){ 
        loadInvoiceDetails($(this).attr("data-id"));
    });
    
    $(document).on("click", ".btn-new-payment", function(){ 
        let bal_txt = parseFloat($(this).attr("data-bal"));
        
        bal_txt = bal_txt.toFixed(2);
        $("#new_payment_modal").modal("show");
        $("#amt_due_text").val("$ "+bal_txt);
//        $("#amt_due_text").val("$ "+(200).toFixed(2));
        $("#amt_due").val($(this).attr("data-bal"));
        $("#payment_rec_name").val($(this).attr("data-account"));
        $("#id_invoice_payment").val($(this).attr("data-id"));
        
    });
    
    $("#btn_scan").click(function(){
        $('#loader').removeAttr('hidden');
        SyncToCRS();
    });
    $("#closeMod").click(function(){
        location.reload();
    });

    $('#btn_sync_insert').on('click', function() { 
        
            var selectedarray = []; 
            $("input:checked").each(function() { 
                
                //array.push($(this).attr("data-id")); 
                selectedarray.push( {
                    stid: $(this).attr("data-id"),
                    name: $(this).attr("data-name")  } );
                }); 
            var selectedArrJSON = JSON.stringify(selectedarray);
            GetSelected(selectedArrJSON);
        }); 
     
    $("#checkAll").click(function () {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });
    //--////////////////////////////////////////\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
    //--/////////////////////////////////BUTTON CLICKS\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
   
    //--////////////////////////////////////////\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
    //--//////////////////////////////////STATE CHANGE\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
    let check_count = 0;//variable to enable sync btn 
     $(document).on('change', '.chkListItem', function(e){
        e.preventDefault();
        if($(this).is(':checked')){ check_count+=1;}else{ check_count-=1;}
        if(check_count>0){$('#btn_sync_insert').removeAttr('disabled');}
         else if(check_count<=0){ $("#btn_sync_insert").attr("disabled",true);}
    });
    $(document).on('change', '.checkAll', function(e){
        e.preventDefault();
        if($(this).is(':checked')){ check_count+=1;}else{check_count-=1;}
        if(check_count>0){$('#btn_sync_insert').removeAttr('disabled');}
         else if(check_count<=0){ $("#btn_sync_insert").attr("disabled",true);} 
    });
    
    $(document).on("change keyup paste", "#amt_rec", function(){
        
        let amtRec = $("#amt_rec").val();
        
        if(isNaN(amtRec))
            amtRec = 0;
        
        let balance = $("#amt_due").val() - amtRec;
        
        $("#amt_bal_text").val("$ "+balance.toFixed(2));
        $("#amt_bal").val(balance);
    });
    //--//////////////////////////////////STATE CHANGE\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
    //--////////////////////////////////////////\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
    
    //--////////////////////////////////////////\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
    //--//////////////////////////////////MODAL CHANGE\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
    $("#trans_hist_modal").on("hidden.bs.modal", function(){
        $("#trans_hist_cont").html("Loading Content.....");
    });
    
    $("#invoices_modal").on("hidden.bs.modal", function(){
        $("#invoices_cont").html("Loading invoices.....");
    });
    
    $("#new_payment_modal").on("hidden.bs.modal", function(){
        $("#frm_new_payment").trigger("reset");
        $("#date_payment").val(current_date);
//        $("#amt_rec").val(0);
    });
    //--//////////////////////////////////MODAL CHANGE\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
    //--////////////////////////////////////////\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\--
});
function loadAccountTypes(){
    $.post("./system_assets/php/controllers/accounts.php", {opt:2}, function(data){   
        let response = JSON.parse(data);
        if(response.success == 1){
            let html = "<option selected disabled>Select Account Type</option>";
            let arr = response.data;
            
            for(let i = 0; i<arr.length; i++){
                html += "<option value='"+arr[i].id_a_t+"'>"+arr[i].account_type+"</option>";
            }
            $("#id_account_type").html(html);
            $("#edit_id_account_type").html(html);
        }else{
            handleError(data);
        }
    });
}
function newManualAccount(){
    $("#btn_save_new_account").slideUp("fast");
    
    let data = $("#frm_new_account").serialize()+"&opt=3";
    console.log(data);
    $.post("./system_assets/php/controllers/accounts.php", data, function(data){
        $("#btn_save_new_account").slideDown("fast");
        let response = JSON.parse(data);
        console.log(response);
        if(response.success == 1){      
            $("#new_account_modal").modal("hide");   
        }else{
            handleError(data);
        }
    });
}

function editAccount(){
    let data = $("#frm_edit_account").serialize()+"&opt=8";
    $("#btn_edit_new_account").slideUp("fast");
    $.post("./system_assets/php/controllers/accounts.php", data, function(data){
        $("#btn_edit_new_account").slideDown("fast");
        let response = JSON.parse(data);
        console.log(response);
        if(response.success == 1){      
            $("#edit_account_modal").modal("hide");
            getAccounts();
        }else{
            handleError(data);
        }
    });
}

function getAccounts(){
    $.get("./system_assets/php/controllers/accounts.php", {opt: 1}, function(data){
        let response = JSON.parse(data);
       
        if(response.success == 1){
            
            $("#studCount").html(response.stcount);
            $("#custCount").html(response.cuscount);
            $("#totCount").html(response.totcount);
            $("#venCount").html(response.vencount);
            
            $("#loading_div").slideUp("fast");
            var accountsArr = response.data;
            var accountsTable = '<div class="table-responsive">';
            accountsTable += '<table id="accountsDataTable" class="table table-hover">';
            accountsTable += '<thead>';
            accountsTable += '<tr>';
            accountsTable += '<th> Account ID </th>';
            accountsTable += '<th> Account Name </th>';
            accountsTable += '<th> Ref. No. </th>';
            accountsTable += '<th> Balance </th>';
            accountsTable += '<th class="text-center"> Status </th>';
            accountsTable += '<th class="text-center"> Type </th>';
            accountsTable += '<th class="text-center"> Options </th>';
            accountsTable += '</tr>';
            accountsTable += '</thead>';
            accountsTable += '<tbody>';

           for(var i = 0; i < accountsArr.length; i++){
                color = "";
                if(accountsArr[i].balance > 0)
                    color = "color:red";
                else if(accountsArr[i].balance < 0)
                    color = "color:green";
                accountsTable += '<tr>';
                accountsTable += '<td><b>'+accountsArr[i].id_acc+'</b></td>';
                accountsTable += '<td>'+accountsArr[i].acc_name+'</td>';
                accountsTable += '<td>'+accountsArr[i].ref_num+'</td>';
                accountsTable += '<td><span style="'+color+'">'+accountsArr[i].balance+'</span></td>';
                accountsTable += '<td class="text-center">';
                                //IF INACTIVE
                                if(accountsArr[i].status == 0)
                                    accountsTable += '<span class="label label-light-danger" style="margin-right: 5px;">Inactive</span>';
                                //IF ACTIVE
                                else if(accountsArr[i].status == 1)
                                    accountsTable += '<span class="label label-light-info" style="margin-right: 5px;">Active</span>';
                                //IF NULL
                                if(accountsArr[i].status == null)
                                    accountsTable += '<span class="label label-light-inverse" style="margin-right: 5px;">Unassigned</span>';
                accountsTable += '</td>';
                accountsTable += '<td class="text-center">'+accountsArr[i].acc_type+'</td>';
                accountsTable += '<td class="text-center">';
                accountsTable += '<div class="btn-group" role="group">';
               
                accountsTable += '<button id="daily_'+accountsArr[i].id_acc+'" type="button" class="btn btn-outline-primary btn-edit-acc" data-toggle="tooltip" data-placement="left" title="" data-original-title="Edit Account" data-id="'+accountsArr[i].id_acc+'" data-name="'+accountsArr[i].acc_name+'" data-id-gen="'+accountsArr[i].ref_num+'" data-id-acc-type="'+accountsArr[i].id_acc_type+'"><i class="far fa-edit"></i></button>';
               
                accountsTable += '<button id="daily_'+accountsArr[i].id_acc+'" type="button" class="btn btn-outline-primary btn-invoices" data-toggle="tooltip" data-placement="left" title="" data-original-title="Make Payment" data-id="'+accountsArr[i].id_acc+'" data-id-gen="'+accountsArr[i].ref_num+'"><i class="far fa-money-bill-alt"></i></button>';
               
                accountsTable += '<button id="daily_'+accountsArr[i].id_acc+'" type="button" class="btn btn-outline-primary btn-hist" data-toggle="tooltip" data-placement="left" title="" data-original-title="Transation History" data-id="'+accountsArr[i].id_acc+'" data-id-gen="'+accountsArr[i].ref_num+'"><i class="fas fa-history"></i></button>';
                
                accountsTable += '</div>';
                accountsTable += '</td>';
                accountsTable += '</tr>';
            }

            accountsTable += '</tbody>';
            accountsTable += '</table>';
            accountsTable += '</div>';

            $("#accounts_table_cont").html(accountsTable);
            $('#accountsDataTable').DataTable();
        
        }else{
            handleError(data);
        }
    });
}
function SyncToCRS(){
     $.get("./system_assets/php/controllers/accounts.php", {opt: 4}, function(data){
        let response = JSON.parse(data);
        if(response.success == 1){
            $("#loading_div").slideUp("fast");
            
            var stAccArr = response.data;
            var stAccTable = '<div class="table-responsive">';
            stAccTable += '<form>'
            stAccTable += '<table id="stAccDataTable" class="table table-hover">';
            stAccTable += '<thead>';
            stAccTable += '<tr>';
            stAccTable += '<th> Student ID </th>';
            stAccTable += '<th> Student Name </th>';
            stAccTable += '<th class="text-center">Import</th>';
            stAccTable += '</tr>';
            stAccTable += '</thead>';
            stAccTable += '<tbody>';
                 for(var i = 0; i < stAccArr.length; i++){
                    stAccTable += '<tr>';
                    stAccTable += '<td><b>'+stAccArr[i].id_sch_st+'</b></td>';
                    stAccTable += '<td>'+stAccArr[i].st_name+'</td>';
                    stAccTable += '<td class="text-center">';
                    stAccTable += '<div id="list" class="list-item" role="group">';
                     stAccTable += '<input id="'+stAccArr[i].id_sch_st+'" type="checkbox" data-toggle="tooltip" data-id="'+stAccArr[i].id_sch_st+'" data-name="'+stAccArr[i].st_name+'" class="chkListItem" data-placement="left" title="" data-original-title="Import to Receipt system">'
                     
                    stAccTable += '</div>';
                    stAccTable += '</td>';
                    stAccTable += '</tr>';
                 }
            
            stAccTable += '</tbody>';
            stAccTable += '</table>';
            stAccTable += '</form>'
            stAccTable += '</div>';
            
            $("#stAccTable_Select").html(stAccTable);
            $('#stAccDataTable').DataTable(); 
            $('#chkBoxMain').removeAttr('hidden');
        }else{ 
            $('#errmsg').removeAttr('hidden');
            $("#loader").attr("hidden",true);
            $("#errmsg").html(response.message);
        } 
     });
    $("#msg").attr("hidden",true);
}
function GetSelected(selectedArrJSON) {
        $.confirm({
            theme: 'supervan',
            icon: 'fas fa-warning',
            title: 'Sync accounts',
            content: 'Are you sure you want to import all selected students from CRS system? Accepting this will <b>CREATE A NEW</b>account on the receipt system for each student selected.',
            type: 'yellow',
            typeAnimated: true,
            animationBounce: 2,
            columnClass: 'col-md-6 col-md-offset-6',
            buttons: {
                Yes: function () {
//                    alert("yes");
                        $.post("./system_assets/php/controllers/accounts.php", {info:selectedArrJSON,opt:5}, function(data){
                        let response = JSON.parse(data);
                        if(response.success == 1){    
                           alert("success");  
                        }else{
                            handleError(data);
                        }
                        location.reload();
                    });
                },
                No: function () {
                    
                }
            }
        });

    }

function loadTransactionHist(id){
    $("#trans_hist_modal").modal("show");
    $.get("./system_assets/php/controllers/accounts.php", {opt: 6, id: id}, function(json){
        
        let response = JSON.parse(json);
        let transactions = response.data;
        let html = "";
        
        if(transactions.length > 0){
            
            html += '<div class="table-responsive">';
            html += '<table id="tbl_transactions" class="table table-hover">';
            html += '<thead>';
            html += '<tr>';
            html += '<th>Invoice</th>';
            html += '<th>Payment</th>';
            html += '<th>Amount</th>';
            html += '<th>Method</th>';
//            html += '<th>Reciever</th>';
            html += '<th>Cashier</th>';
            html += '<th>Date</th>';
            html += '<th>Status</th>';
            html += '<th>Options</th>';
            html += '</tr>';
            html += '</thead>';
            html += '<tbody>';
            
            for(let i = 0; i < transactions.length; i++){
                html += '<tr>';
                html += '<td>'+transactions[i].id_in+'</td>';
                html += '<td>'+transactions[i].no+'</td>';
                html += '<td style="color:green">$'+transactions[i].amt+'</td>';
                html += '<td>'+transactions[i].met+'</td>';
//                html += '<td>'+transactions[i].rec+'</td>';
                html += '<td>'+transactions[i].by+'</td>';
                html += '<td>'+transactions[i].date+'</td>';
                html += '<td>';
                if(transactions[i].status == 1)
                    html += '<span style="color:green">Active</span>';
                else
                    html += '<span style="color:red">Canceled</span>';
                html += '</td>';
                html += '<td>';
                html += '<a href="./system_assets/php/reports/receipt_generator.php?id='+transactions[i].id_p+'" target="_blank" type="button" class="btn btn-sm btn-secondary"><i class="fas fa-print"></i></a>';
                html += '</td>';
                
                html += '</tr>';
            }
            
            html += '</tbody>';
            html += '</table>';
            html += '</div>';
            
        }else{
            html = "<p class='lead'>This account has no transactions recorded in the system :/</p>"
        }
        
        $("#trans_hist_cont").slideUp(function(){
            $("#trans_hist_cont").html(html);
            $("#tbl_transactions").dataTable({"order": [[ 0, "desc" ]]})
            $("#trans_hist_cont").slideDown();
        });
    });
}

function loadInvoices(id){
    $("#invoices_modal").modal("show");
    $.get("./system_assets/php/controllers/accounts.php", {opt: 7, id: id}, function(json){
        
        let response = JSON.parse(json);
        let invoices = response.data;
        let html = "";
        
        if(invoices.length > 0){
            
            html += '<div class="table-responsive">';
            html += '<table id="tbl_invoices" class="table table-hover">';
            html += '<thead>';
            html += '<tr>';
            html += '<th>#</th>';
            html += '<th>Title</th>';
            html += '<th>Amount</th>';
            html += '<th>Paid</th>';
            html += '<th>Cashier</th>';
            html += '<th>Date</th>';
            html += '<th>Status</th>';
            html += '<th>Options</th>';
            html += '</tr>';
            html += '</thead>';
            html += '<tbody>';
            
            for(let i = 0; i < invoices.length; i++){
                
                let bal = invoices[i].amt - invoices[i].bal;
                
                let color = "green";
                if(invoices[i].amt > invoices[i].bal)
                    color = "red";
                html += '<tr>';
                html += '<td>'+invoices[i].id_in+'</td>';
                html += '<td>'+invoices[i].title+'</td>';
                html += '<td>$'+invoices[i].amt+'</td>';
                html += '<td style="color:'+color+'">$'+invoices[i].bal+'</td>';
                html += '<td>'+invoices[i].by+'</td>';
                html += '<td>'+invoices[i].date+'</td>';
                if(invoices[i].status == 1)
                    html += '<td style="color:green">Active</td>';
                else
                    html += '<td style="color:red">Canceled</td>';
                html += '<td><div class="btn-group" role="group">';
                html += '<button type="button" class="btn btn-secondary btn-details" data-id="'+invoices[i].id_in+'" title="View Details"><i class="fas fa-eye"></i></button>';
                html += '<button type="button" class="btn btn-outline-info btn-new-payment" title="Make Payment" data-id="'+invoices[i].id_in+'" data-bal="'+bal+'" data-account="'+invoices[i].account+'"><i class="far fa-money-bill-alt"></i></button>';
                html += '</div></td>';
                html += '</tr>';
                
            }
            
            html += '</tbody>';
            html += '</table>';
            html += '</div>';
            
        }else{
            html = "<p class='lead'>This account has no recorded of invoices :/</p>"
        }
        
        $("#invoices_cont").slideUp("fast", function(){
            $("#invoices_cont").html(html);
            $("#invoices_cont").slideDown("fast");
        });
        
    });
}

function loadMethodOfPayment(){
    $.get('./system_assets/php/controllers/accounts.php', {opt: 9}, function(jsonResponse){
        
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
    let postData = $("#frm_new_payment").serialize()+"&opt=10";
    $.post('./system_assets/php/controllers/accounts.php', postData, function(jsonResponse){
        
        let serverResponse = JSON.parse(jsonResponse);
        if(serverResponse["success"] == 1){
            $("#new_payment_modal").modal("hide");
            $("#invoices_modal").modal("hide");
            getAccounts();
            window.open("./system_assets/php/reports/receipt_generator.php?id="+serverResponse["idp"], '_blank').focus();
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
        
        if(details.length>0){
            html += '<div class="table-responsive">';
            html += '<table class="table table-hover">';
            html += '<thead>';
            html += '<tr>';
            html += '<th>#</th>';
            html += '<th>Item</th>';
            html += '<th>Description</th>';
            html += '<th class="text-center">Quantity</th>';
            html += '<th class="text-center">Price</th>';
            html += '</tr>';
            html += '</thead>';
            html += '<tbody>';
            
            for(let i = 0; i < details.length; i++){
                
                let price = parseFloat(details[i].price)
                
                html += '<tr>';
                html += '<td>'+(i+1)+'</td>';
                html += '<td>'+details[i].item+'</td>';
                html += '<td>'+details[i].desc+'</td>';
                html += '<td class="text-center">'+details[i].qty+'</td>';
                html += '<td class="text-right" style="color:green">$'+price.toFixed(2)+'</td>';
                html += '</tr>';
            }
            
            html += '</tbody>';
            html += '</table>';
            html += '</div>';
        }else{
            html = "<h4>There were no details found for this invoice.</h4>"
        }
        
        $("#invoice_details_cont").slideUp("fast", function(){
            $("#invoice_details_cont").html(html);
            $("#invoice_details_cont").slideDown("fast");
        });
    });
}