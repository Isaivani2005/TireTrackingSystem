<?php
session_start();
include('connect.php');

if (isset($_GET['ajax']) && $_GET['ajax'] === 'getOutboundTyre') {
    header('Content-Type: application/json');
    $qr_code = mysqli_real_escape_string($con, $_GET['qr_code']);
    $sql = "SELECT inbound_tyre_type, inbound_tyre_size, inbound_tyre_no, inbound_dot, inbound_price
            FROM inboundorder
            WHERE inbound_qr_code = '$qr_code'";
    $res = mysqli_query($con, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        echo json_encode(mysqli_fetch_assoc($res));
    } else {
        echo json_encode([]);
    }
    exit;}
include('nav.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Outbound Page</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    th, td { text-align: center; font-weight: 500; }
    .table thead th { border-bottom: 3px solid black; }
    .table-wrapper { overflow-x: auto; max-width: 100%; }
</style>
</head>
<body>
<div class="container mt-5 pt-5">

<h3 class="mb-4 text-center">Admin Outbound Order</h3>

<?php
$dealers = [];
$q = "SELECT dealer_code, company_name FROM dealers";
$r = mysqli_query($con, $q);
while($row = mysqli_fetch_assoc($r)) $dealers[] = $row;
?>

<div class="col-md-6 mx-auto">
<form method="post">
    <label>Invoice Number:</label>
    <input type="text" name="outbound_invoice_no" class="form-control" required>

    <label>Date:</label>
    <input type="date" name="outbound_invoice_date" class="form-control" required>

    <label>Dealer:</label>
    <select id="dealer_code" name="outbound_dealer_code" class="form-control" required>
        <option value="">Select Dealer</option>
        <?php foreach($dealers as $d){ ?>
            <option value="<?= $d['dealer_code'] ?>" data-company="<?= htmlspecialchars($d['company_name'], ENT_QUOTES) ?>">
                <?= $d['company_name'] ?> (<?= $d['dealer_code'] ?>)
            </option>
        <?php } ?>
    </select>

    <label>Company Name:</label>
    <input type="text" id="company_name" name="outbound_company_name" class="form-control" readonly>

    <label>QR Code:</label>
    <select id="outbound_qr_code" name="outbound_qr_code" class="form-control" required>
        <option value="">Select QR Code</option>
        <?php
        $q = mysqli_query($con,"SELECT inbound_qr_code FROM inboundorder");
        while($r = mysqli_fetch_assoc($q)){
            echo "<option value='{$r['inbound_qr_code']}'>{$r['inbound_qr_code']}</option>";
        }
        ?>
    </select>

    <label>Tyre Type:</label>
    <input type="text" id="outbound_tyre_type" name="outbound_tyre_type" class="form-control" readonly>

    <label>Tyre Size:</label>
    <input type="text" id="outbound_tyre_size" name="outbound_tyre_size" class="form-control" readonly>

    <label>Tyre No:</label>
    <input type="text" id="outbound_tyre_no" name="outbound_tyre_no" class="form-control" readonly>

    <label>DOT:</label>
    <input type="text" id="outbound_dot" name="outbound_dot" class="form-control" readonly>

    <label>Price:</label>
    <input type="text" id="outbound_price" name="outbound_price" class="form-control" readonly>

    <label>Quantity:</label>
    <input type="number" name="outbound_qty" class="form-control" min="1" required>

    <label>Total Amount:</label>
    <input type="text" id="outbound_total_amt" name="outbound_total_amt" class="form-control" readonly>

    <div class="mt-3 text-center">
        <button type="submit" name="submit" class="btn btn-warning">Submit</button>
    </div>
</form>
</div>
<br>
<?php
if(isset($_POST['submit'])){
    $invoice_no = $_POST['outbound_invoice_no'];
    $invoice_date = $_POST['outbound_invoice_date'];
    $dealer_code = $_POST['outbound_dealer_code'];
    $company_name = $_POST['outbound_company_name'];
    $qr_code = $_POST['outbound_qr_code'];
    $tyre_type = $_POST['outbound_tyre_type'];
    $tyre_size = $_POST['outbound_tyre_size'];
    $tyre_no = $_POST['outbound_tyre_no'];
    $dot = $_POST['outbound_dot'];
    $price = (float)$_POST['outbound_price'];
    $qty = (int)$_POST['outbound_qty'];
    $total_amt = $price * $qty;

    if(mysqli_num_rows(mysqli_query($con,"SELECT * FROM outboundorder WHERE outbound_invoice_no='$invoice_no'")) > 0){
        echo "<script>alert('Duplicate Entry!');</script>";
    } else {
        $insert = "INSERT INTO outboundorder(outbound_invoice_no,outbound_invoice_date,
                    outbound_dealer_code,outbound_company_name,outbound_qr_code,
                    outbound_tyre_type,outbound_tyre_size,outbound_tyre_no,
                    outbound_dot,outbound_price,outbound_qty,outbound_total_amt)
                    VALUES('$invoice_no','$invoice_date','$dealer_code','$company_name',
                    '$qr_code','$tyre_type','$tyre_size','$tyre_no','$dot','$price','$qty','$total_amt')";
        if(mysqli_query($con,$insert)){
            $update = "UPDATE inboundorder SET inbound_quantity=inbound_quantity-$qty
                       WHERE inbound_qr_code='$qr_code' AND inbound_quantity >= $qty";
            mysqli_query($con,$update);
            echo "<script>alert('Inserted Successfully');location.href='admin_outbound.php';</script>";
        }
    }
}
?>

<div class="mt-2">
    <table class="table table-bordered border-dark">
        <thead class="table-warning">
            <tr>
                <th>Invoice</th><th>Date</th><th>Dealer</th><th>Company</th><th>QR</th>
                <th>Type</th><th>Size</th><th>No</th><th>DOT</th><th>Price</th>
                <th>Qty</th><th>Total</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $res = mysqli_query($con,"SELECT * FROM outboundorder ORDER BY outbound_id DESC");
        if(mysqli_num_rows($res) > 0){
        while($r=mysqli_fetch_assoc($res)){
            echo "<tr>
            <td>{$r['outbound_invoice_no']}</td>
            <td>{$r['outbound_invoice_date']}</td>
            <td>{$r['outbound_dealer_code']}</td>
            <td>{$r['outbound_company_name']}</td>
            <td>{$r['outbound_qr_code']}</td>
            <td>{$r['outbound_tyre_type']}</td>
            <td>{$r['outbound_tyre_size']}</td>
            <td>{$r['outbound_tyre_no']}</td>
            <td>{$r['outbound_dot']}</td>
            <td>{$r['outbound_price']}</td>
            <td>{$r['outbound_qty']}</td>
            <td>{$r['outbound_total_amt']}</td>
            <td>
            <button 
            class='btn btn-secondary btn-sm delete-btn'
            data-id='{$r['outbound_id']}'>
            Delete
        </button>            </td>
            </tr>";
        }}
        else{
            echo "<tr><td colspan='10' class='text-center'>No records</td></tr>";

        }
        ?>
        </tbody>
    </table>
</div>

<script>

document.getElementById('dealer_code').addEventListener('change', function () {
    document.getElementById('company_name').value = this.options[this.selectedIndex].dataset.company || '';
});


document.getElementById('outbound_qr_code').addEventListener('change', function() {
    let qr = this.value;
    if(qr==="") return;

    fetch("admin_outbound.php?ajax=getOutboundTyre&qr_code="+encodeURIComponent(qr))
    .then(res => res.json())
    .then(data => {
        if(Object.keys(data).length===0){ alert("QR not found"); return; }
        outbound_tyre_type.value = data.inbound_tyre_type;
        outbound_tyre_size.value = data.inbound_tyre_size;
        outbound_tyre_no.value   = data.inbound_tyre_no;
        outbound_dot.value       = data.inbound_dot;
        outbound_price.value     = data.inbound_price;
    })
    .catch(err=>{ console.error(err); alert("AJAX Error"); });
});


document.querySelector('input[name="outbound_qty"]').addEventListener('input', function () {
    let price = parseFloat(document.getElementById('outbound_price').value) || 0;
    let qty   = parseInt(this.value) || 0;
    document.getElementById('outbound_total_amt').value = price * qty;
});
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('click', function(e) {

    if (e.target.classList.contains('delete-btn')) {

        if (!confirm('Are you sure you want to delete this outbound entry?')) return;

        const id = e.target.dataset.id;

        fetch('deleteoutbound.php', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: 'outbound_id=' + id
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            if (data.status === 'success') {
                e.target.closest('tr').remove();
            }
        });
    }
});
</script>

</body>
</html>
<?php include('footer.php'); ?>
