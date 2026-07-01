<?php

    session_start();
    if(!isset($_SESSION['passengers_id'])) {
        header ("Location: ../login/passenger_login.php");
        exit();
    }

    include 'conn.php';

    if(isset($_POST['ride_id']) && isset($_POST['booked_seats'])){

        $rides_id = $_POST['ride_id'];
        $booked_seats = $_POST['booked_seats'];

        // need to change to dynamic data
        $passenger_id = $_SESSION['passengers_id'];

        $booking_status = 'Pending';
        $bookings_payment_status = 'Not Paid';

        $insert_query = "INSERT INTO bookings (rides_id, passengers_id, bookings_seats_booked, booking_status, bookings_payment_status)
        VALUES ('$rides_id', '$passenger_id', '$booked_seats', '$booking_status', '$bookings_payment_status')";

        if(mysqli_query($dbConn, $insert_query)) {
            echo "<script>alert('Booking confirmed! Please wait for the driver to accept your booking.');
            window.location.href = 'bookings.php';
            </script>";
            exit();
        } else {
            echo "Error saving booking data: ". mysqli_error($dbconn);
        }


    } else {
        header("Location: homepage.php");
        exit();
    }

?>