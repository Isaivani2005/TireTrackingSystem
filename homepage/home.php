<?php
include('nav.php');
session_start();
include('connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<style>
html {
    position: static;
}
</style>
<body>
    <?php
$totalStock = mysqli_fetch_assoc(mysqli_query(
    $con, "SELECT SUM(inbound_quantity) AS total FROM inboundorder"
))['total'] ?? 0;

$totalInbound = mysqli_fetch_assoc(mysqli_query(
    $con, "SELECT COUNT(*) AS total FROM inboundorder"
))['total'];

$totalOutbound = mysqli_fetch_assoc(mysqli_query(
    $con, "SELECT COUNT(*) AS total FROM outboundorder"
))['total'];

$totalDealers = mysqli_fetch_assoc(mysqli_query(
    $con, "SELECT COUNT(*) AS total FROM dealers"
))['total'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f4f4f4; }
.card-box {
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
}
.orange { color:orange; font-size:28px; font-weight:bold; }
</style>
</head>
<body>
<div style="margin-top:80px;">
<div class="container mt-4">

<div class="alert alert-secondary d-flex justify-content-between">
    <strong>Welcome Admin</strong>
    <span><?= date('d M Y') ?></span>
</div>


<div class="row text-center mb-4">
    <div class="col-md-3">
        <div class="card card-box p-3">
            <div>Total Stock</div>
            <div class="orange"><?= $totalStock ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-box p-3">
            <div>Inbound Orders</div>
            <div class="orange"><?= $totalInbound ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-box p-3">
            <div>Outbound Orders</div>
            <div class="orange"><?= $totalOutbound ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-box p-3">
            <div>Dealers</div>
            <div class="orange"><?= $totalDealers ?></div>
        </div>
    </div>
</div>

<div class="card card-box p-3 mb-4">
    <h5>Quick Actions</h5>
    <a href="../companypage/login.php" class="btn btn-warning btn-sm">Add Inbound</a>
    <a href="../companypage/login.php" class="btn btn-warning btn-sm">Add Outbound</a>
    <a href="../companypage/login.php" class="btn btn-secondary btn-sm">View Stock</a>
</div>

<div class="card card-box p-3 mb-4">
    <h5 class="text-danger">Low Stock Alerts</h5>
    <table class="table table-bordered">
        <thead class="table-warning">
            <tr>
                <th>QR Code</th>
                <th>Tyre Size</th>
                <th>Qty</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $lowStock = mysqli_query($con,
            "SELECT inbound_qr_code,inbound_tyre_size,inbound_quantity 
             FROM inboundorder WHERE inbound_quantity <= 5"
        );
        if(mysqli_num_rows($lowStock)>0){
            while($r=mysqli_fetch_assoc($lowStock)){
                echo "<tr>
                    <td>{$r['inbound_qr_code']}</td>
                    <td>{$r['inbound_tyre_size']}</td>
                    <td class='text-danger'>{$r['inbound_quantity']}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='3' class='text-center'>No low stock</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<div class="card card-box p-3">
    <h5>Recent Outbound Orders</h5>
    <table class="table table-bordered">
        <thead class="table-warning">
            <tr>
                <th>Invoice</th>
                <th>Dealer</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $recent = mysqli_query($con,
            "SELECT outbound_invoice_no,outbound_company_name,outbound_total_amt
             FROM outboundorder ORDER BY outbound_id DESC LIMIT 5"
        );
        while($r=mysqli_fetch_assoc($recent)){
            echo "<tr>
                <td>{$r['outbound_invoice_no']}</td>
                <td>{$r['outbound_company_name']}</td>
                <td>{$r['outbound_total_amt']}</td>
            </tr>";
        }
        ?>
        </tbody>
    </table>
</div>

</div>
<?php include('footer.php');?>
</body>
</html>
