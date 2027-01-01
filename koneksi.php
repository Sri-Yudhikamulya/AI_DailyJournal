<?php
date_default_timezone_set('Asia/Jakarta');

$servername = "localhost";
$username = "root";
$password = "";
$db = "ai_dailyjournal";

$conn = new mysqli ($servername, $username, $password, $db);

if($conn->connect_error){
    die("Connection failed : ".$conn->connect_error);
}

// echo "Connected successfully<hr>";
?>