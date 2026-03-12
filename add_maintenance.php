<?php
include 'auth.php';
include 'db.php';

$request_id = $_POST['request_id'];
$room_number = $_POST['room_number'];
$issue_title = $_POST['issue_title'];
$description = $_POST['description'];
$priority = $_POST['priority'];

$status = "Pending";

$sql = "INSERT INTO maintenance_requests 
(request_id, room_number, issue_title, description, priority, status)
VALUES
('$request_id', '$room_number', '$issue_title', '$description', '$priority', '$status')";

if ($conn->query($sql) === TRUE) {
    header("Location: maintenance.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>