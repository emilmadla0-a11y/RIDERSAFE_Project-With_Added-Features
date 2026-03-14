<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['account_type'] !== 'rider') {
    echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
    exit();
}

$rider_id = (int)$_SESSION['user_id'];
$active   = isset($_POST['active']) ? (int)$_POST['active'] : 0;

// Only update system_active — no trip_start_time needed
$stmt = $conn->prepare('UPDATE rider_settings SET system_active = ?, last_ping_time = NULL WHERE rider_id = ?');
$stmt->bind_param('ii', $active, $rider_id);
$stmt->execute();

echo json_encode(['ok' => true]);
exit();
