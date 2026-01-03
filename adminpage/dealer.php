<?php
session_start();
include('connect.php');
include('nav.php');

if (isset($_GET['ajax']) && $_GET['ajax'] === 'getDealer') {
    header('Content-Type: application/json');

    $dealer_code = mysqli_real_escape_string($con, $_GET['dealer_code']);

    $sql = "SELECT dealer_username, company_name, company_location, courier_charges 
            FROM dealers
            WHERE dealer_code = '$dealer_code'";
    $res = mysqli_query($con, $sql);

    if ($res && mysqli_num_rows($res) > 0) {
        echo json_encode(mysqli_fetch_assoc($res));
    } else {
        echo json_encode([]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
         rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
         crossorigin="anonymous">

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" 
         integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous"
        referrerpolicy="no-referrer" />
        <title>Dealer Code  </title>
</head>
<style>
    #table-orange{
        background-color:grey;
        color:white;
    }
</style>
<body>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title> Dealer Code</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    th, td {
        text-align: center;
        font-weight: 500;
    }
    .table thead th {
        border-bottom: 3px solid black;
    }
    #table-orange{
        background-color:orange;
    }
    html {
    position: static;
}
#msg{
        position: sticky;
        top: 100px;
        z-index: 999;}
</style>
</head>
<body>
    <div style="margin-top:130px">
<div class="container mt-5">
    <h2 class="mb-4 text-center"> Dealer Code</h2>
    

   
     <div class="col-md-6 mx-auto">
     <form method="post"  >
        <div class="row g-2">
            <div>
            <label for="dealer_username" class="form-label">Dealer Username</label>
            <input type="text" name="dealer_username" class="form-control"
             placeholder="Enter Dealer Username" autocomplete="off" >
            </div>
            <div>
            <label for="dealer_password" class="form-label">Dealer Password</label>
            <input type="password" name="dealer_password" class="form-control"
             placeholder="Enter Dealer Password" autocomplete="off" >
            </div>
            <div>
            <label for="dealer_code" class="form-label">Dealer Code</label>
            <input type="text" name="dealer_code" class="form-control text center" 
            placeholder="Enter Dealer Code" autocomplete="off">
            </div>
            <div>
            <label for="company_name" class="form-label">Company Name</label>
            <input type="text" name="company_name" class="form-control"
             placeholder="Enter Company Name" autocomplete="off" >
            </div>
            <div>
            <label for="company_location" class="form-label">Company Location</label>
            <input type="text" name="company_location" class="form-control"
             placeholder="Enter Company Location" autocomplete="off" >
            </div>
            <div>
            <label for="courier_charges" class="form-label">Charges for Courier</label>
            <input type="text" name="courier_charges" class="form-control"
             placeholder="Enter Charges for Courier" autocomplete="off" >
            </div>
    
            <div class="col-md mt-4">
                <input type="submit" value="Submit" name="submit"  class="w-10 h-10 py-2 px-4 btn btn-warning btn-sm">
                <input type="submit" value="Cancel" name="cancel" class="w-10 h-10 py-2 px-4 mx-3 btn btn-secondary btn-sm">
            </div>
            
        </div>
    </div>
</form>
</div>
<?php
if (isset($_POST['submit'])) {

    $dealer_username   = trim($_POST['dealer_username']);
    $dealer_password   = password_hash($_POST['dealer_password'], PASSWORD_DEFAULT);
    $dealer_code       = trim($_POST['dealer_code']);
    $company_name      = trim($_POST['company_name']);
    $company_location  = trim($_POST['company_location']);
    $courier_charges   = trim($_POST['courier_charges']);

    if (
        empty($dealer_username) ||
        empty($dealer_password) ||
        empty($dealer_code) ||
        empty($company_name) ||
        empty($company_location) ||
        empty($courier_charges)
    ) {
        echo "<script>alert('Please fill all details');</script>";
        exit;
    }

  
    $check_query = "SELECT dealer_id FROM dealers 
                    WHERE dealer_username='$dealer_username' 
                    OR dealer_code='$dealer_code'";
    $check_run = mysqli_query($con, $check_query);

    if (mysqli_num_rows($check_run) > 0) {
        echo "<script>alert('Dealer Username or Dealer Code already exists');</script>";
        exit;
    }

    $insert_query = "INSERT INTO dealers 
(dealer_username, dealer_password, dealer_code, company_name, company_location, courier_charges)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($con, $insert_query);

mysqli_stmt_bind_param(
    $stmt,
    "ssssss",
    $dealer_username,
    $dealer_password,
    $dealer_code,
    $company_name,
    $company_location,
    $courier_charges
);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>alert('Dealer added successfully');</script>";
} else {
    echo "<script>alert('Insert failed');</script>";
}

}
?>
   
 
<div class="table-responsive mt-4 row mx-2 my-2 mx-auto">
    <table class="table table-bordered border-dark  mx-auto" style="width:91%;">
        <thead class="table-warning">
            <tr>
                <th >Dealer Username</th>
                <th >Dealer Code</th>
                <th >Company Name</th>
                <th >Company Location</th>
                <th >Courier Charges</th>
                <th >Action</th>
            </tr>
        </thead>
        <tbody>
            <tbody>
        <?php
            $display_query = "SELECT * FROM dealers ORDER BY dealer_id DESC";
            $display_run = mysqli_query($con, $display_query);

            if(mysqli_num_rows($display_run) > 0){
                while($row = mysqli_fetch_assoc($display_run)){
                    echo "
<tr>
    <td>{$row['dealer_username']}</td>
    <td>{$row['dealer_code']}</td>
    <td>{$row['company_name']}</td>
    <td>{$row['company_location']}</td>
    <td>{$row['courier_charges']}</td>
    <td>
        <a href='update_dealer.php?dealer_id={$row['dealer_id']}' 
           class='btn btn-warning btn-sm'>Update</a>

        <button 
            class='btn btn-secondary btn-sm delete-btn'
            data-id='{$row['dealer_id']}'>
            Delete
        </button>
    </td>
</tr>";

             }}
         else {
        echo "<tr><td colspan='10' class='text-center'>No records</td></tr>";
        }?>
           
        </tbody>
    </table>
</div> 
    </div>
 <script>

    document.getElementById('dealer_code').addEventListener('change', function() {
        let code = this.value;
        if(code === "") return;

        fetch("dealer_code.php?ajax=getDealer&dealer_code="+encodeURIComponent(code))
        .then(res => res.json())
        .then(data => {
            if(Object.keys(data).length === 0){
                alert("Dealer not found");
                return;
            }

            document.getElementById('dealer_username').value = data.dealer_username;
            document.getElementById('company_name').value = data.company_name;
            document.getElementById('company_location').value = data.company_location;
            document.getElementById('courier_charges').value = data.courier_charges;
        })
        .catch(err => {
            console.error(err);
            alert("AJAX Error");
        });
    });
</script>   

<?php include('footer.php');?>
<script>
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function () {

        if (!confirm('Are you sure you want to delete this dealer?')) return;

        const dealerId = this.dataset.id;

        fetch('delete_dealer.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'dealer_id=' + dealerId
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert(data.message);
                location.reload();
            } else {
                alert(data.message);
            }
        })
        .catch(() => {
            alert('AJAX error occurred');
        });

    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
