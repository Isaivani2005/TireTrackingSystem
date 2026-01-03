<?php
session_start();
include('connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {

    header('Content-Type: application/json');

    if (!isset($_SESSION['admin_id'])) {
        echo json_encode([
            "status" => "error",
            "message" => "Unauthorized access"
        ]);
        exit;
    }

    $admin_id = $_SESSION['admin_id'];

    $current_password = $_POST['current_password'] ?? '';
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($new_password !== $confirm_password) {
        echo json_encode([
            "status" => "error",
            "message" => "New password and confirm password do not match"
        ]);
        exit;
    }

    $sql = "SELECT password FROM admin WHERE admin_id = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $admin_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {

        if (!password_verify($current_password, $row['password'])) {
            echo json_encode([
                "status" => "error",
                "message" => "Current password is incorrect"
            ]);
            exit;
        }

        $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $update = "UPDATE admin SET password = ? WHERE admin_id = ?";
        $stmt2 = mysqli_prepare($con, $update);
        mysqli_stmt_bind_param($stmt2, "si", $new_hashed_password, $admin_id);

        if (mysqli_stmt_execute($stmt2)) {
            echo json_encode([
                "status" => "success",
                "message" => "Password changed successfully"
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Password update failed"
            ]);
        }

    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Admin not found"
        ]);
    }
    exit;
}

include('nav.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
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
$(document).ready(function () {

    $("#changePasswordForm").submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: "",
            type: "POST",
            data: $(this).serialize() + "&ajax=1",
            dataType: "json",
            success: function (response) {

        if (response.status === "success") {
             $("#msg").html(
                 '<div id="autoHideMsg" class="alert alert-success">' + response.message + '</div>'
             );
             $("#changePasswordForm")[0].reset();
             setTimeout(function () {
                 $("#autoHideMsg").fadeOut(500, function () {
                     $(this).remove();
                 });
             }, 5000);
            }
            else {
                    $("#msg").html(
                        '<div class="alert alert-danger">' + response.message + '</div>'
                    );
                }
            },
            error: function () {
                $("#msg").html(
                    '<div class="alert alert-danger">Server error. Try again.</div>'
                );
            }
        });
    });

});
</script>

</body>
</html>
