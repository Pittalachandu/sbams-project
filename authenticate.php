<?php
session_start();
include "db.php";

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

$stmt = $conn->prepare("SELECT id,  username, password  FROM admin WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if ($password==$user['password']) {
        $_SESSION['user_id'] = $user['id'];
        
        header("Location: index.php");
        exit();
    }
}

header("Location: dashboard.php");
exit();
?>