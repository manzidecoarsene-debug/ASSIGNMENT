<?php
$servername = "localhost";
$username = "root";       // Use $username instead of $name for clarity
$password = "";
$database = "deco";

// Create connection
$connection = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
?>