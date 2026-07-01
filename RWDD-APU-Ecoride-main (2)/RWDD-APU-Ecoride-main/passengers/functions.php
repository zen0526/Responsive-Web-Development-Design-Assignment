<?php
    // get rides id and booking status and number of seats booked
    // for a ride id, add all booking status of accepted and use max available seats minus number of seats booked that has accepted boking status

    function calculateAlreadyBookedSeats($dbConn, $rides_id) {
        $safe_ride_id = mysqli_real_escape_string($dbConn, $rides_id);
        $sql = "SELECT SUM(bookings_seats_booked) as total_booked FROM bookings WHERE LOWER(booking_status) = 'accepted' AND rides_id = '$safe_ride_id'";
        $result = mysqli_query($dbConn, $sql);

        if($rows = mysqli_fetch_assoc($result)) {
            return $rows['total_booked'] ? (int)$rows['total_booked'] : 0;
        }

        return 0;
    }

    function truncateLocation($text, $maxLength = 255) {
        if (strlen($text) > $maxLength) {
            return substr($text, 0, $maxLength) . '...';
        }
        return $text;
    }    

?>