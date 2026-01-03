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

<nav class="navbar navbar-expand-lg bg-warning shadow-sm fixed-top">
    <div class="container">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="mainNav">
            <ul class="navbar-nav gap-3">

                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark" href="index.php">Admin Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark" href="dealer.php">Dealer Management</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark" href="company_login.php">Company Management</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark" href="tyre_list.php">Tyres Management</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark" href="admin_inbound.php">Inbound Order</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark" href="admin_outbound.php">Outbound Order</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark" href="reports.php">Reports</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark" href="settings.php">Settings</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark" href="logout.php">Logout</a>
                </li>

            </ul>
        </div>
    </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
