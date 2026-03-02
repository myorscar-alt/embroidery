<?php
/**
 * صفحة تعديل طرزة - Edit Design
 */

session_start();
include '../config.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// التحقق من وجود المعرف
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$id = intval($_GET['id']);

// جلب بيانات الطرزة
$stmt = $conn->prepare("SELECT * FROM designs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: dashboard.php');
    exit;
}

$design = $result->fetch_assoc();

$errors = [];
$success = '';
$fileErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // استقبال البيانات
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';
    $size = isset($_POST['size']) ? trim($_POST['size']) : '';
    $stitches = isset($_POST['stitches']) ? intval($_POST['stitches']) : 0;
    $colors = isset($_POST['colors']) ? intval($_POST['colors']) : 0;
    $fabric = isset($_POST['fabric']) ? trim($_POST['fabric']) : '';
    $price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    
    // التحقق من الحقول المطلوبة
    if (empty($name)) {
        $errors[] = 'اسم الطرزة مطلوب';
    }
    
    if ($price <= 0) {
        $errors[] = 'السعر يجب أن يكون أكبر من صفر';
    }
    
    $imageName = $design['image'];
    $dstName = $design['dst_file'];
    
    // معالجة رفع الصورة الجديدة (اختياري)
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $maxSize = 5 * 1024 * 1024; // 5 MB
            
            if (!in_array($_FILES['image']['type'], $allowedTypes)) {
                $fileErrors[] = 'نوع الصورة غير مدعوم. يُسمح فقط بـ JPG, PNG, GIF, WEBP';
            } elseif ($_FILES['image']['size'] > $maxSize) {
                $fileErrors[] = 'حجم الصورة كبير جداً. الحد الأقصى 5 ميجابايت';
            } else {
                // حذف الصورة القديمة
                if (!empty($design['image']) && file_exists("../uploads/images/" . $design['image'])) {
                    unlink("../uploads/images/" . $design['image']);
                }
                
                $imageName = time() . '_' . basename($_FILES['image']['name']);
                $imagePath = '../uploads/images/' . $imageName;
                
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
                    $fileErrors[] = 'فشل رفع الصورة. تأكد من صلاحيات المجلد';
                    $imageName = $design['image'];
                }
            }
        } else {
            $fileErrors[] = 'خطأ في رفع الصورة: ' . getUploadError($_FILES['image']['error']);
        }
    }
    
    // معالجة رفع ملف DST الجديد (اختياري)
    if (isset($_FILES['dst']) && $_FILES['dst']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['dst']['error'] === UPLOAD_ERR_OK) {
            $fileExtension = strtolower(pathinfo($_FILES['dst']['name'], PATHINFO_EXTENSION));
            $maxSize = 50 * 1024 * 1024; // 50 MB
            
            if ($fileExtension !== 'dst') {
                $fileErrors[] = 'نوع الملف غير مدعوم. يُسمح فقط بملفات DST';
            } elseif ($_FILES['dst']['size'] > $maxSize) {
                $fileErrors[] = 'حجم ملف DST كبير جداً. الحد الأقصى 50 ميجابايت';
            } else {
                // حذف الملف القديم
                if (!empty($design['dst_file']) && file_exists("../uploads/dst/" . $design['dst_file'])) {
                    unlink("../uploads/dst/" . $design['dst_file']);
                }
                
                $dstName = time() . '_' . basename($_FILES['dst']['name']);
                $dstPath = '../uploads/dst/' . $dstName;
                
                if (!move_uploaded_file($_FILES['dst']['tmp_name'], $dstPath)) {
                    $fileErrors[] = 'فشل رفع ملف DST. تأكد من صلاحيات المجلد';
                    $dstName = $design['dst_file'];
                }
            }
        } else {
            $fileErrors[] = 'خطأ في رفع ملف DST: ' . getUploadError($_FILES['dst']['error']);
        }
    }
    
    // دمج أخطاء الملفات مع الأخطاء العامة
    $errors = array_merge($errors, $fileErrors);
    
    // تحديث البيانات إذا لا توجد أخطاء
    if (empty($errors)) {
        $updateStmt = $conn->prepare("UPDATE designs SET 
            name = ?, category = ?, image = ?, dst_file = ?, size = ?, 
            stitches = ?, colors = ?, fabric = ?, price = ?, description = ? 
            WHERE id = ?");
        
        $updateStmt->bind_param("sssssiisssi", 
            $name, $category, $imageName, $dstName, $size, 
            $stitches, $colors, $fabric, $price, $description, $id
        );
        
        if ($updateStmt->execute()) {
            $success = 'تم تحديث الطرزة بنجاح!';
            // تحديث البيانات المعروضة
            $design['name'] = $name;
            $design['category'] = $category;
            $design['image'] = $imageName;
            $design['dst_file'] = $dstName;
            $design['size'] = $size;
            $design['stitches'] = $stitches;
            $design['colors'] = $colors;
            $design['fabric'] = $fabric;
            $design['price'] = $price;
            $design['description'] = $description;
        } else {
            $errors[] = 'حدث خطأ أثناء التحديث: ' . $conn->error;
        }
    }
}

// دالة لترجمة أخطاء الرفع
function getUploadError($code) {
    $errors = [
        UPLOAD_ERR_INI_SIZE => 'حجم الملف يتجاوز الحد المسموح به في الخادم',
        UPLOAD_ERR_FORM_SIZE => 'حجم الملف يتجاوز الحد المسموح به في النموذج',
        UPLOAD_ERR_PARTIAL => 'تم رفع الملف بشكل جزئي فقط',
        UPLOAD_ERR_NO_FILE => 'لم يتم رفع أي ملف',
        UPLOAD_ERR_NO_TMP_DIR => 'مجلد الملفات المؤقتة غير موجود',
        UPLOAD_ERR_CANT_WRITE => 'فشل الكتابة على القرص',
        UPLOAD_ERR_EXTENSION => 'امتداد PHP منع الرفع'
    ];
    return isset($errors[$code]) ? $errors[$code] : 'خطأ غير معروف';
}

// جلب الفئات
$categoriesQuery = "SELECT DISTINCT category FROM designs WHERE category != '' ORDER BY category";
$categoriesResult = $conn->query($categoriesQuery);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل طرزة | لوحة التحكم</title>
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
        
        .form-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .form-card {
            background: rgba(22, 33, 62, 0.8);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(107, 78, 230, 0.3);
        }
        
        .form-card h2 {
            color: #fff;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .current-image {
            width: 100%;
            max-width: 300px;
            border-radius: 12px;
            margin-bottom: 15px;
        }
        
        .current-file {
            background: rgba(107, 78, 230, 0.2);
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .file-info {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .btn-submit {
            width: 100%;
            padding: 18px;
            font-size: 1.1rem;
            margin-top: 20px;
        }
        
        .debug-info {
            background: rgba(255, 193, 7, 0.1);
            border: 1px solid #ffc107;
            color: #ffc107;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.9rem;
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
                    <a href="dashboard.php">الرئيسية</a>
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

    <!-- Form -->
    <div class="form-container">
        <div class="form-card">
            <h2>✏️ تعديل الطرزة</h2>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success" style="margin-bottom: 25px;">
                    <span>✅</span>
                    <span><?php echo $success; ?></span>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger" style="margin-bottom: 25px;">
                    <span>⚠️</span>
                    <ul style="margin: 0; padding-right: 20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data" id="editForm">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">اسم الطرزة *</label>
                        <input type="text" name="name" class="form-input" 
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : htmlspecialchars($design['name']); ?>"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">التصنيف</label>
                        <input type="text" name="category" class="form-input" list="categories"
                               value="<?php echo isset($_POST['category']) ? htmlspecialchars($_POST['category']) : htmlspecialchars($design['category']); ?>">
                        <datalist id="categories">
                            <?php while ($cat = $categoriesResult->fetch_assoc()): ?>
                                <option value="<?php echo htmlspecialchars($cat['category']); ?>">
                            <?php endwhile; ?>
                        </datalist>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">المقاس</label>
                        <input type="text" name="size" class="form-input"
                               value="<?php echo isset($_POST['size']) ? htmlspecialchars($_POST['size']) : htmlspecialchars($design['size']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">السعر ($) *</label>
                        <input type="number" name="price" class="form-input" step="0.01" min="0.01"
                               value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : htmlspecialchars($design['price']); ?>"
                               required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">عدد الغرز</label>
                        <input type="number" name="stitches" class="form-input" min="0"
                               value="<?php echo isset($_POST['stitches']) ? htmlspecialchars($_POST['stitches']) : htmlspecialchars($design['stitches']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">عدد الألوان</label>
                        <input type="number" name="colors" class="form-input" min="0"
                               value="<?php echo isset($_POST['colors']) ? htmlspecialchars($_POST['colors']) : htmlspecialchars($design['colors']); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">نوع القماش المقترح</label>
                    <input type="text" name="fabric" class="form-input"
                           value="<?php echo isset($_POST['fabric']) ? htmlspecialchars($_POST['fabric']) : htmlspecialchars($design['fabric']); ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">الوصف</label>
                    <textarea name="description" class="form-textarea" rows="4"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : htmlspecialchars($design['description']); ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">الصورة الحالية</label>
                        <?php if (!empty($design['image']) && file_exists("../uploads/images/" . $design['image'])): ?>
                            <img src="../uploads/images/<?php echo htmlspecialchars($design['image']); ?>" 
                                 alt="" class="current-image">
                        <?php else: ?>
                            <p style="color: #6c757d;">لا توجد صورة</p>
                        <?php endif; ?>
                        
                        <label class="form-label">تغيير الصورة</label>
                        <input type="file" name="image" class="form-file" accept="image/*">
                        <p class="file-info">اترك فارغاً للاحتفاظ بالصورة الحالية</p>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">ملف DST الحالي</label>
                        <?php if (!empty($design['dst_file'])): ?>
                            <div class="current-file">
                                <span>📄</span>
                                <span><?php echo htmlspecialchars($design['dst_file']); ?></span>
                            </div>
                        <?php else: ?>
                            <p style="color: #6c757d;">لا يوجد ملف</p>
                        <?php endif; ?>
                        
                        <label class="form-label">تغيير ملف DST</label>
                        <input type="file" name="dst" class="form-file" accept=".dst,.DST">
                        <p class="file-info">اترك فارغاً للاحتفاظ بالملف الحالي</p>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-submit">
                    💾 حفظ التغييرات
                </button>
                
                <a href="dashboard.php" class="btn btn-outline" style="display: block; margin-top: 15px; text-align: center;">
                    إلغاء والعودة
                </a>
            </form>
        </div>
    </div>
    
    <script>
        // التحقق من صحة النموذج قبل الإرسال
        document.getElementById('editForm').addEventListener('submit', function(e) {
            const name = document.querySelector('[name="name"]').value.trim();
            const price = parseFloat(document.querySelector('[name="price"]').value);
            
            if (!name) {
                e.preventDefault();
                alert('اسم الطرزة مطلوب');
                return false;
            }
            
            if (!price || price <= 0) {
                e.preventDefault();
                alert('السعر يجب أن يكون أكبر من صفر');
                return false;
            }
            
            return true;
        });
    </script>
</body>
</html>
