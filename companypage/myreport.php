<?php
session_start();
include("connect.php");
include("nav.php");  
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Report</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        th, td { 
            text-align: center;
            font-weight: 500;
        }
        #th {
            background: orange;
            color: black;
            font-weight: 700;
        }
        .print-btn {
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
        }
        .print-btn:hover {
            opacity: 0.8;
        }
        html {
    position: static;
}
    </style>
</head>

<body>

<div class="container mt-4" style="margin-top:100px">

    <h2 class="mb-4">My Report</h2>

    <button onclick="window.print()" class="print-btn btn btn-secondary btn-sm mb-3">
        Print Report
    </button>

    <div class="table-responsive">
        <table class="table table-bordered border-dark">
            <thead id="table-head">
                <tr>
                    <th class="bg-warning">Tyre No</th>
                    <th class="bg-warning">Tyre Size</th>
                    <th class="bg-warning">DOT</th>
                    <th class="bg-warning">Year</th>
                    <th class="bg-warning">Week</th>
                    <th class="bg-warning">Quantity</th>
                    <th class="bg-warning">Price</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM inboundorder ORDER BY inbound_id DESC";
                $run = mysqli_query($con, $query);

                if(mysqli_num_rows($run) > 0){
                    while($row = mysqli_fetch_assoc($run)){
                        echo "
                        <tr>
                            <td>{$row['inbound_tyre_no']}</td>
                            <td>{$row['inbound_tyre_size']}</td>
                            <td>{$row['inbound_dot']}</td>
                            <td>{$row['inbound_year']}</td>
                            <td>{$row['inbound_week']}</td>
                            <td>{$row['inbound_quantity']}</td>
                            <td>{$row['inbound_price']}</td>
                        </tr>
                        ";
                    }
                } else {
                    echo "<tr><td colspan='8' class='text-center'>No Data Found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<?php include('footer.php');?>
</body>
</html>