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

                    <h5 class="text-center login-title mb-1 fw-semibold">Welcome To Company</h5>
                    <p class="text-center text-muted login-sub mb-3">
                        Login to continue with Company
                    </p>

                    <form method="post" >

                        <div class="mb-2">
                            <label class="form-label small">Username</label>
                            <input type="text" name="company_username"
                            autocomplete="off" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Password</label>
                            <input type="password" name="company_password" class="form-control" 
                            autocomplete="off" required>
                        </div>

                        <div class="d-grid" >
                            <input type="submit" name="submit" class="login-btn btn btn-secondary btn-sm" value="Login">
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>
<?php
if (isset($_POST['submit'])) {

    $company_username = trim($_POST['company_username']);
    $company_password = $_POST['company_password'];

    $stmt = mysqli_prepare(
        $con,
        "SELECT company_id, company_username, company_password
         FROM company
         WHERE company_username = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $company_username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {

        if (password_verify($company_password, $row['company_password'])) {

            if (password_needs_rehash($row['company_password'], PASSWORD_DEFAULT)) {
                $newHash = password_hash($company_password, PASSWORD_DEFAULT);
                mysqli_query(
                    $con,
                    "UPDATE company SET company_password='$newHash'
                     WHERE company_id='{$row['company_id']}'"
                );
            }

            $_SESSION['company_id'] = $row['company_id'];
            $_SESSION['company_username'] = $row['company_username'];
            echo "<script>window.open('stock.php','_self');</script>";
            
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
