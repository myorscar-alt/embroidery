<?php
/**
 * لوحة التحكم الرئيسية - Admin Dashboard
 */

session_start();
include '../config.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// معالجة الحذف
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // جلب معلومات الملفات قبل الحذف
    $stmt = $conn->prepare("SELECT image, dst_file FROM designs WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $design = $result->fetch_assoc();
        
        // حذف الملفات
        if (!empty($design['image']) && file_exists("../uploads/images/" . $design['image'])) {
            unlink("../uploads/images/" . $design['image']);
        }
        if (!empty($design['dst_file']) && file_exists("../uploads/dst/" . $design['dst_file'])) {
            unlink("../uploads/dst/" . $design['dst_file']);
        }
        
        // حذف من قاعدة البيانات
        $deleteStmt = $conn->prepare("DELETE FROM designs WHERE id = ?");
        $deleteStmt->bind_param("i", $id);
        $deleteStmt->execute();
        
        $success = 'تم حذف الطرزة بنجاح';
    }
}

// الإحصائيات
$stats = [];

// إجمالي الطرز
$result = $conn->query("SELECT COUNT(*) as count FROM designs");
$stats['total_designs'] = $result->fetch_assoc()['count'];

// إجمالي التحميلات
$result = $conn->query("SELECT SUM(download_count) as count FROM designs");
$stats['total_downloads'] = $result->fetch_assoc()['count'] ?? 0;

// عدد الفئات
$result = $conn->query("SELECT COUNT(DISTINCT category) as count FROM designs");
$stats['total_categories'] = $result->fetch_assoc()['count'];

// التحميلات اليوم
$result = $conn->query("SELECT COUNT(*) as count FROM download_logs WHERE DATE(downloaded_at) = CURDATE()");
$stats['today_downloads'] = $result->fetch_assoc()['count'];

// جلب جميع الطرز
$designsQuery = "SELECT * FROM designs ORDER BY id DESC";
$designsResult = $conn->query($designsQuery);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | معرض الطرز</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-header {
            background: rgba(22, 33, 62, 0.98);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
        
        .admin-nav {
            display: flex;
            gap: 10px;
        }
        
        .admin-nav a {
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        
        .admin-nav a:hover, .admin-nav a.active {
            background: #6B4EE6;
        }
        
        .admin-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .admin-user span {
            color: #fff;
        }
        
        .btn-logout {
            background: rgba(255, 107, 107, 0.2);
            color: #ff6b6b;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .btn-logout:hover {
            background: #ff6b6b;
            color: #fff;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .page-header h2 {
            color: #fff;
        }
        
        .design-thumbnail {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
        }
        
        .no-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            background: rgba(107, 78, 230, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <!-- Admin Header -->
    <header class="admin-header">
        <div class="container">
            <div class="header-content">
                <a href="dashboard.php" class="logo">
                    <span class="logo-icon">🧵</span>
                    <span class="logo-text">لوحة التحكم</span>
                </a>
                <nav class="admin-nav">
                    <a href="dashboard.php" class="active">الرئيسية</a>
                    <a href="add_design.php">إضافة طرزة</a>
                    <a href="../index.php" target="_blank">عرض الموقع</a>
                </nav>
                <div class="admin-user">
                    <span>👤 <?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
                    <a href="logout.php" class="btn-logout">تسجيل خروج</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container" style="padding: 40px 20px;">
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success" style="margin-bottom: 30px;">
                <span>✅</span>
                <span><?php echo $success; ?></span>
            </div>
        <?php endif; ?>
        
        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">🎨</div>
                <div class="stat-value"><?php echo number_format($stats['total_designs']); ?></div>
                <div class="stat-label">إجمالي الطرز</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📥</div>
                <div class="stat-value"><?php echo number_format($stats['total_downloads']); ?></div>
                <div class="stat-label">إجمالي التحميلات</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🏷️</div>
                <div class="stat-value"><?php echo number_format($stats['total_categories']); ?></div>
                <div class="stat-label">التصنيفات</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <div class="stat-value"><?php echo number_format($stats['today_downloads']); ?></div>
                <div class="stat-label">تحميلات اليوم</div>
            </div>
        </div>
        
        <!-- Designs Table -->
        <div class="page-header">
            <h2>📋 إدارة الطرز</h2>
            <a href="add_design.php" class="btn btn-primary">+ إضافة طرزة جديدة</a>
        </div>
        
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الصورة</th>
                        <th>الاسم</th>
                        <th>التصنيف</th>
                        <th>السعر</th>
                        <th>التحميلات</th>
                        <th>التاريخ</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($designsResult->num_rows > 0): ?>
                        <?php while ($design = $designsResult->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $design['id']; ?></td>
                                <td>
                                    <?php if (!empty($design['image']) && file_exists("../uploads/images/" . $design['image'])): ?>
                                        <img src="../uploads/images/<?php echo htmlspecialchars($design['image']); ?>" 
                                             alt="" class="design-thumbnail">
                                    <?php else: ?>
                                        <div class="no-image">🖼️</div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($design['name']); ?></td>
                                <td><?php echo htmlspecialchars($design['category']); ?></td>
                                <td><?php echo number_format($design['price'], 2); ?> $</td>
                                <td><?php echo number_format($design['download_count']); ?></td>
                                <td><?php echo date('Y/m/d', strtotime($design['created_at'])); ?></td>
                                <td>
                                    <div class="table-actions">
                                        <a href="../design.php?id=<?php echo $design['id']; ?>" 
                                           class="btn btn-primary btn-sm" 
                                           target="_blank">عرض</a>
                                        <a href="edit_design.php?id=<?php echo $design['id']; ?>" 
                                           class="btn btn-success btn-sm">تعديل</a>
                                        <a href="?delete=<?php echo $design['id']; ?>" 
                                           class="btn btn-delete btn-sm"
                                           data-name="<?php echo htmlspecialchars($design['name']); ?>"
                                           style="background: rgba(255, 107, 107, 0.2); color: #ff6b6b;">حذف</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 40px;">
                                <div class="empty-state">
                                    <div class="empty-icon">🎨</div>
                                    <h3>لا توجد طرز</h3>
                                    <p>ابدأ بإضافة أول طرزة</p>
                                    <a href="add_design.php" class="btn btn-primary" style="margin-top: 15px;">
                                        + إضافة طرزة
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script src="../assets/js/script.js"></script>
</body>
</html>
