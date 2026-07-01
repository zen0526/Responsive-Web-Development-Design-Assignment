
<script src="js/myrides.js"></script>
<?php 
    $title="My Rides";
    $page = "index";
    include_once("assets/navbar.php");

?>

<main class="container">
    <div class="section-top-myrides">
        <div class="page-labels">
            <h1 class="page-title">My Rides</h1>
            <p class="page-description">Manage your Rides</p>
        </div>

        <div class="section-button-newride">
            <a href="driver_2PostARide.php" class="button-newride">
                <!-- Icon: Plus -->
                <img
                    class="button-newride-icon"
                    src="images/icons/Buttons/icon - add.png"
                >
                <!-- Button Text -->
                <p>New Ride</p>
            </a>
        </div>


    </div>

    <div class="tabBar-ridestatus-wrapper">
        <div class="tabBar-ridestatus-container">
            <button id="status-btn-upcoming" class="status-btn">Upcoming</button>
            <button id="status-btn-ongoing" class="status-btn active" >Ongoing</button>
            <button id="status-btn-completed" class="status-btn">Completed</button>
            <button id="status-btn-cancelled" class="status-btn">Cancelled</button>
        </div>
    </div>

    <div class="myRides-card-container ongoing">
        <?php if (empty($rides_ongoing)): ?>
            <p class="no-data-msg">You have no ongoing rides at the moment.</p>
        <?php else: ?>
            <?php foreach ($rides_ongoing as $ride): ?>
                <!-- Ride Card: Ongoing -->
                <div class="myrides--ride-card card-styled myrides-ongoing"> 
                    <!-- Top Details -->
                    <div class="rc--topDetails">
                        <div class="rc--topDetails-date">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#475569"><path d="M200-80q-33 0-56.5-23.5T120-160v-560q0-33 23.5-56.5T200-800h40v-80h80v80h320v-80h80v80h40q33 0 56.5 23.5T840-720v560q0 33-23.5 56.5T760-80H200Zm0-80h560v-400H200v400Zm0-480h560v-80H200v80Zm0 0v-80 80Z"/></svg>
                            <p><?php echo htmlspecialchars($ride['rides_date']); ?></p>
                        </div>
                        <p class="rc--topDetails-status">ONGOING</p>
                    </div>
                    <!-- Time -->
                    <p class="rc--time"><?php echo htmlspecialchars($ride['formatted_time']); ?></p>
                    <!-- Route -->
                    <div class="rc--route">
                        <div class="rc--route-location">
                            <div class="rc--route-location-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--primary-green)><path d="M440-42v-80q-125-14-214.5-103.5T122-440H42v-80h80q14-125 103.5-214.5T440-838v-80h80v80q125 14 214.5 103.5T838-520h80v80h-80q-14 125-103.5 214.5T520-122v80h-80Zm238-240q82-82 82-198t-82-198q-82-82-198-82t-198 82q-82 82-82 198t82 198q82 82 198 82t198-82Zm-311-85q-47-47-47-113t47-113q47-47 113-47t113 47q47 47 47 113t-47 113q-47 47-113 47t-113-47Zm169.5-56.5Q560-447 560-480t-23.5-56.5Q513-560 480-560t-56.5 23.5Q400-513 400-480t23.5 56.5Q447-400 480-400t56.5-23.5ZM480-480Z"/></svg>
                            </div>
                            <div class="rc--route-location-details">
                                <p class="rc--route-location-name"><?php echo htmlspecialchars($ride['rides_pickup_location']); ?></p>
                                <p class="rc--route-location-label">PICKUP</p>
                            </div>
                        </div>

                        <div class="rc--route-location">
                            <div class="rc--route-location-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--primary-green)><path d="M536.5-503.5Q560-527 560-560t-23.5-56.5Q513-640 480-640t-56.5 23.5Q400-593 400-560t23.5 56.5Q447-480 480-480t56.5-23.5ZM480-186q122-112 181-203.5T720-552q0-109-69.5-178.5T480-800q-101 0-170.5 69.5T240-552q0 71 59 162.5T480-186Zm0 106Q319-217 239.5-334.5T160-552q0-150 96.5-239T480-880q127 0 223.5 89T800-552q0 100-79.5 217.5T480-80Zm0-480Z"/></svg>
                            </div>
                            <div class="rc--route-location-details">
                                <p class="rc--route-location-name"><?php echo htmlspecialchars($ride['rides_destination']); ?></p>
                                <p class="rc--route-location-label">DESTINATION</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Bottom Details -->
                    <div class="rc--bottomDetails">
                        <div class="rc--bottomDetails-left">
                            <div class="rc--bottomDetails-SeatsVehicle">
                                <p class="rc--bottomDetails-label">SEATS</p>
                                <div class="rc--bottomDetails-SeatsVehicle-details">
                                    <div class="rc--bottomDetails-SeatsVehicle-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--text-gray)><path d="M600-160H320q-33 0-56.5-23.5T240-240v-440h80v440h280v80ZM460-720q-33 0-56.5-23.5T380-800q0-33 23.5-56.5T460-880q33 0 56.5 23.5T540-800q0 33-23.5 56.5T460-720ZM640-80v-200H440q-33 0-56.5-23.5T360-360v-220q0-42 29-71t71-29q42 0 71 29t29 71v180h80q33 0 56.5 23.5T720-320v240h-80Z"/></svg>
                                    </div>
                                    <div class="rc--bottomDetails-SeatsVehicle-capacity">
                                        <?php echo calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$ride['rides_id']) ."/". htmlspecialchars($ride['rides_available_seats']); ?>
                                    </div>
                                </div>
                                
                            </div>

                            <div class="rc--bottomDetails-SeatsVehicle">
                                <p class="rc--bottomDetails-label">VEHICLE</p>
                                <div class="rc--bottomDetails-SeatsVehicle-details">
                                    <div class="rc--bottomDetails-SeatsVehicle-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--text-gray)><path d="M240-200v40q0 17-11.5 28.5T200-120h-40q-17 0-28.5-11.5T120-160v-320l84-240q6-18 21.5-29t34.5-11h440q19 0 34.5 11t21.5 29l84 240v320q0 17-11.5 28.5T800-120h-40q-17 0-28.5-11.5T720-160v-40H240Zm-8-360h496l-42-120H274l-42 120Zm-32 80v200-200Zm100 160q25 0 42.5-17.5T360-380q0-25-17.5-42.5T300-440q-25 0-42.5 17.5T240-380q0 25 17.5 42.5T300-320Zm360 0q25 0 42.5-17.5T720-380q0-25-17.5-42.5T660-440q-25 0-42.5 17.5T600-380q0 25 17.5 42.5T660-320Zm-460 40h560v-200H200v200Z"/></svg>
                                    </div>
                                    <div class="rc--bottomDetails-SeatsVehicle-capacity">
                                        <?php echo getCarPlate($dataDriver_carInfo,$ride['cars_id'])  ?>
                                    </div>
                                </div>
                                
                            </div>
                        </div>

                        <div class="rc--bottomDetails-right">
                            <p class="rc--bottomDetails-label">TOTAL PRICE</p>
                            <p class="rc--bottomDetails-price-amount">RM <?php echo (calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$ride['rides_id']) == 0) ? "0.00" : calculateTotalPriceForRide($dataDriver_rideInfo,calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$ride['rides_id']),$ride['rides_id']); ?></p>
                        </div>
                        

                    </div>
                    <!-- Buttons -->
                    <div class="rc--button">
                        <a href="driver_manageRide.php?ride_id=<?php echo $ride['rides_id']; ?>" class="rc--button-manage-ride">
                            Manage Ride
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <div class="myRides-card-container upcoming hidden">
        <?php if (empty($rides_upcoming)): ?>
            <p class="no-data-msg">You have no upcoming rides at the moment.</p>
        <?php else: ?>
            <?php foreach ($rides_upcoming as $ride): ?>
                <!-- Ride Card: Upcoming -->
                <div class="myrides--ride-card card-styled myrides-upcoming"> 
                    <!-- Top Details -->
                    <div class="rc--topDetails">
                        <div class="rc--topDetails-date">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#475569"><path d="M200-80q-33 0-56.5-23.5T120-160v-560q0-33 23.5-56.5T200-800h40v-80h80v80h320v-80h80v80h40q33 0 56.5 23.5T840-720v560q0 33-23.5 56.5T760-80H200Zm0-80h560v-400H200v400Zm0-480h560v-80H200v80Zm0 0v-80 80Z"/></svg>
                            <p><?php echo htmlspecialchars($ride['rides_date']); ?></p>
                        </div>
                        <p class="rc--topDetails-status">UPCOMING</p>
                    </div>
                    <!-- Time -->
                    <p class="rc--time"><?php echo htmlspecialchars($ride['formatted_time']); ?></p>
                    <!-- Route -->
                    <div class="rc--route">
                        <div class="rc--route-location">
                            <div class="rc--route-location-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--primary-green)><path d="M440-42v-80q-125-14-214.5-103.5T122-440H42v-80h80q14-125 103.5-214.5T440-838v-80h80v80q125 14 214.5 103.5T838-520h80v80h-80q-14 125-103.5 214.5T520-122v80h-80Zm238-240q82-82 82-198t-82-198q-82-82-198-82t-198 82q-82 82-82 198t82 198q82 82 198 82t198-82Zm-311-85q-47-47-47-113t47-113q47-47 113-47t113 47q47 47 47 113t-47 113q-47 47-113 47t-113-47Zm169.5-56.5Q560-447 560-480t-23.5-56.5Q513-560 480-560t-56.5 23.5Q400-513 400-480t23.5 56.5Q447-400 480-400t56.5-23.5ZM480-480Z"/></svg>
                            </div>
                            <div class="rc--route-location-details">
                                <p class="rc--route-location-name"><?php echo htmlspecialchars($ride['rides_pickup_location']); ?></p>
                                <p class="rc--route-location-label">PICKUP</p>
                            </div>
                        </div>

                        <div class="rc--route-location">
                            <div class="rc--route-location-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--primary-green)><path d="M536.5-503.5Q560-527 560-560t-23.5-56.5Q513-640 480-640t-56.5 23.5Q400-593 400-560t23.5 56.5Q447-480 480-480t56.5-23.5ZM480-186q122-112 181-203.5T720-552q0-109-69.5-178.5T480-800q-101 0-170.5 69.5T240-552q0 71 59 162.5T480-186Zm0 106Q319-217 239.5-334.5T160-552q0-150 96.5-239T480-880q127 0 223.5 89T800-552q0 100-79.5 217.5T480-80Zm0-480Z"/></svg>
                            </div>
                            <div class="rc--route-location-details">
                                <p class="rc--route-location-name"><?php echo htmlspecialchars($ride['rides_destination']); ?></p>
                                <p class="rc--route-location-label">DESTINATION</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Bottom Details -->
                    <div class="rc--bottomDetails">
                        <div class="rc--bottomDetails-left">
                            <div class="rc--bottomDetails-SeatsVehicle">
                                <p class="rc--bottomDetails-label">SEATS</p>
                                <div class="rc--bottomDetails-SeatsVehicle-details">
                                    <div class="rc--bottomDetails-SeatsVehicle-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--text-gray)><path d="M600-160H320q-33 0-56.5-23.5T240-240v-440h80v440h280v80ZM460-720q-33 0-56.5-23.5T380-800q0-33 23.5-56.5T460-880q33 0 56.5 23.5T540-800q0 33-23.5 56.5T460-720ZM640-80v-200H440q-33 0-56.5-23.5T360-360v-220q0-42 29-71t71-29q42 0 71 29t29 71v180h80q33 0 56.5 23.5T720-320v240h-80Z"/></svg>
                                    </div>
                                    <div class="rc--bottomDetails-SeatsVehicle-capacity">
                                        <?php echo calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$ride['rides_id']) ."/". htmlspecialchars($ride['rides_available_seats']); ?>
                                    </div>
                                </div>
                                
                            </div>

                            <div class="rc--bottomDetails-SeatsVehicle">
                                <p class="rc--bottomDetails-label">VEHICLE</p>
                                <div class="rc--bottomDetails-SeatsVehicle-details">
                                    <div class="rc--bottomDetails-SeatsVehicle-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--text-gray)><path d="M240-200v40q0 17-11.5 28.5T200-120h-40q-17 0-28.5-11.5T120-160v-320l84-240q6-18 21.5-29t34.5-11h440q19 0 34.5 11t21.5 29l84 240v320q0 17-11.5 28.5T800-120h-40q-17 0-28.5-11.5T720-160v-40H240Zm-8-360h496l-42-120H274l-42 120Zm-32 80v200-200Zm100 160q25 0 42.5-17.5T360-380q0-25-17.5-42.5T300-440q-25 0-42.5 17.5T240-380q0 25 17.5 42.5T300-320Zm360 0q25 0 42.5-17.5T720-380q0-25-17.5-42.5T660-440q-25 0-42.5 17.5T600-380q0 25 17.5 42.5T660-320Zm-460 40h560v-200H200v200Z"/></svg>
                                    </div>
                                    <div class="rc--bottomDetails-SeatsVehicle-capacity">
                                        <?php echo getCarPlate($dataDriver_carInfo,$ride['cars_id'])  ?>
                                    </div>
                                </div>
                                
                            </div>
                        </div>

                        <div class="rc--bottomDetails-right">
                            <p class="rc--bottomDetails-label">TOTAL PRICE</p>
                            <p class="rc--bottomDetails-price-amount">RM <?php echo (calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$ride['rides_id']) == 0) ? "0.00" : calculateTotalPriceForRide($dataDriver_rideInfo,calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$ride['rides_id']),$ride['rides_id']); ?></p>
                        </div>
                        

                    </div>
                    <!-- Buttons -->
                    <div class="rc--button">
                        <a href="driver_manageRide.php?ride_id=<?php echo $ride['rides_id']; ?>" class="rc--button-manage-ride">
                            Manage Ride
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>            
    
    <div class="myRides-card-container completed hidden">
        <?php if (empty($rides_completed)): ?>
            <p class="no-data-msg">You have no completed rides at the moment.</p>
        <?php else: ?>
            <?php foreach ($rides_completed as $ride): ?>
                <!-- Ride Card: Upcoming -->
                <div class="myrides--ride-card card-styled myrides-completed"> 
                    <!-- Top Details -->
                    <div class="rc--topDetails">
                        <div class="rc--topDetails-date">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#475569"><path d="M200-80q-33 0-56.5-23.5T120-160v-560q0-33 23.5-56.5T200-800h40v-80h80v80h320v-80h80v80h40q33 0 56.5 23.5T840-720v560q0 33-23.5 56.5T760-80H200Zm0-80h560v-400H200v400Zm0-480h560v-80H200v80Zm0 0v-80 80Z"/></svg>
                            <p><?php echo htmlspecialchars($ride['rides_date']); ?></p>
                        </div>
                        <p class="rc--topDetails-status">COMPLETED</p>
                    </div>
                    <!-- Time -->
                    <p class="rc--time"><?php echo htmlspecialchars($ride['formatted_time']); ?></p>
                    <!-- Route -->
                    <div class="rc--route">
                        <div class="rc--route-location">
                            <div class="rc--route-location-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--primary-green)><path d="M440-42v-80q-125-14-214.5-103.5T122-440H42v-80h80q14-125 103.5-214.5T440-838v-80h80v80q125 14 214.5 103.5T838-520h80v80h-80q-14 125-103.5 214.5T520-122v80h-80Zm238-240q82-82 82-198t-82-198q-82-82-198-82t-198 82q-82 82-82 198t82 198q82 82 198 82t198-82Zm-311-85q-47-47-47-113t47-113q47-47 113-47t113 47q47 47 47 113t-47 113q-47 47-113 47t-113-47Zm169.5-56.5Q560-447 560-480t-23.5-56.5Q513-560 480-560t-56.5 23.5Q400-513 400-480t23.5 56.5Q447-400 480-400t56.5-23.5ZM480-480Z"/></svg>
                            </div>
                            <div class="rc--route-location-details">
                                <p class="rc--route-location-name"><?php echo htmlspecialchars($ride['rides_pickup_location']); ?></p>
                                <p class="rc--route-location-label">PICKUP</p>
                            </div>
                        </div>

                        <div class="rc--route-location">
                            <div class="rc--route-location-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--primary-green)><path d="M536.5-503.5Q560-527 560-560t-23.5-56.5Q513-640 480-640t-56.5 23.5Q400-593 400-560t23.5 56.5Q447-480 480-480t56.5-23.5ZM480-186q122-112 181-203.5T720-552q0-109-69.5-178.5T480-800q-101 0-170.5 69.5T240-552q0 71 59 162.5T480-186Zm0 106Q319-217 239.5-334.5T160-552q0-150 96.5-239T480-880q127 0 223.5 89T800-552q0 100-79.5 217.5T480-80Zm0-480Z"/></svg>
                            </div>
                            <div class="rc--route-location-details">
                                <p class="rc--route-location-name"><?php echo htmlspecialchars($ride['rides_destination']); ?></p>
                                <p class="rc--route-location-label">DESTINATION</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Bottom Details -->
                    <div class="rc--bottomDetails">
                        <div class="rc--bottomDetails-left">
                            <div class="rc--bottomDetails-SeatsVehicle">
                                <p class="rc--bottomDetails-label">SEATS</p>
                                <div class="rc--bottomDetails-SeatsVehicle-details">
                                    <div class="rc--bottomDetails-SeatsVehicle-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--text-gray)><path d="M600-160H320q-33 0-56.5-23.5T240-240v-440h80v440h280v80ZM460-720q-33 0-56.5-23.5T380-800q0-33 23.5-56.5T460-880q33 0 56.5 23.5T540-800q0 33-23.5 56.5T460-720ZM640-80v-200H440q-33 0-56.5-23.5T360-360v-220q0-42 29-71t71-29q42 0 71 29t29 71v180h80q33 0 56.5 23.5T720-320v240h-80Z"/></svg>
                                    </div>
                                    <div class="rc--bottomDetails-SeatsVehicle-capacity">
                                        <?php echo calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$ride['rides_id']) ."/". htmlspecialchars($ride['rides_available_seats']); ?>
                                    </div>
                                </div>
                                
                            </div>

                            <div class="rc--bottomDetails-SeatsVehicle">
                                <p class="rc--bottomDetails-label">VEHICLE</p>
                                <div class="rc--bottomDetails-SeatsVehicle-details">
                                    <div class="rc--bottomDetails-SeatsVehicle-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--text-gray)><path d="M240-200v40q0 17-11.5 28.5T200-120h-40q-17 0-28.5-11.5T120-160v-320l84-240q6-18 21.5-29t34.5-11h440q19 0 34.5 11t21.5 29l84 240v320q0 17-11.5 28.5T800-120h-40q-17 0-28.5-11.5T720-160v-40H240Zm-8-360h496l-42-120H274l-42 120Zm-32 80v200-200Zm100 160q25 0 42.5-17.5T360-380q0-25-17.5-42.5T300-440q-25 0-42.5 17.5T240-380q0 25 17.5 42.5T300-320Zm360 0q25 0 42.5-17.5T720-380q0-25-17.5-42.5T660-440q-25 0-42.5 17.5T600-380q0 25 17.5 42.5T660-320Zm-460 40h560v-200H200v200Z"/></svg>
                                    </div>
                                    <div class="rc--bottomDetails-SeatsVehicle-capacity">
                                        <?php echo getCarPlate($dataDriver_carInfo,$ride['cars_id'])  ?>
                                    </div>
                                </div>
                                
                            </div>
                        </div>

                        <div class="rc--bottomDetails-right">
                            <p class="rc--bottomDetails-label">TOTAL PRICE</p>
                            <p class="rc--bottomDetails-price-amount">RM <?php echo (calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$ride['rides_id']) == 0) ? "0.00" : calculateTotalPriceForRide($dataDriver_rideInfo,calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$ride['rides_id']),$ride['rides_id']); ?></p>
                        </div>
                        

                    </div>
                    <!-- Buttons -->
                    <div class="rc--button">
                        <a href="driver_manageRide.php?ride_id=<?php echo $ride['rides_id']; ?>" class="rc--button-view-details">
                            View Details
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="myRides-card-container cancelled hidden">
        <?php if (empty($rides_cancelled)): ?>
            <p class="no-data-msg">You have no cancelled rides at the moment.</p>
        <?php else: ?>
            <?php foreach ($rides_cancelled as $ride): ?>
                <!-- Ride Card: Upcoming -->
                <div class="myrides--ride-card card-styled myrides-cancelled"> 
                    <!-- Top Details -->
                    <div class="rc--topDetails">
                        <div class="rc--topDetails-date">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#475569"><path d="M200-80q-33 0-56.5-23.5T120-160v-560q0-33 23.5-56.5T200-800h40v-80h80v80h320v-80h80v80h40q33 0 56.5 23.5T840-720v560q0 33-23.5 56.5T760-80H200Zm0-80h560v-400H200v400Zm0-480h560v-80H200v80Zm0 0v-80 80Z"/></svg>
                            <p><?php echo htmlspecialchars($ride['rides_date']); ?></p>
                        </div>
                        <p class="rc--topDetails-status">CANCELLED</p>
                    </div>
                    <!-- Time -->
                    <p class="rc--time"><?php echo htmlspecialchars($ride['formatted_time']); ?></p>
                    <!-- Route -->
                    <div class="rc--route">
                        <div class="rc--route-location">
                            <div class="rc--route-location-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--primary-green)><path d="M440-42v-80q-125-14-214.5-103.5T122-440H42v-80h80q14-125 103.5-214.5T440-838v-80h80v80q125 14 214.5 103.5T838-520h80v80h-80q-14 125-103.5 214.5T520-122v80h-80Zm238-240q82-82 82-198t-82-198q-82-82-198-82t-198 82q-82 82-82 198t82 198q82 82 198 82t198-82Zm-311-85q-47-47-47-113t47-113q47-47 113-47t113 47q47 47 47 113t-47 113q-47 47-113 47t-113-47Zm169.5-56.5Q560-447 560-480t-23.5-56.5Q513-560 480-560t-56.5 23.5Q400-513 400-480t23.5 56.5Q447-400 480-400t56.5-23.5ZM480-480Z"/></svg>
                            </div>
                            <div class="rc--route-location-details">
                                <p class="rc--route-location-name"><?php echo htmlspecialchars($ride['rides_pickup_location']); ?></p>
                                <p class="rc--route-location-label">PICKUP</p>
                            </div>
                        </div>

                        <div class="rc--route-location">
                            <div class="rc--route-location-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--primary-green)><path d="M536.5-503.5Q560-527 560-560t-23.5-56.5Q513-640 480-640t-56.5 23.5Q400-593 400-560t23.5 56.5Q447-480 480-480t56.5-23.5ZM480-186q122-112 181-203.5T720-552q0-109-69.5-178.5T480-800q-101 0-170.5 69.5T240-552q0 71 59 162.5T480-186Zm0 106Q319-217 239.5-334.5T160-552q0-150 96.5-239T480-880q127 0 223.5 89T800-552q0 100-79.5 217.5T480-80Zm0-480Z"/></svg>
                            </div>
                            <div class="rc--route-location-details">
                                <p class="rc--route-location-name"><?php echo htmlspecialchars($ride['rides_destination']); ?></p>
                                <p class="rc--route-location-label">DESTINATION</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Bottom Details -->
                    <div class="rc--bottomDetails">
                        <div class="rc--bottomDetails-left">
                            <div class="rc--bottomDetails-SeatsVehicle">
                                <p class="rc--bottomDetails-label">SEATS</p>
                                <div class="rc--bottomDetails-SeatsVehicle-details">
                                    <div class="rc--bottomDetails-SeatsVehicle-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--text-gray)><path d="M600-160H320q-33 0-56.5-23.5T240-240v-440h80v440h280v80ZM460-720q-33 0-56.5-23.5T380-800q0-33 23.5-56.5T460-880q33 0 56.5 23.5T540-800q0 33-23.5 56.5T460-720ZM640-80v-200H440q-33 0-56.5-23.5T360-360v-220q0-42 29-71t71-29q42 0 71 29t29 71v180h80q33 0 56.5 23.5T720-320v240h-80Z"/></svg>
                                    </div>
                                    <div class="rc--bottomDetails-SeatsVehicle-capacity">
                                        <?php echo calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$ride['rides_id']) ."/". htmlspecialchars($ride['rides_available_seats']); ?>
                                    </div>
                                </div>
                                
                            </div>

                            <div class="rc--bottomDetails-SeatsVehicle">
                                <p class="rc--bottomDetails-label">VEHICLE</p>
                                <div class="rc--bottomDetails-SeatsVehicle-details">
                                    <div class="rc--bottomDetails-SeatsVehicle-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill=var(--text-gray)><path d="M240-200v40q0 17-11.5 28.5T200-120h-40q-17 0-28.5-11.5T120-160v-320l84-240q6-18 21.5-29t34.5-11h440q19 0 34.5 11t21.5 29l84 240v320q0 17-11.5 28.5T800-120h-40q-17 0-28.5-11.5T720-160v-40H240Zm-8-360h496l-42-120H274l-42 120Zm-32 80v200-200Zm100 160q25 0 42.5-17.5T360-380q0-25-17.5-42.5T300-440q-25 0-42.5 17.5T240-380q0 25 17.5 42.5T300-320Zm360 0q25 0 42.5-17.5T720-380q0-25-17.5-42.5T660-440q-25 0-42.5 17.5T600-380q0 25 17.5 42.5T660-320Zm-460 40h560v-200H200v200Z"/></svg>
                                    </div>
                                    <div class="rc--bottomDetails-SeatsVehicle-capacity">
                                        <?php echo getCarPlate($dataDriver_carInfo,$ride['cars_id'])  ?>
                                    </div>
                                </div>
                                
                            </div>
                        </div>

                        <div class="rc--bottomDetails-right">
                            <p class="rc--bottomDetails-label">TOTAL PRICE</p>
                            <p class="rc--bottomDetails-price-amount">RM <?php echo (calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$ride['rides_id']) == 0) ? "0.00" : calculateTotalPriceForRide($dataDriver_rideInfo,calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$ride['rides_id']),$ride['rides_id']); ?></p>
                        </div>
                        

                    </div>
                    <!-- Buttons -->
                    <div class="rc--button">
                        <a href="driver_manageRide.php?ride_id=<?php echo $ride['rides_id']; ?>" class="rc--button-view-details">
                            View Details
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    
</main>





</body>
</html>