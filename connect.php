<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "eva_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Failed to connect: " . $conn->connect_error);
}
?>
