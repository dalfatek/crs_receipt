function loadMenu(){
    
    let menu = '';
    //*************
    //**DASHBOARD**
    //*************
    menu += '<li>';
    menu += '<a class="has-arrow" href="index.html" aria-expanded="false"><i class="mdi mdi-gauge"></i><span class="hide-menu">Dashboard </span></a>';       
    menu += '</li>';
    //************
    //**ACCOUNTS**
    //************
    menu += '<li>';
    menu += '<a class="has-arrow " href="accounts.html" aria-expanded="false"><i class="mdi mdi-account"></i><span class="hide-menu">Accounts</span></a>';
    menu += '</li>';
    //************
    //**INVOICES**
    //************
    menu += '<li class="three-column">';
    menu += '<a class="has-arrow" href="invoices.html" aria-expanded="false"><i class="mdi mdi-file-document"></i><span class="hide-menu">Invoices</span></a>';
    menu += '</li>';
    //************
    //**PAYMENTS**
    //************
    menu += '<li class="three-column">';
    menu += '<a class="has-arrow" href="payments.html" aria-expanded="false"><i class="mdi mdi-cash-multiple"></i><span class="hide-menu">Payments</span></a>';
    menu += '</li>';
    //***********
    //**REPORTS**
    //***********
    menu += '<li>';
    menu += '<a class="has-arrow " href="#" aria-expanded="false"><i class="mdi mdi-file-chart"></i><span class="hide-menu">Reports</span></a><ul aria-expanded="false" class="collapse">';
    menu += '<li><a href="#" data-toggle="modal" data-target="#reportCashierModal">Cashier Sales</a></li>';
    menu += '<li><a href="#" data-toggle="modal" data-target="#reportPaymentModal">Payment Report(PDF)</a></li>';
    menu += '<li><a href="#" data-toggle="modal" data-target="#reportPaymentExcelModal">Payment Report(Excel)</a></li>';
    menu += '<li><a href="#" data-toggle="modal" data-target="#reportStatementModal">Statement</a></li>';
    menu += '</ul></li>';
    //***********
    //**USERS**
    //***********
    menu += '<li class="three-column">';
    menu += '<a class="has-arrow" href="users.html" aria-expanded="false"><i class="mdi mdi-account-card-details"></i><span class="hide-menu">Users</span></a>';
    menu += '</li>';
    
    $("#sidebarnav").html(menu);
}