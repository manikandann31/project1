<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
error_reporting(E_ALL);
ini_set('display_errors', 1);


$servername = "localhost";
$username   = "root";        
$password   = "";           
$database   = "studentdb";   
$conn = mysqli_connect($servername, $username, $password, $database);
$conn->set_charset("utf8mb4");
?>
