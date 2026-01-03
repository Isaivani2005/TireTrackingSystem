<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dealer Navigation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>html {
    position: static;
}</style>
<body>

<nav class="navbar navbar-expand-lg bg-warning  shadow-sm fixed-top">
    <div class="container">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
         data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center mx-1 my-2" id="mainNav">
            <ul class="navbar-nav gap-5"> 

                <li class="nav-item">
                    <a class="nav-link fw-semibold px-2 text-dark" href="../dealerpage/home.php">Home Page</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold px-2 text-dark" href="../dealerpage/order_tyres.php">Order the Tyres</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold px-2 text-dark" href="../dealerpage/myorder.php">My Order</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold px-2 text-dark" href="../dealerpage/tyrelist.php">List of Tyres</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold px-2 text-dark" href="../dealerpage/charges.php">Charges for Booking</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold px-2 text-dark" href="../dealerpage/purchase.php">Monthly Purchase</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold px-2 text-dark" href="../dealerpage/change_password.php">Change Password</a>
                </li>

                 <li class="nav-item">
                    <a class="nav-link fw-semibold px-2 text-dark" href="../dealerpage/logout.php">Logout </a>
                </li>

            
            </ul>
        </div>
    </div>
</nav>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
