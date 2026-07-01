<?php

    session_start();
    if(!isset($_SESSION['passengers_id'])) {
        header("Location: ../login/passenger_login.php");
        exit();
    }

    include 'conn.php';

    require_once 'functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings</title>
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="bookings.css">
    <link rel="stylesheet" href="font.css">
</head>
<body>

    <!-- Top bar navigation code -->
    <nav class="passenger-topbar">
        <a href="homepage.php" class="logo-name"><img src="Logo - EcoRide.svg" alt="logo"></a>

        <div class="nav-links">
            <a href="homepage.php" class="find-ride">Find Ride</a>
            <a href="#" class="my-bookings">My Bookings</a>
            <a href="leaderboard.php" class="leaderboard">Leaderboard</a>
        </div>
        
        <a href="profile.php" class="profile-pic"><img src="profile-1341-svgrepo-com.svg" alt="profile picture"></a>
    </nav>

    <hr>

    <div class="main-content">
        <div class="back-button">
            <a href="homepage.php">← Back</a>
        </div>

        <h1>My Bookings</h1>

        <div class="booking-status">
            <button class="status" id="ongoing-button"><span>⌛ Ongoing</span></button>
            <button class="active-status" id="upcoming-button"><span>📅 Upcoming</span></button>
            <button class="status" id = "completed-button"><span>✔ Completed</span></button>
            <button class="status" id = "cancelled-button"><span>✖ Cancelled</span></button>
        </div>

        <div class="bookings">
            <!-- need to use where to filter bookings for the current user -->
            <?php

                $current_passenger = $_SESSION['passengers_id'];
            
                $sql = "SELECT rides.*, drivers.drivers_name, bookings.bookings_seats_booked, bookings.booking_status, reviews.reviews_id AS has_reviewed, cars.cars_model, cars.cars_plate_number,
                (SELECT AVG(reviews.reviews_rating) FROM reviews JOIN rides on rides.rides_id = reviews.rides_id WHERE rides.drivers_id = drivers.drivers_id) as average_rating 
                FROM rides
                JOIN drivers ON drivers.drivers_id = rides.drivers_id
                JOIN bookings ON bookings.rides_id = rides.rides_id
                LEFT JOIN reviews ON reviews.rides_id = rides.rides_id AND reviews.passengers_id = bookings.passengers_id
                JOIN cars ON cars.cars_id = rides.cars_id
                WHERE bookings.passengers_id = '$current_passenger'
                GROUP BY rides.rides_id";

                $result = mysqli_query($dbConn, $sql);

                if(mysqli_num_rows($result) > 0){
                    while($rows = mysqli_fetch_array($result)){
                        $nameparts = explode(' ', $rows['drivers_name']);
                        $profilename = strtoupper(substr($nameparts[0], 0, 1));

                        if (isset($nameparts[1])){
                            $profilename .= strtoupper(substr($nameparts[1], 0, 1));
                        }

                        $ratings = $rows['average_rating'] ? round($rows['average_rating'], 1) : 'No rating';

                        # to get time
                        date_default_timezone_set('Asia/Kuala_Lumpur');
                        $current_time = time();

                        $ride_start_time = strtotime($rows['rides_date'] ." ". $rows['rides_time']);

                        if (strtolower($rows['booking_status']) == 'cancelled' && strtolower($rows['rides_status']) != 'cancelled') {
                            $status_class = "Cancelled";
                            $status_label = "CANCELLED";
                            $booking_status = "CANCELLED BY YOU";
                        } else if (strtolower($rows['rides_status']) == 'cancelled') {
                            $status_class = "Cancelled";
                            $status_label = "CANCELLED";
                            $booking_status = "CANCELLED BY DRIVER";
                        } else if (strtolower($rows['rides_status']) == 'completed' && strtolower($rows['booking_status']) == 'accepted') {
                            $status_class = "Completed";
                            $status_label = "COMPLETED";
                            $booking_status = "COMPLETED";
                        } else if (strtolower($rows['booking_status']) == 'rejected') {
                            $status_class = "Cancelled";
                            $status_label = "CANCELLED";
                            $booking_status = "REJECTED BY DRIVER";
                        } else if ($current_time < $ride_start_time && strtolower($rows['booking_status']) == 'pending') {
                            $status_class = "Upcoming";
                            $status_label = "UPCOMING";
                            $booking_status = "PENDING FOR DRIVER TO ACCEPT";
                        } else if ($current_time < $ride_start_time && strtolower($rows['booking_status']) == 'accepted') {
                            $status_class = "Upcoming";
                            $status_label = "UPCOMING";
                            $booking_status = "ACCEPTED";
                        } else if ($current_time >= $ride_start_time && strtolower($rows['booking_status']) == 'accepted' && strtolower($rows['rides_status']) != 'completed') {
                            $status_class = "Ongoing";
                            $status_label = "ONGOING";
                            $booking_status = "RIDE ONGOING";
                        }

                        $booked_seats = calculateAlreadyBookedSeats($dbConn, $rows['rides_id']);

                        if($booked_seats == 0) {
                            $booked_seats = $rows['bookings_seats_booked'];
                        }

                        $highwayFeePerPerson = ROUND($rows['rides_highway_fee'] / $booked_seats, 2);

            ?>

                        <div class="booking-card <?php echo $status_class; ?>">
                            <div class="booking-header">
                                <span class="status-holder"><?php echo $status_label;?></span>
                                <span class="book-status"><?php echo $booking_status;?></span>
                            </div>

                            <div class="booking-details">
                                <div class="driver-details">
                                    <div class="driver-profile-pic">
                                        <?php echo $profilename; ?>
                                    </div>

                                    <div class="driver-name-and-rating">
                                        <strong><?php echo htmlspecialchars($rows['drivers_name']); ?></strong>
                                        <p>⭐ <?php echo $ratings; ?></p>                    
                                    </div>
                                </div>

                                <div class="locations">
                                    <span>📍 <?php echo htmlspecialchars(truncateLocation($rows['rides_pickup_location'], 25)); ?></span>
                                    <span class="arrow">→</span>
                                    <span>📍 <?php echo htmlspecialchars(truncateLocation($rows['rides_destination'], 25)); ?></span>
                                </div>

                                <div class="details-and-price">
                                    <div class="details">
                                        <span>📅 <?php echo $rows['rides_date']; ?></span>
                                        <span>⏱️ <?php echo date("h:i A", strtotime($rows['rides_time'])); ?></span>
                                        <span>💺 <?php echo $rows['bookings_seats_booked']; ?> seats</span>
                                        <span>🚙 <?php echo $rows['cars_model']; ?></span>
                                        <span>🔤 <?php echo $rows['cars_plate_number']?></span>
                                    </div>

                                    <div class="price">
                                        <span>RM <?php echo number_format(($rows['rides_price_perseat'] * $rows['bookings_seats_booked'] + $highwayFeePerPerson*$rows['bookings_seats_booked']), 2); ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="buttons">
                                <?php if($status_class == 'Upcoming' || $status_class == 'Ongoing') { ?>
                                    <button class="cancel" onclick="confirmCancel(<?php echo $rows['rides_id'];?>)">Cancel Booking</button>
                                    <a href="view_details.php?id=<?php echo $rows['rides_id']?>" class="view-details">View Details</a>

                                <?php } else if ($status_class == 'Completed'){ ?>

                                    <?php if (!empty($rows['has_reviewed'])) { ?>
                                        <button class="leave-review reviewed" disabled>
                                            ⭐ Reviewed
                                        </button>
                                        <a href="view_details.php?id=<?php echo $rows['rides_id']?>" class="view-details">View Details</a>
                                    <?php } else { ?>
                                        <button class="leave-review" 
                                            data-ride-id="<?php echo $rows['rides_id'];?>"
                                            data-driver-name="<?php echo $rows['drivers_name']?>"
                                            data-profile-pic="<?php echo $profilename?>"
                                            data-pickup="<?php echo $rows['rides_pickup_location']?>"
                                            data-destination="<?php echo $rows['rides_destination']?>">
                                            ⭐ Leave Review
                                        </button>
                                        <a href="view_details.php?id=<?php echo $rows['rides_id']?>" class="view-details">View Details</a>
                                    <?php } ?>
                                <?php } else if ($status_class == 'Cancelled'){ ?>
                                    <a href="view_details.php?id=<?php echo $rows['rides_id']?>" class="view-details full-width">View Details</a>

                                <?php } ?>
                            </div>
                        </div>  
                        <?php
                    }
                } else {
                    echo "<p class='no-bookings'>You currently have no bookings</p>";
                }
                        ?>
            
            <div id="category-empty-message" class="category-empty-message">
                <h3>No rides found</h3>
                <p>You don't have any bookings in this category.</p>
            </div>

            <div id="cancel-booking" class="cancel-booking-popup">
                <div class="popup-content">
                    <h3>Cancel Booking</h3>
                    <p>Are you sure you want to cancel this booking? This action cannot be undone.</p>
                    <div class="popup-buttons">
                        <button class="close-button" id="close-button">Keep Ride</button>
                        <button class="confirm-button" id="confirm-button">Yes, Cancel Booking</button>
                    </div>
                </div>
            </div>

            <div class="cancel-booking-popup" id="review-popup">
                <div class="popup-content review-content">
                    <button class="review-close-button" id="close-review">X</button>

                    <div class="ride-status">
                        ✔ Ride Completed
                    </div>

                    <div class="title">
                        <h3>Rate Your Experience</h3>
                        <p>How was your ride with <span id="review-driver-name-title"></span>?</p>
                    </div>

                    <div class="driver-and-location">
                        <div class="driver-profile-pic" id="review-driver-profile"></div>
                        <div class="name-and-locations">
                            <h4 id="review-driver-name"></h4>
                            <p><span id="review-pickup"></span> → <span id="review-destination"></span></p>
                        </div>
                    </div>

                    <div class="star-rating-container">
                        <div class="star-rating">
                            <div class="star" data-value="1">★</div>
                            <div class="star" data-value="2">★</div>
                            <div class="star" data-value="3">★</div>
                            <div class="star" data-value="4">★</div>
                            <div class="star" data-value="5">★</div>
                        </div>
    
                        <div class="rate-label" id="rate-label"> Tap to rate </div>
                    </div>

                    <form action="submit_review.php" method="post">
                        
                        <div class="review-rating">
                            <label>Share your experience (optional)</label>
                            <textarea class="review-text" id="review-text" name="review_text" placeholder="Tell us about your ride..."></textarea>
                        </div>
                        
                        <input type="hidden" id="rating-score" name="rating_score" value="0">    
                        <input type="hidden" id="review-ride-id" name="ride_id" value="0">
        
                        <button type="submit" class="submit-review-button">Submit Review</button>
                    
                    </form>

                </div>
            </div>

        </div>

    </div>

    <script src="bookings.js"></script>

</body>
</html>