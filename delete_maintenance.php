<?php
include 'auth.php';
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM maintenance_requests WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: maintenance.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>