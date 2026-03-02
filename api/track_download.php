<?php
/**
 * API لتتبع التحميلات - Track Downloads API
 */

include '../config.php';

header('Content-Type: application/json; charset=utf-8');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid ID']);
    exit;
}

// تسجيل التحميل
$ip = $_SERVER['REMOTE_ADDR'];
$stmt = $conn->prepare("INSERT INTO download_logs (design_id, ip_address) VALUES (?, ?)");
$stmt->bind_param("is", $id, $ip);
$stmt->execute();

// تحديث العداد
$updateStmt = $conn->prepare("UPDATE designs SET download_count = download_count + 1 WHERE id = ?");
$updateStmt->bind_param("i", $id);
$updateStmt->execute();

// جلب العدد الجديد
$countStmt = $conn->prepare("SELECT download_count FROM designs WHERE id = ?");
$countStmt->bind_param("i", $id);
$countStmt->execute();
$result = $countStmt->get_result();
$newCount = $result->fetch_assoc()['download_count'];

echo json_encode([
    'success' => true,
    'newCount' => $newCount
]);
?>
