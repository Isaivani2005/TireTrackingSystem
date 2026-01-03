
<?php
include('connect.php');
include('nav.php');

$sql = "SELECT 
    inbound_tyre_type,
    SUM(inbound_quantity) AS total_qty
FROM inboundorder
GROUP BY inbound_tyre_type";

$result = mysqli_query($con, $sql);

$stock = [
    'TBR' => 0,
    'PLT' => 0,
    'PCR' => 0,
    'OTR' => 0
];

while ($row = mysqli_fetch_assoc($result)) {
    $type = strtoupper($row['inbound_tyre_type']);
    if (isset($stock[$type])) {
        $stock[$type] = $row['total_qty'];
    }
}

$total_stock = array_sum($stock);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Stock Page</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
         rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
         crossorigin="anonymous">

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" 
         integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous"
        referrerpolicy="no-referrer" />

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    th, td {
        text-align: center;
        font-weight: 500;
    }
    .table thead th {
        border-bottom: 3px solid black;
    }
    body {
    padding-top: 100px;
}


</style>
</head>
<body>
<div class="container mt-5" >
    <div class="table-responsive">
        <table class="table table-bordered border-dark">
    <thead class="table-warning">
        <tr>
            <th >TBR</th>
            <th >PLT</th>
            <th >PCR</th>
            <th >OTR</th>
            <th >TOTAL</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?= $stock['TBR']; ?></td>
            <td><?= $stock['PLT']; ?></td>
            <td><?= $stock['PCR']; ?></td>
            <td><?= $stock['OTR']; ?></td>
            <td><b><?= $total_stock; ?></b></td>
        </tr>
    </tbody>
</table>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>