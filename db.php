<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "soviet_days";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("DB FAILED: " . mysqli_connect_error());
}
?>