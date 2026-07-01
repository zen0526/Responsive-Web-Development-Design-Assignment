<?php 
    $title="Post A Ride";
    $page = "index";
    include_once("assets/navbar.php");
?>


<main class="container">
    <h1 class="page-title">Post a New Ride</h1>
    <p class="page-description">Share your journey and pickup passengers along the way</p>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>"class="form-postARide">

        <!-- Section: Form inputs -->
        <div class="postARide-sectionRideInputs" >
            <!-- Pickup Location -->
            <div class="postARide-sectionRows">
                <label for="pAR-pickupLocation" class="postARide-sectionRows-subsection">
                    <span class="postARide-inputLabel">Pickup Location</span>
                    <input 
                        type="text"
                        name="pAR-pickupLocation"
                        class="postARide-inputBox"
                        id="postARide-inputBox-pickupLocation"
                        value="<?php echo htmlspecialchars($_POST['pAR-pickupLocation'] ?? ''); ?>" 
                        required
                    >
                    <!-- Form Error Message -->
                    <?php if($valid_newRide == false && !empty($newRide_errorMessage_pickupLocation)): ?>
                        <div class="formValidation-errorBox">
                            <p>
                                <?php echo $newRide_errorMessage_pickupLocation; ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </label>
            </div>
            
            <!-- Destination -->
            <div class="postARide-sectionRows">
                <label for="pAR-destination" class="postARide-sectionRows-subsection">
                    <span class="postARide-inputLabel">Destination</span>
                    <input 
                        type="text"
                        name="pAR-destination"
                        class="postARide-inputBox"
                        id="postARide-inputBox-destination"
                        value="<?php echo htmlspecialchars($_POST['pAR-destination'] ?? ''); ?>"
                        required
                    >
                    <!-- Form Error Message -->
                    <?php if($valid_newRide == false && !empty($newRide_errorMessage_destination)): ?>
                        <div class="formValidation-errorBox">
                            <p>
                                <?php echo $newRide_errorMessage_destination; ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </label>
            </div>

            <!-- Price Per Seat -->
            <div class="postARide-sectionRows">
                <label for="pAR-pricePerSeat" class="postARide-sectionRows-subsection">
                    <span class="postARide-inputLabel">Price Per Seat (RM)</span>
                    <input 
                        type="number"
                        step="0.01"
                        min="0" max="100"
                        name="pAR-pricePerSeat"
                        class="postARide-inputBox"
                        id="postARide-inputBox-pricePerSeat"
                        value="<?php echo htmlspecialchars($_POST['pAR-pricePerSeat'] ?? ''); ?>"
                        required
                    >
                    <!-- Form Error Message -->
                    <?php if($valid_newRide == false && !empty($newRide_errorMessage_pricePerSeat)): ?>
                        <div class="formValidation-errorBox">
                            <p>
                                <?php echo $newRide_errorMessage_pricePerSeat; ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </label>
            </div>

            <!-- Highway Toll Fee -->
            <div class="postARide-sectionRows">
                <label for="pAR-pricePerSeat" class="postARide-sectionRows-subsection">
                    <span class="postARide-inputLabel">Total Highway Toll Fee (RM)</span>
                    <input 
                        type="number"
                        step="0.01"
                        min="0" max="100"
                        name="pAR-highwayTollFee"
                        class="postARide-inputBox"
                        id="postARide-inputBox-highwayTollFee"
                        value="<?php echo htmlspecialchars($_POST['pAR-highwayTollFee'] ?? ''); ?>"
                        required
                    >
                    <!-- Form Error Message -->
                    <?php if($valid_newRide == false && !empty($newRide_errorMessage_highwayTollFee)): ?>
                        <div class="formValidation-errorBox">
                            <p>
                                <?php echo $newRide_errorMessage_highwayTollFee; ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </label>
            </div>
            
            <div class="postARide-sectionRows">
                <!-- Pickup Date -->
                <label for="pAR-pickupDate" class="postARide-sectionRows-subsection">
                    <span class="postARide-inputLabel">Pickup Date</span>
                    <input 
                        type="date"
                        name="pAR-pickupDate"
                        class="postARide-inputBox"
                        id="postARide-inputBox-date"
                        value="<?php echo htmlspecialchars($_POST['pAR-pickupDate'] ?? ''); ?>"
                        required
                    >
                </label>
                <!-- Pickup Time -->
                <label for="pAR-pickupTime" class="postARide-sectionRows-subsection">
                    <span class="postARide-inputLabel">Pickup Time</span>
                    <input 
                        type="time"
                        name="pAR-pickupTime"
                        class="postARide-inputBox"
                        id="postARide-inputBox-time"
                        value="<?php echo htmlspecialchars($_POST['pAR-pickupTime'] ?? ''); ?>"
                        required
                    >
                </label>
            </div>

            <!-- Form Error Message -->
            <?php if($valid_newRide == false && !empty($newRide_errorMessage_dateTime)): ?>
                <div class="postARide-dateTime-errorbox">
                    <div class="formValidation-errorBox">
                        <p>
                            <?php echo $newRide_errorMessage_dateTime; ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="postARide-sectionRows">
                <!-- Vehicle (Auto-Filled, Read-only) -->
                <label for="pAR-pickupVehicle" class="postARide-sectionRows-subsection">
                    <span class="postARide-inputLabel">Vehicle Plate</span>
                    <input 
                        type="text"
                        name="pAR-pickupVehicle"
                        class="postARide-inputBox"
                        id="postARide-inputBox-vehicle"
                        value="<?php echo isset($dataDriver_carInfo[0]['cars_plate_number']) ? $dataDriver_carInfo[0]['cars_plate_number'] : ''; ?>"
                        readonly
                    >
                    <!-- Form Error Message -->
                    <?php if($valid_newRide == false && !empty($newRide_errorMessage_carPlate)): ?>
                        <div class="formValidation-errorBox">
                            <p>
                                <?php echo $newRide_errorMessage_carPlate; ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </label>
                <!-- Available Seats (Dropdown) -->
                <label for="pAR-pickupAvailableSeats" class="postARide-sectionRows-subsection" id="postARide-sectionRows-subsection-availableSeats">
                    <span class="postARide-inputLabel">Available Seats</span>
                    <select
                        type="dropdown"
                        name="pAR-pickupAvailableSeats"
                        class="postARide-inputBox"
                        id="postARide-inputBox-availableSeats"
                        required
                    >
                        <?php
                            if (isset($dataDriver_carInfo[0]['cars_max_p']) && trim((string)$dataDriver_carInfo[0]['cars_max_p']) !== ''){
                                $maxPassengers = (int)$dataDriver_carInfo[0]['cars_max_p'];
                                if ($maxPassengers > 0) {
                                    for ($i = $maxPassengers; $i > 0; $i--){
                                        echo "<option>$i</option>";
                                    }
                                } else {
                                    echo "<option>0</option>";
                                }
                            }else{
                                echo "<option>0</option>";
                            }
                        ?>
                        
                    </select>
                </label>
            </div>
            <div class="postARide_sectionPostButton">
                <button type="submit" name="pAR-btn-postRide" class="pAR-button-postRide">
                    Post Ride
                </button>
            </div>
        </div>



        




    </form>


</main>
    

</body>
</html>