<?php
$host = "localhost";
$db   = "virtual_wardrobe";
$user = "root";   // default in Laragon
$pass = "kikidb";       // default in Laragon

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
