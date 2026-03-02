<?php
/**
 * ملف الاتصال بقاعدة البيانات
 * Database Configuration File
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'embroidery_db');

// رقم الواتساب للطلبات (WhatsApp number for orders)
define('WHATSAPP_NUMBER', '212600000000'); // استبدل هذا برقمك الحقيقي

// إنشاء الاتصال
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// تعيين ترميز UTF-8 للغة العربية
$conn->set_charset("utf8mb4");

/**
 * دالة مساعدة لتنظيف المدخلات
 * Helper function to sanitize inputs
 */
function sanitize($conn, $data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $conn->real_escape_string($data);
}

/**
 * دالة مساعدة لعرض الأخطاء
 * Helper function to display errors
 */
function showError($message) {
    return '<div class="alert alert-danger">' . $message . '</div>';
}

/**
 * دالة مساعدة لعرض رسائل النجاح
 * Helper function to display success messages
 */
function showSuccess($message) {
    return '<div class="alert alert-success">' . $message . '</div>';
}
?>
