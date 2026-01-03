<?php
session_start();
include('connect.php');


if (isset($_POST['ajax']) && $_POST['ajax'] === 'update_outbound') {

    $outbound_id = (int)$_POST['outbound_id'];
    $new_qty     = (int)$_POST['outbound_qty'];

   
    $res = mysqli_query($con, "SELECT * FROM outboundorder WHERE outbound_id = $outbound_id");
    $row = mysqli_fetch_assoc($res);

    $old_qty = (int)$row['outbound_qty'];
    $qr_code = $row['outbound_qr_code'];

 
    mysqli_query($con, "UPDATE inboundorder SET inbound_quantity = inbound_quantity + $old_qty WHERE inbound_qr_code = '$qr_code'");


    mysqli_query($con, "UPDATE inboundorder SET inbound_quantity = inbound_quantity - $new_qty WHERE inbound_qr_code = '$qr_code' AND inbound_quantity >= $new_qty");

    if (mysqli_affected_rows($con) == 0) {
        mysqli_query($con, "UPDATE inboundorder SET inbound_quantity = inbound_quantity - $old_qty WHERE inbound_qr_code = '$qr_code'");
        echo json_encode(["status" => "error", "message" => "Insufficient stock"]);
        exit;
    }

    $total = $new_qty * $row['outbound_price'];

    mysqli_query($con, "UPDATE outboundorder SET outbound_qty = $new_qty, outbound_total_amt = $total WHERE outbound_id = $outbound_id");

    echo json_encode(["status" => "success", "message" => "Outbound Updated Successfully"]);
    exit;
}


$outbound_id = (int)$_GET['outbound_id'];
$select = mysqli_query($con, "SELECT * FROM outboundorder WHERE outbound_id = $outbound_id");
$row = mysqli_fetch_assoc($select);

include('nav.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Outbound</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        #msg{
            position: sticky;
            top: 100px;
            z-index: 999;
        }
        body{
            padding-top:100px;
        }
    </style>
</head>
<body>
<div class="container mt-5 col-md-6 mx-auto">

    <h3 class="text-center mb-4">Update Outbound Order</h3>
    <div id="msg"></div>

    <form id="outboundForm">
        <input type="hidden" name="ajax" value="update_outbound">
        <input type="hidden" name="outbound_id" value="<?= $outbound_id ?>">

        <label>Invoice No</label>
        <input type="text" class="form-control" value="<?= $row['outbound_invoice_no'] ?>" readonly>

        <label>QR Code</label>
        <input type="text" class="form-control" value="<?= $row['outbound_qr_code'] ?>" readonly>

        <label>Tyre Type</label>
        <input type="text" class="form-control" value="<?= $row['outbound_tyre_type'] ?>" readonly>

        <label>Tyre Size</label>
        <input type="text" class="form-control" value="<?= $row['outbound_tyre_size'] ?>" readonly>

        <label>Tyre No</label>
        <input type="text" class="form-control" value="<?= $row['outbound_tyre_no'] ?>" readonly>

        <label>Price</label>
        <input type="text" class="form-control" value="<?= $row['outbound_price'] ?>" readonly>

        <label>Quantity</label>
        <input type="number" name="outbound_qty" class="form-control" value="<?= $row['outbound_qty'] ?>" required>

        <br>
        <button class="btn btn-warning w-100">Update</button>
    </form>
</div>

<script>
$("#outboundForm").submit(function(e){
    e.preventDefault();

    $.ajax({
        url: "",
        type: "POST",
        data: $(this).serialize(),
        dataType: "json",
        success: function(res){
            if(res.status === "success"){
                $("#msg").html(`<div class="alert alert-success">${res.message}</div>`);
                setTimeout(() => { window.location = "admin_outbound.php"; }, 1500);
            } else {
                $("#msg").html(`<div class="alert alert-danger">${res.message}</div>`);
            }
        },
        error: function(xhr){
            $("#msg").html(`<div class="alert alert-danger">Server error: ${xhr.responseText}</div>`);
        }
    });
});
</script>

<?php include('footer.php'); ?>
</body>
</html>
