<?php

    session_start();
    if(!isset($_SESSION['passengers_id'])) {
        header ("Location: ../login/passenger_login.php");
        exit();
    }

    include 'conn.php';

    if(isset($_GET['ride_id'])){

        $ride_id = mysqli_real_escape_string($dbConn, $_GET['ride_id']);

        $passenger_id = $_SESSION['passengers_id'];

        $sql = "UPDATE bookings
        SET booking_status = 'Cancelled'
        WHERE rides_id = '$ride_id' AND passengers_id = '$passenger_id'";

        mysqli_query($dbConn, $sql);

    }

    header("Location: bookings.php");
    exit();

?>