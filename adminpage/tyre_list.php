<?php
session_start();
include('connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {

    header('Content-Type: application/json');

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
            "message" => "Please fill all fields"
        ]);
        exit;
    }

    $check = "SELECT tyre_id FROM tyredetails WHERE qr_code=? AND tyre_size=?";
    $stmt = mysqli_prepare($con, $check);
    mysqli_stmt_bind_param($stmt, "ss", $qr_code, $tyre_size);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Duplicate entry already exists"
        ]);
        exit;
    }

    $insert = "INSERT INTO tyredetails
    (qr_code, tyre_type, tyre_size, tyre_no, dot, year, week, quantity, price)
    VALUES (?,?,?,?,?,?,?,?,?)";

    $stmt2 = mysqli_prepare($con, $insert);
    mysqli_stmt_bind_param(
        $stmt2,
        "sssssssss",
        $qr_code,
        $tyre_type,
        $tyre_size,
        $tyre_no,
        $dot,
        $year,
        $week,
        $quantity,
        $price
    );

    if (mysqli_stmt_execute($stmt2)) {
        echo json_encode([
            "status" => "success",
            "message" => "Tyre added successfully"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Database error"
        ]);
    }
    exit;
}
include('nav.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Tyre Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>
th, td { text-align:center; font-weight:500; }

    #msg{
        position: sticky;
        top: 100px;
        z-index: 999;
 }
</style>
</head>

<body>
<div style="margin-top:130px">

<div class="container">
<h3 class="text-center mb-4">Tyre Management</h3>

<div id="msg"></div>

<div class="col-md-6 mx-auto">
<form id="tyreForm">
    <div class="mb-2">
        <label>QR Code</label>
        <input type="text" name="qr_code" class="form-control" autocomplete="off">
    </div>

    <div class="mb-2">
        <label>Tyre Type</label>
        <select name="tyre_type" class="form-select">
            <option value="">Select</option>
            <option>TBR</option>
            <option>PLT</option>
            <option>PCR</option>
            <option>OTR</option>
        </select>
    </div>

    <div class="mb-2">
        <label>Tyre Size</label>
        <input type="text" name="tyre_size" class="form-control" autocomplete="off">
    </div>

    <div class="mb-2">
        <label>Tyre No</label>
        <input type="text" name="tyre_no" class="form-control" autocomplete="off">
    </div>

    <div class="mb-2">
        <label>DOT</label>
        <input type="text" name="dot" class="form-control" autocomplete="off">
    </div>

    <div class="mb-2">
        <label>Year</label>
        <input type="text" name="year" class="form-control" autocomplete="off">
    </div>

    <div class="mb-2">
        <label>Week</label>
        <input type="text" name="week" class="form-control" autocomplete="off">
    </div>

    <div class="mb-2">
        <label>Quantity</label>
        <input type="text" name="quantity" class="form-control" autocomplete="off">
    </div>

    <div class="mb-3">
        <label>Price</label>
        <input type="text" name="price" class="form-control" autocomplete="off">
    </div>

    <button class="btn btn-warning w-100">Submit</button>
</form>
</div>

<div class="table-responsive mt-4">
<table class="table table-bordered border-dark" id="tyreTable">
<thead class="table-warning">
<tr class="bg-warning">
    <th>QR</th><th>Type</th><th>Size</th><th>No</th>
    <th>DOT</th><th>Year</th><th>Week</th><th>Qty</th><th>Price</th><th>Actions</th>
</tr>
</thead>
<tbody>
<?php
$q = "SELECT * FROM tyredetails ORDER BY tyre_id DESC";
$result = mysqli_query($con,$q);

if(mysqli_num_rows($result) > 0){
    while($r = mysqli_fetch_assoc($result)){
        echo "<tr>
        <td>{$r['qr_code']}</td>
        <td>{$r['tyre_type']}</td>
        <td>{$r['tyre_size']}</td>
        <td>{$r['tyre_no']}</td>
        <td>{$r['dot']}</td>
        <td>{$r['year']}</td>
        <td>{$r['week']}</td>
        <td>{$r['quantity']}</td>
        <td>{$r['price']}</td>
        <td>
            <a href='update_tyre_list.php?tyre_id={$r['tyre_id']}' 
               class='btn btn-warning btn-sm'>Update</a>

            <button 
                class='btn btn-secondary btn-sm delete-btn'
                data-id='{$r['tyre_id']}'>
                Delete
            </button>
        </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='10' class='text-center'>No records</td></tr>";
}
?>

</tbody>
</table>
</div>
</div>
</div>

<?php include('footer.php'); ?>

<script>
$("#tyreForm").submit(function(e){
    e.preventDefault();

    $.ajax({
        url: "",
        type: "POST",
        data: $(this).serialize() + "&ajax=1",
        dataType: "json",
        success:function(res){
            if(res.status === "success"){
                $("#msg").html('<div class="alert alert-success col-md-6 mx-auto">'+res.message+'</div>');
                $("#tyreForm")[0].reset();
                $("#tyreTable").load(location.href+" #tyreTable>*","");
            }else{
                $("#msg").html('<div class="alert alert-danger col-md-6 mx-auto">'+res.message+'</div>');
            }
        }
    });
});
</script>
<script>
document.addEventListener('click', function(e) {

    if (e.target.classList.contains('delete-btn')) {

        if (!confirm('Are you sure you want to delete this tyre?')) return;

        const tyreId = e.target.dataset.id;

        fetch('delete_tyre_list.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'tyre_id=' + tyreId
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            if (data.status === 'success') {
                e.target.closest('tr').remove(); 
            }
        })
        .catch(() => alert('AJAX error occurred'));
    }
});
</script>

</body>
</html>
