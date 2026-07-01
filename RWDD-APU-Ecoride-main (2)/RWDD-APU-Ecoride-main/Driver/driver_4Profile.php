<?php 
    $title="Profile";
    $page = "index";
    include_once("assets/navbar.php");

    // Determine which profile tab should be active on load.
    $initialProfileTab = isset($activeProfileTab) ? $activeProfileTab : 'personal';

    // Function for Vehicle Form Data
    function vehicleFormRowData($fieldName,$vehicleDataColumn,$dataDriver_carInfo,$driverCar_available){
        $vehicleRowData = htmlspecialchars(isset($_POST[$fieldName]) ? $_POST[$fieldName] : ($driverCar_available ? $dataDriver_carInfo[0][$vehicleDataColumn] : ''));
        return $vehicleRowData;
    }
?>

<script>
    window.initialProfileTab = "<?php echo htmlspecialchars($initialProfileTab, ENT_QUOTES, 'UTF-8'); ?>";
</script>
<script src="js/profile.js"></script>
<main class="container">
    <div class="profilePage-container">
        <!-- Profile Picture -->
        <div class="profilePage-profilePicture">
            <svg height="60%" aspect-ratio="1/1" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"> <title>profile [#1341]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Dribbble-Light-Preview" transform="translate(-180.000000, -2159.000000)" fill="#000000"> <g id="icons" transform="translate(56.000000, 160.000000)"> <path d="M134,2008.99998 C131.783496,2008.99998 129.980955,2007.20598 129.980955,2004.99998 C129.980955,2002.79398 131.783496,2000.99998 134,2000.99998 C136.216504,2000.99998 138.019045,2002.79398 138.019045,2004.99998 C138.019045,2007.20598 136.216504,2008.99998 134,2008.99998 M137.775893,2009.67298 C139.370449,2008.39598 140.299854,2006.33098 139.958235,2004.06998 C139.561354,2001.44698 137.368965,1999.34798 134.722423,1999.04198 C131.070116,1998.61898 127.971432,2001.44898 127.971432,2004.99998 C127.971432,2006.88998 128.851603,2008.57398 130.224107,2009.67298 C126.852128,2010.93398 124.390463,2013.89498 124.004634,2017.89098 C123.948368,2018.48198 124.411563,2018.99998 125.008391,2018.99998 C125.519814,2018.99998 125.955881,2018.61598 126.001095,2018.10898 C126.404004,2013.64598 129.837274,2010.99998 134,2010.99998 C138.162726,2010.99998 141.595996,2013.64598 141.998905,2018.10898 C142.044119,2018.61598 142.480186,2018.99998 142.991609,2018.99998 C143.588437,2018.99998 144.051632,2018.48198 143.995366,2017.89098 C143.609537,2013.89498 141.147872,2010.93398 137.775893,2009.67298" id="profile-[#1341]"> </path> </g> </g> </g> </svg>
        </div>
        <!-- Profile Name -->
        <div class="profilePage-name">
            <p><?php echo htmlspecialchars($data_driversInfo[0]['drivers_name']); ?></p>
        </div>

        <!-- Information Content Container -->
        <div class="profilePage-informationContent-container">
            <!-- Side Bar -->
            <div class="profilePage-sideBar card-styled">
                <button type="button" id="profilePage-sidebar-personalInfo">Personal Info</button>
                <hr>
                <button type="button" id="profilePage-sidebar-vehicle">Vehicle</button>
                <hr>
                <button type="button" id="profilePage-sidebar-reviews">Reviews</button>
            </div>

            <!-- Content: Personal Info -->
            <div class="profilePage-informationContent-main card-styled" id="profilePage-content-personalInfo">
                <!-- Content: Personal Info -->
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="form--profilePage-informationContent-personalinfo" id="profileForm-personalInfo">
                    <p class="profilePage-content-title">Personal Info</p>

                    <!-- Full Name -->
                    <div class="profilePage-inputRows">
                        <label for="profileInfo-fullName" class="profilePage-inputRows-subsection">
                            <span class="profile-inputLabel">Full Name</span>
                            <input 
                                type="text"
                                name="profileInfo-fullName"
                                class="profile-inputBox"
                                value="<?php echo htmlspecialchars($data_driversInfo[0]['drivers_name']); ?>"
                                disabled
                                required
                            >
                        </label>
                    </div>
                    <!-- Email Address -->
                    <div class="profilePage-inputRows">
                        <label for="profileInfo-emailAddress" class="profilePage-inputRows-subsection">
                            <span class="profile-inputLabel">Email Address</span>
                            <input 
                                type="email"
                                name="profileInfo-emailAddress"
                                class="profile-inputBox"
                                id="profile-inputBox-email"
                                value="<?php echo htmlspecialchars(isset($_POST['profileInfo-emailAddress']) ? $_POST['profileInfo-emailAddress'] : ($data_driversInfo[0]['drivers_email'])); ?>"
                                required
                            >
                            <!-- Email Error Message -->
                            <?php if($valid_driversInfo == false && !empty($profileInfo_errorMessage_email)): ?>
                                <div class="formValidation-errorBox">
                                    <p>
                                        <?php echo $profileInfo_errorMessage_email ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </label>
                    </div>
                    <!-- Password -->
                    <div class="profilePage-inputRows">
                        <label for="profileInfo-password" class="profilePage-inputRows-subsection">
                            <span class="profile-inputLabel">Password</span>
                            <input 
                                type="password"
                                name="profileInfo-password"
                                class="profile-inputBox"
                                value="<?php echo htmlspecialchars(isset($_POST['profileInfo-password']) ? $_POST['profileInfo-password'] : ($data_driversInfo[0]['drivers_password'])); ?>"
                                required
                            >
                            <!-- Password Error Message -->
                            <?php if($valid_driversInfo == false && !empty($profileInfo_errorMessage_password)): ?>
                                <div class="formValidation-errorBox">
                                    <p>
                                        <?php echo $profileInfo_errorMessage_password ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </label>
                    </div>
                    <!-- Phone Number -->
                    <div class="profilePage-inputRows">
                        <label for="profileInfo-phoneNum" class="profilePage-inputRows-subsection">
                            <span class="profile-inputLabel">Phone Number</span>
                            <input 
                                type="tel"
                                name="profileInfo-phoneNum"
                                class="profile-inputBox"
                                placeholder="012-456-7890"
                                value="<?php echo htmlspecialchars(isset($_POST['profileInfo-phoneNum']) ? $_POST['profileInfo-phoneNum'] : ($data_driversInfo[0]['drivers_phonenumber'])); ?>"
                                required
                            >
                            <!-- Phone Number Error Message -->
                            <?php if($valid_driversInfo == false && !empty($profileInfo_errorMessage_phonenumber)): ?>
                                <div class="formValidation-errorBox">
                                    <p>
                                        <?php echo $profileInfo_errorMessage_phonenumber ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </label>
                    </div>
                    <!-- Buttons -->
                    <div class="profile-button-cancelSave">
                        <button type="submit" id="saveBtn-personalInfo" name="saveBtn-personalInfo" class="profilePage-button-save">Save Changes</button>
                        <button type="submit" id="cancelBtn-personalInfo" name="cancelBtn-personalInfo" class="profilePage-button-cancel" formnovalidate>Cancel</button>
                    </div>
                </form>
            </div>

            <!-- Content: Vehicle -->
            <div class="profilePage-informationContent-main card-styled hidden" id="profilePage-content-vehicle">
                <!-- Form: Vehicle -->
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" id="profileForm-car" class="form--profilePage-informationContent-mainContent">
                    <p class="profilePage-content-title">Vehicle Setup</p>
                    <!-- Car Model -->
                    <div class="profilePage-inputRows">
                        <label for="profileInfo-carModel" class="profilePage-inputRows-subsection">
                            <span class="profile-inputLabel">Car Model</span>
                            <input 
                                type="text"
                                name="profileInfo-carModel"
                                class="profile-inputBox"
                                value="<?php echo vehicleFormRowData('profileInfo-carModel','cars_model',$dataDriver_carInfo,$driverCar_available) ?>"
                                required
                            >
                            <!-- Error Message -->
                            <?php if($valid_carInfo == false && !empty($profileInfo_errorMessage_carModel)): ?>
                                <div class="formValidation-errorBox">
                                    <p>
                                        <?php echo $profileInfo_errorMessage_carModel ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </label>
                    </div>
                    <!-- Plate Number  -->
                    <div class="profilePage-inputRows">
                        <label for="profileInfo-plateNum" class="profilePage-inputRows-subsection">
                            <span class="profile-inputLabel">Plate Number</span>
                            <input 
                                type="text"
                                name="profileInfo-plateNum"
                                class="profile-inputBox"
                                value="<?php echo vehicleFormRowData('profileInfo-plateNum','cars_plate_number',$dataDriver_carInfo,$driverCar_available) ?>"
                                required
                            >
                            <!-- Error Message -->
                            <?php if($valid_carInfo == false && !empty($profileInfo_errorMessage_carPlate)): ?>
                                <div class="formValidation-errorBox">
                                    <p>
                                        <?php echo $profileInfo_errorMessage_carPlate ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </label>
                    </div>
                    <!-- Max Passengers -->
                    <div class="profilePage-inputRows">
                        <label for="profileInfo-maxPassengers" class="profilePage-inputRows-subsection">
                            <span class="profile-inputLabel">Max Passengers</span>
                            <input 
                                type="number"
                                name="profileInfo-maxPassengerSeats"
                                class="profile-inputBox"
                                value="<?php echo vehicleFormRowData('profileInfo-maxPassengerSeats','cars_max_p',$dataDriver_carInfo,$driverCar_available) ?>"
                                required
                            >
                            <!-- Error Message -->
                            <?php if($valid_carInfo == false && !empty($profileInfo_errorMessage_carMaxPassengers)): ?>
                                <div class="formValidation-errorBox">
                                    <p>
                                        <?php echo $profileInfo_errorMessage_carMaxPassengers ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </label>
                    </div>
                    <!-- Color -->
                    <div class="profilePage-inputRows">
                        <label for="profileInfo-color" class="profilePage-inputRows-subsection">
                            <span class="profile-inputLabel">Color</span>
                            <input 
                                type="text"
                                name="profileInfo-color"
                                class="profile-inputBox"
                                value="<?php echo vehicleFormRowData('profileInfo-color','cars_color',$dataDriver_carInfo,$driverCar_available) ?>"
                                required
                            >
                            <!-- Error Message -->
                            <?php if($valid_carInfo == false && !empty($profileInfo_errorMessage_carColor)): ?>
                                <div class="formValidation-errorBox">
                                    <p>
                                        <?php echo $profileInfo_errorMessage_carColor ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </label>
                    </div>
                    <!-- Buttons -->
                    <div class="profile-button-cancelSave">
                        <button type="submit" id="saveBtn-vehicle" name="saveBtn-vehicle" class="profilePage-button-save">Save Changes</button>
                        <button type="submit" id="cancelBtn-vehicle" name="cancelBtn-vehicle" class="profilePage-button-cancel" formnovalidate>Cancel</button>
                    </div>
                </form>
            </div>


            <!-- Content: Reviews -->
            <div class="profilePage-informationContent-ratingReviews-container hidden" id="profilePage-content-reviews">
                <!-- Overall Ride Ratings -->
                 <!-- RideRating css class is re-used as it is similar -->
                <div class="mR-reviews-overallRideRating-card card-styled">
                    <div class="mR-reviews-overallRideRating-section1">
                        <span class="mR-reviews-overallRideRating-rating-value"><?php echo calculateAverageDriverRating($dataDriver_reviewInfo) ?></span>
                        <div class="mR-reviews-overallRideRating-rating-stars">
                            <span class="mR-reviews-ratingStar">⭐⭐⭐⭐⭐</span>
                        </div>
                    </div>
                    <div class="mR-reviews-overallRideRating-section2">
                        <p class="mR-reviews-overallRideRating-label">Overall Driver Rating</p>
                        <p class="mR-reviews-overallRideRating-description">Based on all Driver Ride Reviews</p>
                    </div>
                </div>

                <!-- Reviews By Ride -->
                <h2 class="page-heading2">Reviews by Ride</h2>

                <?php 
                    $displayed_ridesID = array(); 
                    $rideReviewCount = 0;
                ?>
                <?php foreach ($dataDriver_reviewInfo as $rideReview): ?>
                    <?php $current_rideID = $rideReview['rides_id'] ?>

                    <?php foreach ($dataDriver_rideInfo as $ride): ?>
                        <?php if (($ride['rides_id'] == $current_rideID) && (!in_array($ride['rides_id'],$displayed_ridesID))): ?>
                            <?php $displayed_ridesID[] = $ride['rides_id'] ?>
                            <?php $rideReviewCount++; ?>
                            <div class="profilePage-rideReview-card card-styled">
                                <!-- Ride Info -->
                                <div class="profilePage-rideReview-rideInfo">
                                    <p>
                                        RideID: <?php echo $current_rideID; ?> &#8226 <?php echo $ride['rides_date']; ?>
                                    </p>
                                </div>
                                
                                <!-- Ride Route -->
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
                                <hr>
                                <!-- Passenger Reviews -->
                                <!-- Passenger Reviews: Card Holder -->
                                <div class="mR-reviews-passenger-cardHolder">
                                    <?php foreach ($dataDriver_reviewInfo as $rideReview): ?>
                                        <?php if ($rideReview['rides_id'] == $current_rideID): ?>
                                            <!-- Passenger Reviews: Card 1 -->
                                            <div class="mR-reviews-passenger-card card-styled">
                                                <!-- Section 1 -->
                                                <div class="mR-reviews-passenger-card-section1">
                                                    <!-- Passenger Profile -->
                                                    <div class="mR-reviews-passenger-card-section1-profile">
                                                        <div class="mR-reviews-passenger-card-section1-profilePicture">
                                                            <svg width="60%" height="60%" viewBox="0 0 20 20" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"> <title>profile [#1341]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Dribbble-Light-Preview" transform="translate(-180.000000, -2159.000000)" fill="#000000"> <g id="icons" transform="translate(56.000000, 160.000000)"> <path d="M134,2008.99998 C131.783496,2008.99998 129.980955,2007.20598 129.980955,2004.99998 C129.980955,2002.79398 131.783496,2000.99998 134,2000.99998 C136.216504,2000.99998 138.019045,2002.79398 138.019045,2004.99998 C138.019045,2007.20598 136.216504,2008.99998 134,2008.99998 M137.775893,2009.67298 C139.370449,2008.39598 140.299854,2006.33098 139.958235,2004.06998 C139.561354,2001.44698 137.368965,1999.34798 134.722423,1999.04198 C131.070116,1998.61898 127.971432,2001.44898 127.971432,2004.99998 C127.971432,2006.88998 128.851603,2008.57398 130.224107,2009.67298 C126.852128,2010.93398 124.390463,2013.89498 124.004634,2017.89098 C123.948368,2018.48198 124.411563,2018.99998 125.008391,2018.99998 C125.519814,2018.99998 125.955881,2018.61598 126.001095,2018.10898 C126.404004,2013.64598 129.837274,2010.99998 134,2010.99998 C138.162726,2010.99998 141.595996,2013.64598 141.998905,2018.10898 C142.044119,2018.61598 142.480186,2018.99998 142.991609,2018.99998 C143.588437,2018.99998 144.051632,2018.48198 143.995366,2017.89098 C143.609537,2013.89498 141.147872,2010.93398 137.775893,2009.67298" id="profile-[#1341]"> </path> </g> </g> </g> </svg>
                                                        </div>
                                                        <div class="mR-reviews-passenger-card-section1-profileName">
                                                            <p><?php echo htmlspecialchars($rideReview['passengers_name']); ?></p>
                                                        </div>
                                                    </div>
                                                    <!-- Ratingg Stars -->
                                                    <div class="mR-reviews-passenger-card-section1-rating">
                                                        <span class="mR-reviews-ratingStar">
                                                            <p><?php echo htmlspecialchars($rideReview['reviews_rating']); ?></p>
                                                            <svg width="20px" height="20px" viewBox="0 -0.5 33 33" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#FFC107" stroke="#FFC107"> <g id="SVGRepo_bgCarrier" stroke-width="0"/> <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/> <g id="SVGRepo_iconCarrier"> <!-- Uploaded to: SVG Repo, www.svgrepo.com, Transformed by: SVG Repo Mixer Tools --> <title>star</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Vivid.JS" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Vivid-Icons" transform="translate(-903.000000, -411.000000)" fill="#FFC107"> <g id="Icons" transform="translate(37.000000, 169.000000)"> <g id="star" transform="translate(858.000000, 234.000000)"> <g transform="translate(7.000000, 8.000000)" id="Shape"> <polygon points="27.865 31.83 17.615 26.209 7.462 32.009 9.553 20.362 0.99 12.335 12.532 10.758 17.394 0 22.436 10.672 34 12.047 25.574 20.22"> </polygon> </g> </g> </g> </g> </g> </g> </svg>
                                                        </span>
                                                    </div>
                                                </div>
                                                <!-- Section 2 -->
                                                <div class="mR-reviews-passenger-card-section2">
                                                    <!-- Passenger Review Comment -->
                                                    <p><?php echo htmlspecialchars($rideReview['reviews_comment']); ?></p>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endforeach; ?>
                <?php if($rideReviewCount === 0): ?>
                    <div class="emptyContent">
                        <p>No Reviews</p>
                    </div>
                <?php endif; ?>


            </div>

        </div>

    </div>








</main>



</body>
</html>