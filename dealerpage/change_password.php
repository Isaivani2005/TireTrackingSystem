<?php
session_start();
include('connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {

    header('Content-Type: application/json');

    if (!isset($_SESSION['dealer_id'])) {
        echo json_encode(["status"=>"error","message"=>"Unauthorized access"]);
        exit;
    }

    $dealer_id = $_SESSION['dealer_id'];
    $current_password = $_POST['current_password'] ?? '';
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($new_password !== $confirm_password) {
        echo json_encode(["status"=>"error","message"=>"Passwords do not match"]);
        exit;
    }

    $stmt = mysqli_prepare($con,"SELECT dealer_password FROM dealers WHERE dealer_id=?");
    mysqli_stmt_bind_param($stmt,"i",$dealer_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if (!$row = mysqli_fetch_assoc($res)) {
        echo json_encode(["status"=>"error","message"=>"Dealer not found"]);
        exit;
    }

    if (!password_verify($current_password,$row['dealer_password'])) {
        echo json_encode(["status"=>"error","message"=>"Current password incorrect"]);
        exit;
    }

    $new_hash = password_hash($new_password,PASSWORD_DEFAULT);

    $up = mysqli_prepare($con,"UPDATE dealers SET dealer_password=? WHERE dealer_id=?");
    mysqli_stmt_bind_param($up,"si",$new_hash,$dealer_id);

    if (mysqli_stmt_execute($up)) {
        echo json_encode(["status"=>"success","message"=>"Password changed successfully"]);
    } else {
        echo json_encode(["status"=>"error","message"=>"Update failed"]);
    }
    exit;
}

include('nav.php');

if (!isset($_SESSION['dealer_id'])) {
    header("Location: dealer_login.php");
    exit;
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>
<div style="margin-top:130px">
<div class="container col-md-4">

    <h3 class="text-center mb-4">Change Password</h3>

    <div id="msg"></div>

    <form id="changePasswordForm">
        <div class="mb-3">
            <label>Current Password</label>
            <input type="password" name="current_password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>New Password</label>
            <input type="password" name="new_password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-secondary w-100">
            Change Password
        </button>
    </form>

</div>
</div>

<?php include('footer.php'); ?>
<script>
$("#changePasswordForm").submit(function(e){
    e.preventDefault();

    $.post("", $(this).serialize()+"&ajax=1", function(res){

        let cls = res.status === "success" ? "alert-success" : "alert-danger";

        $("#msg").html(
            `<div id="autoMsg" class="alert ${cls}">${res.message}</div>`
        );

        if(res.status==="success"){
            $("#changePasswordForm")[0].reset();
        }

        setTimeout(function(){
            $("#autoMsg").fadeOut(300,function(){
                $(this).remove();
            });
        },1000); 

    },"json");
});
</script>

</body>
</html>
