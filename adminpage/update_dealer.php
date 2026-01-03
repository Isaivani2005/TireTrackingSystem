<?php
session_start();
include('connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax']) && $_POST['ajax'] === 'update_dealer') {

    header('Content-Type: application/json');

    $dealer_id        = intval($_POST['dealer_id']);
    $dealer_username  = trim($_POST['dealer_username']);
    $dealer_code      = trim($_POST['dealer_code']);
    $company_name     = trim($_POST['company_name']);
    $company_location = trim($_POST['company_location']);
    $courier_charges  = trim($_POST['courier_charges']);

    if (
        empty($dealer_username) || empty($dealer_code) ||
        empty($company_name) || empty($company_location) ||
        empty($courier_charges)
    ) {
        echo json_encode([
            "status" => "error",
            "message" => "All fields are required"
        ]);
        exit;
    }

    $update = "UPDATE dealers SET
        dealer_username = ?,
        dealer_code = ?,
        company_name = ?,
        company_location = ?,
        courier_charges = ?
        WHERE dealer_id = ?";

    $stmt = mysqli_prepare($con, $update);
    mysqli_stmt_bind_param(
        $stmt,
        "sssssi",
        $dealer_username,
        $dealer_code,
        $company_name,
        $company_location,
        $courier_charges,
        $dealer_id
    );

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode([
            "status" => "success",
            "message" => "Dealer updated successfully"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Update failed: " . mysqli_error($con)
        ]);
    }
    exit;
}

include('nav.php');

$id = intval($_GET['dealer_id']);
$select = mysqli_query($con, "SELECT * FROM dealers WHERE dealer_id=$id");
$row = mysqli_fetch_assoc($select);
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Dealer</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
    #msg{
        position: sticky;
        top: 100px;
        z-index: 999;
    }
    body {
        padding-top: 100px;
    }
    label {
        margin-top: 10px;
    }
</style>
</head>
<body class="container">

<h3 class="text-center mb-4">Update Dealer</h3>

<div class="col-md-6 mx-auto">
    <div id="msg"></div>

    <form id="dealerUpdateForm">
        <input type="hidden" name="dealer_id" value="<?= $row['dealer_id']; ?>">
        <input type="hidden" name="ajax" value="update_dealer">

        <label>Dealer Username</label>
        <input type="text" name="dealer_username" class="form-control" value="<?= $row['dealer_username']; ?>">

        <label>Dealer Code</label>
        <input type="text" name="dealer_code" class="form-control" value="<?= $row['dealer_code']; ?>">

        <label>Company Name</label>
        <input type="text" name="company_name" class="form-control" value="<?= $row['company_name']; ?>">

        <label>Company Location</label>
        <input type="text" name="company_location" class="form-control" value="<?= $row['company_location']; ?>">

        <label>Courier Charges</label>
        <input type="text" name="courier_charges" class="form-control" value="<?= $row['courier_charges']; ?>">

        <br>
        <button type="submit" class="btn btn-warning ">Update</button>
        <a href="dealer.php" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>

<?php include('footer.php'); ?>

<script>
$("#dealerUpdateForm").submit(function(e){
    e.preventDefault();

    $.ajax({
        url: "",
        type: "POST",
        data: $(this).serialize(),
        dataType: "json",
        success:function(res){
            if(res.status === "success"){
                $("#msg").html('<div class="alert alert-success col-md-6 mx-auto text-center">'+res.message+'</div>');
                setTimeout(function(){
                    window.location = "dealer.php";
                }, 1500);
            } else {
                $("#msg").html('<div class="alert alert-danger col-md-6 mx-auto text-center">'+res.message+'</div>');
            }
        },
        error:function(xhr){
            $("#msg").html('<div class="alert alert-danger col-md-6 mx-auto text-center">Server error: '+xhr.responseText+'</div>');
        }
    });
});
</script>

</body>
</html>
