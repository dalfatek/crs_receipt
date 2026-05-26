var url = './system_assets/php/controllers/payments.php';
$(document).ready(function(){
    loadPayments();
    
    $("#frm_payment_search").submit(function(e){
        e.preventDefault();
        loadPaymentsDate();
    })
    
    $(document).on("click", ".btn-cancel", function(){
        cancelPayment($(this).attr("data-id"));        
    });
    
    $(document).on("click", ".btn-del", function(){
        deletePayment($(this).attr("data-id"));        
    });
    
});

function loadPayments(){
    
    $.get(url, {opt:1}, function(json){
        
        let serverResponse = JSON.parse(json);
        let arr = serverResponse.data;
        let html = "";
        if(arr.length > 0){
            html += '<div class="table-responsive">';
            html += '<table id="pay_tble" class="table table-hover">';
            html += '<thead>';
            html += '<tr>';
            html += '<th>#</th>';
            html += '<th>Received</th>';
            html += '<th>Recepient</th>';
            html += '<th>Payment</th>';
            html += '<th>Cashier</th>';
            html += '<th>Date</th>';
            html += '<th>Status</th>';
            html += '<th>Actions</th>';
            html += '</tr>';
            html += '</thead>';
            html += '<tbody>';

            for(let i = 0; i < arr.length; i++){

                html += '<tr>';
                html += '<td>'+arr[i].no+'</td>';
                html += '<td>'+arr[i].amt_r+'</td>';
                html += '<td>'+arr[i].rec_n+'</td>';
                html += '<td>'+arr[i].method+'</td>';
                html += '<td>'+arr[i].user+'</td>';
                html += '<td>'+arr[i].date+'</td>';
                html += '<td>';
                if(arr[i].status == 1)
                    html += "<span style='color:green'>Active</span>";
                else
                    html += "<span style='color:red'>Canceled</span>";
                html += '</td>';
                html += '<td class="text-center">';
                html += '<div class="btn-group" role="group">';
                html += '<a href="./system_assets/php/reports/receipt_generator.php?id='+arr[i].id_p+'" target="_blank" type="button" class="btn btn-sm btn-secondary"><i class="fas fa-print"></i></a>';
                if(arr[i].status == 1)
                    html += '<button class="btn btn-sm btn-outline-danger btn-cancel" data-id="'+arr[i].id_p+'"><i class="fas fa-ban"></i></button>';
                else
                    html += '<button class="btn btn-sm btn-outline-danger btn-del" data-id="'+arr[i].id_p+'"><i class="fas fa-trash"></i></button>';
                html += '</div>';
                html += '</td>';
                html += '</tr>';

            }

            html += '</tbody>';
            html += '</table>';
            html += '</div>';
        }else{
            html = "No payments made today.";
        }
        $("#payment_content").html(html);
        $("#pay_tble").dataTable({
            "order": [[ 5, "desc" ]]
        });
        $("#loading_div").slideUp("fast");
        $("#payment_content").slideDown("fast");
        
    });
}

function loadPaymentsDate(){
    $("#payment_content").slideUp("fast");
    $("#loading_div").slideDown("fast");
    
    let data = $("#frm_payment_search").serialize()+"&opt=2"
    
    $.get(url, data, function(json){
        
        let serverResponse = JSON.parse(json);
        let arr = serverResponse.data;
        let html = '';
        
        if(arr.length > 0){
            html += '<div class="table-responsive">';
            html += '<table id="pay_tble" class="table table-hover">';
            html += '<thead>';
            html += '<tr>';
            html += '<th>#</th>';
            html += '<th>Received</th>';
            html += '<th>Recepient</th>';
            html += '<th>Payment</th>';
            html += '<th>Cashier</th>';
            html += '<th>Date</th>';
            html += '<th>Status</th>';
            html += '<th>Actions</th>';
            html += '</tr>';
            html += '</thead>';
            html += '<tbody>';

            for(let i = 0; i < arr.length; i++){

                html += '<tr>';
                html += '<td>'+arr[i].no+'</td>';
                html += '<td>'+arr[i].amt_r+'</td>';
                html += '<td>'+arr[i].rec_n+'</td>';
                html += '<td>'+arr[i].method+'</td>';
                html += '<td>'+arr[i].user+'</td>';
                html += '<td>'+arr[i].date+'</td>';
                html += '<td>';
                if(arr[i].status == 1)
                    html += "<span style='color:green'>Active</span>";
                else
                    html += "<span style='color:red'>Canceled</span>";
                html += '</td>';
                html += '<td>';
                html += '<a href="./system_assets/php/reports/receipt_generator.php?id='+arr[i].id_p+'" target="_blank" type="button" class="btn btn-sm btn-secondary"><i class="fas fa-print"></i></a>';
                if(arr[i].status == 1)
                    html += '<button class="btn btn-sm btn-outline-danger btn-cancel" data-id="'+arr[i].id_p+'"><i class="fas fa-ban"></i></button>';
                else
                    html += '<button class="btn btn-sm btn-outline-danger btn-del" data-id="'+arr[i].id_p+'"><i class="fas fa-trash"></i></button>';
                html += '</td>';
                html += '</tr>';

            }

            html += '</tbody>';
            html += '</table>';
            html += '</div>';
        }else{
            html = "No payments found.";
        }
        $("#payment_content").html(html);
        $("#pay_tble").dataTable({
            "order": [[ 5, "desc" ]]
        });
        $("#loading_div").slideUp("fast");
        $("#payment_content").slideDown("fast");
        $("#search_modal").modal("hide");
        
    });
    
}

function cancelPayment(id){
    $.confirm({
        title: 'CANCEL PAYMENT!',
        content: 'Are you sure you want to cancel payment? This action will make void the receipt.',
        type: 'red',
        typeAnimated: true,
        buttons: {
            Yes: {
                btnClass: 'btn-red',
                action: function(){
                    sendCancelRequest(id);
                }
            },
            No: function(){}
        }
    });
}

function sendCancelRequest(id){
    console.log(id);
    var myConfirm = $.confirm({
        title: 'Canceling',
        content: 'Please wait while we cancel the payment!',
        icon: 'fa fa-spinner fa-spin',
        type: 'purple',
        typeAnimated: true,
        buttons: {
            Ok: {
                btnClass: "hide",
                action: function () {
                    
                }
            }
        }
        
    });
    
    $.get(url, {opt: 3, id: id, status: 0}, function(json){
        myConfirm.close();
        let response = JSON.parse(json);
        if(response.success == 1){
            $("#payment_content").slideUp("fast");
            $("#loading_div").slideDown("fast");
            $.confirm({
                title: 'Success!',
                content: 'The payment was succesfully canceled.',
                type: 'green',
                typeAnimated: true,
                buttons: {
                    Ok: {
                        btnClass: 'btn-green',
                        action: function(){loadPayments();}
                    }
                }
            });
        }else{
            $.confirm({
                title: 'Canceling Unsuccessful!',
                content: response.message,
                type: 'red',
                typeAnimated: true,
                buttons: {
                    tryAgain: {
                        text: "Try Again",
                        btnClass: 'btn-red',
                        action: function(){
                            sendCancelRequest(id);
                        }
                    },
                    No: function(){}
                }
            });
        }
    });
}

function deletePayment(id){
    $.confirm({
        title: 'DELETE PAYMENT!',
        content: 'Are you sure you want to delete payment? This action will erase the payment from the system and cannot be undone.',
        type: 'red',
        icon: 'fas fa-trash',
        typeAnimated: true,
        buttons: {
            Yes: {
                btnClass: 'btn-red',
                action: function(){
                    sendDeleteRequest(id);
                }
            },
            No: function(){}
        }
    });
}

function sendDeleteRequest(id){
    console.log(id);
    var myConfirm = $.confirm({
        title: 'Deleting',
        content: 'Please wait while we delete the payment!',
        icon: 'fa fa-spinner fa-spin',
        type: 'dark',
        typeAnimated: true,
        buttons: {
            Ok: {
                btnClass: "hide",
                action: function () {
                    
                }
            }
        }
        
    });
    
    $.get(url, {opt: 4, id: id}, function(json){
        myConfirm.close();
        let response = JSON.parse(json);
        if(response.success == 1){
            $("#payment_content").slideUp("fast");
            $("#loading_div").slideDown("fast");
            $.confirm({
                title: 'Success!',
                content: 'The payment was succesfully deleted.',
                type: 'green',
                typeAnimated: true,
                buttons: {
                    Ok: {
                        btnClass: 'btn-green',
                        action: function(){loadPayments();}
                    }
                }
            });
        }else{
            $.confirm({
                title: 'Deleting Unsuccessful!',
                content: response.message,
                type: 'red',
                typeAnimated: true,
                buttons: {
                    tryAgain: {
                        text: "Try Again",
                        btnClass: 'btn-red',
                        action: function(){
                            sendDeleteRequest(id);
                        }
                    },
                    No: function(){}
                }
            });
        }
    });
}