<?php
session_start();
include('connect.php');
if (!isset($_SESSION['dealer_id'])) {
    header("Location: dealer_login.php");
    exit;
}

include('nav.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dealer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .dashboard-card {
            border-radius: 12px;
            transition: 0.3s;
        }
        .dashboard-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        .card-title {
            font-size: 16px;
            font-weight: 600;
        }
        .welcome-box {
            background: grey;
            color: white;
            border-radius: 12px;
        }
        html {
    position: static;
}
    </style>
</head>
<body>
<div style="margin-top:130px">
<div class="container my-4" >

    <div class="welcome-box p-4 mb-4">
        <h4 class="mb-1">Welcome <?= $_SESSION['company_name']; ?> !</h4>
        <p class="mb-0">Dealer Code : <strong><?= $_SESSION['dealer_code']; ?></strong></p>
    </div>

    <div class="row g-4">

        <div class="col-md-3">
            <a href="order_tyres.php" class="text-decoration-none text-dark">
                <div class="card dashboard-card text-center p-4">
                    <h5 class="card-title">Order Tyres</h5>
                    <p class="small text-dark">Place new tyre orders</p>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="tyrelist.php" class="text-decoration-none text-dark">
                <div class="card dashboard-card text-center p-4">
                    <h5 class="card-title">Tyre List</h5>
                    <p class="small text-dark">View available tyres</p>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="charges.php" class="text-decoration-none text-dark">
                <div class="card dashboard-card text-center p-4">
                    <h5 class="card-title">Booking Charges</h5>
                    <p class="small text-dark">View pricing details</p>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="change_password.php" class="text-decoration-none text-dark">
                <div class="card dashboard-card text-center p-4">
                    <h5 class="card-title">Change Password</h5>
                    <p class="small text-dark">Update your password</p>
                </div>
            </a>
        </div>

    </div>

</div>
<?php

if (isset($_POST['login'])) {

    $dealer_username = $_POST['dealer_username'];
    $dealer_password = $_POST['dealer_password'];

    $sql = "SELECT dealer_id, dealer_username, dealer_code, company_name, dealer_password
            FROM dealers
            WHERE dealer_username = '$dealer_username'
            AND status = 'active'";

    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) == 1) {

        $dealer = mysqli_fetch_assoc($result);

        if ($dealer_password == $dealer['dealer_password']) {

            $_SESSION['company_name'] = $dealer['company_name'];
            $_SESSION['dealer_code']  = $dealer['dealer_code'];

            $_SESSION['dealer_id']       = $dealer['dealer_id'];
            $_SESSION['dealer_username'] = $dealer['dealer_username'];

            header("Location: home.php");
            exit;
        }
    }

    $error = "Invalid login or inactive account";
}
?>
</div>

<?php include('footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
