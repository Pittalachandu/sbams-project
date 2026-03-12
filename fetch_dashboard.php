<?php
include "includes/auth.php";
include "includes/db.php";

$totalRooms = $conn->query("SELECT COUNT(*) AS total FROM rooms")->fetch_assoc()['total'] ?? 0;
$totalEnergy = $conn->query("SELECT IFNULL(SUM(usage_units),0) AS total FROM energy_logs")->fetch_assoc()['total'] ?? 0;
$pendingMaintenance = $conn->query("SELECT COUNT(*) AS total FROM maintenance_requests WHERE status='Pending'")->fetch_assoc()['total'] ?? 0;

$securityQuery = $conn->query("SELECT level FROM security_status ORDER BY id DESC LIMIT 1");
$securityStatus = ($securityQuery && $securityQuery->num_rows > 0) ? $securityQuery->fetch_assoc()['level'] : 'Safe';

header("Content-Type: application/json");
echo json_encode([
    "totalRooms" => $totalRooms,
    "totalEnergy" => $totalEnergy,
    "pendingMaintenance" => $pendingMaintenance,
    "securityStatus" => $securityStatus
]);
?>