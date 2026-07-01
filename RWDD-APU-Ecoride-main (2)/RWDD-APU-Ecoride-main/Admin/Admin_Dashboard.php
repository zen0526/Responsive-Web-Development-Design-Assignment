<?php 
ob_start();
include 'Ecoride_data.php'; 

// Total Users (Passengers + Drivers)
$user_count_query = "SELECT (SELECT COUNT(*) FROM passengers) + (SELECT COUNT(*) FROM drivers) AS total_users";

$user_count_result = mysqli_fetch_assoc(mysqli_query($conn, $user_count_query));

$total_users = $user_count_result['total_users'];

// Active Rides
$active_rides_query = "SELECT COUNT(*) AS active_rides FROM rides WHERE rides_status IN ('Upcoming', 'Ongoing')";

$active_rides_result = mysqli_fetch_assoc(mysqli_query($conn, $active_rides_query));

$active_rides = $active_rides_result['active_rides'];

// Pending Bookings
$pending_bookings_query = "SELECT COUNT(*) AS pending FROM bookings WHERE booking_status = 'Pending'";

$pending_bookings_result = mysqli_fetch_assoc(mysqli_query($conn, $pending_bookings_query));

$pending_bookings = $pending_bookings_result['pending'];

// Cancelled Bookings
$cancelled_bookings_query = "SELECT COUNT(*) AS cancelled FROM bookings WHERE booking_status = 'Cancelled'";

$cancelled_bookings_result = mysqli_fetch_assoc(mysqli_query($conn, $cancelled_bookings_query));

$cancelled_bookings = $cancelled_bookings_result['cancelled'];

// Recent Rides
$recent_rides_sql = "SELECT r.rides_id, d.drivers_name, r.rides_date, r.rides_time, r.rides_price_perseat, r.rides_status 
                     FROM rides r 
                     LEFT JOIN drivers d ON r.drivers_id = d.drivers_id 
                     ORDER BY r.rides_id DESC LIMIT 2";

$recent_rides_result = mysqli_query($conn, $recent_rides_sql);

// Latest Users
$latest_users_sql = "
    SELECT * FROM (
        SELECT passengers_id AS id, passengers_name AS name, passengers_email AS email, passengers_status AS status, 'Passenger' AS role FROM passengers
        UNION ALL
        SELECT drivers_id AS id, drivers_name AS name, drivers_email AS email, drivers_status AS status, 'Driver' AS role FROM drivers
    ) AS combined_users 
    ORDER BY id DESC LIMIT 2
";

$latest_users_result = mysqli_query($conn, $latest_users_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

<div class="dashboard-container">
    <div class="sidebar-overlay" id="overlay"></div>
    <?php include 'sidebar.php'; ?>

    <main class="main-content">

        <div class="page-header">
            <div style="display: flex; align-items: center;">
                <button id="menu-toggle" class="mobile-menu-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" height="28px" viewBox="0 -960 960 960" width="28px" fill="currentColor"><path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z"/></svg>
                </button>
            <h1 class="page-title">Admin Dashboard</h1>
            </div>

            <a href="logout.php" class="logout-btn" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
        </div>

        <div class="stat-cards">
            <div class="card">
                <div class="card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" height="32px" viewBox="0 -960 960 960" width="32px" fill="currentColor"><path d="M0-240v-63q0-43 44-70t116-27q13 0 25 .5t23 2.5q-14 21-21 44t-7 48v65H0Zm240 0v-65q0-32 17.5-58.5T307-410q32-20 76.5-30t96.5-10q53 0 97.5 10t76.5 30q32 20 49 46.5t17 58.5v65H240Zm540 0v-65q0-26-6.5-49T754-397q11-2 22.5-2.5t23.5-.5q72 0 116 26.5t44 70.5v63H780Zm-455-80h311q-10-20-55.5-35T480-370q-55 0-100.5 15T325-320ZM160-440q-33 0-56.5-23.5T80-520q0-34 23.5-57t56.5-23q34 0 57 23t23 57q0 33-23 56.5T160-440Zm640 0q-33 0-56.5-23.5T720-520q0-34 23.5-57t56.5-23q34 0 57 23t23 57q0 33-23 56.5T800-440Zm-320-40q-50 0-85-35t-35-85q0-51 35-85.5t85-34.5q51 0 85.5 34.5T600-600q0 50-34.5 85T480-480Zm0-80q17 0 28.5-11.5T520-600q0-17-11.5-28.5T480-640q-17 0-28.5 11.5T440-600q0 17 11.5 28.5T480-560Zm1 240Zm-1-280Z"/></svg>
                </div>
                <div class="card-text">
                    <h3>Total Users</h3>
                    <p><?php echo $total_users; ?></p>
                </div>
            </div>

            <div class="card">
                <div class="card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" height="32px" viewBox="0 -960 960 960" width="32px" fill="currentColor"><path d="M240-200v40q0 17-11.5 28.5T200-120h-40q-17 0-28.5-11.5T120-160v-320l84-240q6-18 21.5-29t34.5-11h100v-80h240v80h100q19 0 34.5 11t21.5 29l84 240v320q0 17-11.5 28.5T800-120h-40q-17 0-28.5-11.5T720-160v-40H240Zm-8-360h496l-42-120H274l-42 120Zm-32 80v200-200Zm100 160q25 0 42.5-17.5T360-380q0-25-17.5-42.5T300-440q-25 0-42.5 17.5T240-380q0 25 17.5 42.5T300-320Zm360 0q25 0 42.5-17.5T720-380q0-25-17.5-42.5T660-440q-25 0-42.5 17.5T600-380q0 25 17.5 42.5T660-320Zm-460 40h560v-200H200v200Z"/></svg>
                </div>
                <div class="card-text">
                    <h3>Upcoming Rides</h3>
                    <p><?php echo $active_rides; ?></p>
                </div>
            </div>

            <div class="card">
                <div class="card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" height="32px" viewBox="0 -960 960 960" width="32px" fill="currentColor"><path d="M593-567q47-47 47-113v-120H320v120q0 66 47 113t113 47q66 0 113-47ZM160-80v-80h80v-120q0-61 28.5-114.5T348-480q-51-32-79.5-85.5T240-680v-120h-80v-80h640v80h-80v120q0 61-28.5 114.5T612-480q51 32 79.5 85.5T720-280v120h80v80H160Z"/></svg>
                </div>
                <div class="card-text">
                    <h3>Pending Bookings</h3>
                    <p><?php echo $pending_bookings; ?></p>
                </div>
            </div>

            <div class="card">
                <div class="card-icon red">
                    <svg xmlns="http://www.w3.org/2000/svg" height="32px" viewBox="0 -960 960 960" width="32px" fill="currentColor"><path d="M819-28 652-195h114v35q0 17-11.5 28.5T726-120h-46q-17 0-28.5-11.5T640-160v-40H320v40q0 17-11.5 28.5T280-120h-40q-17 0-28.5-11.5T200-160v-82q-18-20-29-44.5T160-340v-347L27-820l57-57L876-85l-57 57ZM320-280h247L367-480H240v120q0 33 23.5 56.5T320-280Zm469-6-69-69v-125H595l-80-80h205v-120H395l-80-80h391q-15-17-64.5-28.5T482-800q-71 0-115.5 6T296-779l-61-61q39-20 99.5-30T480-880q172 0 246 37t74 123v380q0 14-3 27.5t-8 26.5Zm-406.5-51.5Q400-355 400-380t-17.5-42.5Q365-440 340-440t-42.5 17.5Q280-405 280-380t17.5 42.5Q315-320 340-320t42.5-17.5ZM240-560h47l-47-47v47Zm75-200h391-391Zm52 280Zm228 0Z"/></svg>
                </div>
                <div class="card-text">
                    <h3>Cancelled Bookings</h3>
                    <p><?php echo $cancelled_bookings; ?></p>
                </div>
            </div>
        </div>

        <section class="data-section" style="margin-bottom: 30px;">
            <div class="section-header">
                <h2>Recent Rides</h2>
                <a href="Admin_Rides.php" class="view-all">View All</a>
            </div>
            <div class="table-responsive">
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>Rides ID</th>
                            <th>Driver</th>
                            <th>Date/Time</th>
                            <th>Price (RM)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($recent_rides_result && mysqli_num_rows($recent_rides_result) > 0) {
                            while($row = mysqli_fetch_assoc($recent_rides_result)) { 
                                $statusClass = 'completed-status';
                                if ($row['rides_status'] == 'Upcoming') $statusClass = 'upcoming-status';
                                elseif ($row['rides_status'] == 'Ongoing') $statusClass = 'ongoing-status';
                                elseif ($row['rides_status'] == 'Cancelled') $statusClass = 'cancelled-status';
                        ?>
                        <tr>
                            <td><strong style="color: #64748b;">#<?php echo $row['rides_id']; ?></strong></td>
                            <td><strong style="color: #1e293b;"><?php echo $row['drivers_name']; ?></strong></td>
                            <td>
                                <?php echo $row['rides_date']; ?> <br>
                                <span style="color:#94a3b8; font-size:12px;"><?php echo date('h:i A', strtotime($row['rides_time'])); ?></span>
                            </td>
                            <td><strong style="color: #1a5d4a;">RM <?php echo number_format($row['rides_price_perseat'], 2); ?></strong></td>
                            <td><span class="badge <?php echo $statusClass; ?>" style="background: #f1f5f9; color: #64748b; padding: 6px 12px; border-radius: 8px; font-weight: 700; font-size: 12px;"><?php echo $row['rides_status']; ?></span></td>
                        </tr>
                        <?php } } else { echo "<tr><td colspan='5' style='text-align:center;'>No recent rides found.</td></tr>"; } ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="data-section">
            <div class="section-header">
                <h2>Latest Users</h2>
                <a href="Admin_Users.php" class="view-all">View All</a>
            </div>
            <div class="table-responsive">
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User Details</th>
                            <th>Email</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($latest_users_result && mysqli_num_rows($latest_users_result) > 0) {
                            while($row = mysqli_fetch_assoc($latest_users_result)) { 
                        ?>
                        <tr>
                            <td><strong style="color: #64748b;">#<?php echo $row['id']; ?></strong></td>
                            <td>
                                <div style="font-weight: 600; color: #1e293b;"><?php echo $row['name']; ?></div>
                                <div style="font-size: 11px; color: #94a3b8; font-weight: 700; text-transform: uppercase;">
                                    <?php echo $row['role']; ?>
                                </div>
                            </td>
                            <td><?php echo $row['email']; ?></td>
                            <td>
                                <span class="badge" style="
                                    background: <?php echo ($row['status'] == 'Active') ? '#ecfdf5' : '#fef2f2'; ?>; 
                                    color: <?php echo ($row['status'] == 'Active') ? '#059669' : '#dc2626'; ?>;
                                    padding: 6px 12px; border-radius: 8px; font-weight: 700; font-size: 12px;">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php } } else { echo "<tr><td colspan='4' style='text-align:center;'>No latest users found.</td></tr>"; } ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</div>

<script src="sidebar.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>