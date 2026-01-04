<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "yummycraft";

$conn = new mysqli("localhost","root","","yummycraft");
if ($conn->connect_error) {
    die("Database error");
}
?>
