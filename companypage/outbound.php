<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
session_start();
include('connect.php');
if (isset($_POST['ajax']) && $_POST['ajax'] === 'addOutbound') {
    header('Content-Type: application/json');

    $invoice_no   = trim($_POST['outbound_invoice_no'] ?? '');
    $invoice_date = trim($_POST['outbound_invoice_date'] ?? '');
    $dealer_code  = trim($_POST['outbound_dealer_code'] ?? '');
    $company_name = trim($_POST['outbound_company_name'] ?? '');
    $qr_code      = trim($_POST['outbound_qr_code'] ?? '');
    $tyre_type    = trim($_POST['outbound_tyre_type'] ?? '');
    $tyre_size    = trim($_POST['outbound_tyre_size'] ?? '');
    $tyre_no      = trim($_POST['outbound_tyre_no'] ?? '');
    $dot          = trim($_POST['outbound_dot'] ?? '');
    $price        = (float)($_POST['outbound_price'] ?? 0);
    $qty          = (int)($_POST['outbound_qty'] ?? 0);
    $total        = $price * $qty;

    if ($invoice_no === '' || $invoice_date === '' || $dealer_code === '' || $qr_code === '' || $qty <= 0) {
        echo json_encode(['status'=>'error','message'=>'Required fields missing']);
        exit;
    }

    $stmt = mysqli_prepare(
        $con,
        "SELECT outbound_id FROM outboundorder WHERE outbound_invoice_no = ? LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, "s", $invoice_no);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        echo json_encode(['status'=>'error','message'=>'Invoice number already exists']);
        exit;
    }
    mysqli_stmt_close($stmt);

    $stkStmt = mysqli_prepare(
        $con,
        "SELECT SUM(inbound_quantity) FROM inboundorder WHERE inbound_qr_code = ?"
    );
    mysqli_stmt_bind_param($stkStmt, "s", $qr_code);
    mysqli_stmt_execute($stkStmt);
    mysqli_stmt_bind_result($stkStmt, $available_qty);
    mysqli_stmt_fetch($stkStmt);
    mysqli_stmt_close($stkStmt);

    if ($available_qty === null || $available_qty < $qty) {
        echo json_encode(['status'=>'error','message'=>'Insufficient stock']);
        exit;
    }

    $ins = mysqli_prepare($con, "
        INSERT INTO outboundorder
        (outbound_invoice_no,outbound_invoice_date,outbound_dealer_code,
         outbound_company_name,outbound_qr_code,outbound_tyre_type,
         outbound_tyre_size,outbound_tyre_no,outbound_dot,
         outbound_price,outbound_qty,outbound_total_amt)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?)
    ");

    mysqli_stmt_bind_param(
        $ins,
        "ssssssssddid",
        $invoice_no,$invoice_date,$dealer_code,$company_name,
        $qr_code,$tyre_type,$tyre_size,$tyre_no,$dot,
        $price,$qty,$total
    );
    mysqli_stmt_execute($ins);
    $newId = mysqli_insert_id($con);
    mysqli_stmt_close($ins);

    $upd = mysqli_prepare(
        $con,
        "UPDATE inboundorder SET inbound_quantity = inbound_quantity - ? WHERE inbound_qr_code = ?"
    );
    mysqli_stmt_bind_param($upd, "is", $qty, $qr_code);
    mysqli_stmt_execute($upd);
    mysqli_stmt_close($upd);

    $row = mysqli_fetch_assoc(
        mysqli_query($con,"SELECT * FROM outboundorder WHERE outbound_id=$newId")
    );

    echo json_encode(['status'=>'success','row'=>$row]);
    exit;
}

$dealers=[];
$r=mysqli_query($con,"SELECT dealer_code,company_name FROM dealers");
while($d=mysqli_fetch_assoc($r)) $dealers[]=$d;

$tyres=[];
$r=mysqli_query($con,"SELECT * FROM inboundorder WHERE inbound_quantity > 0");
while($t=mysqli_fetch_assoc($r)) $tyres[]=$t;

include('nav.php');
?>

<!DOCTYPE html>
<html>
<head>
<title>Outbound Order</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
th,td{text-align:center;font-weight:500;}
#msg{
            position: sticky;
            top: 110px;
            z-index: 999;
        }
</style>
</head>

<body>
<div class="container mt-4">
<h3 class="text-center mb-3">Outbound Order</h3>
<div id="msg"></div>

<form id="outForm" class="col-md-6 mx-auto">
    <label>Invoice No:</label>
<input class="form-control mb-2" name="outbound_invoice_no" placeholder="Invoice No">
<label>Date:</label>
<input type="date" class="form-control mb-2" name="outbound_invoice_date">
<label>Dealer:</label>
<select name="outbound_dealer_code" id="dealer" class="form-control mb-2">
<option value="">Select Dealer</option>
<?php foreach($dealers as $d){ ?>
<option value="<?= $d['dealer_code'] ?>" data-company="<?= $d['company_name'] ?>">
<?= $d['company_name'] ?> (<?= $d['dealer_code'] ?>)
</option>
<?php } ?>
</select>
<label>Company Name:</label>
<input class="form-control mb-2" name="outbound_company_name" id="company" readonly>
<label>QR Code:</label>
<select name="outbound_qr_code" id="qr" class="form-control mb-2">
<option value="">Select QR</option>
<?php foreach($tyres as $t){ ?>
<option value="<?= $t['inbound_qr_code'] ?>"
data-type="<?= $t['inbound_tyre_type'] ?>"
data-size="<?= $t['inbound_tyre_size'] ?>"
data-no="<?= $t['inbound_tyre_no'] ?>"
data-dot="<?= $t['inbound_dot'] ?>"
data-price="<?= $t['inbound_price'] ?>">
<?= $t['inbound_qr_code'] ?>
</option>
<?php } ?>
</select>
<label>Tyre Type:</label>
<input class="form-control mb-2" name="outbound_tyre_type" id="type" readonly>
<label>Invoice No:</label>
<input class="form-control mb-2" name="outbound_tyre_size" id="size" readonly>
<label>Tyre No:</label>
<input class="form-control mb-2" name="outbound_tyre_no" id="no" readonly>
<label>DOT:</label>
<input class="form-control mb-2" name="outbound_dot" id="dot" readonly>
<label>Price:</label>
<input class="form-control mb-2" name="outbound_price" id="price" readonly>
<label>Quantity:</label>
<input type="number" class="form-control mb-2" name="outbound_qty" id="qty" min="1">
<label>Total:</label>
<input class="form-control mb-3" id="total" readonly>

<button class="btn btn-warning w-100">Submit</button>
</form>

<hr>

<table class="table table-bordered">
<thead class="table-warning">
<tr>
<th>Invoice</th><th>Date</th><th>Dealer</th><th>Company</th>
<th>QR</th><th>Type</th><th>Size</th><th>No</th>
<th>DOT</th><th>Price</th><th>Qty</th><th>Total</th>
</tr>
</thead>
<tbody id="outTable">
<?php
$r=mysqli_query($con,"SELECT * FROM outboundorder ORDER BY outbound_id DESC");
while($o=mysqli_fetch_assoc($r)){
echo "<tr>
<td>{$o['outbound_invoice_no']}</td>
<td>{$o['outbound_invoice_date']}</td>
<td>{$o['outbound_dealer_code']}</td>
<td>{$o['outbound_company_name']}</td>
<td>{$o['outbound_qr_code']}</td>
<td>{$o['outbound_tyre_type']}</td>
<td>{$o['outbound_tyre_size']}</td>
<td>{$o['outbound_tyre_no']}</td>
<td>{$o['outbound_dot']}</td>
<td>{$o['outbound_price']}</td>
<td>{$o['outbound_qty']}</td>
<td>{$o['outbound_total_amt']}</td>
</tr>";
}
?>
</tbody>
</table>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$('#dealer').change(function(){
    $('#company').val($(this).find(':selected').data('company') || '');
});

$('#qr').change(function(){
    let o=this.options[this.selectedIndex];
    $('#type').val(o.dataset.type||'');
    $('#size').val(o.dataset.size||'');
    $('#no').val(o.dataset.no||'');
    $('#dot').val(o.dataset.dot||'');
    $('#price').val(o.dataset.price||'');
    $('#total').val('');
});

$('#qty').on('input',function(){
    $('#total').val((parseFloat($('#price').val())||0) * (parseInt(this.value)||0));
});

$('#outForm').submit(function(e){
    e.preventDefault();
    $.post('', $(this).serialize()+'&ajax=addOutbound', function(res){
        if(res.status==='success'){
            $('#outTable').prepend(`<tr>
<td>${res.row.outbound_invoice_no}</td>
<td>${res.row.outbound_invoice_date}</td>
<td>${res.row.outbound_dealer_code}</td>
<td>${res.row.outbound_company_name}</td>
<td>${res.row.outbound_qr_code}</td>
<td>${res.row.outbound_tyre_type}</td>
<td>${res.row.outbound_tyre_size}</td>
<td>${res.row.outbound_tyre_no}</td>
<td>${res.row.outbound_dot}</td>
<td>${res.row.outbound_price}</td>
<td>${res.row.outbound_qty}</td>
<td>${res.row.outbound_total_amt}</td>
</tr>`);
            $('#outForm')[0].reset();
            $('#msg').html('<div class="alert alert-success mx-auto col-md-6">Outbound added successfully</div>');
        } else {
            $('#msg').html('<div class="alert alert-danger mx-auto col-md-6">'+res.message+'</div>');
        }
        setTimeout(()=>$('#msg').fadeOut(()=>$('#msg').html('').show()),1000);
    },'json');
});
</script>
</body>
</html>
