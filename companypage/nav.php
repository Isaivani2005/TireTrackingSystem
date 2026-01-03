<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Navigation Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    html {
    position: static;
}
</style>
<body>
<nav class="navbar navbar-expand-lg border border-3 sticky-top bg-warning fixed-top">
    <div class="container-fluid">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" aria-controls="navbarNav" 
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">

                <li class="nav-item  mx-5  border-end border-black border-2 pe-4 me-4">
                    <a class="nav-link active" href="stock.php"   style="color:black;">
                        Stock
                    </a>
                </li>

                 <li class="nav-item  mx-4 border-end border-black border-2 pe-4 me-4">
                    <a class="nav-link active" href="inbound.php"   style="color:black;">
                        Inbound Order
                    </a>
                </li>

                 <li class="nav-item  mx-4 border-end border-black border-2 pe-4 me-4">
                    <a class="nav-link active" href="outbound.php"   style="color:black;">
                        Outbound Order
                    </a>
                </li>

                <li class="nav-item  mx-4 border-end border-black border-2 pe-4 me-4">
                    <a class="nav-link active" href="myreport.php"   style="color:black;">
                        My Reports
                    </a>
                </li>

                <li class="nav-item mx-4 border-end border-black border-2 pe-4 me-4">
                    <a class="nav-link" href="all_dealers_order.php" 
                       style="color:black;">All Dealers Order</a>
                </li>

                <li class="nav-item mx-4">
                    <a class="nav-link" href="logout.php" 
                       style="color:black;">Logout</a>
                </li>

            </ul>
        </div>
    </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>