<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('connect.php');

if (isset($_POST['ajax'])) {
    header('Content-Type: application/json; charset=utf-8');

    if ($_POST['ajax'] === 'addInbound') {

        $invoice_no   = mysqli_real_escape_string($con, $_POST['inbound_invoice_no']);
        $invoice_date = mysqli_real_escape_string($con, $_POST['inbound_invoice_date']);
        $qr_code      = mysqli_real_escape_string($con, $_POST['inbound_qr_code']);
        $tyre_type    = mysqli_real_escape_string($con, $_POST['inbound_tyre_type']);
        $tyre_no      = mysqli_real_escape_string($con, $_POST['inbound_tyre_no']);
        $tyre_size    = mysqli_real_escape_string($con, $_POST['inbound_tyre_size']);
        $dot          = mysqli_real_escape_string($con, $_POST['inbound_dot']);
        $year         = mysqli_real_escape_string($con, $_POST['inbound_year']);
        $week         = mysqli_real_escape_string($con, $_POST['inbound_week']);
        $quantity     = mysqli_real_escape_string($con, $_POST['inbound_quantity']);
        $price        = mysqli_real_escape_string($con, $_POST['inbound_price']);

        if (!$invoice_no || !$invoice_date || !$qr_code) {
            echo json_encode(['status'=>'error','message'=>'Required fields missing']);
            exit;
        }

        $check = mysqli_query($con, "SELECT 1 FROM inboundorder WHERE inbound_invoice_no='$invoice_no'");
        if (mysqli_num_rows($check) > 0) {
            echo json_encode(['status'=>'error','message'=>'Invoice number already exists']);
            exit;
        }

        $stmt = mysqli_prepare($con, "INSERT INTO inboundorder 
            (inbound_invoice_no,inbound_invoice_date,inbound_qr_code,
             inbound_tyre_type,inbound_tyre_no,inbound_tyre_size,
             inbound_dot,inbound_year,inbound_week,inbound_quantity,inbound_price)
             VALUES (?,?,?,?,?,?,?,?,?,?,?)");

        mysqli_stmt_bind_param($stmt,"sssssssssss",
            $invoice_no,$invoice_date,$qr_code,$tyre_type,$tyre_no,$tyre_size,
            $dot,$year,$week,$quantity,$price
        );

        if (mysqli_stmt_execute($stmt)) {
            $id = mysqli_insert_id($con);
            $row = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM inboundorder WHERE inbound_id=$id"));
            echo json_encode(['status'=>'success','message'=>'Inbound order added successfully','row'=>$row]);
        } else {
            echo json_encode(['status'=>'error','message'=>mysqli_error($con)]);
        }
        exit;
    }

    if ($_POST['ajax'] === 'deleteInbound') {
        $id = intval($_POST['id']);
        if ($id <= 0) { echo json_encode(['status'=>'error','message'=>'Invalid ID']); exit; }

        $stmt = mysqli_prepare($con, "DELETE FROM inboundorder WHERE inbound_id=?");
        mysqli_stmt_bind_param($stmt,"i",$id);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo json_encode(['status'=>'success','message'=>'Inbound deleted successfully']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Delete failed']);
        }
        exit;
    }
}

$tyres = mysqli_query($con,"SELECT * FROM tyredetails")->fetch_all(MYSQLI_ASSOC);
$inbounds = mysqli_query($con,"SELECT * FROM inboundorder ORDER BY inbound_id DESC")->fetch_all(MYSQLI_ASSOC);

include('nav.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Inbound Order</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>th,td{text-align:center;font-weight:500;}</style>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<style>
    #msg{
            position: sticky;
            top: 110px;
            z-index: 999;
        }

</style>
<body>
<div class="container mt-4">

<h3 class="text-center mb-4">Inbound Order</h3>
<div id="msg"></div>

<form id="inboundForm" class="col-md-6 mx-auto">
    <label>Invoice Number:</label>
    <input type="text" name="inbound_invoice_no" class="form-control mb-2" required autocomplete="off">

    <label>Date:</label>
    <input type="date" name="inbound_invoice_date" class="form-control mb-2" required>

    <label>QR Code:</label>
    <select name="inbound_qr_code" id="inbound_qr_code" class="form-control mb-2" required>
        <option value="">Select QR</option>
        <?php foreach ($tyres as $t) { ?>
        <option value="<?= $t['qr_code']; ?>"
            data-tyretype="<?= $t['tyre_type']; ?>"
            data-tyresize="<?= $t['tyre_size']; ?>"
            data-tyreno="<?= $t['tyre_no']; ?>"
            data-dot="<?= $t['dot']; ?>"
            data-year="<?= $t['year']; ?>"
            data-week="<?= $t['week']; ?>"
            data-quantity="<?= $t['quantity']; ?>"
            data-price="<?= $t['price']; ?>">
            <?= $t['qr_code']; ?>
        </option>
        <?php } ?>
    </select>

    <label>Tyre Type:</label>
    <input type="text" name="inbound_tyre_type" id="inbound_tyre_type" class="form-control mb-2" readonly>
    <label>Tyre No:</label>
    <input type="text" name="inbound_tyre_no" id="inbound_tyre_no" class="form-control mb-2" readonly>
    <label>Tyre Size:</label>
    <input type="text" name="inbound_tyre_size" id="inbound_tyre_size" class="form-control mb-2" readonly>
    <label>DOT:</label>
    <input type="text" name="inbound_dot" id="inbound_dot" class="form-control mb-2" readonly>
    <label>Year:</label>
    <input type="text" name="inbound_year" id="inbound_year" class="form-control mb-2" readonly>
    <label>Week:</label>
    <input type="text" name="inbound_week" id="inbound_week" class="form-control mb-2" readonly>
    <label>Quantity:</label>
    <input type="text" name="inbound_quantity" id="inbound_quantity" class="form-control mb-2" readonly>
    <label>Price:</label>
    <input type="text" name="inbound_price" id="inbound_price" class="form-control mb-2" readonly>

    <button class="btn btn-warning w-100">Submit</button>
</form>

<table class="table table-bordered mt-4">
<thead class="table-warning">
<tr>
<th>Invoice</th><th>Date</th><th>QR</th><th>Type</th><th>No</th>
<th>Size</th><th>DOT</th><th>Year</th><th>Week</th>
<th>Qty</th><th>Price</th><th>Action</th>
</tr>
</thead>
<tbody id="inboundTable">
<?php foreach ($inbounds as $i) { ?>
<tr id="row_<?= $i['inbound_id']; ?>">
<td><?= $i['inbound_invoice_no']; ?></td>
<td><?= $i['inbound_invoice_date']; ?></td>
<td><?= $i['inbound_qr_code']; ?></td>
<td><?= $i['inbound_tyre_type']; ?></td>
<td><?= $i['inbound_tyre_no']; ?></td>
<td><?= $i['inbound_tyre_size']; ?></td>
<td><?= $i['inbound_dot']; ?></td>
<td><?= $i['inbound_year']; ?></td>
<td><?= $i['inbound_week']; ?></td>
<td><?= $i['inbound_quantity']; ?></td>
<td><?= $i['inbound_price']; ?></td>
<td>
<button type="button" class="btn btn-sm btn-danger deleteBtn" data-id="<?= $i['inbound_id']; ?>">Delete</button>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<script>
$(document).ready(function(){

    $('#inbound_qr_code').change(function(){
        let o = this.options[this.selectedIndex];
        $('#inbound_tyre_type').val(o.dataset.tyretype || '');
        $('#inbound_tyre_no').val(o.dataset.tyreno || '');
        $('#inbound_tyre_size').val(o.dataset.tyresize || '');
        $('#inbound_dot').val(o.dataset.dot || '');
        $('#inbound_year').val(o.dataset.year || '');
        $('#inbound_week').val(o.dataset.week || '');
        $('#inbound_quantity').val(o.dataset.quantity || '');
        $('#inbound_price').val(o.dataset.price || '');
    });

$('#inboundForm').submit(function(e){
    e.preventDefault();
    $.post('', $(this).serialize()+'&ajax=addInbound', function(res){
        if(res.status==='success'){
            let r = res.row;
            $('#inboundTable').prepend(`
<tr id="row_${r.inbound_id}">
<td>${r.inbound_invoice_no}</td>
<td>${r.inbound_invoice_date}</td>
<td>${r.inbound_qr_code}</td>
<td>${r.inbound_tyre_type}</td>
<td>${r.inbound_tyre_no}</td>
<td>${r.inbound_tyre_size}</td>
<td>${r.inbound_dot}</td>
<td>${r.inbound_year}</td>
<td>${r.inbound_week}</td>
<td>${r.inbound_quantity}</td>
<td>${r.inbound_price}</td>
<td>
<button class="btn btn-sm btn-danger deleteBtn" data-id="${r.inbound_id}">Delete</button>
</td>
</tr>`);
            
            $('#msg').html('<div class="alert alert-success mx-auto col-md-6">'+res.message+'</div>');
            
            setTimeout(function(){
                $('#msg').fadeOut('slow', function(){ $(this).html('').show(); });
            }, 1000); 

            $('#inboundForm')[0].reset();
            $('#inboundForm input[readonly]').val('');
        } else {
            $('#msg').html('<div class="alert alert-danger mx-auto col-md-6">'+res.message+'</div>');
        }
    }, 'json');
});


    $(document).on('click', '.deleteBtn', function(){
        if(!confirm('Are you sure you want to delete?')) return;
        let id = $(this).data('id');
        $.post('', {ajax:'deleteInbound', id:id}, function(res){
            if(res.status==='success'){
                $('#row_'+id).remove();
                $('#msg').html('<div class="alert alert-success mx-auto col-md-6">'+res.message+'</div>');
            } else {
                alert(res.message);
            }
        }, 'json');
    });

});
</script>

</body>
</html>
