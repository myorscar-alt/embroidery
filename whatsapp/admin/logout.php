<?php
/**
 * صفحة تسجيل الخروج - Logout
 */

session_start();

// حذف جميع متغيرات الجلسة
$_SESSION = [];

// حذف كوكيز الجلسة
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// إنهاء الجلسة
session_destroy();

// توجيه لصفحة تسجيل الدخول
header('Location: login.php');
exit;
?>
