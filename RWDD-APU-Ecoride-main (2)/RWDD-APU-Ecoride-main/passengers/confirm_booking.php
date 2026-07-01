<?php

    session_start();
    if(!isset($_SESSION['passengers_id'])) {
        header ("Location: ../login/passenger_login.php");
        exit();
    }

    include "conn.php";

    require_once "functions.php";

    if(isset($_GET['id'])){

        $rides_id = mysqli_real_escape_string($dbConn, $_GET['id']);

        $sql = "SELECT rides.*, drivers.drivers_name, cars.cars_model , 
        (SELECT AVG(reviews.reviews_rating) FROM reviews JOIN rides on rides.rides_id = reviews.rides_id WHERE rides.drivers_id = drivers.drivers_id) as average_rating 
        FROM rides
        JOIN drivers ON drivers.drivers_id = rides.drivers_id
        LEFT JOIN reviews ON reviews.rides_id = rides.rides_id
        JOIN cars ON cars.cars_id = rides.cars_id
        WHERE rides.rides_id = '$rides_id'
        GROUP BY rides.rides_id";
    
        $result = mysqli_query($dbConn, $sql);
    
        if(mysqli_num_rows($result) > 0){
            $rows = mysqli_fetch_array($result);
            
            $nameparts = explode(' ', $rows['drivers_name']);
            $profileName = strtoupper(substr($nameparts[0], 0, 1));
    
            if(isset($nameparts[1])){
                $profileName .= strtoupper(substr($nameparts[1], 0, 1));
            }
    
            $rating = $rows['average_rating'] ? ROUND($rows['average_rating'], 1) : 'No rating';
        } else {
            header("Location: homepage.php");
            exit();
        }
    } else {
        header("Location: homepage.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm booking page</title>
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="font.css">
    <link rel="stylesheet" href="confirm_booking.css">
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
    
    <div class="container-with-button">

        <a href="homepage.php" class="back-button">← Back to bookings</a>
        
        <div class="main-container">
            
            <div class="trip-details-container">
    
                <h3>Trip Details</h3>
    
                <div class="locations">
                    <div class="pickup">
                        <div class="pickup-icon"><img src="map.png" alt="pickup"></div>
    
                        <div class="pickup-location">
                            <span>PICKUP</span>
                            <span class="places"><?php echo truncateLocation($rows['rides_pickup_location'], 35);?></span>
                        </div>
                    </div>
    
                    <div class="destination">
                        <div class="destination-icon"><img src="flag.png" alt="destination"></div>
    
                        <div class="destination-location">
                            <span>DROP-OFF</span>
                            <span class="places"><?php echo truncateLocation($rows['rides_destination'],35);?></span>
                        </div>
                    </div>
                </div>
    
                <div class="date-and-time">
                    <div class="date">📅 <?php echo $rows['rides_date'];?></div>
                    <div class="time">⏱️ <?php echo date("h:i A", strtotime($rows['rides_time']));?></div>
                </div>
    
                <div class="driver-details-container">
                    <div class="profile-name"><?php echo $profileName?></div>
                    
                    <div class="driver-details">
                        <p class="driver-name"><?php echo $rows['drivers_name'];?></p>
                        <p class="driver-rating">⭐ <?php echo $rating?></p>
                        <p class="car-model">🚙 <?php echo $rows['cars_model'];?></p>
                    </div>
                </div>
            </div>
    
            <div class="booking-details-container">
                <h3>Number of seats</h3>
                <p>Select how many seats you need</p>
    
                <form action="process_booking.php" method="post">
    
                    <input type="hidden" name="ride_id" value="<?php echo $rides_id;?>">
                    <input type="hidden" name="booked_seats" id="input-seats" value="1">
    
                    <div class="modify-seats">
                        <button type="button" id="minus-button" class="circle-button restricted">-</button>
    
                        <div class="seat-display">
                            <span id="seat-display">1</span>                       
                        </div>
    
                        <button type="button" id="plus-button" class="circle-button">+</button>
                    </div>
    
                    <span class="seat-word">seat(s)</span>
    
                    <p id="available-seats" class="available-seats"><?php echo $rows['rides_available_seats'] - calculateAlreadyBookedSeats($dbConn, $rides_id);?> seat(s) available</p>
    
                    <div class="pricing-details">
                        <div class="highway-fee">
                            <p>Highway fee</p>
                            <p id="highway-fee">RM <?php echo $rows['rides_highway_fee'];?></p>
                        </div>
                        <div class="price-per-seat">
                            <p>Price per seat</p>
                            <p id="price-per-seat">RM <?php echo $rows['rides_price_perseat'];?></p>
                        </div>
    
                        <!-- seats selected -->
                        <div class="seats-selected">
                            <p>Seats Selected</p>
                            <p id="seats-selected">1</p>
                        </div>
    
                        <hr>
    
                        <div class="total-price">
                            <h3>Total Price</h3>
                            <p id="total-price">RM <?php echo $rows['rides_price_perseat'];?></p>
                        </div>
                    </div>
    
                    <button type="submit" class="confirm-booking-button">✓ Confirm Booking</button>
                </form>
    
            </div>
        </div>
    </div>

    
    <script src="confirm_booking.js"></script>

</body>
</html>