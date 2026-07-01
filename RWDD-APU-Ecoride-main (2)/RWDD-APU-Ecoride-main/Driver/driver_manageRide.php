<?php 
    $title="Manage Ride";
    $page = "index";
    $target_rideID = NULL;

    if (!isset($_GET['ride_id']) || $_GET['ride_id'] == "") {
        echo "<script>
                alert('Ride ID is missing. Redirecting to My Rides.');
                window.location.href='index.php';
            </script>";
        exit();
    }

    include_once("assets/navbar.php");

    // Sanitize Data
    $target_rideID = mysqli_real_escape_string($dbConn, $_GET['ride_id']);
    $found_targetRideID = false;
    $rideStatus = NULL;

    $ride_details = array();
    $booking_details = array();
    $passenger_reviews = array();
    $totalSeatsBooked = 0;

    // Find Specific Ride Details
    foreach ($dataDriver_rideInfo as $ride) {
        if ($ride['rides_id'] == $target_rideID) {
            $ride_details = $ride;
            $rideStatus = strtolower($ride['rides_status']);
            $found_targetRideID = true;
            break;
        }
    }
    // Check if target ride id is found
    if ($found_targetRideID == false) {
        echo "<script>
                alert('Ride ID cannot be found. Redirecting to My Rides.');
                window.location.href='index.php';
            </script>";
        exit();
    }


    // Find Related Bookings to the Ride
    foreach ($dataDriver_bookingInfo as $booking) {
        if ($booking['rides_id'] == $target_rideID) {
            $booking_details[] = $booking;
        }
    }
    // Find Related Reviews to the Ride
    foreach ($dataDriver_reviewInfo as $passenger_review){
        if ($passenger_review['rides_id'] == $target_rideID){
            $passenger_reviews[] = $passenger_review;
        }
    }

    // Calculate total seats booked for the ride
    $totalSeatsBooked = calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$target_rideID);
?>
<script src="js/manageRide.js"></script>


<main class="container page_manageRide">

    <h1 class="page-title">Manage <?php echo ucfirst(strtolower(htmlspecialchars($rideStatus))); ?> Ride</h1>
    <p class="page-description">View and Manage <?php echo ucfirst(strtolower(htmlspecialchars($rideStatus))); ?> Ride</p>

    <!-- Ride Details -->
    <h2 class="page-heading2">Ride Details</h2>
    <div class="rideDetails-cardHolder">
        <!-- Ride Route -->
        <div class="rideDetails-route-card card-styled">
            <div class="rc--route">
                <h3 class="rideDetails-heading3-label">Route</h3>
                <div class="rc--route-location">
                    <div class="rc--route-location-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--primary-green)><path d="M440-42v-80q-125-14-214.5-103.5T122-440H42v-80h80q14-125 103.5-214.5T440-838v-80h80v80q125 14 214.5 103.5T838-520h80v80h-80q-14 125-103.5 214.5T520-122v80h-80Zm238-240q82-82 82-198t-82-198q-82-82-198-82t-198 82q-82 82-82 198t82 198q82 82 198 82t198-82Zm-311-85q-47-47-47-113t47-113q47-47 113-47t113 47q47 47 47 113t-47 113q-47 47-113 47t-113-47Zm169.5-56.5Q560-447 560-480t-23.5-56.5Q513-560 480-560t-56.5 23.5Q400-513 400-480t23.5 56.5Q447-400 480-400t56.5-23.5ZM480-480Z"/></svg>
                    </div>
                    <div class="rc--route-location-details">
                        <p class="rc--route-location-name"><?php echo htmlspecialchars($ride_details['rides_pickup_location']) ?></p>
                        <p class="rc--route-location-label">PICKUP</p>
                    </div>
                </div>

                <div class="rc--route-location">
                    <div class="rc--route-location-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--primary-green)><path d="M536.5-503.5Q560-527 560-560t-23.5-56.5Q513-640 480-640t-56.5 23.5Q400-593 400-560t23.5 56.5Q447-480 480-480t56.5-23.5ZM480-186q122-112 181-203.5T720-552q0-109-69.5-178.5T480-800q-101 0-170.5 69.5T240-552q0 71 59 162.5T480-186Zm0 106Q319-217 239.5-334.5T160-552q0-150 96.5-239T480-880q127 0 223.5 89T800-552q0 100-79.5 217.5T480-80Zm0-480Z"/></svg>
                    </div>
                    <div class="rc--route-location-details">
                        <p class="rc--route-location-name"><?php echo htmlspecialchars($ride_details['rides_destination']) ?></p>
                        <p class="rc--route-location-label">DESTINATION</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Ride Info -->
        <div class="rideDetails-info card-styled">
            <h3 class="rideDetails-rideInfo-label">Ride Info</h3>
            <!-- Ride ID -->
            <div class="rideDetails-info-row">
                <p class="rideDetails-info-row-label">Ride ID</p>
                <p class="rideDetails-info-row-data"><?php echo htmlspecialchars($ride_details['rides_id']); ?></p>
            </div>
            <!-- Ride Status -->
            <div class="rideDetails-info-row rD-status rD-<?php echo strtolower(htmlspecialchars($rideStatus)); ?>">
                <p class="rideDetails-info-row-label">Status</p>
                <p class="rideDetails-info-row-data"><?php echo ucfirst(strtolower(htmlspecialchars($rideStatus))); ?></p>
            </div>
            <!-- Ride Seats Capacity -->
            <div class="rideDetails-info-row">
                <p class="rideDetails-info-row-label">Seat Capacity</p>
                <p class="rideDetails-info-row-data"><?php echo $totalSeatsBooked ."/" .htmlspecialchars($ride_details['rides_available_seats']) ?></p>
            </div>
            <!-- Ride Pickup Date -->
            <div class="rideDetails-info-row">
                <p class="rideDetails-info-row-label">Pickup Date</p>
                <p class="rideDetails-info-row-data"><?php echo htmlspecialchars($ride_details['rides_date']) ?></p>
            </div>
            <!-- Ride Pickup Time -->
            <div class="rideDetails-info-row">
                <p class="rideDetails-info-row-label">Pickup Time</p>
                <p class="rideDetails-info-row-data"><?php echo htmlspecialchars($ride_details['formatted_time']) ?></p>
            </div>
            <!-- Ride Vehicle -->
            <div class="rideDetails-info-row">
                <p class="rideDetails-info-row-label">Vehicle</p>
                <p class="rideDetails-info-row-data"><?php echo getCarPlate($dataDriver_carInfo, $ride_details['cars_id']) ?></p>
            </div>
        </div>
    </div>

    <!-- Passengers -->
    <h2 class="page-heading2">Passengers</h2>

    
    <?php if ($rideStatus === "ongoing"): ?>
        <?php 
            $acceptedPassengerCount = 0;
            $cancelledPassengerCount = 0;
        ?>
        <div class="manageRide-passengers-acceptedRequested-section">
            <div class="manageRide-passengers-acceptedRequested-section">
                <h3 class="manageRide-passengers-acceptedRequested-label">Accepted</h3>
                <div class="manageRide-passengers-requested-cardHolder">
                    <?php foreach ($booking_details as $passenger): ?>
                        <?php if (strtolower($passenger['booking_status']) === "accepted"): ?>
                            <?php $acceptedPassengerCount++; ?>
                            <!-- Passenger -->
                            <div class="mR-passengers-card card-styled" data-passenger-id="<?php echo htmlspecialchars($passenger['passengers_id'])?>">
                                <div class="mR-passengers-card-section1">
                                    <!-- Passenger: Profile -->
                                    <div class="mR-passengers-card-profile">
                                        <!-- Profile Picture -->
                                        <div class="mR-passengers-card-profilePicture">
                                            <svg width="60%" height="60%" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"> <title>profile [#1341]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Dribbble-Light-Preview" transform="translate(-180.000000, -2159.000000)" fill="#000000"> <g id="icons" transform="translate(56.000000, 160.000000)"> <path d="M134,2008.99998 C131.783496,2008.99998 129.980955,2007.20598 129.980955,2004.99998 C129.980955,2002.79398 131.783496,2000.99998 134,2000.99998 C136.216504,2000.99998 138.019045,2002.79398 138.019045,2004.99998 C138.019045,2007.20598 136.216504,2008.99998 134,2008.99998 M137.775893,2009.67298 C139.370449,2008.39598 140.299854,2006.33098 139.958235,2004.06998 C139.561354,2001.44698 137.368965,1999.34798 134.722423,1999.04198 C131.070116,1998.61898 127.971432,2001.44898 127.971432,2004.99998 C127.971432,2006.88998 128.851603,2008.57398 130.224107,2009.67298 C126.852128,2010.93398 124.390463,2013.89498 124.004634,2017.89098 C123.948368,2018.48198 124.411563,2018.99998 125.008391,2018.99998 C125.519814,2018.99998 125.955881,2018.61598 126.001095,2018.10898 C126.404004,2013.64598 129.837274,2010.99998 134,2010.99998 C138.162726,2010.99998 141.595996,2013.64598 141.998905,2018.10898 C142.044119,2018.61598 142.480186,2018.99998 142.991609,2018.99998 C143.588437,2018.99998 144.051632,2018.48198 143.995366,2017.89098 C143.609537,2013.89498 141.147872,2010.93398 137.775893,2009.67298" id="profile-[#1341]"> </path> </g> </g> </g> </svg>
                                        </div>
                                        <!-- Profile Details -->
                                        <div class="mR-passengers-card-profileDetails">
                                            <!-- Profile Name -->
                                            <div class="mR-passengers-card-profileDetails-name">
                                                <p><?php echo htmlspecialchars($passenger['passengers_name'])?></p>
                                            </div>
                                            <!-- Profile Number -->
                                            <div class="mR-passengers-card-profileDetails-phoneNum">
                                                <p><?php echo htmlspecialchars($passenger['passengers_phonenumber'])?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mR-passengers-card-SeatsPrice">
                                        <div class="mR-passengers-card-Seats">
                                            <p class="mR-passengers-card-Seats-label">Seats</p>
                                            <p class="mR-passengers-card-Seats-taken"><?php echo htmlspecialchars($passenger['bookings_seats_booked'])?></p>
                                        </div>
                                        <p class="mR-passengers-card-totalPrice">RM <span class="mR-passengers-card-totalPrice-value">0.00</span></p>
                                    </div>
                                </div>
                                
                                <div class="mR-passengers-card-section2">
                                    <div class="mR-passengers-card-togglePayment">
                                        <!-- Label tag for clickable slider -->
                                        <label class="togglePayment-container" for="paymentStatus-<?php echo htmlspecialchars($passenger['passengers_id'])?>">
                                            
                                            <!-- Checkbox for slider on and off state -->
                                            <input type="checkbox" id="paymentStatus-<?php echo htmlspecialchars($passenger['passengers_id'])?>" name="paymentStatus" class="togglePayment-checkbox passenger-togglePayment">
                                            
                                            <!-- Visible slider -->
                                            <div class="togglePayment-slider"></div>
                                            
                                            <span class="togglePayment-text unpaid">Unpaid</span>
                                            <span class="togglePayment-text paid">Paid</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if($acceptedPassengerCount === 0): ?>
                        <div class="emptyContent">
                            <p>No Accepted Passengers</p>
                        </div>
                    <?php endif; ?>
                </div>
                <h3 class="manageRide-passengers-acceptedRequested-label">Cancelled</h3>
                <div class="manageRide-passengers-requested-cardHolder">
                    <?php foreach ($booking_details as $passenger): ?>
                        <?php if (strtolower($passenger['booking_status']) === "cancelled"): ?>
                            <?php $cancelledPassengerCount++; ?>
                            <!-- Passenger -->
                            <div class="mR-passengers-card card-styled" data-passenger-id="<?php echo htmlspecialchars($passenger['passengers_id'])?>">
                                <div class="mR-passengers-card-section1">
                                    <!-- Passenger: Profile -->
                                    <div class="mR-passengers-card-profile">
                                        <!-- Profile Picture -->
                                        <div class="mR-passengers-card-profilePicture">
                                            <svg width="60%" height="60%" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"> <title>profile [#1341]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Dribbble-Light-Preview" transform="translate(-180.000000, -2159.000000)" fill="#000000"> <g id="icons" transform="translate(56.000000, 160.000000)"> <path d="M134,2008.99998 C131.783496,2008.99998 129.980955,2007.20598 129.980955,2004.99998 C129.980955,2002.79398 131.783496,2000.99998 134,2000.99998 C136.216504,2000.99998 138.019045,2002.79398 138.019045,2004.99998 C138.019045,2007.20598 136.216504,2008.99998 134,2008.99998 M137.775893,2009.67298 C139.370449,2008.39598 140.299854,2006.33098 139.958235,2004.06998 C139.561354,2001.44698 137.368965,1999.34798 134.722423,1999.04198 C131.070116,1998.61898 127.971432,2001.44898 127.971432,2004.99998 C127.971432,2006.88998 128.851603,2008.57398 130.224107,2009.67298 C126.852128,2010.93398 124.390463,2013.89498 124.004634,2017.89098 C123.948368,2018.48198 124.411563,2018.99998 125.008391,2018.99998 C125.519814,2018.99998 125.955881,2018.61598 126.001095,2018.10898 C126.404004,2013.64598 129.837274,2010.99998 134,2010.99998 C138.162726,2010.99998 141.595996,2013.64598 141.998905,2018.10898 C142.044119,2018.61598 142.480186,2018.99998 142.991609,2018.99998 C143.588437,2018.99998 144.051632,2018.48198 143.995366,2017.89098 C143.609537,2013.89498 141.147872,2010.93398 137.775893,2009.67298" id="profile-[#1341]"> </path> </g> </g> </g> </svg>
                                        </div>
                                        <!-- Profile Details -->
                                        <div class="mR-passengers-card-profileDetails">
                                            <!-- Profile Name -->
                                            <div class="mR-passengers-card-profileDetails-name">
                                                <p><?php echo htmlspecialchars($passenger['passengers_name'])?></p>
                                            </div>
                                            <!-- Profile Number -->
                                            <div class="mR-passengers-card-profileDetails-phoneNum">
                                                <p><?php echo htmlspecialchars($passenger['passengers_phonenumber'])?></p>
                                            </div>
                                        </div>
                                    </div>                                
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php if($cancelledPassengerCount === 0): ?>
                    <div class="emptyContent">
                        <p>No Passengers have cancelled this ride</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>


    <?php if ($rideStatus === "upcoming"): ?>
        <?php 
            $acceptedPassengerCount = 0;
            $rejectedPassengerCount = 0;
            $requestedPassengerCount = 0; 
            $cancelledPassengerCount = 0;
        ?>
        <div class="manageRide-passengers-acceptedRequested-section">
            <div class="manageRide-passengers-acceptedRequested-section">
                <h3 class="manageRide-passengers-acceptedRequested-label">Accepted</h3>
                <div class="manageRide-passengers-accepted-cardHolder">

                    <?php foreach ($booking_details as $booking): ?>
                        <?php if (strtolower($booking['booking_status']) === 'accepted'):?>
                            <?php $acceptedPassengerCount++; ?>
                            <!-- Passenger 1 -->
                            <div class="mR-passengers-card card-styled" data-passenger-accepted-id="<?php echo htmlspecialchars($booking['passengers_id'])?>">
                                <div class="mR-passengers-card-section1">
                                    <!-- Passenger: Profile -->
                                    <div class="mR-passengers-card-profile">
                                        <!-- Profile Picture -->
                                        <div class="mR-passengers-card-profilePicture">
                                            <svg width="60%" height="60%" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"> <title>profile [#1341]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Dribbble-Light-Preview" transform="translate(-180.000000, -2159.000000)" fill="#000000"> <g id="icons" transform="translate(56.000000, 160.000000)"> <path d="M134,2008.99998 C131.783496,2008.99998 129.980955,2007.20598 129.980955,2004.99998 C129.980955,2002.79398 131.783496,2000.99998 134,2000.99998 C136.216504,2000.99998 138.019045,2002.79398 138.019045,2004.99998 C138.019045,2007.20598 136.216504,2008.99998 134,2008.99998 M137.775893,2009.67298 C139.370449,2008.39598 140.299854,2006.33098 139.958235,2004.06998 C139.561354,2001.44698 137.368965,1999.34798 134.722423,1999.04198 C131.070116,1998.61898 127.971432,2001.44898 127.971432,2004.99998 C127.971432,2006.88998 128.851603,2008.57398 130.224107,2009.67298 C126.852128,2010.93398 124.390463,2013.89498 124.004634,2017.89098 C123.948368,2018.48198 124.411563,2018.99998 125.008391,2018.99998 C125.519814,2018.99998 125.955881,2018.61598 126.001095,2018.10898 C126.404004,2013.64598 129.837274,2010.99998 134,2010.99998 C138.162726,2010.99998 141.595996,2013.64598 141.998905,2018.10898 C142.044119,2018.61598 142.480186,2018.99998 142.991609,2018.99998 C143.588437,2018.99998 144.051632,2018.48198 143.995366,2017.89098 C143.609537,2013.89498 141.147872,2010.93398 137.775893,2009.67298" id="profile-[#1341]"> </path> </g> </g> </g> </svg>
                                        </div>
                                        <!-- Profile Details -->
                                        <div class="mR-passengers-card-profileDetails">
                                            <!-- Profile Name -->
                                            <div class="mR-passengers-card-profileDetails-name">
                                                <p><?php echo htmlspecialchars($booking['passengers_name'])?></p>
                                            </div>
                                            <!-- Profile Number -->
                                            <div class="mR-passengers-card-profileDetails-phoneNum">
                                                <p><?php echo htmlspecialchars($booking['passengers_phonenumber'])?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mR-passengers-card-SeatsPrice">
                                        <div class="mR-passengers-card-Seats">
                                            <p class="mR-passengers-card-Seats-label">Seats</p>
                                            <p class="mR-passengers-card-Seats-taken"><?php echo htmlspecialchars($booking['bookings_seats_booked'])?></p>
                                        </div>
                                        <p class="mR-passengers-card-totalPrice">RM <span class="mR-passengers-card-totalPrice-value">0.00</span></p>
                                    </div>
                                </div>
                                
                                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?ride_id=' . $ride_details['rides_id']; ?>" class="mR-passengers-card-section2">
                                    <input
                                        type="hidden"
                                        name="rides_id"
                                        value="<?php echo $booking['rides_id']?>"
                                    >
                                    <input
                                        type="hidden"
                                        name="passengers_id"
                                        value="<?php echo $booking['passengers_id']?>"
                                    >
                                
                                    <div class="mR-passengers-card-section2-buttonHolder">
                                        <button type="submit" name="mR-btn-kickPassenger" class="mR-passengers-button-kick"
                                                onclick="return confirm('Are you sure you want to Kick Passenger?')">
                                            Kick
                                        </button>
                                    </div>
                                </form>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if($acceptedPassengerCount === 0): ?>
                        <div class="emptyContent">
                            <p>No Accepted Passengers</p>
                        </div>
                    <?php endif; ?>
                </div>
                <h3 class="manageRide-passengers-acceptedRequested-label">Requested</h3>
                <div class="manageRide-passengers-requested-cardHolder">
                    <?php foreach ($booking_details as $booking): ?>
                        <?php if (strtolower($booking['booking_status']) === 'pending'):?>
                            <?php $requestedPassengerCount++; ?>
                            <!-- Passenger 1 -->
                            <div class="mR-passengers-card card-styled" data-passenger-accepted-id="<?php echo htmlspecialchars($booking['passengers_id'])?>">
                                <div class="mR-passengers-card-section1">
                                    <!-- Passenger: Profile -->
                                    <div class="mR-passengers-card-profile">
                                        <!-- Profile Picture -->
                                        <div class="mR-passengers-card-profilePicture">
                                            <svg width="60%" height="60%" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"> <title>profile [#1341]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Dribbble-Light-Preview" transform="translate(-180.000000, -2159.000000)" fill="#000000"> <g id="icons" transform="translate(56.000000, 160.000000)"> <path d="M134,2008.99998 C131.783496,2008.99998 129.980955,2007.20598 129.980955,2004.99998 C129.980955,2002.79398 131.783496,2000.99998 134,2000.99998 C136.216504,2000.99998 138.019045,2002.79398 138.019045,2004.99998 C138.019045,2007.20598 136.216504,2008.99998 134,2008.99998 M137.775893,2009.67298 C139.370449,2008.39598 140.299854,2006.33098 139.958235,2004.06998 C139.561354,2001.44698 137.368965,1999.34798 134.722423,1999.04198 C131.070116,1998.61898 127.971432,2001.44898 127.971432,2004.99998 C127.971432,2006.88998 128.851603,2008.57398 130.224107,2009.67298 C126.852128,2010.93398 124.390463,2013.89498 124.004634,2017.89098 C123.948368,2018.48198 124.411563,2018.99998 125.008391,2018.99998 C125.519814,2018.99998 125.955881,2018.61598 126.001095,2018.10898 C126.404004,2013.64598 129.837274,2010.99998 134,2010.99998 C138.162726,2010.99998 141.595996,2013.64598 141.998905,2018.10898 C142.044119,2018.61598 142.480186,2018.99998 142.991609,2018.99998 C143.588437,2018.99998 144.051632,2018.48198 143.995366,2017.89098 C143.609537,2013.89498 141.147872,2010.93398 137.775893,2009.67298" id="profile-[#1341]"> </path> </g> </g> </g> </svg>
                                        </div>
                                        <!-- Profile Details -->
                                        <div class="mR-passengers-card-profileDetails">
                                            <!-- Profile Name -->
                                            <div class="mR-passengers-card-profileDetails-name">
                                                <p><?php echo htmlspecialchars($booking['passengers_name'])?></p>
                                            </div>
                                            <!-- Profile Number -->
                                            <div class="mR-passengers-card-profileDetails-phoneNum">
                                                <p><?php echo htmlspecialchars($booking['passengers_phonenumber'])?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mR-passengers-card-SeatsPrice">
                                        <div class="mR-passengers-card-Seats">
                                            <p class="mR-passengers-card-Seats-label">Seats</p>
                                            <p class="mR-passengers-card-Seats-taken"><?php echo htmlspecialchars($booking['bookings_seats_booked'])?></p>
                                        </div>
                                        <p class="mR-passengers-card-totalPrice">RM <span class="mR-passengers-card-totalPrice-value">0.00</span></p>
                                    </div>
                                </div>
                                
                                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?ride_id=' . $ride_details['rides_id']; ?>" class="mR-passengers-card-section2">
                                    <input
                                        type="hidden"
                                        name="rides_id"
                                        value="<?php echo $booking['rides_id']?>"
                                    >
                                    <input
                                        type="hidden"
                                        name="passengers_id"
                                        value="<?php echo $booking['passengers_id']?>"
                                    >
                                    <input
                                        type="hidden"
                                        name="bookings_seats_booked"
                                        value="<?php echo $booking['bookings_seats_booked']?>"
                                    >
                                
                                
                                    <div class="mR-passengers-card-section2-buttonHolder">
                                        <button type="submit" name="mR-btn-acceptPassenger" class="mR-passengers-button-accept">Accept</button>
                                        <button type="submit" name="mR-btn-declinePassenger" class="mR-passengers-button-decline">Decline</button>
                                    </div>
                                </form>
                            </div>
                        </div>


                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if($requestedPassengerCount === 0): ?>
                        <div class="emptyContent">
                            <p>No Requested Passengers</p>
                        </div>
                    <?php endif; ?>
                </div>
                <h3 class="manageRide-passengers-acceptedRequested-label">Rejected</h3>
                <div class="manageRide-passengers-requested-cardHolder">
                    <?php foreach ($booking_details as $booking): ?>
                        <?php if (strtolower($booking['booking_status']) === 'rejected'):?>
                            <?php $rejectedPassengerCount++; ?>
                            <!-- Passenger 1 -->
                            <div class="mR-passengers-card card-styled" data-passenger-accepted-id="<?php echo htmlspecialchars($booking['passengers_id'])?>">
                                <div class="mR-passengers-card-section1">
                                    <!-- Passenger: Profile -->
                                    <div class="mR-passengers-card-profile">
                                        <!-- Profile Picture -->
                                        <div class="mR-passengers-card-profilePicture">
                                            <svg width="60%" height="60%" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"> <title>profile [#1341]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Dribbble-Light-Preview" transform="translate(-180.000000, -2159.000000)" fill="#000000"> <g id="icons" transform="translate(56.000000, 160.000000)"> <path d="M134,2008.99998 C131.783496,2008.99998 129.980955,2007.20598 129.980955,2004.99998 C129.980955,2002.79398 131.783496,2000.99998 134,2000.99998 C136.216504,2000.99998 138.019045,2002.79398 138.019045,2004.99998 C138.019045,2007.20598 136.216504,2008.99998 134,2008.99998 M137.775893,2009.67298 C139.370449,2008.39598 140.299854,2006.33098 139.958235,2004.06998 C139.561354,2001.44698 137.368965,1999.34798 134.722423,1999.04198 C131.070116,1998.61898 127.971432,2001.44898 127.971432,2004.99998 C127.971432,2006.88998 128.851603,2008.57398 130.224107,2009.67298 C126.852128,2010.93398 124.390463,2013.89498 124.004634,2017.89098 C123.948368,2018.48198 124.411563,2018.99998 125.008391,2018.99998 C125.519814,2018.99998 125.955881,2018.61598 126.001095,2018.10898 C126.404004,2013.64598 129.837274,2010.99998 134,2010.99998 C138.162726,2010.99998 141.595996,2013.64598 141.998905,2018.10898 C142.044119,2018.61598 142.480186,2018.99998 142.991609,2018.99998 C143.588437,2018.99998 144.051632,2018.48198 143.995366,2017.89098 C143.609537,2013.89498 141.147872,2010.93398 137.775893,2009.67298" id="profile-[#1341]"> </path> </g> </g> </g> </svg>
                                        </div>
                                        <!-- Profile Details -->
                                        <div class="mR-passengers-card-profileDetails">
                                            <!-- Profile Name -->
                                            <div class="mR-passengers-card-profileDetails-name">
                                                <p><?php echo htmlspecialchars($booking['passengers_name'])?></p>
                                            </div>
                                            <!-- Profile Number -->
                                            <div class="mR-passengers-card-profileDetails-phoneNum">
                                                <p><?php echo htmlspecialchars($booking['passengers_phonenumber'])?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if($rejectedPassengerCount === 0): ?>
                        <div class="emptyContent">
                            <p>No Rejected Passengers</p>
                        </div>
                    <?php endif; ?>
                </div>
                <h3 class="manageRide-passengers-acceptedRequested-label">Cancelled</h3>
                <div class="manageRide-passengers-requested-cardHolder">
                    <?php foreach ($booking_details as $passenger): ?>
                        <?php if (strtolower($passenger['booking_status']) === "cancelled"): ?>
                            <?php $cancelledPassengerCount++; ?>
                            <!-- Passenger -->
                            <div class="mR-passengers-card card-styled" data-passenger-id="<?php echo htmlspecialchars($passenger['passengers_id'])?>">
                                <div class="mR-passengers-card-section1">
                                    <!-- Passenger: Profile -->
                                    <div class="mR-passengers-card-profile">
                                        <!-- Profile Picture -->
                                        <div class="mR-passengers-card-profilePicture">
                                            <svg width="60%" height="60%" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"> <title>profile [#1341]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Dribbble-Light-Preview" transform="translate(-180.000000, -2159.000000)" fill="#000000"> <g id="icons" transform="translate(56.000000, 160.000000)"> <path d="M134,2008.99998 C131.783496,2008.99998 129.980955,2007.20598 129.980955,2004.99998 C129.980955,2002.79398 131.783496,2000.99998 134,2000.99998 C136.216504,2000.99998 138.019045,2002.79398 138.019045,2004.99998 C138.019045,2007.20598 136.216504,2008.99998 134,2008.99998 M137.775893,2009.67298 C139.370449,2008.39598 140.299854,2006.33098 139.958235,2004.06998 C139.561354,2001.44698 137.368965,1999.34798 134.722423,1999.04198 C131.070116,1998.61898 127.971432,2001.44898 127.971432,2004.99998 C127.971432,2006.88998 128.851603,2008.57398 130.224107,2009.67298 C126.852128,2010.93398 124.390463,2013.89498 124.004634,2017.89098 C123.948368,2018.48198 124.411563,2018.99998 125.008391,2018.99998 C125.519814,2018.99998 125.955881,2018.61598 126.001095,2018.10898 C126.404004,2013.64598 129.837274,2010.99998 134,2010.99998 C138.162726,2010.99998 141.595996,2013.64598 141.998905,2018.10898 C142.044119,2018.61598 142.480186,2018.99998 142.991609,2018.99998 C143.588437,2018.99998 144.051632,2018.48198 143.995366,2017.89098 C143.609537,2013.89498 141.147872,2010.93398 137.775893,2009.67298" id="profile-[#1341]"> </path> </g> </g> </g> </svg>
                                        </div>
                                        <!-- Profile Details -->
                                        <div class="mR-passengers-card-profileDetails">
                                            <!-- Profile Name -->
                                            <div class="mR-passengers-card-profileDetails-name">
                                                <p><?php echo htmlspecialchars($passenger['passengers_name'])?></p>
                                            </div>
                                            <!-- Profile Number -->
                                            <div class="mR-passengers-card-profileDetails-phoneNum">
                                                <p><?php echo htmlspecialchars($passenger['passengers_phonenumber'])?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php if($cancelledPassengerCount === 0): ?>
                    <div class="emptyContent">
                        <p>No Passengers have cancelled this ride</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (($rideStatus === "completed") || ($rideStatus === "cancelled")): ?>
        <?php 
            $acceptedPassengerCount = 0;
            $cancelledPassengerCount = 0;
        ?>
        <div class="manageRide-passengers-acceptedRequested-section">
            <div class="manageRide-passengers-acceptedRequested-section">
                <h3 class="manageRide-passengers-acceptedRequested-label">Accepted</h3>
                <div class="manageRide-passengers-requested-cardHolder">
                    <?php foreach ($booking_details as $passenger): ?>
                        <?php if (strtolower($passenger['booking_status']) === "accepted"): ?>
                            <?php $acceptedPassengerCount++; ?>
                            <!-- Passenger -->
                            <div class="mR-passengers-card card-styled" data-passenger-id="<?php echo htmlspecialchars($passenger['passengers_id'])?>">
                                <div class="mR-passengers-card-section1">
                                    <!-- Passenger: Profile -->
                                    <div class="mR-passengers-card-profile">
                                        <!-- Profile Picture -->
                                        <div class="mR-passengers-card-profilePicture">
                                            <svg width="60%" height="60%" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"> <title>profile [#1341]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Dribbble-Light-Preview" transform="translate(-180.000000, -2159.000000)" fill="#000000"> <g id="icons" transform="translate(56.000000, 160.000000)"> <path d="M134,2008.99998 C131.783496,2008.99998 129.980955,2007.20598 129.980955,2004.99998 C129.980955,2002.79398 131.783496,2000.99998 134,2000.99998 C136.216504,2000.99998 138.019045,2002.79398 138.019045,2004.99998 C138.019045,2007.20598 136.216504,2008.99998 134,2008.99998 M137.775893,2009.67298 C139.370449,2008.39598 140.299854,2006.33098 139.958235,2004.06998 C139.561354,2001.44698 137.368965,1999.34798 134.722423,1999.04198 C131.070116,1998.61898 127.971432,2001.44898 127.971432,2004.99998 C127.971432,2006.88998 128.851603,2008.57398 130.224107,2009.67298 C126.852128,2010.93398 124.390463,2013.89498 124.004634,2017.89098 C123.948368,2018.48198 124.411563,2018.99998 125.008391,2018.99998 C125.519814,2018.99998 125.955881,2018.61598 126.001095,2018.10898 C126.404004,2013.64598 129.837274,2010.99998 134,2010.99998 C138.162726,2010.99998 141.595996,2013.64598 141.998905,2018.10898 C142.044119,2018.61598 142.480186,2018.99998 142.991609,2018.99998 C143.588437,2018.99998 144.051632,2018.48198 143.995366,2017.89098 C143.609537,2013.89498 141.147872,2010.93398 137.775893,2009.67298" id="profile-[#1341]"> </path> </g> </g> </g> </svg>
                                        </div>
                                        <!-- Profile Details -->
                                        <div class="mR-passengers-card-profileDetails">
                                            <!-- Profile Name -->
                                            <div class="mR-passengers-card-profileDetails-name">
                                                <p><?php echo htmlspecialchars($passenger['passengers_name'])?></p>
                                            </div>
                                            <!-- Profile Number -->
                                            <div class="mR-passengers-card-profileDetails-phoneNum">
                                                <p><?php echo htmlspecialchars($passenger['passengers_phonenumber'])?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mR-passengers-card-SeatsPrice">
                                        <div class="mR-passengers-card-Seats">
                                            <p class="mR-passengers-card-Seats-label">Seats</p>
                                            <p class="mR-passengers-card-Seats-taken"><?php echo htmlspecialchars($passenger['bookings_seats_booked'])?></p>
                                        </div>
                                        <p class="mR-passengers-card-totalPrice">RM <span class="mR-passengers-card-totalPrice-value">0.00</span></p>
                                    </div>
                                </div>
                                
                                <div class="mR-passengers-card-section2">
                                    <div class="mR-passengers-card-section2-paymentStatus">
                                        <span class="mR-passengers-paymentStatus pas-paymentStatus-<?php echo strtolower(str_replace(' ', '', $passenger['bookings_payment_status'])); ?>">
                                            <?php echo strtoupper(htmlspecialchars($passenger['bookings_payment_status']))?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if($acceptedPassengerCount === 0): ?>
                        <div class="emptyContent">
                            <p>No Accepted Passengers</p>
                        </div>
                    <?php endif; ?>
                </div>
                <h3 class="manageRide-passengers-acceptedRequested-label">Cancelled</h3>
                <div class="manageRide-passengers-requested-cardHolder">
                    <?php foreach ($booking_details as $passenger): ?>
                        <?php if (strtolower($passenger['booking_status']) === "cancelled"): ?>
                            <?php $cancelledPassengerCount++; ?>
                            <!-- Passenger -->
                            <div class="mR-passengers-card card-styled" data-passenger-id="<?php echo htmlspecialchars($passenger['passengers_id'])?>">
                                <div class="mR-passengers-card-section1">
                                    <!-- Passenger: Profile -->
                                    <div class="mR-passengers-card-profile">
                                        <!-- Profile Picture -->
                                        <div class="mR-passengers-card-profilePicture">
                                            <svg width="60%" height="60%" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"> <title>profile [#1341]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Dribbble-Light-Preview" transform="translate(-180.000000, -2159.000000)" fill="#000000"> <g id="icons" transform="translate(56.000000, 160.000000)"> <path d="M134,2008.99998 C131.783496,2008.99998 129.980955,2007.20598 129.980955,2004.99998 C129.980955,2002.79398 131.783496,2000.99998 134,2000.99998 C136.216504,2000.99998 138.019045,2002.79398 138.019045,2004.99998 C138.019045,2007.20598 136.216504,2008.99998 134,2008.99998 M137.775893,2009.67298 C139.370449,2008.39598 140.299854,2006.33098 139.958235,2004.06998 C139.561354,2001.44698 137.368965,1999.34798 134.722423,1999.04198 C131.070116,1998.61898 127.971432,2001.44898 127.971432,2004.99998 C127.971432,2006.88998 128.851603,2008.57398 130.224107,2009.67298 C126.852128,2010.93398 124.390463,2013.89498 124.004634,2017.89098 C123.948368,2018.48198 124.411563,2018.99998 125.008391,2018.99998 C125.519814,2018.99998 125.955881,2018.61598 126.001095,2018.10898 C126.404004,2013.64598 129.837274,2010.99998 134,2010.99998 C138.162726,2010.99998 141.595996,2013.64598 141.998905,2018.10898 C142.044119,2018.61598 142.480186,2018.99998 142.991609,2018.99998 C143.588437,2018.99998 144.051632,2018.48198 143.995366,2017.89098 C143.609537,2013.89498 141.147872,2010.93398 137.775893,2009.67298" id="profile-[#1341]"> </path> </g> </g> </g> </svg>
                                        </div>
                                        <!-- Profile Details -->
                                        <div class="mR-passengers-card-profileDetails">
                                            <!-- Profile Name -->
                                            <div class="mR-passengers-card-profileDetails-name">
                                                <p><?php echo htmlspecialchars($passenger['passengers_name'])?></p>
                                            </div>
                                            <!-- Profile Number -->
                                            <div class="mR-passengers-card-profileDetails-phoneNum">
                                                <p><?php echo htmlspecialchars($passenger['passengers_phonenumber'])?></p>
                                            </div>
                                        </div>
                                    </div>                              
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php if($cancelledPassengerCount === 0): ?>
                    <div class="emptyContent">
                        <p>No Passengers have cancelled this ride</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Payment Details -->
    <h2 class="page-heading2">Payment Details</h2>

    <div class="paymentDetails-tollPrice-card card-styled">
        <p class="tollPrice-label">Highway Toll Fee (Optional)</p>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?ride_id=' . $ride_details['rides_id']; ?>" class="tollPriceInput-section">
            <div class="tollPrice-wrapper">
                <span class="tollPrice-currencyPrefix">RM</span>
                
                <!-- step: incremental button for the price -->
                <input type="number" step="0.01" min="0" max="100" class="tollPrice-field" name="tollPrice"
                    value="<?php echo sprintf("%.2f", $ride_details['rides_highway_fee']); ?>"
                    <?php
                        if ($rideStatus !== "ongoing"){
                            echo "disabled";
                        }
                    ?>
                >
            </div>
            <?php if ($rideStatus == "ongoing"): ?>
                <button type="submit" name="mR-btn-saveTollPrice" class="button-save-tollPrice">
                    Save
                </button>
            <?php endif; ?>
        </form>
        <p class="tollPrice-description">Enter any toll charges during the ride</p>
    </div>
    
    <!-- Payment Info Card -->
    <div class="paymentDetails-info card-styled">
        <div class="paymentDetails-info-section1">
            <div class="paymentDetails-info-row paymentStatus">
                <p class="paymentDetails-info-row-label">Payment Status:</p>
                <p class="paymentDetails-info-row-data">Unpaid</p>
            </div>
            <div class="paymentDetails-info-row">
                <p class="paymentDetails-info-row-label">Initital Price (Per Seat)</p>
                <p class="paymentDetails-info-row-data">RM <span id="displayInitialPrice"><?php echo number_format($ride_details['rides_price_perseat'],2) ?></span></p>
            </div>
            <div class="paymentDetails-info-row">
                <p class="paymentDetails-info-row-label">Toll Price (Per Seat, Rounded)</p>
                <p class="paymentDetails-info-row-data">RM <span id="displayTollSplit">0.00</span></p>
            </div>
        </div>
        <div class="paymentDetails-info-section2">
            <div class="paymentDetails-info-row finalPrice-perSeat">
                <p class="paymentDetails-info-row-label">Final Price (Per Seat):</p>
                <p class="paymentDetails-info-row-data">RM <span id="displayFinalPrice">0.00</span></p>
            </div>
        </div>
        <div class="paymentDetails-info-section3">
            <div class="paymentDetails-info-row totalPrice">
                <p class="paymentDetails-info-row-label">Total Price:</p>
                <p class="paymentDetails-info-row-data">RM <span id="displayTotalPrice">0.00</span></p>
            </div>
            <div class="paymentDetails-info-row price-Received">
                <p class="paymentDetails-info-row-label">Price Received:</p>
                <p class="paymentDetails-info-row-data">RM <span id="displayPriceReceived">0.00</span></p>
            </div>
        </div>
    </div>

    <!-- Rating and Reviews -->
    <?php if (($rideStatus === "completed") || ($rideStatus === "cancelled")): ?> 
        <h2 class="page-heading2">Reviews & Ratings</h2>
        <div class="mR-reviews-section">
            <!-- Overall Ride Ratings -->
            <div class="mR-reviews-overallRideRating-card card-styled">
                <div class="mR-reviews-overallRideRating-section1">
                    <span class="mR-reviews-overallRideRating-rating-value"><?php echo calculateAverageRideRating($dataDriver_reviewInfo,$target_rideID) ?></span>
                    <div class="mR-reviews-overallRideRating-rating-stars">
                        <span class="mR-reviews-ratingStar">⭐⭐⭐⭐⭐</span>
                    </div>
                </div>
                <div class="mR-reviews-overallRideRating-section2">
                    <p class="mR-reviews-overallRideRating-label">Overall Ride Rating</p>
                    <p class="mR-reviews-overallRideRating-description">Based on the current Ride Reviews</p>
                </div>
            </div>

            <!-- Passenger Reviews -->
            <h3 class="mR-reviews-passengerReviews-label">Passenger Reviews</h3>
            <!-- Passenger Reviews: Card Holder -->
            <div class="mR-reviews-passenger-cardHolder">
            <?php 
                $reviewCount = 0; 
            ?>  
            <?php foreach ($passenger_reviews as $passengerReview): ?>
                <?php $reviewCount++; ?>
                <!-- Passenger Reviews: Card -->
                <div class="mR-reviews-passenger-card card-styled">
                    <!-- Section 1 -->
                    <div class="mR-reviews-passenger-card-section1">
                        <!-- Passenger Profile -->
                        <div class="mR-reviews-passenger-card-section1-profile">
                            <div class="mR-reviews-passenger-card-section1-profilePicture">
                                <svg width="60%" height="60%" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"> <title>profile [#1341]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Dribbble-Light-Preview" transform="translate(-180.000000, -2159.000000)" fill="#000000"> <g id="icons" transform="translate(56.000000, 160.000000)"> <path d="M134,2008.99998 C131.783496,2008.99998 129.980955,2007.20598 129.980955,2004.99998 C129.980955,2002.79398 131.783496,2000.99998 134,2000.99998 C136.216504,2000.99998 138.019045,2002.79398 138.019045,2004.99998 C138.019045,2007.20598 136.216504,2008.99998 134,2008.99998 M137.775893,2009.67298 C139.370449,2008.39598 140.299854,2006.33098 139.958235,2004.06998 C139.561354,2001.44698 137.368965,1999.34798 134.722423,1999.04198 C131.070116,1998.61898 127.971432,2001.44898 127.971432,2004.99998 C127.971432,2006.88998 128.851603,2008.57398 130.224107,2009.67298 C126.852128,2010.93398 124.390463,2013.89498 124.004634,2017.89098 C123.948368,2018.48198 124.411563,2018.99998 125.008391,2018.99998 C125.519814,2018.99998 125.955881,2018.61598 126.001095,2018.10898 C126.404004,2013.64598 129.837274,2010.99998 134,2010.99998 C138.162726,2010.99998 141.595996,2013.64598 141.998905,2018.10898 C142.044119,2018.61598 142.480186,2018.99998 142.991609,2018.99998 C143.588437,2018.99998 144.051632,2018.48198 143.995366,2017.89098 C143.609537,2013.89498 141.147872,2010.93398 137.775893,2009.67298" id="profile-[#1341]"> </path> </g> </g> </g> </svg>
                            </div>
                            <div class="mR-reviews-passenger-card-section1-profileName">
                                <p><?php echo htmlspecialchars($passengerReview['passengers_name']) ?></p>
                            </div>
                        </div>
                        <!-- Ratig Stars -->
                        <div class="mR-reviews-passenger-card-section1-rating">
                            <span class="mR-reviews-ratingStar">
                                <p><?php echo htmlspecialchars($passengerReview['reviews_rating']); ?></p>
                                <svg width="20px" height="20px" viewBox="0 -0.5 33 33" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#FFC107" stroke="#FFC107"> <g id="SVGRepo_bgCarrier" stroke-width="0"/> <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/> <g id="SVGRepo_iconCarrier"> <!-- Uploaded to: SVG Repo, www.svgrepo.com, Transformed by: SVG Repo Mixer Tools --> <title>star</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Vivid.JS" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Vivid-Icons" transform="translate(-903.000000, -411.000000)" fill="#FFC107"> <g id="Icons" transform="translate(37.000000, 169.000000)"> <g id="star" transform="translate(858.000000, 234.000000)"> <g transform="translate(7.000000, 8.000000)" id="Shape"> <polygon points="27.865 31.83 17.615 26.209 7.462 32.009 9.553 20.362 0.99 12.335 12.532 10.758 17.394 0 22.436 10.672 34 12.047 25.574 20.22"> </polygon> </g> </g> </g> </g> </g> </g> </svg>
                            </span>
                        </div>
                    </div>
                    <!-- Section 2 -->
                    <div class="mR-reviews-passenger-card-section2">
                        <!-- Passenger Review Comment -->
                        <p><?php echo htmlspecialchars($passengerReview['reviews_comment']) ?></p>
                    </div>
                </div>
            <?php endforeach ?>
            <?php if($reviewCount === 0): ?>
                <div class="emptyContent">
                    <p>No Passenger Reviews</p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Ride Buttons -->
    <?php if ($rideStatus === "ongoing"): ?>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?ride_id=' . $ride_details['rides_id']; ?>" class="manageRide-buttons">
            <input
                type="hidden"
                name="rides_status"
                value="<?php echo htmlspecialchars($rideStatus); ?>"
            >
            <input
                type="hidden"
                name="payment_status_map"
                value=""
            >
            <button onclick="return confirm('Do you want to Cancel this Ongoing ride?');" type="submit" name="mR-btn-cancelRide" class="mR-button-cancelRide">Cancel Ride</button>
            <button onclick="return confirm('Do you want to Complete this Ongoing ride?');" type="submit" name="mR-btn-completeRide" class="mR-button-completeRide">Complete RIde</button>
        </form>
    <?php endif; ?>

    <?php if ($rideStatus === "upcoming"): ?>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?ride_id=' . $ride_details['rides_id']; ?>" class="manageRide-buttons">
            <button onclick="return confirm('Do you want to Cancel this Upcoming ride?');" type="submit" name="mR-btn-cancelRide" class="mR-button-cancelRide">Cancel Ride</button>
        </form>
    <?php endif; ?>


</main>




</body>
</html>