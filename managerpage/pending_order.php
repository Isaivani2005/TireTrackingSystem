<?php
session_start();
include('connect.php');

if(isset($_POST['ajax']) && $_POST['ajax'] === 'fetchPendingOrders') {
    header('Content-Type: application/json');

    $query = "
        SELECT 
            o.order_id,
            o.dealer_id,
            d.dealer_username,
            o.dealer_code,
            o.tyre_size,
            o.price,
            o.quantity,
            o.total_amount,
            o.status,
            o.order_date
        FROM dealer_orders o
        JOIN dealers d ON o.dealer_id = d.dealer_id
        WHERE o.status='Pending'
        ORDER BY o.order_id DESC
    ";

    $result = mysqli_query($con, $query);
    $orders = [];
    while($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }

    echo json_encode(['orders' => $orders]);
    exit;
}

if(isset($_POST['ajax']) && $_POST['ajax'] === 'completeOrder') {
    header('Content-Type: application/json');

    $order_id = $_POST['order_id'] ?? 0;
    $order_id = (int)$order_id;

    if($order_id > 0){
        $update = "UPDATE dealer_orders SET status='Completed' WHERE order_id='$order_id'";
        if(mysqli_query($con, $update)){
            echo json_encode(['status'=>'success','message'=>'Order marked as completed']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Failed to update order']);
        }
    } else {
        echo json_encode(['status'=>'error','message'=>'Invalid order ID']);
    }
    exit;
}

include('nav.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pending Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<div style="margin-top:130px">
<div class="container mt-5">
<h3 class="text-center mb-4">Pending Orders</h3>

<div id="msg"></div>

<div class="table-responsive">
<table class="table table-bordered text-center" id="pendingOrdersTable">
    <thead class="table-warning">
        <tr>
            <th>Dealer Name</th>
            <th>Dealer Code</th>
            <th>Tyre Size</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total Amount</th>
            <th>Status</th>
            <th>Order Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <tr><td colspan="9" class="text-center">Loading...</td></tr>
    </tbody>
</table>
</div>
</div>
<?php include('footer.php'); ?>

<script>
function fetchPendingOrders(){
    $.ajax({
        url: window.location.href,
        type: 'POST',
        data: { ajax: 'fetchPendingOrders' },
        dataType: 'json',
        success: function(res){
            let tbody = '';
            if(res.orders && res.orders.length > 0){
                res.orders.forEach(o => {
                    tbody += `<tr id="row${o.order_id}">
                        <td>${o.dealer_username}</td>
                        <td>${o.dealer_code}</td>
                        <td>${o.tyre_size}</td>
                        <td>₹ ${o.price}</td>
                        <td>${o.quantity}</td>
                        <td>₹ ${o.total_amount}</td>
                        <td><span class='badge bg-info'>${o.status}</span></td>
                        <td>${o.order_date}</td>
                        <td>
                            <button class='btn btn-success btn-sm completeBtn' data-id='${o.order_id}'>Mark Completed</button>
                        </td>
                    </tr>`;
                });
            } else {
                tbody = '<tr><td colspan="9" class="text-center">No pending orders</td></tr>';
            }
            $('#pendingOrdersTable tbody').html(tbody);
        },
        error: function(xhr){
            console.log(xhr.responseText);
            $('#pendingOrdersTable tbody').html('<tr><td colspan="9" class="text-center text-danger">Error fetching data</td></tr>');
        }
    });
}

$(document).ready(function(){
    fetchPendingOrders();

    $(document).on('click', '.completeBtn', function(){
        const orderId = $(this).data('id');
        const row = $("#row" + orderId);

        $.ajax({
            url: window.location.href,
            type: 'POST',
            data: { ajax: 'completeOrder', order_id: orderId },
            dataType: 'json',
            success: function(res){
                if(res.status === 'success'){
                    row.find('td:nth-child(7)').html("<span class='badge bg-success'>Completed</span>");
                    row.find('td:nth-child(9)').html("<span class='text-success fw-bold'>Completed</span>");
                    $('#msg').html(`<div class="alert alert-success">${res.message}</div>`);
                    setTimeout(()=>$('#msg .alert').fadeOut(500, function(){ $(this).remove(); }), 1500);
                } else {
                    $('#msg').html(`<div class="alert alert-danger">${res.message}</div>`);
                }
            },
            error: function(xhr){
                console.log(xhr.responseText);
                $('#msg').html('<div class="alert alert-danger">Server error</div>');
            }
        });
    });
});
</script>
</body>
</html>
