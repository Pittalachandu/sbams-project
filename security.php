<?php
include 'auth.php';
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Security - SBAMS</title>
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
        <h1>Security Logs</h1>

        <div class="table-box">
            <h2>Admin Login History</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Login Time</th>
                </tr>

                <?php
                $result = $conn->query("SELECT * FROM security_logs ORDER BY id DESC");

                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['username']}</td>
                                <td>{$row['login_time']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No security logs found</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>