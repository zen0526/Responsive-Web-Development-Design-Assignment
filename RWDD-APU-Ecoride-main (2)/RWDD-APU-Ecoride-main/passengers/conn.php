<?php
$localhost = 'localhost';
$user = 'root'; // Default XAMPP username
$pass = '';     // Default XAMPP password is usually empty
$dbName = "apu eco_ride";

// Create connection
$dbConn = mysqli_connect($localhost, $user, $pass, $dbName);

// Check connection
if (mysqli_connect_errno()) {
    die('<script>alert("Connection failed: Please check your SQL connection");</script>');
}

// echo "<script>alert('Successfully connected');</script>";
?>