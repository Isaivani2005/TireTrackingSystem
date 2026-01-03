<?php
session_start();
include('connect.php');

if(isset($_GET['ajax']) && $_GET['ajax'] === 'getOrders'){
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
    ORDER BY o.order_id DESC
    ";
    $result = mysqli_query($con, $query);
    $orders = [];
    while($row = mysqli_fetch_assoc($result)){
        $orders[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($orders);
    exit;
}

include('nav.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Dealer Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>

body {
    padding-top: 120px; 
}
.table-responsive {
    max-height: 500px;
    overflow-y: auto;
}

.table thead th {
    position: sticky;
    top: 0;
    z-index: 1;
}

.text-center {
    text-align: center;
}
</style>
</head>
<body>
<div class="container">
    <h3 class="text-center mb-4">All Dealer Orders</h3>

    <div class="table-responsive">
        <table class="table table-bordered text-center" id="orders_table">
            <thead class="table-warning">
                <tr>
                    <th>Order ID</th>
                    <th>Dealer ID</th>
                    <th>Dealer Name</th>
                    <th>Dealer Code</th>
                    <th>Tyre Size</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Order Date</th>
                </tr>
            </thead>
            <tbody>
               
            </tbody>
        </table>
    </div>
</div>

<script>

function fetchOrders() {
    fetch("<?php echo $_SERVER['PHP_SELF']; ?>?ajax=getOrders")
    .then(res => res.json())
    .then(data => {
        let tbody = document.querySelector("#orders_table tbody");
        tbody.innerHTML = "";
        if(data.length === 0){
            tbody.innerHTML = "<tr><td colspan='10'>No orders found</td></tr>";
            return;
        }
        data.forEach(order => {
            let tr = document.createElement("tr");
            tr.innerHTML = `
                <td>${order.order_id}</td>
                <td>${order.dealer_id}</td>
                <td>${order.dealer_username}</td>
                <td>${order.dealer_code}</td>
                <td>${order.tyre_size}</td>
                <td>₹ ${order.price}</td>
                <td>${order.quantity}</td>
                <td>₹ ${order.total_amount}</td>
                <td><span class='badge bg-info'>${order.status}</span></td>
                <td>${order.order_date}</td>
            `;
            tbody.appendChild(tr);
        });
    })
    .catch(err => console.error("AJAX Error:", err));
}


fetchOrders();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
