<?php
session_start();
include('connect.php');

if (isset($_POST['ajax'])) {

    header('Content-Type: application/json');

    if (!isset($_SESSION['dealer_id'])) {
        echo json_encode(["status"=>"error","message"=>"Unauthorized access"]);
        exit;
    }

    $dealer_id = $_SESSION['dealer_id'];
    $order_id  = $_POST['order_id'] ?? '';

    if ($order_id == '') {
        echo json_encode(["status"=>"error","message"=>"Invalid order"]);
        exit;
    }

    if ($_POST['ajax'] === 'payOrder') {

        $stmt = mysqli_prepare(
            $con,
            "UPDATE dealer_orders 
             SET status='Completed' 
             WHERE order_id=? AND dealer_id=?"
        );
        mysqli_stmt_bind_param($stmt, "ii", $order_id, $dealer_id);

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(["status"=>"success","message"=>"Order placed successfully"]);
        } else {
            echo json_encode(["status"=>"error","message"=>"Payment failed"]);
        }
        exit;
    }

    if ($_POST['ajax'] === 'cancelOrder') {

        $stmt = mysqli_prepare(
            $con,
            "DELETE FROM dealer_orders 
             WHERE order_id=? AND dealer_id=? AND status!='Completed'"
        );
        mysqli_stmt_bind_param($stmt, "ii", $order_id, $dealer_id);

        if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
            echo json_encode(["status"=>"success","message"=>"Order cancelled"]);
        } else {
            echo json_encode(["status"=>"error","message"=>"Cannot cancel completed order"]);
        }
        exit;
    }
}

if (!isset($_SESSION['dealer_id'])) {
    header("Location: dealer_login.php");
    exit;
}

$dealer_id = $_SESSION['dealer_id'];
$result = mysqli_query(
    $con,
    "SELECT * FROM dealer_orders 
     WHERE dealer_id='$dealer_id' 
     ORDER BY order_date DESC"
);

include('nav.php');
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>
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

<h4>My Orders</h4>
<div id="msg"></div>

<table class="table table-bordered table-secondary">
<thead>
<tr>
<th>Tyre Size</th>
<th>Unit Price</th>
<th>Qty</th>
<th>Total</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr id='row{$row['order_id']}'>
            <td>{$row['tyre_size']}</td>
            <td>{$row['price']}</td>
            <td>{$row['quantity']}</td>
            <td>{$row['total_amount']}</td>
            <td class='status'>{$row['status']}</td>
            <td>{$row['order_date']}</td>
            <td class='action'>";

        if ($row['status'] !== 'Completed') {
            echo "
            <button class='btn btn-success btn-sm payBtn' data-id='{$row['order_id']}'>Pay</button>
            <button class='btn btn-danger btn-sm cancelBtn' data-id='{$row['order_id']}'>Cancel</button>";
        } else {
            echo "<span class='text-success fw-bold'>Paid</span>";
        }

        echo "</td></tr>";
    }
} else {
    echo "<tr><td colspan='7' class='text-center'>No orders found</td></tr>";
}
?>
</tbody>
</table>

</div>
</div>

<script>
$(document).on('click', '.payBtn', function () {
    let id = $(this).data('id');
    let row = $("#row"+id);

    $.post("", {ajax:"payOrder", order_id:id}, function(res){
        if(res.status==="success"){
            row.find(".status").text("Completed");
            row.find(".action").html("<span class='text-success fw-bold'>Paid</span>");
            showMsg("success", res.message);
        } else {
            showMsg("danger", res.message);
        }
    },'json');
});

$(document).on('click', '.cancelBtn', function () {
    if(!confirm("Are you sure to cancel this order?")) return;

    let id = $(this).data('id');

    $.post("", {ajax:"cancelOrder", order_id:id}, function(res){
        if(res.status==="success"){
            $("#row"+id).fadeOut(300, function(){ $(this).remove(); });
            showMsg("success", res.message);
        } else {
            showMsg("danger", res.message);
        }
    },'json');
});

function showMsg(type, text){
    $("#msg").html(`<div id="autoMsg" class="alert alert-${type}">${text}</div>`);
    setTimeout(()=>$("#autoMsg").fadeOut(400,()=>$("#autoMsg").remove()),1000);
}
</script>

</body>
</html>
