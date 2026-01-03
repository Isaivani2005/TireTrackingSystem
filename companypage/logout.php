<?php
session_start();
$_SESSION = [];
session_destroy();
header("Cache-Control; no-store,no-cache, must-revalidate");
header("program:no-cache");
header("Location:../homepage/home.php");
?>