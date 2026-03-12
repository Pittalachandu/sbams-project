<?php
include 'auth.php';
include 'db.php';

$rooms_count = $conn->query("SELECT * FROM rooms")->num_rows;
$energy_count = $conn->query("SELECT * FROM energy_logs")->num_rows;
$maintenance_count = $conn->query("SELECT * FROM maintenance_requests WHERE status='Pending'")->num_rows;
$security_count = $conn->query("SELECT * FROM security_logs")->num_rows;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - SBAMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="sidebar">
        <h2>SBAMS</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="rooms.php">Rooms</a>
        <a href="energy.php">Energy Logs</a>
        <a href="maintenance.php">Maintenance</a>
        <a href="security.php">Security</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <h1>Smart Building Automation & Monitoring System</h1>
        <p>Real-time control. Intelligent monitoring.</p>

        <div class="cards">
            <a href="rooms.php" class="card-link">
                <div class="card pink">
                    <h3>Total Rooms</h3>
                    <p><?php echo $rooms_count; ?></p>
                </div>
            </a>

            <a href="energy.php" class="card-link">
                <div class="card green">
                    <h3>Total Energy Usage</h3>
                    <p><?php echo $energy_count; ?> kWh</p>
                </div>
            </a>

            <a href="maintenance.php" class="card-link">
                <div class="card yellow">
                    <h3>Pending Maintenance</h3>
                    <p><?php echo $maintenance_count; ?></p>
                </div>
            </a>

            <a href="security.php" class="card-link">
                <div class="card blue">
                    <h3>Security Status</h3>
                    <p><?php echo $security_count; ?></p>
                </div>
            </a>
        </div>

        <div class="table-box">
            <h2>Recent Activity</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Room</th>
                    <th>Units</th>
                </tr>
                <?php
                $result = $conn->query("SELECT * FROM energy_logs ORDER BY id DESC LIMIT 5");
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['room_number']}</td>
                                <td>{$row['usage_units']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No recent activity</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>