<?php
/**
 * صفحة إضافة طرزة جديدة - Add New Design
 */

session_start();
include '../config.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // التحقق من البيانات
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $size = trim($_POST['size'] ?? '');
    $stitches = intval($_POST['stitches'] ?? 0);
    $colors = intval($_POST['colors'] ?? 0);
    $fabric = trim($_POST['fabric'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    
    // التحقق من الحقول المطلوبة
    if (empty($name)) {
        $errors[] = 'اسم الطرزة مطلوب';
    }
    
    if ($price <= 0) {
        $errors[] = 'السعر يجب أن يكون أكبر من صفر';
    }
    
    // معالجة رفع الصورة
    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 5 * 1024 * 1024; // 5 MB
        
        if (!in_array($_FILES['image']['type'], $allowedTypes)) {
            $errors[] = 'نوع الصورة غير مدعوم. يُسمح فقط بـ JPG, PNG, GIF, WEBP';
        } elseif ($_FILES['image']['size'] > $maxSize) {
            $errors[] = 'حجم الصورة كبير جداً. الحد الأقصى 5 ميجابايت';
        } else {
            $imageName = time() . '_' . basename($_FILES['image']['name']);
            $imagePath = '../uploads/images/' . $imageName;
            
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
                $errors[] = 'فشل رفع الصورة';
                $imageName = '';
            }
        }
    }
    
    // معالجة رفع ملف DST
    $dstName = '';
    if (isset($_FILES['dst']) && $_FILES['dst']['error'] === UPLOAD_ERR_OK) {
        $allowedExtensions = ['dst', 'DST'];
        $fileExtension = strtolower(pathinfo($_FILES['dst']['name'], PATHINFO_EXTENSION));
        $maxSize = 50 * 1024 * 1024; // 50 MB
        
        if (!in_array($fileExtension, $allowedExtensions)) {
            $errors[] = 'نوع الملف غير مدعوم. يُسمح فقط بملفات DST';
        } elseif ($_FILES['dst']['size'] > $maxSize) {
            $errors[] = 'حجم ملف DST كبير جداً. الحد الأقصى 50 ميجابايت';
        } else {
            $dstName = time() . '_' . basename($_FILES['dst']['name']);
            $dstPath = '../uploads/dst/' . $dstName;
            
            if (!move_uploaded_file($_FILES['dst']['tmp_name'], $dstPath)) {
                $errors[] = 'فشل رفع ملف DST';
                $dstName = '';
            }
        }
    }
    
    // حفظ البيانات إذا لا توجد أخطاء
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO designs 
            (name, category, image, dst_file, size, stitches, colors, fabric, price, description) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("sssssiisss", 
            $name, $category, $imageName, $dstName, $size, $stitches, $colors, $fabric, $price, $description
        );
        
        if ($stmt->execute()) {
            $success = 'تمت إضافة الطرزة بنجاح!';
            // إعادة تعيين النموذج
            $_POST = [];
        } else {
            $errors[] = 'حدث خطأ أثناء حفظ البيانات: ' . $conn->error;
        }
    }
}

// جلب الفئات الموجودة
$categoriesQuery = "SELECT DISTINCT category FROM designs WHERE category != '' ORDER BY category";
$categoriesResult = $conn->query($categoriesQuery);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة طرزة | لوحة التحكم</title>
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
        
        .image-preview {
            width: 100%;
            height: 250px;
            border: 2px dashed rgba(107, 78, 230, 0.5);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 15px;
            overflow: hidden;
        }
        
        .image-preview.has-image {
            border-style: solid;
            border-color: #6B4EE6;
        }
        
        .image-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        .image-preview-placeholder {
            color: #6c757d;
            text-align: center;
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
                    <a href="add_design.php" class="active">إضافة طرزة</a>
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
            <h2>➕ إضافة طرزة جديدة</h2>
            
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
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">اسم الطرزة *</label>
                        <input type="text" name="name" class="form-input" 
                               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                               required placeholder="مثال: وردة حمراء">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">التصنيف</label>
                        <input type="text" name="category" class="form-input" list="categories"
                               value="<?php echo htmlspecialchars($_POST['category'] ?? ''); ?>"
                               placeholder="مثال: زهور">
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
                               value="<?php echo htmlspecialchars($_POST['size'] ?? ''); ?>"
                               placeholder="مثال: 10x10 سم">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">السعر ($) *</label>
                        <input type="number" name="price" class="form-input" step="0.01" min="0"
                               value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>"
                               required placeholder="مثال: 25.00">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">عدد الغرز</label>
                        <input type="number" name="stitches" class="form-input" min="0"
                               value="<?php echo htmlspecialchars($_POST['stitches'] ?? ''); ?>"
                               placeholder="مثال: 5000">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">عدد الألوان</label>
                        <input type="number" name="colors" class="form-input" min="0"
                               value="<?php echo htmlspecialchars($_POST['colors'] ?? ''); ?>"
                               placeholder="مثال: 3">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">نوع القماش المقترح</label>
                    <input type="text" name="fabric" class="form-input"
                           value="<?php echo htmlspecialchars($_POST['fabric'] ?? ''); ?>"
                           placeholder="مثال: قطن، حرير، مخمل">
                </div>
                
                <div class="form-group">
                    <label class="form-label">الوصف</label>
                    <textarea name="description" class="form-textarea" rows="4"
                              placeholder="وصف تفصيلي للطرزة..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">صورة الطرزة</label>
                        <input type="file" name="image" class="form-file" accept="image/*" id="imageInput">
                        <p class="file-info">يُسمح بـ JPG, PNG, GIF, WEBP - الحد الأقصى 5 ميجابايت</p>
                        <div class="image-preview" id="imagePreview">
                            <div class="image-preview-placeholder">
                                <span style="font-size: 3rem;">🖼️</span>
                                <p>معاينة الصورة</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">ملف DST</label>
                        <input type="file" name="dst" class="form-file" accept=".dst,.DST">
                        <p class="file-info">ملف التطريز بصيغة DST - الحد الأقصى 50 ميجابايت</p>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-submit">
                    💾 حفظ الطرزة
                </button>
            </form>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>
