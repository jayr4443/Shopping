<?php
date_default_timezone_set('Asia/Manila');

// // LOCAL 
// $servername = "localhost";
// $username = "root";
// $password = "123456f@";
// $dbname = "cbk_shopping";

//* PRODUCTION 
$servername = "172.30.5.8";
$username = "root";
$password = "@@3metree6@@";
$dbname = "cbk_shopping";

$conn = mysqli_connect($servername, $username, $password, $dbname);
$conn->set_charset("utf8mb4");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
