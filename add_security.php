<?php
include "includes/auth.php";
include "includes/db.php";

$status_title = trim($_POST['status_title'] ?? '');
$description = trim($_POST['description'] ?? '');
$level = trim($_POST['level'] ?? '');

$stmt = $conn->prepare("INSERT INTO security_status (status_title, description, level) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $status_title, $description, $level);
$stmt->execute();

header("Location: security.php");
exit();
?>