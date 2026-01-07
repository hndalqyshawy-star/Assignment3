<?php
// Database connection file
$host = "localhost";
$user = "root";
$pass = "";
$db   = "bookshop";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed");
}
?>
