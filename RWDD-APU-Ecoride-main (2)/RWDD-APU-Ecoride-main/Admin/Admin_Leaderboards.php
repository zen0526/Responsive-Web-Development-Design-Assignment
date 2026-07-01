<?php
ob_start();
include 'Ecoride_data.php'; 

$sql_trips = "SELECT d.drivers_name, COUNT(DISTINCT r.rides_id) AS total_completed
        FROM rides r
        JOIN drivers d ON r.drivers_id = d.drivers_id
        WHERE LOWER(r.rides_status) = 'completed'
        GROUP BY d.drivers_id, d.drivers_name
        ORDER BY total_completed DESC";

$result_trips = mysqli_query($conn, $sql_trips);
if(!$result_trips){ die("SQL Error: " . mysqli_error($conn)); }

$sql_passengers = "SELECT d.drivers_name, SUM(b.bookings_seats_booked) AS total_passengers
         FROM bookings b
         JOIN rides r ON b.rides_id = r.rides_id
         JOIN drivers d ON r.drivers_id = d.drivers_id
         WHERE LOWER(r.rides_status) = 'completed'
         AND LOWER(b.booking_status) = 'accepted'
         GROUP BY d.drivers_id, d.drivers_name
         ORDER BY total_passengers DESC";

$result_passengers = mysqli_query($conn, $sql_passengers);
if(!$result_passengers){ die("SQL Error: " . mysqli_error($conn)); }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="style.css"> 
    
    <style>
        .leaderboard-section {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            max-width: 800px;
            margin: 0 auto;
        }

        .status-tabs { 
            display: flex; gap: 25px; border-bottom: 2px solid #f1f5f9; margin-bottom: 30px; justify-content: center;
        }
        .tab-btn {
            padding: 12px 15px; border: none; background: transparent; color: #94a3b8; font-weight: 600;
            font-size: 15px; cursor: pointer; position: relative; transition: 0.3s; outline: none;
        }

        .tab-btn.active { 
            color: #1a5d4a; 
        }

        .tab-btn.active::after {
            content: ''; position: absolute; bottom: -2px; left: 0; width: 100%; height: 2px; background: #1a5d4a;
        }

        .lb-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 25px;
            margin-bottom: 12px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            transition: 0.3s;
        }

        .lb-row:hover { 
            transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.05); 
        }

        .top1 { 
            background: #fffbeb; border-color: #fde68a; 
        }

        .top2 { 
            background: #f1f5f9; border-color: #e2e8f0; 
        }

        .top3 { 
            background: #fff5f5; border-color: #fed7d7; 
        }

        .lb-rank { 
            font-size: 18px; font-weight: 700; width: 90px; color: #475569; 
        }

        .lb-name { 
            flex: 1; font-size: 16px; font-weight: 600; color: #1e293b; 
        }
        
        .lb-score {
            background: #ecfdf5;
            color: #059669;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
        }

        @media(max-width:768px){
            .leaderboard-section { padding: 20px 15px; }
            .lb-row { padding: 15px; }
            .lb-rank { width: 70px; font-size: 16px; }
        }

    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="sidebar-overlay" id="overlay"></div>
    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <div class="page-header" style="display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center;">
                <button id="menu-toggle" class="mobile-menu-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" height="28px" viewBox="0 -960 960 960" width="28px" fill="currentColor"><path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z"/></svg>
                </button>
                <h1 class="page-title" style="margin: 0;">Leaderboard</h1>
            </div>
            
            <a href="logout.php" class="logout-btn" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
        </div>

        <section class="leaderboard-section">
            
            <div style="text-align: center; margin-bottom: 20px;">
                <h2 style="color: #1a5d4a; font-size: 22px;">🏆 Top Drivers</h2>
                <p style="color: #64748b; font-size: 14px; margin-top: 5px;">Based on completed rides and passengers</p>
            </div>

            <div class="status-tabs">
                <button id="btnDriver" onclick="showBoard('driver')" class="tab-btn active">By Rides</button>
                <button id="btnPassenger" onclick="showBoard('passenger')" class="tab-btn">By Passengers</button>
            </div>

            <div id="driverBoard">
                <?php
                $rank = 1;
                if(mysqli_num_rows($result_trips) > 0) {
                    while($row = mysqli_fetch_assoc($result_trips)){
                        $class = ""; $medal = "";
                        if($rank == 1){ $class = "top1"; $medal = "🥇"; }
                        elseif($rank == 2){ $class = "top2"; $medal = "🥈"; }
                        elseif($rank == 3){ $class = "top3"; $medal = "🥉"; }
                        else { $medal = "🏅"; } 
                ?>
                        <div class='lb-row <?php echo $class; ?>'>
                            <div class='lb-rank'><?php echo $medal . " #" . $rank; ?></div>
                            <div class='lb-name'><?php echo $row['drivers_name']; ?></div>
                            <div class='lb-score'><?php echo $row['total_completed']; ?> Rides</div>
                        </div>
                <?php
                        $rank++;
                    }
                } else {
                    echo "<p style='text-align:center; color:#94a3b8;'>No data available yet.</p>";
                }
                ?>
            </div>

            <div id="passengerBoard" style="display:none;">
                <?php
                $rank = 1;
                if(mysqli_num_rows($result_passengers) > 0) {
                    while($row = mysqli_fetch_assoc($result_passengers)){
                        $class = ""; $medal = "";
                        if($rank == 1){ $class = "top1"; $medal = "🥇"; }
                        elseif($rank == 2){ $class = "top2"; $medal = "🥈"; }
                        elseif($rank == 3){ $class = "top3"; $medal = "🥉"; }
                        else { $medal = "🏅"; }
                ?>
                        <div class='lb-row <?php echo $class; ?>'>
                            <div class='lb-rank'><?php echo $medal . " #" . $rank; ?></div>
                            <div class='lb-name'><?php echo $row['drivers_name']; ?></div>
                            <div class='lb-score'><?php echo $row['total_passengers']; ?> Passengers</div>
                        </div>
                <?php
                        $rank++;
                    }
                } else {
                    echo "<p style='text-align:center; color:#94a3b8;'>No data available yet.</p>";
                }
                ?>
            </div>

        </section>
    </main>
</div>

<script>
function showBoard(type){
    document.getElementById("driverBoard").style.display = (type === 'driver') ? "block" : "none";
    document.getElementById("passengerBoard").style.display = (type === 'passenger') ? "block" : "none";

    document.getElementById("btnDriver").classList.remove("active");
    document.getElementById("btnPassenger").classList.remove("active");

    if(type === 'driver'){
        document.getElementById("btnDriver").classList.add("active");
    }else{
        document.getElementById("btnPassenger").classList.add("active");
    }
}
</script>

<script src="sidebar.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>
