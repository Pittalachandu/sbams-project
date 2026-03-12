<?php
include 'auth.php';
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Maintenance - SBAMS</title>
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

<h1>Maintenance Requests</h1>

<div class="form-box">

<form action="add_maintenance.php" method="POST">

<h2>Create Maintenance Request</h2>

<label>Request ID</label>
<input type="text" name="request_id" required>

<label>Room Number</label>
<input type="text" name="room_number" required>

<label>Issue Title</label>
<input type="text" name="issue_title" required>

<label>Description</label>
<textarea name="description"></textarea>

<label>Priority</label>
<select name="priority">
<option>Low</option>
<option selected>Medium</option>
<option>High</option>
</select>

<button type="submit">Submit Request</button>

</form>

</div>

<div class="table-box">

<h2>Maintenance Requests</h2>

<table>

<tr>
<th>ID</th>
<th>Request ID</th>
<th>Room</th>
<th>Issue</th>
<th>Priority</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM maintenance_requests ORDER BY id DESC");

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){

echo "<tr>

<td>".$row['id']."</td>
<td>".$row['request_id']."</td>
<td>".$row['room_number']."</td>
<td>".$row['issue_title']."</td>
<td>".$row['priority']."</td>
<td>".$row['status']."</td>
<td><a href='delete_maintenance.php?id={$row['id']}' onclick=\"return confirm('Delete this maintenance request?')\">Delete</a></td>
      

</tr>";

}

}
?>

</table>

</div>

</div>
</div>

</body>
</html>