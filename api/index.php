<?php
// منع الوصول المباشر
header('HTTP/1.0 403 Forbidden');
echo json_encode(['error' => 'Access Denied']);
exit;
?>
