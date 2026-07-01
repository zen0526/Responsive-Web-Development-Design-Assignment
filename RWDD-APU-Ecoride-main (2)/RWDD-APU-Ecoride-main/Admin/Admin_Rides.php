<?php 
ob_start();
include 'Ecoride_data.php'; 

// search
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'ALL';

// rides & drivers
$sql = "SELECT r.*, d.drivers_name 
        FROM rides r 
        LEFT JOIN drivers d ON r.drivers_id = d.drivers_id 
        WHERE 1=1";

if ($search != '') {
    $sql .= " AND (d.drivers_name LIKE '%$search%' OR r.rides_pickup_location LIKE '%$search%' OR r.rides_destination LIKE '%$search%')";
}

// find completed
if ($status_filter != 'ALL') {
    $db_status = ($status_filter == 'Ride Completed') ? 'Completed' : $status_filter;
    $sql .= " AND r.rides_status = '$db_status'";
}

// date & time desc
$sql .= " ORDER BY r.rides_date DESC, r.rides_time DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Data Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rides Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="rides.css">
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
            <h1 class="page-title">Rides</h1>
            </div>

            <a href="logout.php" class="logout-btn" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
        </div>

        <div class="filter-section">
            <form action="Admin_Rides.php" method="GET" class="filter-controls">
                <div class="search-wrapper">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by Driver or Location...">
                </div>
                
                <button type="submit" class="filter-btn">Filter</button>
            </form>

            <div class="status-tabs">
                <a href="Admin_Rides.php?status=ALL&search=<?php echo $search; ?>" class="tab-btn <?php echo ($status_filter == 'ALL') ? 'active' : ''; ?>">ALL</a>
                <a href="Admin_Rides.php?status=Upcoming&search=<?php echo $search; ?>" class="tab-btn <?php echo ($status_filter == 'Upcoming') ? 'active' : ''; ?>">Upcoming</a>
                <a href="Admin_Rides.php?status=Ongoing&search=<?php echo $search; ?>" class="tab-btn <?php echo ($status_filter == 'Ongoing') ? 'active' : ''; ?>">Ongoing</a>
                <a href="Admin_Rides.php?status=Completed&search=<?php echo $search; ?>" class="tab-btn <?php echo ($status_filter == 'Completed' || $status_filter == 'Ride Completed') ? 'active' : ''; ?>">Ride Completed</a>
                <a href="Admin_Rides.php?status=Cancelled&search=<?php echo $search; ?>" class="tab-btn <?php echo ($status_filter == 'Cancelled') ? 'active' : ''; ?>">Cancelled</a>
            </div>
        </div>

        <section class="data-section">
            <div class="table-responsive">
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>Rides ID</th>
                            <th>Driver</th>
                            <th>Location</th>
                            <th>Date/Time</th>
                            <th>Price (RM)</th>
                            <th>Available Seats</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($result && mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) { 
                                $statusClass = '';
                                if ($row['rides_status'] == 'Upcoming') $statusClass = 'upcoming-status';
                                elseif ($row['rides_status'] == 'Ongoing') $statusClass = 'ongoing-status';
                                elseif ($row['rides_status'] == 'Completed') $statusClass = 'completed-status';
                                elseif ($row['rides_status'] == 'Cancelled') $statusClass = 'cancelled-status';
                        ?>
                        <tr>
                            <td>#<?php echo $row['rides_id']; ?></td>
                            <td>
                                <strong><?php echo $row['drivers_name'] ? $row['drivers_name'] : 'Unknown Driver'; ?></strong>
                            </td>
                            <td>
                                <?php echo $row['rides_pickup_location']; ?> <br>
                                <span style="color:#94a3b8; font-size:12px;">→ <?php echo $row['rides_destination']; ?></span>
                            </td>
                            <td>
                                <?php echo $row['rides_date']; ?> <br>
                                <span style="color:#94a3b8; font-size:12px;"><?php echo date('h:i A', strtotime($row['rides_time'])); ?></span>
                            </td>
                            <td>
                                <strong style="color: #1a5d4a;">RM <?php echo number_format($row['rides_price_perseat'], 2); ?></strong>
                            </td>
                            <td>
                                <?php echo $row['rides_available_seats']; ?> Seats
                            </td>
                            <td>
                                <span class="badge <?php echo $statusClass; ?>">
                                    <?php echo $row['rides_status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center; padding: 40px; color: #94a3b8;'>No matching rides found.</td></tr>";
                        }
                        ?>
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