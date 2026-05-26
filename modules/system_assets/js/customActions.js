$(document).ready(function() {
    $('#myTable').DataTable();
});
$('#example23').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copy', 'excel', 'pdf', 'print'
        ]
    });