<?php
$host     = "localhost";
$dbname   = "wdems_php";
$username = "root";
$password = "TaZuna@440";

// Try to connect to the database
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
