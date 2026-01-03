<?php
session_start();
include('connect.php');

if (isset($_GET['ajax']) && $_GET['ajax'] === 'getTyre') {

    header('Content-Type: application/json');

    $qr_code = mysqli_real_escape_string($con, $_GET['qr_code']);

    $sql = "SELECT tyre_type, tyre_size, tyre_no, dot, year, week, quantity, price
            FROM tyredetails
            WHERE qr_code = '$qr_code'";

    $res = mysqli_query($con, $sql);

    if ($res && mysqli_num_rows($res) > 0) {
        echo json_encode(mysqli_fetch_assoc($res));
    } else {
        echo json_encode([]);
    }
    exit;
}


include('nav.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Inbound</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
th,td{text-align:center;font-weight:500;}
</style>
</head>

<body>
<div class="container mt-5 pt-5" style="margin-top:120px;">

<h3 class="text-center mb-4">Admin Inbound Order</h3>

<form method="post" class="col-md-6 mx-auto">

<label>Invoice No</label>
<input type="text" name="inbound_invoice_no" class="form-control" required autocomplete="off">

<label>Date</label>
<input type="date" name="inbound_invoice_date" class="form-control" required autocomplete="off">

<label>QR Code</label>
<select id="inbound_qr_code" name="inbound_qr_code" class="form-control" required>
    <option value="">Select QR Code</option>
    <?php
    $q = mysqli_query($con, "SELECT qr_code FROM tyredetails");
    while($r = mysqli_fetch_assoc($q)){
        echo "<option value='{$r['qr_code']}'>{$r['qr_code']}</option>";
    }
    ?>
</select>

<label>Tyre Type</label>
<input id="inbound_tyre_type" name="inbound_tyre_type" class="form-control" readonly>

<label>Tyre Size</label>
<input id="inbound_tyre_size" name="inbound_tyre_size" class="form-control" readonly>

<label>Tyre No</label>
<input id="inbound_tyre_no" name="inbound_tyre_no" class="form-control" readonly>

<label>DOT</label>
<input id="inbound_dot" name="inbound_dot" class="form-control" readonly>

<label>Year</label>
<input id="inbound_year" name="inbound_year" class="form-control" readonly>

<label>Week</label>
<input id="inbound_week" name="inbound_week" class="form-control" readonly>

<label>Quantity</label>
<input id="inbound_quantity" name="inbound_quantity" class="form-control" readonly>

<label>Price</label>
<input id="inbound_price" name="inbound_price" class="form-control" readonly>

<div class="mt-3 text-center">
<button name="submit" class="btn btn-warning">Submit</button>
</div>

</form>
<br>
<?php
if(isset($_POST['submit'])){

    $sql = "INSERT INTO inboundorder
    (inbound_invoice_no,inbound_invoice_date,inbound_qr_code,
     inbound_tyre_type,inbound_tyre_size,inbound_tyre_no,
     inbound_dot,inbound_year,inbound_week,inbound_quantity,inbound_price)
    VALUES (
    '{$_POST['inbound_invoice_no']}',
    '{$_POST['inbound_invoice_date']}',
    '{$_POST['inbound_qr_code']}',
    '{$_POST['inbound_tyre_type']}',
    '{$_POST['inbound_tyre_size']}',
    '{$_POST['inbound_tyre_no']}',
    '{$_POST['inbound_dot']}',
    '{$_POST['inbound_year']}',
    '{$_POST['inbound_week']}',
    '{$_POST['inbound_quantity']}',
    '{$_POST['inbound_price']}'
    )";

    if(mysqli_query($con,$sql)){
        echo "<script>alert('Inserted Successfully');location.href='admin_inbound.php';</script>";
    }
}
?>



<table class="table table-bordered border-dark">
<thead class="table-warning">
<tr>
<th>Invoice</th><th>Date</th><th>QR</th><th>Type</th><th>No</th>
<th>Size</th><th>Qty</th><th>Price</th><th>Actions</th>
</tr>
</thead>
<tbody>
<?php
$q = mysqli_query($con,"SELECT * FROM inboundorder ORDER BY inbound_id DESC");
if(mysqli_num_rows($q)>0){
while($r=mysqli_fetch_assoc($q)){
echo "<tr>
<td>{$r['inbound_invoice_no']}</td>
<td>{$r['inbound_invoice_date']}</td>
<td>{$r['inbound_qr_code']}</td>
<td>{$r['inbound_tyre_type']}</td>
<td>{$r['inbound_tyre_no']}</td>
<td>{$r['inbound_tyre_size']}</td>
<td>{$r['inbound_quantity']}</td>
<td>{$r['inbound_price']}</td>
<td>
        <button 
            class='btn btn-secondary btn-sm delete-btn'
            data-id='{$r['inbound_id']}'>
            Delete
        </button>
</td>
</tr>";
}}
else {
        echo "<tr><td colspan='9' class='text-center'>No records</td></tr>";
        }

?>
</tbody>
</table>

</div>

<script>
document.getElementById("inbound_qr_code").addEventListener("change", function(){

    let qr = this.value;
    if(qr==="") return;

    fetch("admin_inbound.php?ajax=getTyre&qr_code="+encodeURIComponent(qr))
    .then(res => res.json())
    .then(data => {

        if(Object.keys(data).length===0){
            alert("QR not found");
            return;
        }

        inbound_tyre_type.value = data.tyre_type;
        inbound_tyre_size.value = data.tyre_size;
        inbound_tyre_no.value   = data.tyre_no;
        inbound_dot.value       = data.dot;
        inbound_year.value      = data.year;
        inbound_week.value      = data.week;
        inbound_quantity.value  = data.quantity;
        inbound_price.value     = data.price;
    })
    .catch(err=>{
        console.error(err);
        alert("AJAX Error");
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('click', function(e) {

    if (e.target.classList.contains('delete-btn')) {

        if (!confirm('Are you sure you want to delete this inbound entry?')) return;

        const inboundId = e.target.dataset.id;

        fetch('deleteinbound.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'inbound_id=' + inboundId
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            if (data.status === 'success') {
                e.target.closest('tr').remove();
            }
        })
        .catch(() => alert('AJAX error occurred'));
    }
});
</script>
</body>
</html>
<?php include('footer.php'); ?>