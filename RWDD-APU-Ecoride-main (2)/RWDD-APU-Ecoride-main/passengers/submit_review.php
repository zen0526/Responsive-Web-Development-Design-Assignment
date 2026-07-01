<?php

    session_start();
    if(!isset($_SESSION['passengers_id'])) {
        header ("Location: ../login/passenger_login.php");
        exit();
    }

    include "conn.php";

    if(isset($_POST['rating_score']) && $_POST['rating_score'] != 0){

        $rating_score = mysqli_real_escape_string($dbConn, $_POST['rating_score']);
        $ride_id = mysqli_real_escape_string($dbConn, $_POST['ride_id']);
        $review_text = mysqli_real_escape_string($dbConn, $_POST['review_text']);
        $passenger_id = $_SESSION['passengers_id'];

        if(empty(trim($review_text))) {
            $review_text = 'No comment';
        }

        $sql = "INSERT INTO reviews (reviews_rating, reviews_comment, rides_id, passengers_id)
        VALUES ('$rating_score', '$review_text', '$ride_id', '$passenger_id')";

        if(mysqli_query($dbConn, $sql)) {
            header ("Location: bookings.php");
            exit();
        } else {
            echo "Database Error: ". mysqli_error($dbConn);
        };

    } else {
        header ("Location: bookings.php");
        exit();
    }

?>