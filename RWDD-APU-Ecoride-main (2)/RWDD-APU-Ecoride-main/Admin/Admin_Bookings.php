<?php 
ob_start();
include 'Ecoride_data.php'; 

// reviews data
$reviews_sql = "SELECT rev.*, p.passengers_name 
                FROM reviews rev 
                JOIN passengers p ON rev.passengers_id = p.passengers_id";

$reviews_result = mysqli_query($conn, $reviews_sql);

$all_reviews = [];
if ($reviews_result) {
    while($rev = mysqli_fetch_assoc($reviews_result)){
        $all_reviews[$rev['rides_id']][] = $rev;
    }
}

// bookings data
$bookings_sql = "SELECT b.*, p.passengers_name 
                 FROM bookings b 
                 JOIN passengers p ON b.passengers_id = p.passengers_id";

$bookings_result = mysqli_query($conn, $bookings_sql);

$all_bookings = [];
if ($bookings_result) {
    while($b = mysqli_fetch_assoc($bookings_result)){
        $all_bookings[$b['rides_id']][] = $b;
    }
}

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$status_filter = isset($_GET['status']) ? $_GET['status'] : 'ALL';

$sql = "SELECT DISTINCT r.rides_id, d.drivers_name, r.rides_pickup_location, r.rides_destination, r.rides_date, r.rides_time 
        FROM rides r
        JOIN drivers d ON r.drivers_id = d.drivers_id
        JOIN bookings b ON r.rides_id = b.rides_id
        WHERE 1=1";

if ($search != '') {
    $sql .= " AND (d.drivers_name LIKE '%$search%' OR r.rides_pickup_location LIKE '%$search%' OR r.rides_destination LIKE '%$search%')";
}
if ($status_filter != 'ALL') {
    $sql .= " AND b.booking_status = '$status_filter'";
}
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
    <title>Bookings Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="bookings.css">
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
            <h1 class="page-title">Bookings</h1>
            </div>

            <a href="logout.php" class="logout-btn" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
        </div>

        <div class="filter-section">
            <form action="Admin_Bookings.php" method="GET" class="filter-controls">
                <div class="search-wrapper">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by Driver or Location...">
                </div>
                <button type="submit" class="filter-btn">Filter</button>
            </form>

            <div class="status-tabs">
                <a href="Admin_Bookings.php?status=ALL" class="tab-btn <?php echo ($status_filter == 'ALL') ? 'active' : ''; ?>">ALL</a>
                <a href="Admin_Bookings.php?status=Pending" class="tab-btn <?php echo ($status_filter == 'Pending') ? 'active' : ''; ?>">Pending</a>
                <a href="Admin_Bookings.php?status=Accepted" class="tab-btn <?php echo ($status_filter == 'Accepted') ? 'active' : ''; ?>">Accepted</a>
                <a href="Admin_Bookings.php?status=Rejected" class="tab-btn <?php echo ($status_filter == 'Rejected') ? 'active' : ''; ?>">Rejected</a>
                <a href="Admin_Bookings.php?status=Cancelled" class="tab-btn <?php echo ($status_filter == 'Cancelled') ? 'active' : ''; ?>">Cancelled</a>
            </div>
        </div>

        <section class="data-section">
            <div class="table-responsive">
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>Driver</th>
                            <th>Location</th>
                            <th>Date/Time</th>
                            <th>Rides ID</th>
                            <th>Booking Details</th>
                            <th>Booking Status</th>
                            <th>Reviews</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($result && mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) { 
                                $ride_id = $row['rides_id'];
                                
                                $ride_bookings = isset($all_bookings[$ride_id]) ? $all_bookings[$ride_id] : [];
                                $ride_reviews = isset($all_reviews[$ride_id]) ? $all_reviews[$ride_id] : [];
                                
                                $bookings_json = htmlspecialchars(json_encode($ride_bookings), ENT_QUOTES, 'UTF-8');
                                $reviews_json = htmlspecialchars(json_encode($ride_reviews), ENT_QUOTES, 'UTF-8');
                                
                                $status_counts = [];
                                foreach($ride_bookings as $b) {
                                    $st = $b['booking_status'];
                                    $status_counts[$st] = isset($status_counts[$st]) ? $status_counts[$st] + 1 : 1;
                                }
                        ?>
                        <tr>
                            <td><strong><?php echo $row['drivers_name']; ?></strong></td>
                            
                            <td>
                                <?php echo $row['rides_pickup_location']; ?> <br>
                                <span style="color:#94a3b8; font-size:12px;">→ <?php echo $row['rides_destination']; ?></span>
                            </td>
                            
                            <td>
                                <?php echo $row['rides_date']; ?> <br>
                                <span style="color:#94a3b8; font-size:12px;"><?php echo date('h:i A', strtotime($row['rides_time'])); ?></span>
                            </td>

                            <td><strong style="color: #64748b;">#<?php echo $row['rides_id']; ?></strong></td>
                            
                            <td>
                                <button class="review-trigger-btn" style="color: #059669; background: #ecfdf5; border-color: #d1fae5;" 
                                        onclick='openPassengerModal(this)' data-bookings='<?php echo $bookings_json; ?>'>
                                    View <?php echo count($ride_bookings); ?> Passengers
                                </button>
                            </td>

                            <td>
                                <?php 
                                foreach($status_counts as $status_name => $count) {
                                    $badgeClass = 'cancelled-status';
                                    if($status_name == 'Accepted') $badgeClass = 'accepted-status';
                                    if($status_name == 'Pending') $badgeClass = 'pending-status';
                                    if($status_name == 'Rejected') $badgeClass = 'rejected-status';
                                    
                                    echo "<div style='margin-bottom: 4px;'><span class='badge {$badgeClass}'>{$count} {$status_name}</span></div>";
                                }
                                ?>
                            </td>
                            
                            <td>
                                <button class="review-trigger-btn" onclick='openReviewModal(this)' data-reviews='<?php echo $reviews_json; ?>'>
                                    View Reviews
                                </button>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center; padding: 40px; color: #94a3b8;'>No matching bookings found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

<div id="passengerModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Booking Details</h2>
            <span class="close-btn" onclick="closePassengerModal()">&times;</span>
        </div>
        <div class="modal-body" id="modalPassengerContent">
            </div>
    </div>
</div>

<div id="reviewModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Ride Reviews</h2>
            <span class="close-btn" onclick="closeReviewModal()">&times;</span>
        </div>
        <div class="modal-body" id="modalReviewContent">
            </div>
    </div>
</div>

<script src="Booking_Details.js"></script>
<script src="review.js"></script>
<script src="sidebar.js"></script>

</body>
</html>
<?php ob_end_flush(); ?>