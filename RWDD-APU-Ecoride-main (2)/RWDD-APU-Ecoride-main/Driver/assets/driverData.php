

<?php
    session_start();

    if (!isset($_SESSION['driver_name']) || trim((string)$_SESSION['driver_name']) === ''){
        header("Location: noAccess.php");
        exit();
    }

    $current_driverName = $_SESSION['driver_name'];
    $current_driverID = NULL;
    $current_driverEmail = NULL;

    $data_everyDriversInfo = array();

    $data_driversInfo = array();
    $dataDriver_carInfo = array();
    $driverCar_available = false;

    $dataDriver_rideInfo = array();
    $rides_ongoing   = array();
    $rides_upcoming  = array();
    $rides_completed = array();
    $rides_cancelled = array();

    $dataDriver_bookingInfo = array();
    $data_passengerInfo = array();
    $dataDriver_reviewInfo = array();

    // Default values used by profile form rendering.
    // Form: Driver Personal Info
    $valid_driversInfo = true;
    $profileInfo_errorMessage_email = NULL;
    $profileInfo_errorMessage_password = NULL;
    $profileInfo_errorMessage_phonenumber = NULL;

    // Form: Vehicle
    $profileInfo_errorMessage_carModel = NULL;
    $profileInfo_errorMessage_carMaxPassengers = NULL;
    $profileInfo_errorMessage_carPlate = NULL;
    $profileInfo_errorMessage_carColor = NULL;
    $valid_carInfo = true;

    // Form: Post a Ride
    $valid_newRide = true;
    $newRide_errorMessage_pickupLocation = NULL;
    $newRide_errorMessage_destination = NULL;
    $newRide_errorMessage_pricePerSeat = NULL;
    $newRide_errorMessage_highwayTollFee = NULL;
    $newRide_errorMessage_dateTime = NULL;
    $newRide_errorMessage_time = NULL;
    $newRide_errorMessage_carPlate = NULL;

    // Active tab for Profile page (personal, vehicle, reviews)
    $activeProfileTab = 'personal';
    if (isset($_GET['tab'])) {
        $tab = strtolower(trim($_GET['tab']));
        if (in_array($tab, ['personal', 'vehicle', 'reviews'])) {
            $activeProfileTab = $tab;
        }
    }

    // Function for validating empty field, or contains only whitespace
    function validateEmptyFieldValues($fieldValue,&$errorMessage,&$validFlag){
        $fieldValue = trim($fieldValue);
        if($fieldValue == "" || $fieldValue == null){
            $errorMessage = "Error: Field must not be empty";
            $validFlag = false;
        }
    }

    function validateSetPrice($fieldValue,&$formatted_price,&$errorMessage,&$validFlag){
        if(isset($fieldValue)){
            if(is_numeric($fieldValue)){
                // number_format(number, decimals, decimal_separator, thousands_separator)
                $formatted_price = number_format((float)$fieldValue, 2, '.', '');

                if((float)$formatted_price < 0){
                    $errorMessage = "Error: Price must be a Positive Number";
                    $validFlag = false;
                }
            }else{
                $errorMessage = "Error: Invalid Number";
                $validFlag = false;
            }
        }
    }
    

    date_default_timezone_set("Asia/Kuala_Lumpur");

    include("conn.php");

    // Every Driver Info
    $sql_everyDriversInfo =  "SELECT * from drivers
    ";
    $result_everyDriversInfo = mysqli_query($dbConn, $sql_everyDriversInfo);
    if($result_everyDriversInfo === false){
        die("<script> alert('Unable to read every drivers data from database') </script> ");
    }

    //If no Error, store data in array, then
    // assign rows with associative array 
    while($rows = mysqli_fetch_assoc($result_everyDriversInfo)){

        if(trim($rows['drivers_name']) == $current_driverName){
            $current_driverID = $rows['drivers_id'];
            $current_driverEmail = $rows['drivers_email'];
        }

        // assign array with associative array, becomes 2d array
        $data_everyDriversInfo[] = $rows;
        
    }

    
    // Logged in Driver Info
    $sql_driversInfo =  "SELECT * from drivers
                        WHERE drivers_id = '$current_driverID'
    ";
    $result_driversInfo = mysqli_query($dbConn, $sql_driversInfo);
    if($result_driversInfo === false){
        die("<script> alert('Unable to read driver data from database') </script> ");
    }
    if(mysqli_num_rows($result_driversInfo)<=0){
        die("<script> alert('Driver ID not found in database') </script> ");
    }

    //If no Error, store data in array, then 
    while($rows = mysqli_fetch_assoc($result_driversInfo)){
        $data_driversInfo[] = $rows;
    }

    // Check if User is Banned
    if (strtolower(trim($data_driversInfo[0]['drivers_status'])) == "banned"){
        header("Location: ../noAccess.php");
        exit();
    }


    // Driver's Car Info
    $sql_driver_carInfo =  "SELECT * from cars
                            WHERE drivers_id = '$current_driverID'
    ";
    $result_driver_carInfo = mysqli_query($dbConn, $sql_driver_carInfo);
    if($result_driver_carInfo === false){
        die("<script> alert('Unable to read driver car data from database') </script> ");
    }
    // Check if driver has car
    if(mysqli_num_rows($result_driver_carInfo)<=0){
        $driverCar_available = false;
    }else{
        $driverCar_available = true;
    }

    //If no Error, store data in array, then 
    while($rows = mysqli_fetch_assoc($result_driver_carInfo)){
        $dataDriver_carInfo[] = $rows;     
    }


    // Driver's Ride Info
    $sql_driver_rideInfo = "SELECT * from rides
                            WHERE drivers_id = '$current_driverID'
                            ORDER BY rides_date ASC, rides_time ASC

    ";
    $result_driver_rideInfo = mysqli_query($dbConn, $sql_driver_rideInfo);
    if($result_driver_rideInfo === false){
        die("<script> alert('Unable to read driver ride data from database') </script> ");
    }

    //If no Error, store data in array, then 
    while($rows = mysqli_fetch_assoc($result_driver_rideInfo)){

        // If ride time is now or in the past, set ride status to Ongoing
        // Combine Date and Time to create a PHP timestamp
        $rideTimestamp = strtotime($rows['rides_date'] . ' ' . $rows['rides_time']);
        $currentTimestamp = time();

        $rows['rides_status'] = strtolower($rows['rides_status']);

        if (($rows['rides_status'] == 'upcoming') && ($currentTimestamp >= $rideTimestamp)) {
        
            $rideID = $rows['rides_id'];
            $updateSQL = "UPDATE rides SET rides_status = 'Ongoing' WHERE rides_id = '$rideID'";

            $sql_updatePassengerStatus = "UPDATE bookings
                                        SET booking_status = 'Rejected'
                                        WHERE rides_id = '$rideID'
                                        AND booking_status = 'Pending'
            ";
            
            // Execute database update
            if(mysqli_query($dbConn, $updateSQL)) {
                $rows['rides_status'] = 'ongoing';
            }
            mysqli_query($dbConn, $sql_updatePassengerStatus);
        }

        $status = $rows['rides_status'];
        $rows['formatted_time'] = date("h.i A", strtotime($rows['rides_time']));

        $dataDriver_rideInfo[] = $rows;
        

        if ($status == 'ongoing') {
            $rides_ongoing[] = $rows;
        } elseif ($status == 'upcoming') {
            $rides_upcoming[] = $rows;
        } elseif ($status == 'completed') {
            $rides_completed[] = $rows;
        } elseif ($status == 'cancelled') {
            $rides_cancelled[] = $rows;
        }  
    }



    // Driver's Booking + Passenger Info
    $sql_driver_bookingInfo = " SELECT 
                                b.*, 
                                r.rides_id,
                                r.drivers_id,
                                p.passengers_name,
                                p.passengers_phonenumber
                                FROM bookings b
                                INNER JOIN rides r ON b.rides_id = r.rides_id
                                INNER JOIN passengers p ON b.passengers_id = p.passengers_id
                                WHERE r.drivers_id = '{$data_driversInfo[0]['drivers_id']}'
                                ";

    $result_driver_bookingInfo = mysqli_query($dbConn, $sql_driver_bookingInfo);
    if($result_driver_bookingInfo === false){
        die("<script> alert('Unable to read driver booking data from database') </script> ");
    }

    //If no Error, store data in array, then 
    while($rows = mysqli_fetch_assoc($result_driver_bookingInfo)){
        $dataDriver_bookingInfo[] = $rows;
        $columnNames = array_keys($dataDriver_bookingInfo[0]);
    }

    
    
    // Review & Rating
    if (!function_exists('getAllDriverRidesforSQL')) {
        function getAllDriverRidesforSQL($dataDriver_rideInfo){
            // 1. Extract only the 'rides_id' values into a new 1D array
            $rideIDsArray = array_column($dataDriver_rideInfo, 'rides_id');
            // 2. Convert the array into a comma-separated string for SQL
            // Result: "1, 7, 8, 9, 10"

            // If there are no rides, return a safe value that makes the IN() clause valid
            if (empty($rideIDsArray)) {
                return '0';
            }

            // Ensure values are integers to avoid SQL injection and formatting issues
            $rideIDsArray = array_map('intval', $rideIDsArray);
            $idsForSQL = implode(', ', $rideIDsArray);
            return $idsForSQL;
        }
    }

    // Ride's Rating & Review SQL
    $rideIDs = getAllDriverRidesforSQL($dataDriver_rideInfo);
    $sql_driver_reviewInfo =   "SELECT
                                rr.*,
                                p.passengers_name,
                                p.passengers_phonenumber
                                FROM reviews rr
                                INNER JOIN passengers p ON rr.passengers_id = p.passengers_id
                                WHERE rides_id IN ($rideIDs)
                                ORDER BY rr.rides_id DESC
    ";
    $result_driver_reviewInfo = mysqli_query($dbConn, $sql_driver_reviewInfo);
    if($result_driver_reviewInfo === false){
        die("<script> alert('Unable to read driver review data from database') </script> ");
    }

    //If no Error, store data in array, then 
    while($rows = mysqli_fetch_assoc($result_driver_reviewInfo)){
        $dataDriver_reviewInfo[] = $rows;
    }

    // Calculate Average Ride Rating
    if (!function_exists('calculateAverageRideRating')) {
        function calculateAverageRideRating($dataDriver_reviewInfo,$rideID){
            $totalRideRating = 0;
            $rideRating_count = 0;
            foreach ($dataDriver_reviewInfo as $passengerReview){
                if ($passengerReview['rides_id'] == $rideID){
                    $rideRating_count += 1;
                    $totalRideRating += floatval($passengerReview['reviews_rating']);
                }
            }
            if ($rideRating_count == 0){
                return 0.0;
            }
            $averageRideRating = round(($totalRideRating / $rideRating_count),1);
            return $averageRideRating;
        }
    }

    // Calculate Average Driver Rating
    if (!function_exists('calculateAverageDriverRating')) {
        function calculateAverageDriverRating($dataDriver_reviewInfo){
            $totalDriverRating = 0;
            $driverRating_count = 0;
            foreach ($dataDriver_reviewInfo as $passengerReview){
                $totalDriverRating += floatval($passengerReview['reviews_rating']);
                $driverRating_count += 1;
            }
            if ($driverRating_count == 0){
                return 0.0;
            }
            $averageRideRating = round(($totalDriverRating / $driverRating_count),1);
            return $averageRideRating;
        }
    }

    

    // Other Functions
    if (!function_exists('calculateTotalSeatsBookedforRide')) {
        function calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$rideID){
            $totalBooked = 0;
            foreach ($dataDriver_bookingInfo as $booking) {
                if (($booking['rides_id'] == $rideID) && ((strtolower($booking['booking_status'])) == "accepted")) {
                    $totalBooked += strval($booking['bookings_seats_booked']);
                }
            }
            return $totalBooked;
        }
    }

    if (!function_exists('calculateTotalPriceForRide')) {
        function calculateTotalPriceForRide($dataDriver_rideInfo, $totalSeatsBooked, $rideID) {
            $totalPrice = 0.00; 

            foreach ($dataDriver_rideInfo as $ride) {
                if ($ride['rides_id'] == $rideID) {
                    $totalPrice = ($ride['rides_price_perseat'] * $totalSeatsBooked) + $ride['rides_highway_fee'];
                    return number_format($totalPrice,2); 
                }
            }
            // Return zero if the ride ID isn't found
            return 0.00; 
        }
    } 

    if (!function_exists('getCarPlate')) {
        function getCarPlate($dataDriver_carInfo, $carID){
            foreach ($dataDriver_carInfo as $car) {
                if ($car['cars_id'] == $carID) {
                    return $car['cars_plate_number'];
                }
            }
            // If car not found, return empty string
            return '';
        }
    }
    if (!function_exists('getRide_pickupDate')) {
        function getRide_pickupDate($dataDriver_rideInfo, $rideID){
            foreach ($dataDriver_rideInfo as $ride) {
                if ($ride['rides_id'] == $rideID) {
                    return $ride['rides_date'];
                }
            }
            // If car not found, return empty string
            return '';
        }
    }

    if (!function_exists('driverOwnsRide')) {
        function driverOwnsRide($dbConn, $driverID, $rideID){
            $safeDriverID = intval($driverID);
            $safeRideID = intval($rideID);

            if ($safeDriverID <= 0 || $safeRideID <= 0) {
                return false;
            }

            $sql = "SELECT 1
                    FROM rides
                    WHERE rides_id = '$safeRideID'
                    AND drivers_id = '$safeDriverID'
                    LIMIT 1";

            $result = mysqli_query($dbConn, $sql);
            if ($result === false) {
                return false;
            }

            return mysqli_num_rows($result) > 0;
        }
    }

    if (!function_exists('driverOwnsPassengerBooking')) {
        function driverOwnsPassengerBooking($dbConn, $driverID, $rideID, $passengerID){
            $safeDriverID = intval($driverID);
            $safeRideID = intval($rideID);
            $safePassengerID = intval($passengerID);

            if ($safeDriverID <= 0 || $safeRideID <= 0 || $safePassengerID <= 0) {
                return false;
            }

            $sql = "SELECT 1
                    FROM bookings b
                    INNER JOIN rides r ON b.rides_id = r.rides_id
                    WHERE r.drivers_id = '$safeDriverID'
                    AND b.rides_id = '$safeRideID'
                    AND b.passengers_id = '$safePassengerID'
                    LIMIT 1";

            $result = mysqli_query($dbConn, $sql);
            if ($result === false) {
                return false;
            }

            return mysqli_num_rows($result) > 0;
        }
    }




    // Form Processing
    if ($_SERVER["REQUEST_METHOD"] == "POST"){

        // Track which profile tab should remain active after a POST.
        if (isset($_POST['cancelBtn-personalInfo']) || isset($_POST['saveBtn-personalInfo'])) {
            $activeProfileTab = 'personal';
        }
        if (isset($_POST['cancelBtn-vehicle']) || isset($_POST['saveBtn-vehicle'])) {
            $activeProfileTab = 'vehicle';
        }

        // Form: Personal Info
        if(isset($_POST['cancelBtn-personalInfo'])){
            header("Location: driver_4Profile.php?tab=personal");
            exit();
        }
        if(isset($_POST['saveBtn-personalInfo'])){
            // Sanitize data for security
            $profileInfo_drivers_email = mysqli_real_escape_string($dbConn, $_POST['profileInfo-emailAddress']);
            $profileInfo_drivers_password = mysqli_real_escape_string($dbConn, $_POST['profileInfo-password']);
            $profileInfo_drivers_phonenumber = mysqli_real_escape_string($dbConn, $_POST['profileInfo-phoneNum']);

            $profileInfo_drivers_email = trim($profileInfo_drivers_email);
            $profileInfo_drivers_password = trim($profileInfo_drivers_password);
            $profileInfo_drivers_phonenumber = trim($profileInfo_drivers_phonenumber);

            // Ensure correct values are assigned
            $profileInfo_errorMessage_email = NULL;
            $profileInfo_errorMessage_password = NULL;
            $profileInfo_errorMessage_phonenumber = NULL;
            $valid_driversInfo = true;

            // Check for empty or whitespace only values
            validateEmptyFieldValues($profileInfo_drivers_email,$profileInfo_errorMessage_email,$valid_driversInfo);
            validateEmptyFieldValues($profileInfo_drivers_password,$profileInfo_errorMessage_password,$valid_driversInfo);
            validateEmptyFieldValues($profileInfo_drivers_phonenumber,$profileInfo_errorMessage_phonenumber,$valid_driversInfo);
            

            // Check for duplicated email
            foreach($data_everyDriversInfo as $driver){
                if (trim($driver['drivers_name']) == $current_driverName){
                    continue;
                }
                if (trim($driver['drivers_email']) == $profileInfo_drivers_email){
                    $profileInfo_errorMessage_email = "Email already exists in the system.";
                    $valid_driversInfo = false;
                    break;
                }
            }
            // Check for Email and Password Length
            if(isset($profileInfo_drivers_email)){
                if(strlen($profileInfo_drivers_email) > 50){
                    $profileInfo_errorMessage_email = "Error: Character Limit of 50 has exceeded";
                    $valid_driversInfo = false;
                }
            }
            if(isset($profileInfo_drivers_password)){
                if(strlen($profileInfo_drivers_password) > 50){
                    $profileInfo_errorMessage_password = "Error: Character Limit of 50 has exceeded";
                    $valid_driversInfo = false;
                }
                if(strlen($profileInfo_drivers_password) < 8){
                    $profileInfo_errorMessage_password = "Error: Password must have atleast 8 characters";
                    $valid_driversInfo = false;
                }
            }


            // Check for phone number 10-11 character length
            $phoneNumber_length = strlen($profileInfo_drivers_phonenumber);
            if($phoneNumber_length < 10 || $phoneNumber_length > 11 ){
                $profileInfo_errorMessage_phonenumber = "Phone Number must have a digit of 10-11.";
                $valid_driversInfo = false;
            }
            
            // If correct, change change Driver details
            if($valid_driversInfo == true){
                $sql_update_personalInfo = "UPDATE drivers SET 
                                        drivers_email = '$profileInfo_drivers_email',
                                        drivers_password = '$profileInfo_drivers_password',
                                        drivers_phonenumber = '$profileInfo_drivers_phonenumber'
                                        WHERE drivers_id = '$current_driverID'
                ";
                if(mysqli_query($dbConn, $sql_update_personalInfo)) {
                    echo "<script>alert('Successfully updated Profile Info');</script>";
                    echo "<script>window.location.href = 'driver_4Profile.php?tab=personal';</script>";
                    exit();
                }else{
                    die("<script>
                            alert('Error updating Profile Info details into Database');
                            window.location.href = 'driver_4Profile.php?tab=personal';
                        </script>");
                }
            }
        }
        // Form: Car
        if(isset($_POST['cancelBtn-vehicle'])){
            header("Location: driver_4Profile.php?tab=vehicle");
            exit();
        }
        if(isset($_POST['saveBtn-vehicle'])){
            // Sanitize data for security
            $cars_model = trim(mysqli_real_escape_string($dbConn, $_POST['profileInfo-carModel']));
            $cars_plate_number = trim(mysqli_real_escape_string($dbConn, $_POST['profileInfo-plateNum']));
            $cars_max_p = trim(mysqli_real_escape_string($dbConn, $_POST['profileInfo-maxPassengerSeats']));
            $cars_color = trim(mysqli_real_escape_string($dbConn, $_POST['profileInfo-color']));

            $driverCar_exists = false;

            // Ensure correct values are assigned
            $profileInfo_errorMessage_carModel = NULL;
            $profileInfo_errorMessage_carMaxPassengers = NULL;
            $profileInfo_errorMessage_carPlate = NULL;
            $profileInfo_errorMessage_carColor = NULL;
            $valid_carInfo = true;

            // Validation helper function (pass by reference)
            function validateCarDetailsLength(&$errorMessage, &$valid_carInfo, $fieldValue, $fieldName, $minLength, $maxLength) {
                $fieldLength = strlen($fieldValue);
                if (!isset($fieldValue) || trim((string)$fieldValue) === '') {
                    $errorMessage = "$fieldName cannot be empty.";
                    $valid_carInfo = false;
                } elseif ($fieldLength < $minLength) {
                    $errorMessage = "$fieldName must be at least $minLength characters long.";
                    $valid_carInfo = false;
                } elseif ($fieldLength > $maxLength) {
                    $errorMessage = "$fieldName cannot exceed $maxLength characters.";
                    $valid_carInfo = false;
                }
            }

            // Validate Car Model (1-50 chars)
            validateCarDetailsLength($profileInfo_errorMessage_carModel, $valid_carInfo, $cars_model, "Car Model", 1, 50);
            
            // Validate Plate Number (1-20 chars)
            validateCarDetailsLength($profileInfo_errorMessage_carPlate, $valid_carInfo, $cars_plate_number, "Plate Number", 1, 13);
            
            // Validate Max Passengers (1-2 digits)
            validateCarDetailsLength($profileInfo_errorMessage_carMaxPassengers, $valid_carInfo, $cars_max_p, "Max Passengers", 1, 2);
            
            // Validate Color (1-50 chars)
            validateCarDetailsLength($profileInfo_errorMessage_carColor, $valid_carInfo, $cars_color, "Color", 1, 30);

            // Check if max Passenger is integer > 1

            // If max_p is 0, returns 0
            $maxPassenger_int = filter_var($cars_max_p,FILTER_VALIDATE_INT);
            if($maxPassenger_int === false){
                $profileInfo_errorMessage_carMaxPassengers = "Error: Value must be an Integer";
                $valid_carInfo = false;
            }elseif((int)$cars_max_p < 1 ){
                $profileInfo_errorMessage_carMaxPassengers = "Error: Value must be at least 1";
                $valid_carInfo = false;
            }elseif((int)$cars_max_p > 99 ){
                $profileInfo_errorMessage_carMaxPassengers = "Error: Value must be less than 100";
                $valid_carInfo = false;
            }

            // Check if driver car exists
            foreach ($dataDriver_carInfo as $car) {
                if ($car['drivers_id'] == $current_driverID) {
                    $driverCar_exists = true;
                    break;
                }
            }

            // Only execute SQL if validation passes
            if ($valid_carInfo == true) {
                if ($driverCar_exists) {
                    $sql_update_carDetails = "UPDATE cars SET 
                                    cars_model = '$cars_model',
                                    cars_plate_number = '$cars_plate_number',
                                    cars_max_p = '$cars_max_p',
                                    cars_color = '$cars_color',
                                    cars_status = 'Active'
                                    WHERE drivers_id = '$current_driverID'
                    ";
                } else {
                    $sql_update_carDetails = "INSERT INTO cars (
                                                    cars_model, 
                                                    cars_plate_number, 
                                                    cars_max_p, 
                                                    cars_color, 
                                                    drivers_id,
                                                    cars_status
                                                ) VALUES (
                                                    '$cars_model', 
                                                    '$cars_plate_number', 
                                                    '$cars_max_p', 
                                                    '$cars_color', 
                                                    '$current_driverID',
                                                    'Active'
                                                )
                    ";
                }

                if(mysqli_query($dbConn, $sql_update_carDetails)) {
                    echo "<script>alert('Successfully updated Vehicle Info');</script>";
                    echo "<script>window.location.href = 'driver_4Profile.php?tab=vehicle';</script>";
                    exit();
                } else {
                    die("<script>
                            alert('Error updating Vehicle Info details');
                            window.location.href = 'driver_4Profile.php?tab=vehicle';
                        </script>");
                }
            }
        }


        // Manage Ride

        // Kick Passengers
        if(isset($_POST['mR-btn-kickPassenger'])){
            $manageRide_rideID = isset($_POST['rides_id']) ? intval($_POST['rides_id']) : 0;
            $manageRide_passengerID = isset($_POST['passengers_id']) ? intval($_POST['passengers_id']) : 0;

            if (!driverOwnsPassengerBooking($dbConn, $current_driverID, $manageRide_rideID, $manageRide_passengerID)) {
                die("<script>
                        alert('Unauthorized booking action.');
                        window.location.href = 'index.php';
                    </script>");
            }

            // To Kick Passenger, Set Passenger booking status to "rejected"
            $sql_manageRide_kickPassenger ="UPDATE bookings SET
                                            booking_status = 'Rejected'
                                            WHERE passengers_id = '$manageRide_passengerID'
                                            AND rides_id = '$manageRide_rideID'
            ";
            if(mysqli_query($dbConn, $sql_manageRide_kickPassenger)) {
                echo "<script>alert('Successfully Kicked Passenger');</script>";
                echo "<script>window.location.href = window.location.href;</script>";
                exit();
            }else{
                die("<script>
                        alert('Error Kicking Passenger');
                        window.location.href = window.location.href;
                    </script>");
            }
            
        }
        

        if(isset($_POST['mR-btn-acceptPassenger']) || isset($_POST['mR-btn-declinePassenger']) ){
                    $manageRide_rideID = isset($_POST['rides_id']) ? intval($_POST['rides_id']) : 0;
                    $manageRide_passengerID = isset($_POST['passengers_id']) ? intval($_POST['passengers_id']) : 0;
                    $manageRide_passengerBookedSeats = isset($_POST['bookings_seats_booked']) ? intval($_POST['bookings_seats_booked']) : 0;

                    if (!driverOwnsPassengerBooking($dbConn, $current_driverID, $manageRide_rideID, $manageRide_passengerID)) {
                        die("<script>
                                alert('Unauthorized booking action.');
                                window.location.href = 'index.php';
                            </script>");
                    }

            $passenger_newBookingStatus = NULL;

            if(isset($_POST['mR-btn-acceptPassenger'])){

                // Verify if there's enough seats
                foreach ($dataDriver_rideInfo as $ride) {
                    if (intval($ride['rides_id']) === $manageRide_rideID) {
                        $availableSeats = intval($ride['rides_available_seats']) - calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$manageRide_rideID);
                        $requestedSeats = intval($manageRide_passengerBookedSeats);
                        $rideSeatsLeft_afterBooked = $availableSeats - $requestedSeats;

                        // Accept Passengers when the ride Seats left is zero or more than zero
                        if ($rideSeatsLeft_afterBooked >= 0) {
                            $passenger_newBookingStatus = 'Accepted';
                            break;
                        }else{
                            die("<script>
                                    alert('Not Enough Seats for Passenger!');
                                    window.location.href = window.location.href;
                                </script>");
                        }
                    }
                }

            }elseif(isset($_POST['mR-btn-declinePassenger'])){
                $passenger_newBookingStatus = 'Rejected';
            }

            // To Kick Passenger, Set Passenger booking status to "rejected"
            $sql_manageRide_acceptDeclinePassenger ="UPDATE bookings SET
                                            booking_status = '$passenger_newBookingStatus'
                                            WHERE passengers_id = '$manageRide_passengerID'
                                            AND rides_id = '$manageRide_rideID'
            
            ";
            if(mysqli_query($dbConn, $sql_manageRide_acceptDeclinePassenger)) {
                echo "<script>alert('Successfully ". $passenger_newBookingStatus ." Passenger');</script>";
                echo "<script>window.location.href = window.location.href;</script>";
                exit();
            }else{
                die("<script>
                        alert('Error Accepting / Declining Passenger');
                        window.location.href = window.location.href;
                    </script>");
            }
            
        }

        // Toll Price Save
        if(isset($_POST['mR-btn-saveTollPrice'])){
            $mR_tollPriceTotal = isset($_POST['tollPrice']) ? floatval($_POST['tollPrice']) : 0;
            $mR_rideID = isset($_GET['ride_id']) ? intval($_GET['ride_id']) : 0;
            $mR_totalBookedSeats = calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$mR_rideID);
            $mR_final_tollPriceTotal = 0;
            
            if ($mR_rideID <= 0) {
                die("<script>
                        alert('Invalid ride ID for toll price update.');
                        window.location.href = 'index.php';
                    </script>");
            }

            if (!driverOwnsRide($dbConn, $current_driverID, $mR_rideID)) {
                die("<script>
                        alert('Unauthorized ride action.');
                        window.location.href = 'index.php';
                    </script>");
            }

            if ($mR_totalBookedSeats > 0){
                $mR_tollPrice_perSeat = round(($mR_tollPriceTotal / $mR_totalBookedSeats),2);
                $mR_final_tollPriceTotal = $mR_tollPrice_perSeat * $mR_totalBookedSeats;
            } else {
                $mR_final_tollPriceTotal = $mR_tollPriceTotal;
            }

            $sql_update_tollPrice = "UPDATE rides
                                    SET rides_highway_fee = '$mR_final_tollPriceTotal'
                                    WHERE rides_id = '$mR_rideID'
            
            ";

            if(mysqli_query($dbConn, $sql_update_tollPrice)) {
                echo "<script>alert('Successfully Updated Toll Ride to Database');</script>";
                echo "<script>window.location.href = window.location.href;</script>";
                exit();
            }else{
                die("<script>
                        alert('Unable to save Toll Price to Database');
                        window.location.href = window.location.href;
                    </script>");
            }
        }

        // Manage Ride Action Buttons
        // Cancel & Complete Ride
        if((isset($_POST['mR-btn-cancelRide'])) || isset($_POST['mR-btn-completeRide'])){
            $mR_action_rideID = isset($_GET['ride_id']) ? $_GET['ride_id'] : 0;
            $mR_action_rideStatus = isset($_POST['rides_status']) ? strtolower(trim($_POST['rides_status'])) : '';
            $mR_finalAction = NULL;
            $mR_finalAction_v2 = NULL;

            $sql_mR_action = NULL;

            if (!driverOwnsRide($dbConn, $current_driverID, $mR_action_rideID)) {
                die("<script>
                        alert('Unauthorized ride action.');
                        window.location.href = 'index.php';
                    </script>");
            }



            if (isset($_POST['mR-btn-cancelRide'])){
                $mR_finalAction = "Cancel";
                $mR_finalAction_v2 = "Cancelled";
                $sql_mR_action="UPDATE rides SET
                                rides_status = 'Cancelled'
                                WHERE rides_id = '$mR_action_rideID'
                                ";
                $sql_mRBooking_action=" UPDATE bookings
                                        SET booking_status = 'Rejected'
                                        WHERE rides_id = '$mR_action_rideID'
                                        AND booking_status = 'Pending'
                                ";
                $result_rejectPendingPassengers = mysqli_query($dbConn, $sql_mRBooking_action);
            }
            if (isset($_POST['mR-btn-completeRide']) && ($mR_action_rideStatus == "ongoing")){
                if(calculateTotalSeatsBookedforRide($dataDriver_bookingInfo,$mR_action_rideID) < 1){
                    die("<script>
                        alert('Rejected! You Must have atleast 1 Passenger inorder to Complete Ride');
                        window.location.href = window.location.href;
                    </script>");
                }
                $mR_finalAction = "Complete";
                $mR_finalAction_v2 = "Completed";
                $sql_mR_action="UPDATE rides 
                                SET rides_status = 'Completed'
                                WHERE rides_id = '$mR_action_rideID'
                                ";
            }

            // Update payment status to paid if the ride & highway fee is free
            $sql_mR_free_payment="UPDATE bookings
                                    INNER JOIN rides ON bookings.rides_id = rides.rides_id
                                    SET bookings_payment_status = 'Paid'
                                    WHERE (rides.rides_price_perseat <= 0)
                                    AND (rides.rides_highway_fee <= 0)
                                    AND (LOWER(bookings.booking_status) = 'accepted')
                                    AND rides.rides_id = '$mR_action_rideID'
                                    ";

            if (empty($sql_mR_action) || empty($sql_mR_free_payment)) {
                die("<script>
                        alert('Invalid ride action or ride status does not allow this action.');
                        window.location.href = window.location.href;
                    </script>");
            }

            // Update passenger payment statuses submitted from ongoing ride toggle controls.
            if (!empty($_POST['payment_status_map'])) {
                $paymentStatusMap = json_decode($_POST['payment_status_map'], true);

                if (is_array($paymentStatusMap)) {
                    foreach ($paymentStatusMap as $passengerId => $paymentStatus) {
                        $safePassengerId = intval($passengerId);
                        $normalizedStatus = strtolower(trim((string)$paymentStatus));
                        $statusForDb = NULL;

                        if ($safePassengerId <= 0) {
                            continue;
                        }

                        if ($normalizedStatus === 'paid') {
                            $statusForDb = 'Paid';
                        } elseif ($normalizedStatus === 'not paid') {
                            $statusForDb = 'Not Paid';
                        } else {
                            continue;
                        }

                        $sql_update_payment_status = "UPDATE bookings SET
                                                    bookings_payment_status = '$statusForDb'
                                                    WHERE rides_id = '$mR_action_rideID'
                                                    AND passengers_id = '$safePassengerId'
                                                    AND booking_status = 'Accepted'
                        ";

                        mysqli_query($dbConn, $sql_update_payment_status);
                    }
                }
            }

            $result_freeRidePayment = mysqli_query($dbConn, $sql_mR_free_payment);
            if(mysqli_affected_rows($dbConn)>0){
                echo "<script> alert('All Passenger's Payment Status is set to Paid Automatically') </script> ";
            }

            

            if(mysqli_query($dbConn, $sql_mR_action)) {
                echo "<script>alert('Successfully ". $mR_finalAction_v2 ." Ride: ". $mR_action_rideID ."');</script>";
                echo "<script>window.location.href = window.location.href;</script>";
                exit();
            }else{
                die("<script>
                        alert('" . $mR_finalAction . " Ride: ". $mR_action_rideID ." has Failed');
                        window.location.href = window.location.href;
                    </script>");
            }
        }

        // Post a Ride
        if(isset($_POST['pAR-btn-postRide'])){
            $newRide_pickupLocation = trim(mysqli_real_escape_string($dbConn, $_POST['pAR-pickupLocation']));
            $newRide_destination = trim(mysqli_real_escape_string($dbConn, $_POST['pAR-destination']));
            $newRide_pricePerSeat = mysqli_real_escape_string($dbConn, $_POST['pAR-pricePerSeat']);
            $newRide_highwayTollFee = mysqli_real_escape_string($dbConn, $_POST['pAR-highwayTollFee']);
            $newRide_date = isset($_POST['pAR-pickupDate']) ? trim($_POST['pAR-pickupDate']) : '';
            $newRide_time = isset($_POST['pAR-pickupTime']) ? trim($_POST['pAR-pickupTime']) : '';
            $newRide_carPlate = isset($_POST['pAR-pickupVehicle']) ? trim(mysqli_real_escape_string($dbConn, $_POST['pAR-pickupVehicle'])) : '';
            $newRide_availableSeats = isset($_POST['pAR-pickupAvailableSeats']) ? intval($_POST['pAR-pickupAvailableSeats']) : 0;

            $valid_newRide = true;
            $newRide_errorMessage_pickupLocation = NULL;
            $newRide_errorMessage_destination = NULL;
            $newRide_errorMessage_pricePerSeat = NULL;
            $newRide_errorMessage_highwayTollFee = NULL;
            $newRide_errorMessage_dateTime = NULL;
            $newRide_errorMessage_time = NULL;
            $newRide_errorMessage_carPlate = NULL;

            $selectedTimestamp = strtotime("$newRide_date $newRide_time");
            $currentTimestamp = time();

            // Check if driver has car
            $newRide_carID = null;
            if(isset($dataDriver_carInfo[0]['cars_id']) && trim((string)$dataDriver_carInfo[0]['cars_id']) !== ''){
                $newRide_carID = trim($dataDriver_carInfo[0]['cars_id']);
            }else{
                $valid_newRide = false;
            }

            //Check if Field is empty
            validateEmptyFieldValues($newRide_pickupLocation,$newRide_errorMessage_pickupLocation,$valid_newRide);
            validateEmptyFieldValues($newRide_destination,$newRide_errorMessage_destination,$valid_newRide);
            validateEmptyFieldValues($newRide_pricePerSeat,$newRide_errorMessage_pricePerSeat,$valid_newRide);
            validateEmptyFieldValues($newRide_highwayTollFee,$newRide_errorMessage_highwayTollFee,$valid_newRide);

            if(isset($newRide_pickupLocation)){
                if(strlen($newRide_pickupLocation) > 100){
                    $newRide_errorMessage_pickupLocation = "Error: Character Limit of 100 has exceeded";
                    $valid_newRide = false;
                }
            }

            if(isset($newRide_destination)){
                if(strlen($newRide_destination) > 100){
                    $newRide_errorMessage_destination = "Error: Character Limit of 100 has exceeded";
                    $valid_newRide = false;
                }
            }

            $formatted_ridePricePerSeat = 0;
            $formatted_rideHighwayTollFee = 0;
            validateSetPrice($newRide_pricePerSeat,$formatted_ridePricePerSeat,$newRide_errorMessage_pricePerSeat,$valid_newRide);
            validateSetPrice($newRide_highwayTollFee,$formatted_rideHighwayTollFee,$newRide_errorMessage_highwayTollFee,$valid_newRide);


            if($selectedTimestamp <= $currentTimestamp){
                $newRide_errorMessage_dateTime = "Error: Ride Date & Time must be scheduled for the future";
                $valid_newRide = false;
            }
            if(!isset($dataDriver_carInfo[0]['cars_plate_number']) || trim((string)$dataDriver_carInfo[0]['cars_plate_number']) === ''){
                $newRide_errorMessage_carPlate= "Error: Empty Field, Please fill in the Vehicle form in Profile Page first";
                $valid_newRide = false;
            }
            
            if($valid_newRide == true){
                $sql_addRide="INSERT INTO rides
                                (rides_pickup_location, rides_destination, rides_date, rides_time, rides_available_seats, rides_status, rides_price_perseat, rides_highway_fee, drivers_id, cars_id)
                                VALUES
                                ('$newRide_pickupLocation','$newRide_destination','$newRide_date','$newRide_time','$newRide_availableSeats','Upcoming','$formatted_ridePricePerSeat','$formatted_rideHighwayTollFee','$current_driverID','$newRide_carID')
                                ";
                if(mysqli_query($dbConn, $sql_addRide)) {
                    // Retrieve the new Ride ID from database
                    $newRide_id = mysqli_insert_id($dbConn);
                    echo "<script>window.location.href = 'driver_ridePosted.php?ride_id=" . $newRide_id . "';</script>";
                    exit();
                }else{
                    echo "<script>alert('Database Error: Unable to create ride');</script>";
                }
            }

        }

        if(isset($_POST['driver-logout-button'])){
            header("Location: ../login/login.html");
            session_destroy();
            exit();
        }
        
    }


?>
