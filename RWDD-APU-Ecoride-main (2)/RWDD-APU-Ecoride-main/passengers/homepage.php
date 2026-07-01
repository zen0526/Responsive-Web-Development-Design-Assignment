<?php

    session_start();
    if(!isset($_SESSION['passengers_id'])) {
        header ("Location: ../login/passenger_login.php");
        exit();
    }

    include 'conn.php';

    require_once "functions.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="font.css">
</head>
<body>
    
    <!-- Top bar navigation code -->
    <nav class="passenger-topbar">
        <a href="#" class="logo-name"><img src="Logo - EcoRide.svg" alt="logo"></a>

        <div class="nav-links">
            <a href="#" class="find-ride">Find Ride</a>
            <a href="bookings.php" class="bookings">My Bookings</a>
            <a href="leaderboard.php" class="leaderboard">Leaderboard</a>
        </div>
        
        <a href="profile.php" class="profile-pic"><img src="profile-1341-svgrepo-com.svg" alt="profile picture"></a>
    </nav>

    <div class="search-for-driver">
        <h1>Share Your Ride, Save The Planet</h1>
        <p>Join the APU community in reducing carbon emissions through sustainable carpooling</p>

        <form action="homepage.php" method="get" class="search-area">
            <div class="text-search">
                <div class="search-input">
                    <label>FROM</label>
                    <input type="text" name="pickup" placeholder="Pickup location">
                </div>
                <hr>
                <div class="search-input">
                    <label>TO</label>
                    <input type="text" name="destination" placeholder="Destination">
                </div>
                <hr>
                <div class="search-input">
                    <label>DATE</label>
                    <input type="date" name="ride_date" placeholder="Date">
                </div>
                <hr>
                <div class="search-input">
                    <label>PASSENGERS</label>
                    <select name="passengers">
                        <option value="1">1 Passenger</option>
                        <option value="2">2 Passenger</option>
                        <option value="3">3 Passenger</option>
                        <option value="4">4 Passenger</option>
                        <option value="5">5 Passenger</option>
                        <option value="6">6 Passenger</option>
                        <option value="7">7 Passenger</option>
                    </select>
                </div>
            </div>
        
            <button type="submit" name="search-rides" class="search-button">🔎 Search</button>
        </form>

    </div>

    <div class="main-content">
        <h2 class="available-rides">Available Rides</h2>
        
        <div class="rides-container">

            <!-- need to change rides status filter to upcoming -->
            <?php
                $sql = "SELECT rides.*, drivers.drivers_name, cars.cars_model, 
                (SELECT AVG(reviews.reviews_rating) FROM reviews JOIN rides r ON r.rides_id = reviews.rides_id WHERE r.drivers_id = drivers.drivers_id) AS average_rating 
                FROM rides
                JOIN drivers ON drivers.drivers_id = rides.drivers_id
                JOIN cars ON cars.cars_id = rides.cars_id
                WHERE LOWER(rides.rides_status) = 'upcoming'";

                if (isset($_GET['search-rides'])){
                    if(isset($_GET['pickup']) && $_GET['pickup'] != ''){
                        $pickup = mysqli_real_escape_string($dbConn, $_GET['pickup']);
                        $sql .= " AND rides.rides_pickup_location LIKE '%$pickup%'";
                    }

                    if(isset($_GET['destination']) && $_GET['destination'] != ''){
                        $destination = mysqli_real_escape_string($dbConn, $_GET['destination']);
                        $sql .= " AND rides.rides_destination LIKE '%$destination%'";
                    }

                    if(isset($_GET['ride_date']) && $_GET['ride_date'] != ''){
                        $date = mysqli_real_escape_string($dbConn, $_GET['ride_date']);
                        $sql .= " AND rides.rides_date = '$date'";
                    }


                }

                $sql .= " GROUP BY rides.rides_id";

                $result = mysqli_query($dbConn, $sql);

                if(mysqli_num_rows($result) > 0){
                    while($rows = mysqli_fetch_array($result)){

                        $true_available_seats = $rows['rides_available_seats'] - calculateAlreadyBookedSeats($dbConn, $rows['rides_id']);

                        if ($true_available_seats <= 0) {
                            continue;
                        }

                        if(isset($_GET['passengers']) && $_GET['passengers'] != ''){
                            $passengers = (int)$_GET['passengers'];
                            
                            if($true_available_seats < $passengers) {
                                continue;
                            }
                        }                        

                        $nameparts = explode(" ", $rows['drivers_name']);
                        $profilename = strtoupper(substr($nameparts[0], 0, 1));

                        if (isset($nameparts[1])){
                            $profilename .= strtoupper(substr($nameparts[1], 0, 1));
                        }

                        $ratings = $rows['average_rating'] ? round($rows['average_rating'], 1) : "No rating";

                ?>

                        <div class="ride-details">
                            <a href="driver_profile.php?ride_id=<?php echo $rows['rides_id']; ?>" class="driver-profile-link">
                                <div class="driver-details">
                                    <div class="driver-profile-pic">
                                        <?php echo $profilename; ?>
                                    </div>
    
                                    <div class="driver-name-and-rating">
                                        <p class="driver-name"><?php echo htmlspecialchars($rows['drivers_name']); ?></p>
                                        <p>⭐ <?php echo $ratings; ?></p>
                                    </div>
                                </div>
                            </a>

                            <div class="locations">
                                <p>FROM</p>
                                <h4><?php echo htmlspecialchars(truncateLocation($rows['rides_pickup_location'], 25)); ?></h4>
                                <p>TO</p>
                                <h4><?php echo htmlspecialchars(truncateLocation($rows['rides_destination'], 25)); ?></h4>
                            </div>

                            <div class="car-and-time-information-container">

                                <div class="information">
                                    <p>🚙 <?php echo $rows['cars_model']; ?></p>
                                </div>    
                                <div class="information">
                                    <p>📅 <?php echo $rows['rides_date']; ?></p>
                                </div>
                                <div class="information">
                                    <p>⏱️ <?php echo date("h:i A", strtotime($rows['rides_time'])); ?></p>
                                </div>
                                <div class="information">
                                    <p>💺 <?php echo $rows['rides_available_seats'] - calculateAlreadyBookedSeats($dbConn, $rows['rides_id']); ?> seats</p>
                                </div>
                                    
                            </div>

                            <div class="price-and-book">
                                <p><strong class="price">RM <?php echo $rows['rides_price_perseat']; ?></strong>/seat</p>
                                <a href="confirm_booking.php?id=<?php echo $rows['rides_id']?>">Book Now</a>
                            </div>
                        </div>
                        <?php
                    } 
                } else {
                    echo "<p class='no-rides'>No rides are currently available. Please check again later!</p>";
                }        
                        ?>                    

        </div>        
     
    </div>


</body>
</html>