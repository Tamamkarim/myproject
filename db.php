<?php
$host = "127.0.0.1"; // مهم بدل localhost
$user = "root";
$pass = "";
$dbname = "myproject";
$port = 3307; // المنفذ الخاص بك

$conn = mysqli_connect($host, $user, $pass, $dbname, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>