<?php
include 'auth.php';
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Rooms - SBAMS</title>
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
        <h1>Room Management</h1>

        <div class="form-box">
            <form action="add_room.php" method="POST">
                <h2>Add Room Details</h2>

                <label>Room ID</label>
                <input type="text" name="room_id" required>

                <label>Room Number</label>
                <input type="text" name="room_number" required>

                <label>Floor Number</label>
                <input type="text" name="floor_number" required>

                <button type="submit">Add Room</button>
            </form>
        </div>

        <div class="table-box">
            <h2>Stored Room Data</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Room ID</th>
                    <th>Room Number</th>
                    <th>Floor Number</th>
                    <th>Action</th>
                </tr>

                <?php
                $result = $conn->query("SELECT * FROM rooms ORDER BY id DESC");
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['room_id']}</td>
                                <td>{$row['room_number']}</td>
                                <td>{$row['floor_number']}</td>
                                <td>
                                <a href ='delete_room.php?
                                id={$row['id']}'>Delete</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No rooms added yet</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>

</div>
</body>
</html>