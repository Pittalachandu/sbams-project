<?php
include 'auth.php';
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM rooms WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: rooms.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>