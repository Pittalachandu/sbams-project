<?php
include 'auth.php';
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM energy_logs WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: energy.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>