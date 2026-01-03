<?php
session_start();
include('nav.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>html {
    position: static;
}</style>
<body>
<div style="margin-top:120px">
<div class="container mt-5">
    <div class="text-center mb-5">
        <h2>Order Management Home</h2>
        <p class="text-muted">Select an option to continue</p>
    </div>

    <div class="row justify-content-center">

        <div class="col-md-4 mb-4">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h5 class="card-title">Place Order</h5>
                    <p class="card-text">Dealer can place tyre orders here</p>
                    <a href="dealer_login.php" class="btn btn-warning">Go to Order Page</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h5 class="card-title">All Dealer Orders</h5>
                    <p class="card-text">View all orders placed by dealers</p>
                    <a href="all_dealers_order.php" class="btn btn-secondary">View Orders</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow h-100 text-center">
                <div class="card-body">
                    <h5 class="card-title">Courier Charges</h5>
                    <p class="card-text">View dealer courier charges</p>
                    <a href="courier_charges.php" class="btn btn-dark">View Charges</a>
                </div>
            </div>
        </div>

    </div>
</div>
</div>
<?php include('footer.php');?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
