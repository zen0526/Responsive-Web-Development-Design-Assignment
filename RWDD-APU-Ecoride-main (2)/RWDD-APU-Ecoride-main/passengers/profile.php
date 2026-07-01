<?php
    session_start();
    if(!isset($_SESSION['passengers_id'])) {
        header ("Location: ../login/passenger_login.php");
        exit();
    }

    include "conn.php";
    $passenger_id = $_SESSION['passengers_id'];

    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_info'])) {
        $new_name = trim($_POST['fullname']);
        $new_email = trim($_POST['email']);
        $new_phone = trim($_POST['phone']);
        $errors = [];
        
        if (!preg_match("/^[a-zA-Z\s]+$/", $new_name)) {
            $errors[] = "Name can only contain letters and spaces.";
        }

        if(!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address.";
        }

        if(!preg_match("/^[0-9\-]+$/", $new_phone)) {
            $errors[] = "Phone number can only contain numbers and dashes.";
        }

        if(empty($errors)){
            $new_name = mysqli_real_escape_string($dbConn, $new_name);
            $new_email = mysqli_real_escape_string($dbConn, $new_email);
            $new_phone = mysqli_real_escape_string($dbConn, $new_phone);

            $update_sql = "UPDATE passengers
            SET passengers_name = '$new_name',
            passengers_email = '$new_email',
            passengers_phonenumber = '$new_phone'
            WHERE passengers_id = '$passenger_id'";
    
            if(mysqli_query($dbConn, $update_sql)) {
                $_SESSION['passengers_name'] = $new_name;
                echo "<script>alert('Profile updated successfully!');</script>";
            } else {
                echo "<script>alert('Error updating profile.');</script>";
            }

        } else {
            $error_string = implode("\\n", $errors);
            echo "<script>alert('Validation Failed.');</script>";
        }

    }

    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_password'])) {
        $current_password = mysqli_real_escape_string($dbConn, $_POST['current_password']);
        $new_password = mysqli_real_escape_string($dbConn, $_POST['new_password']);
        $confirm_password = mysqli_real_escape_string($dbConn, $_POST['confirm_password']);

        $password_query = "SELECT passengers_password FROM passengers WHERE passengers_id = '$passenger_id'";
        $password_result = mysqli_query($dbConn, $password_query);
        $password_row = mysqli_fetch_array($password_result);
        $db_password = $password_row['passengers_password'];

        if($current_password !== $db_password) {
            echo "<script>alert('Your current password is incorrect');</script>";
        } else if ($new_password !== $confirm_password){
            echo "<script>alert('Your new passwords do not match');</script>";
        } else {
            $update_password_sql = "UPDATE passengers SET passengers_password = '$new_password' WHERE passengers_id = '$passenger_id'";

            if(mysqli_query($dbConn, $update_password_sql)) {
                echo "<script>alert('Your password has been updated');</script>";
                exit();
            } else {
                echo "<script>alert('Could not update password');</script>";
            }
        }
    }

    $query = "SELECT * FROM passengers WHERE passengers_id = '$passenger_id'";
    $result = mysqli_query($dbConn, $query);
    $user_data = mysqli_fetch_array($result);

    $nameparts = explode(' ', $user_data['passengers_name']);
    $profilename = strtoupper(substr($nameparts[0], 0, 1));

    if(isset($nameparts[1])){
        $profilename .= strtoupper(substr($nameparts[1], 0, 1));
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="profile.css">
    <link rel="stylesheet" href="font.css">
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

    <div class="everything">
        <h1>My Profile</h1>

        <div class="main-container">
            <div class="profile-and-buttons">
                <div class="profile">
                    <div class="big-profile-pic"><?php echo $profilename; ?></div>
            
                    <div class="name"><?php echo $user_data['passengers_name']?></div>
            
                    <div class="email"><?php echo $user_data['passengers_email']?></div>
                </div>

                <div class="buttons">
                    <div class="info"><button id="info-button" class="active-button">👤 Personal Info</button></div>
                    <div class="security"><button id="security-button">🔒 Security</button></div>
                </div>

                <a href="logout.php" class="logout-button">Log out</a>
            </div>

            <div class="main-section">
                <div id="info-content">
                    <div class="header">
                        <h3>Personal information</h3>
                        <p>Update your personal details here</p>
                    </div>

                    <hr>

                    <div class="content">
                        <form action="profile.php" method="post">
                            <div class="input">
                                <label>Full Name</label>
                                <input type="text" name="fullname" value="<?php echo htmlspecialchars($user_data['passengers_name'])?>" required pattern="[A-Za-z\s]{3,50}" title="Name must contain only letters and be at least 3 characters long.">                        
                            </div>
                            <div class="input">
                                <label>Email Address</label>
                                <input type="email" name="email" value="<?php echo htmlspecialchars($user_data['passengers_email'])?>" required>                        
                            </div>
                            <div class="input">
                                <label>Phone Number</label>
                                <input type="tel" name="phone" value="<?php echo htmlspecialchars($user_data['passengers_phonenumber'])?>" required>                        
                            </div>

                            <button type="submit" name="update_info">Save Changes</button>
                        </form>
                    </div>                    
                </div>

                <div id="security-content" class="hidden">
                    <div class="header">
                        <h3>Security Settings</h3>
                        <p>Manage your account password</p>
                    </div>

                    <hr>

                    <div class="content">
                        <form action="profile.php" method="post">
                            <div class="input">
                                <label>Current Password</label>
                                <input type="password" name="current_password" required>                        
                            </div>
                            <div class="input">
                                <label>New Password</label>
                                <input type="password" name="new_password" required minlength="8">                        
                            </div>
                            <div class="input">
                                <label>Confirm New Password</label>
                                <input type="password" name="confirm_password" required minlength="8">                        
                            </div>

                            <button type="submit" name="update_password">Save Changes</button>
                        </form>
                    </div>                      
                </div>
            </div>        
        </div>        
    </div>

    <script src="profile.js"></script>

</body>
</html>