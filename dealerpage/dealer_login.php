<?php
session_start();
include('../homepage/nav.php');
include('connect.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .login-card {
            border-radius: 10px;
            max-width: 360px;   
            margin: auto;
            height: 300px;
            display:flex;
            
        }
        .login-card .form-control {
            border-radius: 6px;
            font-size: 14px;  
            
        }
        .login-btn {
            border-radius: 6px;
            font-size: 14px;
            padding: 8px;
            background-color:grey;
            color:white;
            
        }
        .login-title {
            font-size: 18px;
        }
        .login-sub {
            font-size: 13px;
        }
        html {
    position: static;
}
    </style>
</head>
<body>

<div class="container" style="margin-top:100px">
    <div class="row justify-content-center align-items-center p-5">

        <div class="col-12">
            <div class="card login-card shadow">
                <div class="card-body p-3">  

                    <h5 class="text-center login-title mb-1 fw-semibold">Welcome To Dealer</h5>
                    <p class="text-center text-muted login-sub mb-3">
                        Login to continue with Dealers
                    </p>

                    <form method="post" >

                        <div class="mb-2">
                            <label class="form-label small">Username</label>
                            <input type="text" name="dealer_username"
                            autocomplete="off" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Password</label>
                            <input type="password" name="dealer_password" class="form-control" 
                            autocomplete="off" required>
                        </div>

                        <div class="d-grid" >
                            <input type="submit" name="submit" class="login-btn " value="Login">
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

<?php
if (isset($_POST['submit'])) {

    $dealer_username = trim($_POST['dealer_username']);
    $dealer_password = $_POST['dealer_password'];

    $query = "SELECT dealer_id, dealer_username, dealer_code, company_name, dealer_password
              FROM dealers
              WHERE dealer_username = '$dealer_username'";

    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) === 1) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($dealer_password, $row['dealer_password'])) {

            $_SESSION['dealer_id']        = $row['dealer_id'];
            $_SESSION['dealer_username']  = $row['dealer_username'];
            $_SESSION['dealer_code']      = $row['dealer_code'];
            $_SESSION['company_name']     = $row['company_name'];

            echo "<script>window.open('home.php','_self');</script>";
            exit;

        }
    }

    echo "<script>alert('Invalid Username or Password');</script>";
}
?>

<?php include('footer.php');?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
