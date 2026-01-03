<?php
session_start();
include('connect.php');

if(isset($_POST['ajax']) && $_POST['ajax'] === 'fetchDealers') {
    header('Content-Type: application/json');

    $query = "SELECT dealer_id, dealer_username, dealer_code, company_name, courier_charges 
              FROM dealers
              ORDER BY dealer_id DESC";
    $result = mysqli_query($con, $query);

    $dealers = [];
    while($row = mysqli_fetch_assoc($result)) {
        $dealers[] = $row;
    }

    echo json_encode(['dealers' => $dealers]);
    exit;
}

include('nav.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Dealer Courier Charges</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<div style="margin-top:120px">
<div class="container mt-5">
    <h3 class="text-center mb-4">All Dealer Courier Charges</h3>

    <div class="table-responsive">
        <table class="table table-bordered text-center" id="dealerTable">
            <thead class="table-warning">
                <tr>
                    <th>Dealer Name</th>
                    <th>Dealer Code</th>
                    <th>Company Name</th>
                    <th>Courier Charges (₹)</th>
                </tr>
            </thead>
            <tbody>
                <tr><td colspan="4" class="text-center">Loading...</td></tr>
            </tbody>
        </table>
    </div>
</div>
<?php include('footer.php'); ?>

<script>
function fetchDealers() {
    $.ajax({
        url: window.location.href,  
        type: 'POST',
        data: { ajax: 'fetchDealers' },
        dataType: 'json',
        success: function(res) {
            let tbody = '';
            if(res.dealers && res.dealers.length > 0){
                res.dealers.forEach(d => {
                    tbody += `<tr>
                        <td>${d.dealer_username}</td>
                        <td>${d.dealer_code}</td>
                        <td>${d.company_name}</td>
                        <td>₹ ${d.courier_charges}</td>
                    </tr>`;
                });
            } else {
                tbody = '<tr><td colspan="4" class="text-center">No dealer records found</td></tr>';
            }
            $('#dealerTable tbody').html(tbody);
        },
        error: function(xhr){
            console.log(xhr.responseText);
            $('#dealerTable tbody').html('<tr><td colspan="4" class="text-center text-danger">Error fetching data</td></tr>');
        }
    });
}

$(document).ready(function(){
    fetchDealers();
});
</script>

</body>
</html>
