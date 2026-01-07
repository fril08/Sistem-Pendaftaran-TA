<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$env = parse_ini_file(__DIR__ . "/../.env");

$host = $env["DB_HOST"];
$port = $env["DB_PORT"];
$db   = $env["DB_DATABASE"];
$user = $env["DB_USERNAME"];
$pass = $env["DB_PASSWORD"];

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
