<?php
session_start();
include('connect.php');

if (isset($_POST['ajax']) && $_POST['ajax'] === 'getCourier') {

    header('Content-Type: application/json');

    if (!isset($_SESSION['dealer_id'])) {
        echo json_encode([
            "status" => "error",
            "message" => "Unauthorized access"
        ]);
        exit;
    }

    $dealer_id = $_SESSION['dealer_id'];

    $stmt = mysqli_prepare(
        $con,
        "SELECT courier_charges, company_name FROM dealers WHERE dealer_id = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $dealer_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode([
            "status" => "success",
            "data" => $row
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Charges not available"
        ]);
    }
    exit;
}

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
<title>My Courier Charges</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
html { position: static; }
</style>
</head>

<body>
<div style="margin-top:140px">
<div class="container mt-5">

<h3 class="text-center mb-4">My Courier Charges</h3>

<div id="msg"></div>
<div id="chargeBox"></div>

</div>
</div>

<script>
$(document).ready(function () {

    $.ajax({
        url: "",
        type: "POST",
        data: { ajax: "getCourier" },
        dataType: "json",
        success: function (res) {

            if (res.status === "success") {

                $("#chargeBox").html(`
                    <div class="card shadow">
                        <div class="card-body text-center">
                            <h5 class="mb-3">
                                Company : ${res.data.company_name}
                            </h5>
                            <h4 class="text-success">
                                Courier Charge : ₹ ${res.data.courier_charges}
                            </h4>
                        </div>
                    </div>
                `);

            } else {
                $("#msg").html(
                    `<div class="alert alert-danger text-center">${res.message}</div>`
                );
            }
        },
        error: function () {
            $("#msg").html(
                `<div class="alert alert-danger text-center">Server error</div>`
            );
        }
    });

});
</script>

</body>
</html>
