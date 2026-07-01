<?php 
ob_start();
include 'Ecoride_data.php'; 

// status
if (isset($_GET['toggle_id']) && isset($_GET['role']) && isset($_GET['current'])) {
    $id = mysqli_real_escape_string($conn, $_GET['toggle_id']);
    $role = $_GET['role'];
    $new_status = ($_GET['current'] == 'Active') ? 'Banned' : 'Active';

    if ($role == 'Passenger') {
        $update_sql = "UPDATE `passengers` SET `passengers_status` = '$new_status' WHERE `passengers_id` = '$id'";
    } else {
        $update_sql = "UPDATE `drivers` SET `drivers_status` = '$new_status' WHERE `drivers_id` = '$id'";
    }
    
    mysqli_query($conn, $update_sql);
    header("Location: Admin_Users.php");
    exit();
}

// search
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$role_filter = isset($_GET['role']) ? $_GET['role'] : 'all';

$status_filter = isset($_GET['status']) ? $_GET['status'] : 'ALL';

$sql = "
    SELECT passengers_id AS id, passengers_name AS name, passengers_email AS email, 
           passengers_phonenumber AS phone, passengers_status AS status, 'Passenger' AS role 
    FROM passengers
    UNION ALL
    SELECT drivers_id AS id, drivers_name AS name, drivers_email AS email, 
           drivers_phonenumber AS phone, drivers_status AS status, 'Driver' AS role 
    FROM drivers
";

$final_sql = "SELECT * FROM ($sql) AS combined_users WHERE 1=1";

if ($search != '') {
    $final_sql .= " AND (name LIKE '%$search%' OR email LIKE '%$search%')";
}
if ($role_filter != 'all') {
    $final_sql .= " AND role = '$role_filter'";
}
if ($status_filter != 'ALL') {
    $final_sql .= " AND status = '$status_filter'";
}

$result = mysqli_query($conn, $final_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="users.css">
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
            <h1 class="page-title">Users</h1>
            </div>

            <a href="logout.php" class="logout-btn" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
        </div>

        <div class="filter-section">
            <form action="Admin_Users.php" method="GET" class="filter-controls">
                <div class="search-wrapper">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search users by name or email...">
                </div>
                
                <select name="role" class="filter-select">
                    <option value="all" <?php echo ($role_filter == 'all') ? 'selected' : ''; ?>>Passenger/Driver</option>
                    <option value="Passenger" <?php echo ($role_filter == 'Passenger') ? 'selected' : ''; ?>>Passenger</option>
                    <option value="Driver" <?php echo ($role_filter == 'Driver') ? 'selected' : ''; ?>>Driver</option>
                </select>

                <button type="submit" class="filter-btn">Filter</button>
            </form>

            <div class="status-tabs">
                <a href="Admin_Users.php?status=ALL&role=<?php echo $role_filter; ?>&search=<?php echo $search; ?>" class="tab-btn <?php echo ($status_filter == 'ALL') ? 'active' : ''; ?>">ALL</a>
                <a href="Admin_Users.php?status=Active&role=<?php echo $role_filter; ?>&search=<?php echo $search; ?>" class="tab-btn <?php echo ($status_filter == 'Active') ? 'active' : ''; ?>">Active</a>
                <a href="Admin_Users.php?status=Banned&role=<?php echo $role_filter; ?>&search=<?php echo $search; ?>" class="tab-btn <?php echo ($status_filter == 'Banned') ? 'active' : ''; ?>">Banned</a>
            </div>
        </div>

        <section class="data-section">
            <div class="table-responsive">
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Status</th>
                            <th>Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if ($result && mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) { 
                                $isActive = ($row['status'] == 'Active');
                                $confirmMessage = $isActive ? "Are you sure you want to BAN this user?" : "Are you sure you want to UNBAN this user?";
                        ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td>
                                <div style="font-weight: 600; color: #1e293b;"><?php echo $row['name']; ?></div>
                                <div style="font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <?php echo $row['role']; ?>
                                </div>
                            </td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['phone']; ?></td>
                            <td>
                                <span class="badge <?php echo $isActive ? 'active-status' : 'banned-status'; ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="Admin_Users.php?toggle_id=<?php echo $row['id']; ?>&role=<?php echo $row['role']; ?>&current=<?php echo $row['status']; ?>" 
                                   class="edit-link <?php echo $isActive ? 'btn-ban' : 'btn-unban'; ?>"
                                   onclick="return confirm('<?php echo $confirmMessage; ?>');">
                                    <?php echo $isActive ? 'Ban User' : 'Unban User'; ?>
                                </a>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center; padding: 20px;'>No users found.</td></tr>";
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