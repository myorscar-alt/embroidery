<?php
/**
 * API للبحث في الطرز - Search API
 */

include '../config.php';

header('Content-Type: application/json; charset=utf-8');

$query = isset($_GET['q']) ? sanitize($conn, $_GET['q']) : '';

if (empty($query)) {
    echo json_encode([]);
    exit;
}

$searchTerm = "%$query%";
$stmt = $conn->prepare("SELECT * FROM designs 
    WHERE name LIKE ? OR description LIKE ? OR category LIKE ? 
    ORDER BY id DESC LIMIT 20");
$stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

$designs = [];
while ($row = $result->fetch_assoc()) {
    $designs[] = $row;
}

echo json_encode($designs);
?>
