<?php
include 'auth.php';
include 'db.php';

$room_id = $_POST['room_id'];
$room_number = $_POST['room_number'];
$floor_number = $_POST['floor_number'];

$sql = "INSERT INTO rooms (room_id, room_number, floor_number)
        VALUES ('$room_id', '$room_number', '$floor_number')";

if ($conn->query($sql) === TRUE) {
    header("Location: rooms.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>