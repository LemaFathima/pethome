<?php
$servername = "localhost";
$username = "root";
$password = "root123"; 
$dbname = "PetAdoption";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
} 
?>