<?php
include('nav.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>html {
    position: static;
}</style>
<body>
<div style="margin-top:140px">
<div class="container mt-5" >

    <h2 class="text-center mb-4">Admin Dashboard</h2>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h5>Dealers</h5>
                    <a href="dealer.php" class="btn btn-secondary text-light">Manage</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h5>Companies</h5>
                    <a href="company_login.php" class="btn btn-secondary text-light">Manage</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h5>Stock</h5>
                    <a href="admin_stock.php" class="btn btn-secondary text-light">View</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h5>Reports</h5>
                    <a href="reports.php" class="btn btn-secondary text-light">Open</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h5>All Dealers Order</h5>
                    <a href="all_dealers_order.php" class="btn btn-secondary text-light">Open</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h5>Monthly Sales</h5>
                    <a href="monthly_sale.php" class="btn btn-secondary text-light">Manage</a>
                </div>
            </div>
        </div>

    </div>
</div>
</div>
<?php include('footer.php');?>
</body>
</html>
