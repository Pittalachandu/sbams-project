<?php
include "db.php";

$username = "admin";
$password = "admin123";
$full_name = "Building Admin";
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$check = $conn->prepare("SELECT id FROM users WHERE username = ?");
$check->bind_param("s", $username);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    $stmt = $conn->prepare("INSERT INTO users (full_name, username, password, role) VALUES (?, ?, ?, 'admin')");
    $stmt->bind_param("sss", $full_name, $username, $hashedPassword);
    $stmt->execute();
}

header("Location: login.php?success=1");
exit();
?>