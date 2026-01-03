<?php
include('connect.php');

if (isset($_POST['ajax']) && $_POST['ajax'] === 'update_inbound') {

    $id = (int)$_POST['inbound_id'];

    $invoice_date  = mysqli_real_escape_string($con, $_POST['inbound_invoice_date']);
    $tyre_type     = mysqli_real_escape_string($con, $_POST['inbound_tyre_type']);
    $tyre_size     = mysqli_real_escape_string($con, $_POST['inbound_tyre_size']);
    $tyre_no       = mysqli_real_escape_string($con, $_POST['inbound_tyre_no']);
    $dot           = mysqli_real_escape_string($con, $_POST['inbound_dot']);
    $year          = mysqli_real_escape_string($con, $_POST['inbound_year']);
    $week          = mysqli_real_escape_string($con, $_POST['inbound_week']);
    $quantity      = mysqli_real_escape_string($con, $_POST['inbound_quantity']);
    $price         = mysqli_real_escape_string($con, $_POST['inbound_price']);

    $update = "UPDATE inboundorder SET
        inbound_invoice_date = '$invoice_date',
        inbound_tyre_type   = '$tyre_type',
        inbound_tyre_size   = '$tyre_size',
        inbound_tyre_no     = '$tyre_no',
        inbound_dot         = '$dot',
        inbound_year        = '$year',
        inbound_week        = '$week',
        inbound_quantity    = '$quantity',
        inbound_price       = '$price'
        WHERE inbound_id = $id";

    if (mysqli_query($con, $update)) {
        echo json_encode([
            "status" => "success",
            "message" => "Inbound Order Updated Successfully"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Update Failed: " . mysqli_error($con)
        ]);
    }
    exit;
}

$id = (int)$_GET['inbound_id'];
$select = mysqli_query($con, "SELECT * FROM inboundorder WHERE inbound_id=$id");
$row = mysqli_fetch_assoc($select);
?>
<?php include('nav.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Inbound Tyres</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        #msg{
            position: sticky;
            top: 110px;
            z-index: 999;
        }
        label {
            margin-top: 10px;
        }
        body{
              padding-top:100px;
        }
    </style>
</head>
<body>

<div class="container-fluid mt-4" style="margin-top:100px">

    <h3 class="text-center mb-4">Update Inbound Order</h3>

    <div id="msg"></div>

    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-10 col-sm-12">

<form id="inboundForm">

<input type="hidden" name="ajax" value="update_inbound">
<input type="hidden" name="inbound_id" value="<?= $id ?>">

<label>Invoice No</label>
<input type="text" class="form-control" value="<?= $row['inbound_invoice_no'] ?>" readonly>

<label>Date</label>
<input type="date" name="inbound_invoice_date" class="form-control"
       value="<?= $row['inbound_invoice_date'] ?>">

<label>QR Code</label>
<input type="text" class="form-control" value="<?= $row['inbound_qr_code'] ?>" readonly>

<label>Tyre Type</label>
<input type="text" name="inbound_tyre_type" class="form-control"
       value="<?= $row['inbound_tyre_type'] ?>">

<label>Tyre Size</label>
<input type="text" name="inbound_tyre_size" class="form-control"
       value="<?= $row['inbound_tyre_size'] ?>">

<label>Tyre No</label>
<input type="text" name="inbound_tyre_no" class="form-control"
       value="<?= $row['inbound_tyre_no'] ?>">

<label>DOT</label>
<input type="text" name="inbound_dot" class="form-control"
       value="<?= $row['inbound_dot'] ?>">

<label>Year</label>
<input type="text" name="inbound_year" class="form-control"
       value="<?= $row['inbound_year'] ?>">

<label>Week</label>
<input type="text" name="inbound_week" class="form-control"
       value="<?= $row['inbound_week'] ?>">

<label>Quantity</label>
<input type="text" name="inbound_quantity" class="form-control"
       value="<?= $row['inbound_quantity'] ?>">

<label>Price</label>
<input type="text" name="inbound_price" class="form-control"
       value="<?= $row['inbound_price'] ?>">

<br>
<button type="submit" class="btn btn-warning w-100">Update</button>

</form>

</div>
</div>
</div>

<script>
$("#inboundForm").submit(function(e){
    e.preventDefault();

    $.ajax({
        url: "",
        type: "POST",
        data: $(this).serialize(),
        dataType: "json",
        success: function(res){
            if(res.status === "success"){
                $("#msg").html(`
                    <div class="alert alert-success col-md-6 mx-auto text-center">
                        ${res.message}
                    </div>
                `);
                setTimeout(() => { window.location = "admin_inbound.php"; }, 1500);
            } else {
                $("#msg").html(`
                    <div class="alert alert-danger col-md-6 mx-auto text-center">
                        ${res.message}
                    </div>
                `);
            }
        },
        error: function(xhr, status, error){
            $("#msg").html(`
                <div class="alert alert-danger col-md-6 mx-auto text-center">
                    Server Error: ${xhr.responseText}
                </div>
            `);
        }
    });
});
</script>


<?php include('footer.php'); ?>
</body>
</html>
