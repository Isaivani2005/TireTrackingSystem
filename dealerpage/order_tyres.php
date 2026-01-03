<?php
session_start();
include('connect.php');

if (isset($_POST['ajax']) && $_POST['ajax'] === 'placeOrder') {

    header('Content-Type: application/json');

    if (!isset($_SESSION['dealer_id'])) {
        echo json_encode(["status" => "error", "message" => "Unauthorized"]);
        exit;
    }

    $dealer_id   = $_SESSION['dealer_id'];
    $dealer_code = $_SESSION['dealer_code'];

    $tyre_id  = (int)$_POST['tyre_id'];
    $quantity = (int)$_POST['quantity'];

    if ($tyre_id <= 0 || $quantity <= 0) {
        echo json_encode(["status" => "error", "message" => "Invalid input"]);
        exit;
    }

    $q = mysqli_query(
        $con,
        "SELECT inbound_tyre_size, inbound_price 
         FROM inboundorder 
         WHERE inbound_id='$tyre_id'"
    );

    if (mysqli_num_rows($q) == 0) {
        echo json_encode(["status" => "error", "message" => "Tyre not found"]);
        exit;
    }

    $row = mysqli_fetch_assoc($q);
    $total_amount = $row['inbound_price'] * $quantity;

    $insert = mysqli_query(
        $con,
        "INSERT INTO dealer_orders
        (dealer_id, dealer_code, tyre_id, tyre_size, price, quantity, total_amount, status, order_date)
        VALUES
        ('$dealer_id','$dealer_code','$tyre_id',
         '{$row['inbound_tyre_size']}','{$row['inbound_price']}',
         '$quantity','$total_amount','Pending',NOW())"
    );

    if ($insert) {
        echo json_encode([
            "status" => "success",
            "message" => "Order placed successfully! ₹$total_amount"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Order failed"
        ]);
    }
    exit;
}

if (!isset($_SESSION['dealer_id'])) {
    header("Location: dealer_login.php");
    exit;
}

include('nav.php');
?>
<!DOCTYPE html>
<html>
<head>
<title>Order Tyres</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<style>#msg{
            position: sticky;
            top: 110px;
            z-index: 999;
        }</style>
<body>
<div style="margin-top:130px">
<div class="container mt-4">

<h4>Order Tyres</h4>
<div id="msg"></div>

<form id="orderForm" class="card p-4 shadow-sm">

<div class="mb-3">
<label>Select Tyre</label>
<select id="tyre_id" class="form-control" required>
<option value="">-- Select Tyre --</option>
<?php
$tyres = mysqli_query($con, "SELECT * FROM inboundorder");
while ($r = mysqli_fetch_assoc($tyres)) {
    echo "<option value='{$r['inbound_id']}' data-price='{$r['inbound_price']}'>
            {$r['inbound_tyre_size']} (₹{$r['inbound_price']})
          </option>";
}
?>
</select>
</div>

<div class="mb-3">
<label>Quantity</label>
<input type="number" id="quantity" class="form-control" min="0" value="0">
</div>

<div class="mb-3">
<label>Total Amount (₹)</label>
<input type="text" id="totalAmount" class="form-control" readonly>
</div>

<button type="submit" class="btn btn-secondary">Place Order</button>

</form>
</div>
</div>

<script>
function calcTotal() {
    let price = $('#tyre_id option:selected').data('price') || 0;
    let qty = $('#quantity').val() || 0;
    $('#totalAmount').val((price * qty).toFixed(2));
}

$('#tyre_id, #quantity').on('change keyup', calcTotal);

$('#orderForm').submit(function(e) {
    e.preventDefault();

    $.ajax({
        url: '',
        type: 'POST',
        dataType: 'json',
        data: {
            ajax: 'placeOrder',
            tyre_id: $('#tyre_id').val(),
            quantity: $('#quantity').val()
        },
        success: function(res) {

            $('#msg').html(
                `<div id="autoMsg" class="alert alert-${res.status === 'success' ? 'success' : 'danger'}">
                    ${res.message}
                 </div>`
            );

            if (res.status === 'success') {
                $('#orderForm')[0].reset();
                $('#totalAmount').val('');
            }

            setTimeout(() => {
                $('#autoMsg').fadeOut(300, function () {
                    $(this).remove();
                });
            }, 5000); 
        }
    });
});
</script>

<?php include('footer.php'); ?>
</body>
</html>
