<?php
session_start();
include('connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {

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
        ORDER BY o.order_id DESC
    ";

    $result = mysqli_query($con, $query);
    $orders = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }

    echo json_encode([
        "status" => "success",
        "data" => $orders
    ]);
    exit;
}

include('nav.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Dealer Order</title>
</head>
<style>html {
    position: static;
}</style>
<body>
    <div>
    <div class="container mt-5" style="padding-top:60px;" >
    <h3 class="text-center mb-4">All Dealer Orders</h3>

    <div class="table-responsive">
        <table class="table table-bordered text-center">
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
            <tbody id="orderTableBody">
    <tr>
        <td colspan="10">Loading...</td>
    </tr>
</tbody>

        </table>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function () {

    function loadOrders() {
        $.ajax({
            url: "",
            type: "POST",
            data: { ajax: 1 },
            dataType: "json",
            success: function (response) {

                let rows = "";

                if (response.status === "success" && response.data.length > 0) {

                    $.each(response.data, function (index, row) {
                        rows += `
                            <tr>
                                <td>${row.order_id}</td>
                                <td>${row.dealer_id}</td>
                                <td>${row.dealer_username}</td>
                                <td>${row.dealer_code}</td>
                                <td>${row.tyre_size}</td>
                                <td>₹ ${row.price}</td>
                                <td>${row.quantity}</td>
                                <td>₹ ${row.total_amount}</td>
                                <td>
                                    <span class="badge bg-info">${row.status}</span>
                                </td>
                                <td>${row.order_date}</td>
                            </tr>
                        `;
                    });

                } else {
                    rows = `<tr><td colspan="10">No orders found</td></tr>`;
                }

                $("#orderTableBody").html(rows);
            },
            error: function () {
                $("#orderTableBody").html(
                    `<tr><td colspan="10">Server Error</td></tr>`
                );
            }
        });
    }

    loadOrders();

});
</script>

<?php include('footer.php');?>
</body>
</html>
