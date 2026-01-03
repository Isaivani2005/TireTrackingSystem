<?php
session_start();
include('connect.php');

if(isset($_POST['ajax']) && $_POST['ajax'] === 'monthlyPurchase') {

    if (!isset($_SESSION['dealer_id'])) {
        echo json_encode([
            'total_orders' => 0,
            'total_purchase' => 0,
            'orders' => []
        ]);
        exit;
    }

    $dealer_id = $_SESSION['dealer_id'];
    $month = str_pad($_POST['month'] ?? date('m'), 2, '0', STR_PAD_LEFT);
    $year  = $_POST['year'] ?? date('Y');

    $query = "SELECT COUNT(order_id) AS total_orders, SUM(total_amount) AS total_purchase
              FROM dealer_orders
              WHERE dealer_id='$dealer_id'
              AND MONTH(order_date)='$month'
              AND YEAR(order_date)='$year'
              AND status='Completed'";
    $result = mysqli_query($con, $query);
    $data = mysqli_fetch_assoc($result);

    $detail_query = "SELECT * FROM dealer_orders
                     WHERE dealer_id='$dealer_id'
                     AND MONTH(order_date)='$month'
                     AND YEAR(order_date)='$year'
                     AND status='Completed'
                     ORDER BY order_date DESC";
    $detail_result = mysqli_query($con, $detail_query);

    $orders = [];
    while($row = mysqli_fetch_assoc($detail_result)) {
        $orders[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode([
        'total_orders' => $data['total_orders'] ?? 0,
        'total_purchase' => $data['total_purchase'] ?? 0,
        'orders' => $orders
    ]);
    exit;
}

if (!isset($_SESSION['dealer_id'])) {
    header("Location: dealer_login.php");
    exit;
}

$dealer_id = $_SESSION['dealer_id'];

include('nav.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monthly Purchase Summary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<div style="padding-top:130px" class="container mt-4">
<h3 class="text-center mb-4">Monthly Purchase Summary</h3>

<div class="mb-4">
    <label>Select Month:</label>
    <input type="month" id="monthPicker" class="form-control col-md-3" value="<?= date('Y-m') ?>">
</div>

<div id="summary" class="mb-4">
    <h5>Total Orders This Month: <span class="text-primary" id="totalOrders">0</span></h5>
    <h5>Total Purchase Amount: ₹ <span class="text-success" id="totalPurchase">0</span></h5>
</div>

<table class="table table-bordered table-secondary" id="orderTable">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Tyre Size</th>
            <th>Unit Price (₹)</th>
            <th>Quantity</th>
            <th>Total Amount (₹)</th>
            <th>Order Date</th>
        </tr>
    </thead>
    <tbody>
        <tr><td colspan="6" class="text-center">Loading...</td></tr>
    </tbody>
</table>

</div>
<?php include('footer.php'); ?>

<script>
function fetchMonthlyData(monthValue){
    if(!monthValue) return;

    const [year, month] = monthValue.split('-');

    $.ajax({
        url: window.location.href, 
        type: 'POST',
        data: { ajax: 'monthlyPurchase', month: month, year: year },
        dataType: 'json',
        success: function(res){
            $('#totalOrders').text(res.total_orders || 0);
            $('#totalPurchase').text(res.total_purchase || 0);

            let tbody = '';
            if(res.orders && res.orders.length > 0){
                res.orders.forEach(o => {
                    tbody += `<tr>
                        <td>${o.order_id}</td>
                        <td>${o.tyre_size}</td>
                        <td>${o.price}</td>
                        <td>${o.quantity}</td>
                        <td>${o.total_amount}</td>
                        <td>${o.order_date}</td>
                    </tr>`;
                });
            } else {
                tbody = '<tr><td colspan="6" class="text-center">No orders found for this month</td></tr>';
            }
            $('#orderTable tbody').html(tbody);
        },
        error: function(xhr){
            console.log(xhr.responseText);
            $('#orderTable tbody').html('<tr><td colspan="6" class="text-center text-danger">Error fetching data</td></tr>');
        }
    });
}

$(document).ready(function(){
    fetchMonthlyData($('#monthPicker').val());

    $('#monthPicker').on('change', function(){
        fetchMonthlyData($(this).val());
    });
});
</script>
</body>
</html>
