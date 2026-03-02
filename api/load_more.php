<?php
/**
 * API لتحميل المزيد من الطرز - Load More API
 */

include '../config.php';

header('Content-Type: application/json; charset=utf-8');

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 12;
$offset = ($page - 1) * $perPage;

$stmt = $conn->prepare("SELECT * FROM designs ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $perPage, $offset);
$stmt->execute();
$result = $stmt->get_result();

$designs = [];
while ($row = $result->fetch_assoc()) {
    $designs[] = $row;
}

echo json_encode(['designs' => $designs]);
?>
