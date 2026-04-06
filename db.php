<?php
$host = "localhost";
$user = "root"; 
$pass = "";     
$dbname = "paolodb1";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>