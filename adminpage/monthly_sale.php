<?php
session_start();
include('connect.php');
include('nav.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}


$currentMonth = date('m');  
$currentYear  = date('Y');  


$query = "
SELECT 
    d.dealer_id,
    d.dealer_username,
    d.dealer_code,
    COUNT(o.order_id) AS total_orders,
    SUM(o.total_amount) AS total_sales
FROM dealers d
LEFT JOIN dealer_orders o ON d.dealer_id = o.dealer_id
    AND MONTH(o.order_date) = '$currentMonth'
    AND YEAR(o.order_date) = '$currentYear'
    AND o.status = 'Completed'
GROUP BY d.dealer_id, d.dealer_username, d.dealer_code
ORDER BY total_sales DESC
";

$result = mysqli_query($con, $query);


$overall_query = "
SELECT SUM(total_amount) AS overall_total
FROM dealer_orders
WHERE MONTH(order_date) = '$currentMonth'
AND YEAR(order_date) = '$currentYear'
AND status='Completed'
";
$overall_result = mysqli_query($con, $overall_query);
$overall_data = mysqli_fetch_assoc($overall_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monthly Sales Report - All Dealers</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div style="margin-top:130px">
<div class="container mt-4">

<h3 class="text-center mb-4">All Dealers Monthly Sales Summary</h3>

<div class="mb-4">
    <h5>Month: <?= date('F Y') ?></h5>
    <h5>Total Sales All Dealers: ₹ <span class="text-success"><?= $overall_data['overall_total'] ?? 0 ?></span></h5>
</div>

<div class="table-responsive">
<table class="table table-bordered table-secondary">
    <thead class="table-warning text-center">
        <tr>
            <th>Dealer Name</th>
            <th>Dealer Code</th>
            <th>Total Orders</th>
            <th>Total Sales (₹)</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>
                        <td>{$row['dealer_username']}</td>
                        <td>{$row['dealer_code']}</td>
                        <td>{$row['total_orders']}</td>
                        <td>₹ {$row['total_sales']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='text-center'>No sales found for this month</td></tr>";
        }
        ?>
    </tbody>
</table>
</div>

</div>
<?php include('footer.php'); ?>
</body>
</html>
