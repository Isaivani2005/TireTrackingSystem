<?php
include('../homepage/nav.php');
include('connect.php');

session_start();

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

                    <h5 class="text-center login-title mb-1 fw-semibold">Welcome To Admin</h5>
                    <p class="text-center text-muted login-sub mb-3">
                        Login to continue with Admin
                    </p>

                    <form method="post" >

                        <div class="mb-2">
                            <label class="form-label small">Username</label>
                            <input type="text" name="username"
                            autocomplete="off" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small">Password</label>
                            <input type="password" name="password" class="form-control" 
                            autocomplete="off" required>
                        </div>

                        <div class="d-grid" >
                            <input type="submit" name="submit" class="login-btn" value="Login">
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>
<?php
if (isset($_POST['submit'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM admin WHERE username='$username'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) === 1) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            $_SESSION['admin_id'] = $row['admin_id'];
            $_SESSION['username'] = $row['username'];

            echo "<script>window.open('index.php','_self')</script>";
            exit;

        } else {
            echo "<script>alert('Invalid Username or Password');</script>";
        }

    } else {
        echo "<script>alert('Invalid Username or Password');</script>";
    }
}
?>

<?php include('footer.php');?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
