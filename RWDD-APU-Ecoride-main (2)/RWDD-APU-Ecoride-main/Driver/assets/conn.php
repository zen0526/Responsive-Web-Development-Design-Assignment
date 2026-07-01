<?php

    $localhost = "localhost";
    $user = "root";
    $pass = "";
    $dbName = "apu eco_ride";

    $dbConn = mysqli_connect($localhost,$user,$pass,$dbName);

    if(mysqli_connect_errno()){
        die('<script>alert("Connection failed: Please check your SQL Connection!");</script>');
    }
?>