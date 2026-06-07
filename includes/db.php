<?php

$host = "localhost";
$username = "root";
$password = "mohit@123";
$database = "placement_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

?>