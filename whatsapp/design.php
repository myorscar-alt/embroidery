<?php
/**
 * صفحة تفاصيل الطرزة - Design Detail Page
 */

include 'config.php';

// التحقق من وجود المعرف
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = intval($_GET['id']);

// جلب بيانات الطرزة مع prepared statement
$stmt = $conn->prepare("SELECT * FROM designs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: index.php');
    exit;
}

$design = $result->fetch_assoc();

// جلب طرز مشابهة (نفس الفئة)
$relatedStmt = $conn->prepare("SELECT * FROM designs WHERE category = ? AND id != ? LIMIT 4");
$relatedStmt->bind_param("si", $design['category'], $id);
$relatedStmt->execute();
$relatedResult = $relatedStmt->get_result();

// تحديث عداد التحميل عند التحميل الفعلي
if (isset($_GET['download']) && !empty($design['dst_file'])) {
    // تسجيل التحميل
    $ip = $_SERVER['REMOTE_ADDR'];
    $logStmt = $conn->prepare("INSERT INTO download_logs (design_id, ip_address) VALUES (?, ?)");
    $logStmt->bind_param("is", $id, $ip);
    $logStmt->execute();
    
    // تحديث العداد
    $updateStmt = $conn->prepare("UPDATE designs SET download_count = download_count + 1 WHERE id = ?");
    $updateStmt->bind_param("i", $id);
    $updateStmt->execute();
    
    // توجيه لملف التحميل
    $file_path = "uploads/dst/" . $design['dst_file'];
    if (file_exists($file_path)) {
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($design['dst_file']) . '"');
        header('Content-Length: ' . filesize($file_path));
        readfile($file_path);
        exit;
    }
}

// تحديد صورة الغلاف
$image_path = !empty($design['image']) && file_exists("uploads/images/" . $design['image']) 
    ? "uploads/images/" . $design['image'] 
    : "assets/images/placeholder.jpg";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars(substr($design['description'], 0, 150)); ?>">
    <title><?php echo htmlspecialchars($design['name']); ?> | رواق الحرير</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🧵</text></svg>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo htmlspecialchars($design['name']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars(substr($design['description'], 0, 150)); ?>">
    <meta property="og:image" content="<?php echo $image_path; ?>">
    <meta property="og:type" content="product">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($design['name']); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars(substr($design['description'], 0, 150)); ?>">
    <meta name="twitter:image" content="<?php echo $image_path; ?>">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <span class="logo-icon">🧵</span>
                    <span class="logo-text">رواق الحرير</span>
                </a>
                <nav class="nav" id="mainNav">
                    <a href="index.php" class="nav-link">الرئيسية</a>
                    <a href="admin/login.php" class="nav-link">لوحة التحكم</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Design Detail -->
    <section class="design-detail">
        <div class="design-detail-grid">
            <!-- Image Section -->
            <div class="design-detail-image">
                <img src="<?php echo $image_path; ?>" 
                     alt="<?php echo htmlspecialchars($design['name']); ?>"
                     id="mainImage">
            </div>
            
            <!-- Info Section -->
            <div class="design-detail-info">
                <?php if (!empty($design['category'])): ?>
                    <span class="design-detail-category">
                        <?php echo htmlspecialchars($design['category']); ?>
                    </span>
                <?php endif; ?>
                
                <h1><?php echo htmlspecialchars($design['name']); ?></h1>
                
                <?php if (!empty($design['description'])): ?>
                    <p class="design-detail-description">
                        <?php echo nl2br(htmlspecialchars($design['description'])); ?>
                    </p>
                <?php endif; ?>
                
                <!-- Specifications -->
                <div class="design-detail-specs">
                    <h3>📋 المواصفات التقنية</h3>
                    <div class="specs-grid">
                        <?php if (!empty($design['size'])): ?>
                            <div class="spec-item">
                                <div class="spec-icon">📐</div>
                                <div class="spec-content">
                                    <div class="spec-label">المقاس</div>
                                    <div class="spec-value"><?php echo htmlspecialchars($design['size']); ?></div>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($design['stitches'])): ?>
                            <div class="spec-item">
                                <div class="spec-icon">🧵</div>
                                <div class="spec-content">
                                    <div class="spec-label">عدد الغرز</div>
                                    <div class="spec-value"><?php echo number_format($design['stitches']); ?></div>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($design['colors'])): ?>
                            <div class="spec-item">
                                <div class="spec-icon">🎨</div>
                                <div class="spec-content">
                                    <div class="spec-label">عدد الألوان</div>
                                    <div class="spec-value"><?php echo $design['colors']; ?></div>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($design['fabric'])): ?>
                            <div class="spec-item">
                                <div class="spec-icon">🧶</div>
                                <div class="spec-content">
                                    <div class="spec-label">نوع القماش المقترح</div>
                                    <div class="spec-value"><?php echo htmlspecialchars($design['fabric']); ?></div>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="spec-item">
                            <div class="spec-icon">📥</div>
                            <div class="spec-content">
                                <div class="spec-label">عدد التحميلات</div>
                                <div class="spec-value" data-download-count="<?php echo $design['id']; ?>">
                                    <?php echo number_format($design['download_count']); ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="spec-item">
                            <div class="spec-icon">📅</div>
                            <div class="spec-content">
                                <div class="spec-label">تاريخ الإضافة</div>
                                <div class="spec-value">
                                    <?php echo date('Y/m/d', strtotime($design['created_at'])); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Price -->
                <div class="design-detail-price">
                    <?php echo number_format($design['price'], 2); ?> $
                </div>
                
                <!-- Actions -->
                <div class="design-detail-actions">
                    <?php 
                    $currentUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
                    $whatsappMsg = "السلام عليكم، أريد شراء هذه الطرزة:\n";
                    $whatsappMsg .= "اسم الطرزة: " . $design['name'] . "\n";
                    $whatsappMsg .= "التصنيف: " . $design['category'] . "\n";
                    $whatsappMsg .= "السعر: " . number_format($design['price'], 2) . "$\n";
                    $whatsappMsg .= "الرابط: " . $currentUrl;
                    
                    $whatsappUrl = "https://wa.me/" . WHATSAPP_NUMBER . "?text=" . urlencode($whatsappMsg);
                    ?>
                    <a href="<?php echo $whatsappUrl; ?>" 
                       target="_blank"
                       class="btn btn-success"
                       style="background-color: #25d366; border-color: #25d366; flex: 1; justify-content: center;">
                        <span>💬</span>
                        <span>طلب عبر واتساب</span>
                    </a>
                    
                    <button class="btn btn-outline btn-copy" data-url="<?php echo 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
                        <span>🔗</span>
                        <span>نسخ الرابط</span>
                    </button>
                    
                    <a href="index.php" class="btn btn-outline">
                        <span>←</span>
                        <span>العودة للمعرض</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Designs -->
    <?php if ($relatedResult->num_rows > 0): ?>
        <section class="designs-section">
            <div class="container">
                <h2 class="section-title">🎯 طرز مشابهة</h2>
                <div class="designs-grid">
                    <?php while ($related = $relatedResult->fetch_assoc()): ?>
                        <div class="design-card">
                            <div class="design-card-image">
                                <?php 
                                $relatedImage = !empty($related['image']) && file_exists("uploads/images/" . $related['image']) 
                                    ? "uploads/images/" . $related['image'] 
                                    : "assets/images/placeholder.jpg";
                                ?>
                                <img src="<?php echo $relatedImage; ?>" 
                                     alt="<?php echo htmlspecialchars($related['name']); ?>"
                                     loading="lazy">
                                <div class="design-card-overlay">
                                    <a href="design.php?id=<?php echo $related['id']; ?>" class="btn btn-primary">
                                        عرض التفاصيل
                                    </a>
                                </div>
                            </div>
                            <div class="design-card-content">
                                <h3 class="design-card-title"><?php echo htmlspecialchars($related['name']); ?></h3>
                                <div class="design-card-price">
                                    <?php echo number_format($related['price'], 2); ?> $
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">🧵</div>
            <h2 style="color: var(--primary-color); margin-bottom: 10px;">رواق الحرير</h2>
            <p>وجهتك الأولى لأفخم تصاميم التطريز العالمية</p>
            <div class="footer-links">
                <a href="index.php">الرئيسية</a>
                <a href="admin/login.php">لوحة التحكم</a>
            </div>
            <p style="margin-top: 20px; font-size: 0.9rem;">
                © <?php echo date('Y'); ?> معرض الطرز. جميع الحقوق محفوظة.
            </p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
    
    <!-- Image Zoom Script -->
    <script>
        document.getElementById('mainImage').addEventListener('click', function() {
            this.classList.toggle('zoomed');
        });
    </script>
    
    <style>
        .design-detail-image img {
            cursor: zoom-in;
            transition: transform 0.3s ease;
        }
        .design-detail-image img.zoomed {
            transform: scale(1.5);
            cursor: zoom-out;
        }
    </style>
</body>
</html>
