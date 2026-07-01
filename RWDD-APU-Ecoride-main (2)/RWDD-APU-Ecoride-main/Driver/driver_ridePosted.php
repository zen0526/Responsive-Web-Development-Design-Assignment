<?php 
    $title="Post A Ride";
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

    $ride_details = array();

    // Find Specific Ride Details
    foreach ($dataDriver_rideInfo as $ride) {
        if ($ride['rides_id'] == $target_rideID) {
            $ride_details = $ride;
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
?>


<main class="container">
    <h1 class="page-title">Ride Posted</h1>
    <p class="page-description">Your Ride has been Posted</p>

    <div class="ridePosted-container">
        <div class="ridePosted-icon">
            <svg width="80" height="80" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg"> <path d="M0 32C0 14.3269 14.3269 0 32 0V0C49.6731 0 64 14.3269 64 32V32C64 49.6731 49.6731 64 32 64V64C14.3269 64 0 49.6731 0 32V32Z" fill="#00BC7D"/> <path d="M42.6663 24L27.9997 38.6667L21.333 32" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/> </svg>
        </div>
        <div class="ridePosted-label">
            <p>Ride Posted Successfully</p>
        </div>
        <div class="ridePosted-card card-styled">
            <!-- Ride Info -->
            <div class="rideDetails-info">
                <h3 class="rideDetails-rideInfo-label">Ride Info</h3>
                <!-- Ride ID -->
                <div class="rideDetails-info-row">
                    <p class="rideDetails-info-row-label">Ride ID</p>
                    <p class="rideDetails-info-row-data"><?php echo htmlspecialchars($ride_details['rides_id']) ?></p>
                </div>
                <!-- Ride Status -->
                <div class="rideDetails-info-row rD-status rD-<?php echo strtolower(htmlspecialchars($ride_details['rides_status'])); ?>">
                    <p class="rideDetails-info-row-label">Status</p>
                    <p class="rideDetails-info-row-data"><?php echo ucfirst(strtolower(htmlspecialchars($ride_details['rides_status']))); ?></p>
                </div>
                <!-- Ride Pickup Date -->
                <div class="rideDetails-info-row">
                    <p class="rideDetails-info-row-label">Pickup Date</p>
                    <p class="rideDetails-info-row-data"><?php echo htmlspecialchars($ride_details['rides_date']) ?></p></p>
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
            <hr>
            <!-- Ride Route -->
            <div class="rc--route">
                <h3 class="rideDetails-heading3-label">Route</h3>
                <div class="rc--route-location">
                    <div class="rc--route-location-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--primary-green)><path d="M440-42v-80q-125-14-214.5-103.5T122-440H42v-80h80q14-125 103.5-214.5T440-838v-80h80v80q125 14 214.5 103.5T838-520h80v80h-80q-14 125-103.5 214.5T520-122v80h-80Zm238-240q82-82 82-198t-82-198q-82-82-198-82t-198 82q-82 82-82 198t82 198q82 82 198 82t198-82Zm-311-85q-47-47-47-113t47-113q47-47 113-47t113 47q47 47 47 113t-47 113q-47 47-113 47t-113-47Zm169.5-56.5Q560-447 560-480t-23.5-56.5Q513-560 480-560t-56.5 23.5Q400-513 400-480t23.5 56.5Q447-400 480-400t56.5-23.5ZM480-480Z"/></svg>
                    </div>
                    <div class="rc--route-location-details">
                        <p class="rc--route-location-name"><?php echo htmlspecialchars($ride_details['rides_pickup_location']) ?></p>
                        <p class="rc--route-location-label">PICKUP</p></p>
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
    </div>

</main>
    

</body>
</html>