<?php

    session_start();

    if(!isset($_SESSION['passengers_id'])) {
        header ("Location: ../login/passenger_login.php");
        exit();
    }

    include "conn.php";

    require_once "functions.php";

    if(isset($_GET['ride_id'])){
        $rides_id = mysqli_real_escape_string($dbConn, $_GET['ride_id']);

        $ride_sql = "SELECT rides.*, drivers.drivers_id, drivers.drivers_name, cars.cars_model,
        (SELECT AVG(reviews.reviews_rating) FROM reviews JOIN rides on rides.rides_id = reviews.rides_id WHERE rides.drivers_id = drivers.drivers_id) as average_rating,
        (SELECT COUNT(*) FROM rides r2 WHERE r2.drivers_id = drivers.drivers_id) as total_rides 
        FROM rides
        JOIN drivers ON drivers.drivers_id = rides.drivers_id
        JOIN cars ON cars.cars_id = rides.cars_id
        WHERE rides.rides_id = '$rides_id'
        GROUP BY rides.rides_id";

        $ride_result = mysqli_query($dbConn, $ride_sql);
        $ride_data = mysqli_fetch_array($ride_result);

        $driver_id = $ride_data['drivers_id'];

        $driver_sql = "SELECT reviews.*, passengers.passengers_name FROM reviews
        JOIN passengers ON passengers.passengers_id = reviews.passengers_id
        JOIN rides ON rides.rides_id = reviews.rides_id
        WHERE rides.drivers_id = '$driver_id'";

        $reviews_result = mysqli_query($dbConn, $driver_sql);

    } else {
        header ("Location: homepage.php");
        exit();
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Profile Page</title>
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="font.css">
    <link rel="stylesheet" href="driver_profile.css">
</head>
<body>
    <!-- Top bar navigation code -->
    <nav class="passenger-topbar">
        <a href="homepage.php" class="logo-name"><img src="Logo - EcoRide.svg" alt="logo"></a>

        <div class="nav-links">
            <a href="homepage.php" class="find-ride">Find Ride</a>
            <a href="bookings.php" class="bookings">My Bookings</a>
            <a href="leaderboard.php" class="leaderboard">Leaderboard</a>
        </div>
        
        <a href="profile.php" class="profile-pic"><img src="profile-1341-svgrepo-com.svg" alt="profile picture"></a>
    </nav>

    <hr>
    
    <div class="main-content">
        <a href="homepage.php" class="back-button">← Back</a>

        <?php
        
            $nameparts = explode(' ', $ride_data['drivers_name']);
            $profilename = strtoupper(substr($nameparts[0], 0, 1));

            if(isset($nameparts[1])){
                $profilename .= strtoupper(substr($nameparts[1], 0, 1));
            }

            $rating = $ride_data['average_rating'] ? ROUND($ride_data['average_rating'], 1) : 'No rating';
            $total_reviews = mysqli_num_rows($reviews_result);

        ?>

        <div class="driver-banner">
            <div class="driver-profile-pic"><?php echo $profilename;?></div>
            <div class="driver-information">
                <h1><?php echo htmlspecialchars($ride_data['drivers_name']);?></h1>
                <p class="rating-line">
                    <span class="stars">★★★★★</span>
                    <strong><?php echo $rating;?></strong>
                    <span class="review-count">(<?php echo $total_reviews;?> reviews)</span>
                </p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stats-card">
                <div class="stat-icon">🚗</div>
                <div class="stat-value"><?php echo htmlspecialchars($ride_data['cars_model']);?></div>
                <div class="stat-label">Vehicle</div>
            </div>
            <div class="stats-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-value"><?php echo $rating;?></div>
                <div class="stat-label">Average Rating</div>
            </div>
            <div class="stats-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-value"><?php echo $total_reviews;?></div>
                <div class="stat-label">Total Reviews</div>
            </div>
            <div class="stats-card">
                <div class="stat-icon">🎯</div>
                <div class="stat-value"><?php echo $ride_data['total_rides'];?></div>
                <div class="stat-label">Rides</div>
            </div>
        </div>

        <div class="ride-action-card">
            <h3><?php echo htmlspecialchars(truncateLocation($ride_data['rides_pickup_location'], 25));?> → <?php echo htmlspecialchars(truncateLocation($ride_data['rides_destination'], 25));?></h3>
            <p class="rides-details-line">
                📅 <?php echo $ride_data['rides_date'];?> •
                ⏱️ <?php echo date("h:i A", strtotime($ride_data['rides_time'])); ?> •
                💺 <?php echo $ride_data['rides_available_seats'] - calculateAlreadyBookedSeats($dbConn, $ride_data['rides_id']);?> 
            </p>
            <a href="confirm_booking.php?id=<?php echo $rides_id; ?>" class="book-button">
                Book This Ride - RM <?php echo $ride_data['rides_price_perseat'];?>/seat
            </a>
        </div>

        <div class="reviews-section">
            <h2>Passenger Reviews</h2>

            <?php           
                if($total_reviews > 0) {
                    while($review = mysqli_fetch_array($reviews_result)) {
                        $review_nameparts = explode(' ', $review['passengers_name']);
                        $review_profilename = strtoupper(substr($review_nameparts[0], 0, 1));

                        if(isset($review_nameparts[1])) {
                            $review_profilename .= strtoupper(substr($review_nameparts[1], 0, 1));
                        }
            ?>

            <div class="review-card">
                <div class="review-header">
                    <div class="review-profile-pic"><?php echo $review_profilename;?></div>
                    <div class="reviewer-info">
                        <h4><?php echo htmlspecialchars($review['passengers_name']);?></h4>
                    </div>
                    <div class="review-stars">
                        <?php echo str_repeat('★', $review['reviews_rating']) . str_repeat('☆', 5 - $review['reviews_rating']);?>
                    </div>
                </div>
                <p class="review-comment"><?php echo htmlspecialchars($review['reviews_comment']);?></p>
            </div>

            <?php
                        }
                    } else {
                        echo "<p class='no-reviews'>This driver doesn't have any reviews yet. Be the first!</p>";
                    }    
            
            ?>

        </div>


    </div>

</body>
</html>