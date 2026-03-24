<?php
$host = "localhost";
$user = "dg250157824";
$pass = "RtbZtZ9rfiwJmk2dsdjUAnV3T";
$dbname = "dg250157824_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
