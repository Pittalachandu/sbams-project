<?php
include 'auth.php';
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Energy Logs - SBAMS</title>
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
        <h1>Energy Usage Monitoring</h1>

        <div class="form-box">
            <form action="add_energy.php" method="POST">
                <h2>Energy Usage Entry</h2>

                <label>Room Number</label>
                <input type="text" name="room_number" required>

                <label>Units Consumed (kWh)</label>
                <input type="number" step="0.01" name="usage_units" required>

                <label>Log Date</label>
                <input type="date" name="log_date" required>

                <label>Remarks</label>
                <input type="text" name="remarks">

                <button type="submit">Submit Usage</button>
            </form>
        </div>

        <div class="table-box">
            <h2>Stored Energy Data</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Room Number</th>
                    <th>Usage Units</th>
                    <th>Log Date</th>
                    <th>Remarks</th>
                    <th>Action</th>
                </tr>

                <?php
                $result = $conn->query("SELECT * FROM energy_logs ORDER BY id DESC");
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['room_number']}</td>
                                <td>{$row['usage_units']}</td>
                                <td>{$row['log_date']}</td>
                                <td>{$row['remarks']}</td>
                                <td><a href='delete_energy.php?id={$row['id']}' onclick=\"return confirm('Delete this energy log?')\">Delete</a></td>
      
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No energy logs added yet</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>