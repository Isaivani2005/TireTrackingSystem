
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Navigation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    html {
    position: static;
}
</style>
<body>

<nav class="navbar navbar-expand-lg bg-warning  shadow-sm fixed-top">
    <div class="container">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
         data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center mx-2 my-2" id="mainNav">
            <ul class="navbar-nav gap-5"> 

                <li class="nav-item">
                    <a class="nav-link fw-semibold px-3 text-dark" href="../homepage/home.php">Home Page</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold px-3 text-dark" href="../companypage/login.php">Company Page</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold px-3 text-dark" href="../dealerpage/dealer_login.php">Dealer Page</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold px-3 text-dark" href="../adminpage/login.php">Admin Page</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold px-3 text-dark" href="../managerpage/login.php">Order Page</a>
                </li>

            
            </ul>
        </div>
    </div>
</nav>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
