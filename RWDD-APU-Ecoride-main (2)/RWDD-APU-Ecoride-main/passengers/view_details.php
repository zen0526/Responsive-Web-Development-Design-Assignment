<?php

    session_start();
    if(!isset($_SESSION['passengers_id'])) {
        header ("Location: ../login/passenger_login.php");
        exit();
    }

    include "conn.php";

    require_once 'functions.php';

    if(isset($_GET['id'])){
        $rides_id = mysqli_real_escape_string($dbConn, $_GET['id']);

        $passenger_id = $_SESSION['passengers_id'];

        $sql = "SELECT rides.*, drivers.drivers_name, AVG(reviews.reviews_rating) AS average_rating, bookings.bookings_seats_booked, bookings.booking_status, cars.cars_model, cars.cars_plate_number FROM rides
        JOIN drivers ON drivers.drivers_id = rides.drivers_id
        LEFT JOIN reviews ON reviews.rides_id = rides.rides_id
        JOIN bookings ON bookings.rides_id = rides.rides_id
        JOIN cars ON cars.cars_id = rides.cars_id
        WHERE rides.rides_id = '$rides_id' AND bookings.passengers_id = '$passenger_id'
        GROUP BY rides.rides_id";

        $result = mysqli_query($dbConn, $sql);

        if(mysqli_num_rows($result) > 0) {
            $rows = mysqli_fetch_array($result);

            $nameparts = explode(' ', $rows['drivers_name']);
            $profileName = strtoupper(substr($nameparts[0], 0, 1));

            if (isset($nameparts[1])) {
                $profileName .= strtoupper(substr($nameparts[1], 0, 1));
            }

            $rating = $rows['average_rating'] ? ROUND($rows['average_rating'], 1) : 'No rating';

            $booked_seats = calculateAlreadyBookedSeats($dbConn, $rides_id);

            if($booked_seats == 0) {
                $booked_seats = $rows['bookings_seats_booked'];
            }

            $highwayFeePerPerson = ROUND($rows['rides_highway_fee'] / $booked_seats, 2);
        } else {
            header("Location: bookings.php");
            exit();
        }
    } else {
        header("Location: bookings.php");
        exit();
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Details Page</title>
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="font.css">
    <link rel="stylesheet" href="view_details.css">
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

        <a href="bookings.php" class="back-link">← Back to My Bookings</a>

        <div class="locations-and-datetime-container">
            <div class="ride_status"><?php echo $rows['rides_status'];?></div>
            
            <div class="locations">

                <div class="location-details">
                    <p>FROM</p>
                    <h3><?php echo truncateLocation($rows['rides_pickup_location'],25);?></h3>
                </div>

                <div class="arrow">→</div>

                <div class="location-details">
                    <p>TO</p>
                    <h3><?php echo truncateLocation($rows['rides_destination'], 25);?></h3>
                </div>

            </div>

            <div class="date-and-time">
                <div class="date">📅 <?php echo $rows['rides_date'];?></div>
                <div class="time">⏱️ <?php echo date("h:i A", strtotime($rows['rides_time']));?></div>
            </div>
        </div>

        <div class="details-grid">
            <div class="info-card driver-details">
                <h4 class="card-title">Driver & Vehicle</h4>

                <div class="driver-and-vehicle">
                    <div class="driver-profile"><?php echo $profileName;?></div>

                    <div class="driver-and-rating">
                        <h4><?php echo $rows['drivers_name'];?></h4>
    
                        <p>⭐ <?php echo $rating;?></p>

                    </div>
                </div>

                <div class="car">🚙 <?php echo $rows['cars_model'];?> • 🔤 <?php echo $rows['cars_plate_number']?></div>
            </div>

            <div class="info-card pricing-details">
                <h4 class="card-title">Booking Details</h4>

                <div class="price-row">
                    <p>Highway Fee</p>
                    <?php echo $highwayFeePerPerson;?>
                </div>
                <div class="price-row">
                    <p>Price per seat</p>
                    <?php echo number_format($rows['rides_price_perseat'], 2)?>
                </div>
                <div class="price-row">
                    <p>Seats Booked</p>
                    <?php echo $rows['bookings_seats_booked']?>
                </div>

                <hr class="price-divider">

                <div class="price-row total-paid">
                    <span>Total Price</span>
                    <strong class="total-amount">RM <?php echo number_format(($rows['rides_price_perseat'] * $rows['bookings_seats_booked']) + ($highwayFeePerPerson * $rows['bookings_seats_booked']) , 2);?></strong>
                </div>
            </div>            
        </div>

        <?php if((strtolower($rows['booking_status']) == 'accepted' || strtolower($rows['booking_status']) == 'pending') && strtolower($rows['rides_status']) != 'completed') {?>
            <div class="info-card action-buttons">
                <h4 class="card-title">Actions</h4>
                <button class="cancel-button" onclick="confirmCancel(<?php echo $rides_id; ?>)">X Cancel Booking</button>
            </div>
        <?php } ?>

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

    </div>

    <script src="view_details.js"></script>

</body>
</html>