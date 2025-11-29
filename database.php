<?php
$host = "127.0.0.1";   // ✅ only host
$port = 3307;          // ✅ separate port
$user = "root";
$pass = "";            // ✅ empty unless you set one
$dbname = "online_test_portal";

$conn = mysqli_connect($host, $user, $pass, $dbname, $port);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
