<?php
session_start();
include('connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax']) && $_POST['ajax'] === 'update_tyre') {

    header('Content-Type: application/json');

    $tyre_id   = intval($_POST['tyre_id']);
    $qr_code   = trim($_POST['qr_code']);
    $tyre_type = trim($_POST['tyre_type']);
    $tyre_size = trim($_POST['tyre_size']);
    $tyre_no   = trim($_POST['tyre_no']);
    $dot       = trim($_POST['dot']);
    $year      = trim($_POST['year']);
    $week      = trim($_POST['week']);
    $quantity  = trim($_POST['quantity']);
    $price     = trim($_POST['price']);

    if (
        empty($qr_code) || empty($tyre_type) || empty($tyre_size) ||
        empty($tyre_no) || empty($dot) || empty($year) ||
        empty($week) || empty($quantity) || empty($price)
    ) {
        echo json_encode([
            "status" => "error",
            "message" => "All fields are required"
        ]);
        exit;
    }

    $update = "UPDATE tyredetails SET
        qr_code = ?,
        tyre_type = ?,
        tyre_size = ?,
        tyre_no = ?,
        dot = ?,
        year = ?,
        week = ?,
        quantity = ?,
        price = ?
        WHERE tyre_id = ?";

    $stmt = mysqli_prepare($con, $update);
    mysqli_stmt_bind_param(
        $stmt,
        "sssssssssi",
        $qr_code,
        $tyre_type,
        $tyre_size,
        $tyre_no,
        $dot,
        $year,
        $week,
        $quantity,
        $price,
        $tyre_id
    );

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode([
            "status" => "success",
            "message" => "Tyre updated successfully"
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

$id = intval($_GET['tyre_id']);
$select = mysqli_query($con, "SELECT * FROM tyredetails WHERE tyre_id=$id");
$row = mysqli_fetch_assoc($select);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Tyres</title>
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

<h3 class="text-center mb-4">Update Tyres</h3>

<div class="col-md-6 mx-auto">
    <div id="msg"></div>

    <form id="updateTyreForm">

        <input type="hidden" name="tyre_id" value="<?= $row['tyre_id']; ?>">
        <input type="hidden" name="ajax" value="update_tyre">

        <label>QR Code</label>
        <input type="text" name="qr_code" class="form-control" value="<?= $row['qr_code']; ?>">

        <label>Type of Tyre</label>
        <select name="tyre_type" class="form-select">
            <option value="">Select</option>
            <option value="TBR" <?= ($row['tyre_type']=='TBR')?'selected':''; ?>>TBR</option>
            <option value="PLT" <?= ($row['tyre_type']=='PLT')?'selected':''; ?>>PLT</option>
            <option value="PCR" <?= ($row['tyre_type']=='PCR')?'selected':''; ?>>PCR</option>
            <option value="OTR" <?= ($row['tyre_type']=='OTR')?'selected':''; ?>>OTR</option>
        </select>

        <label>Tyre Size</label>
        <input type="text" name="tyre_size" class="form-control" value="<?= $row['tyre_size']; ?>">

        <label>Tyre Number</label>
        <input type="text" name="tyre_no" class="form-control" value="<?= $row['tyre_no']; ?>">

        <label>DOT</label>
        <input type="text" name="dot" class="form-control" value="<?= $row['dot']; ?>">

        <label>Year</label>
        <input type="text" name="year" class="form-control" value="<?= $row['year']; ?>">

        <label>Week</label>
        <input type="text" name="week" class="form-control" value="<?= $row['week']; ?>">

        <label>Quantity</label>
        <input type="text" name="quantity" class="form-control" value="<?= $row['quantity']; ?>">

        <label>Price</label>
        <input type="text" name="price" class="form-control" value="<?= $row['price']; ?>">

        <br>
        <button type="submit" class="btn btn-warning ">Update</button>
        <a href="tyre_list.php" class="btn btn-secondary ms-2">Cancel</a>

    </form>
</div>

<?php include('footer.php'); ?>

<script>
$("#updateTyreForm").submit(function(e){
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
                    window.location = "tyre_list.php";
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
