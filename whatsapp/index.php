<?php
/**
 * الصفحة الرئيسية - Home Page
 * معرض الطرز - Embroidery Designs Gallery
 */

include 'config.php';

// الحصول على الفئات الفريدة
$categoriesQuery = "SELECT DISTINCT category FROM designs WHERE category != '' ORDER BY category";
$categoriesResult = $conn->query($categoriesQuery);
$categories = [];
while ($cat = $categoriesResult->fetch_assoc()) {
    $categories[] = $cat['category'];
}

// البحث والتصفية
$search = isset($_GET['search']) ? sanitize($conn, $_GET['search']) : '';
$category = isset($_GET['category']) ? sanitize($conn, $_GET['category']) : '';
$sort = isset($_GET['sort']) ? sanitize($conn, $_GET['sort']) : 'newest';

// بناء الاستعلام
$query = "SELECT * FROM designs WHERE 1=1";
$params = [];
$types = "";

if (!empty($search)) {
    $query .= " AND (name LIKE ? OR description LIKE ? OR category LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "sss";
}

if (!empty($category)) {
    $query .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

// الترتيب
switch ($sort) {
    case 'price-low':
        $query .= " ORDER BY price ASC";
        break;
    case 'price-high':
        $query .= " ORDER BY price DESC";
        break;
    case 'popular':
        $query .= " ORDER BY download_count DESC";
        break;
    default:
        $query .= " ORDER BY id DESC";
}

// التنفيذ
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// إحصائيات
$statsQuery = "SELECT 
    COUNT(*) as total_designs,
    SUM(download_count) as total_downloads,
    COUNT(DISTINCT category) as total_categories
FROM designs";
$statsResult = $conn->query($statsQuery);
$stats = $statsResult->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="رواق الحرير - وجهتك الأولى لأفضل تصاميم التطريز الحصرية">
    <title>🧵 رواق الحرير | The Silk Gallery</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🧵</text></svg>">
    <script>
        const WHATSAPP_NUMBER = '<?php echo WHATSAPP_NUMBER; ?>';
    </script>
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
                    <a href="index.php" class="nav-link active">الرئيسية</a>
                    <a href="admin/login.php" class="nav-link">لوحة التحكم</a>
                </nav>
                <button class="menu-toggle" id="menuToggle" style="display:none;">☰</button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1 style="max-width: 800px; margin-left: auto; margin-right: auto;">✨ فخامة التطريز في رواق الحرير</h1>
            <p>مجموعة حصرية من تصاميم التطريز الراقية، منسوجة بدقة فنية تضفي لمسة ملكية على إبداعاتك.</p>
        </div>
    </section>

    <!-- Stats Section -->
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">🎨</div>
                <div class="stat-value counter" data-target="<?php echo $stats['total_designs'] ?? 0; ?>">
                    <?php echo $stats['total_designs'] ?? 0; ?>
                </div>
                <div class="stat-label">تصميم متاح</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📥</div>
                <div class="stat-value counter" data-target="<?php echo $stats['total_downloads'] ?? 0; ?>">
                    <?php echo $stats['total_downloads'] ?? 0; ?>
                </div>
                <div class="stat-label">تحميل</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🏷️</div>
                <div class="stat-value counter" data-target="<?php echo $stats['total_categories'] ?? 0; ?>">
                    <?php echo $stats['total_categories'] ?? 0; ?>
                </div>
                <div class="stat-label">تصنيف</div>
            </div>
        </div>
    </div>

    <!-- Search & Filter Section -->
    <section class="search-section">
        <div class="container">
            <form method="GET" class="search-form">
                <input 
                    type="text" 
                    name="search" 
                    class="search-input" 
                    placeholder="🔍 ابحث عن طرزة..."
                    value="<?php echo htmlspecialchars($search); ?>"
                    id="searchInput"
                >
                
                <select name="category" class="filter-select">
                    <option value="">جميع التصنيفات</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" 
                            <?php echo $category === $cat ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <select name="sort" class="filter-select">
                    <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>الأحدث</option>
                    <option value="price-low" <?php echo $sort === 'price-low' ? 'selected' : ''; ?>>السعر: من الأقل</option>
                    <option value="price-high" <?php echo $sort === 'price-high' ? 'selected' : ''; ?>>السعر: من الأعلى</option>
                    <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>الأكثر تحميلاً</option>
                </select>
                
                <button type="submit" class="btn btn-primary">بحث</button>
                
                <?php if (!empty($search) || !empty($category)): ?>
                    <a href="index.php" class="btn btn-outline">إعادة تعيين</a>
                <?php endif; ?>
            </form>
        </div>
    </section>

    <!-- Designs Section -->
    <section class="designs-section">
        <div class="container">
            <h2 class="section-title">
                <?php if (!empty($search)): ?>
                    نتائج البحث عن: "<?php echo htmlspecialchars($search); ?>"
                <?php elseif (!empty($category)): ?>
                    تصنيف: <?php echo htmlspecialchars($category); ?>
                <?php else: ?>
                    ✨ أحدث الطرز
                <?php endif; ?>
            </h2>
            
            <?php if ($result->num_rows > 0): ?>
                <div class="designs-grid" id="designsGrid">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="design-card" 
                             data-id="<?php echo $row['id']; ?>"
                             data-category="<?php echo htmlspecialchars($row['category']); ?>"
                             data-price="<?php echo $row['price']; ?>"
                             data-downloads="<?php echo $row['download_count']; ?>">
                            
                            <div class="design-card-image">
                                <?php if (!empty($row['image']) && file_exists("uploads/images/" . $row['image'])): ?>
                                    <img src="uploads/images/<?php echo htmlspecialchars($row['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($row['name']); ?>"
                                         loading="lazy">
                                <?php else: ?>
                                    <img src="assets/images/placeholder.jpg" 
                                         alt="<?php echo htmlspecialchars($row['name']); ?>"
                                         loading="lazy">
                                <?php endif; ?>
                                
                                <div class="design-card-overlay">
                                    <a href="design.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">
                                        عرض التفاصيل
                                    </a>
                                </div>
                            </div>
                            
                            <div class="design-card-content">
                                <?php if (!empty($row['category'])): ?>
                                    <span class="design-card-category">
                                        <?php echo htmlspecialchars($row['category']); ?>
                                    </span>
                                <?php endif; ?>
                                
                                <h3 class="design-card-title">
                                    <?php echo htmlspecialchars($row['name']); ?>
                                </h3>
                                
                                <div class="design-card-meta">
                                    <?php if (!empty($row['size'])): ?>
                                        <div class="design-card-meta-item">
                                            <span>📐</span>
                                            <span><?php echo htmlspecialchars($row['size']); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($row['stitches'])): ?>
                                        <div class="design-card-meta-item">
                                            <span>🧵</span>
                                            <span><?php echo number_format($row['stitches']); ?> غرزة</span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($row['colors'])): ?>
                                        <div class="design-card-meta-item">
                                            <span>🎨</span>
                                            <span><?php echo $row['colors']; ?> لون</span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($row['download_count'] > 0): ?>
                                        <div class="design-card-meta-item">
                                            <span>📥</span>
                                            <span><?php echo number_format($row['download_count']); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="design-card-price">
                                    <?php echo number_format($row['price'], 2); ?> $
                                </div>
                                
                                <div class="design-card-actions">
                                    <a href="design.php?id=<?php echo $row['id']; ?>" class="btn btn-outline btn-sm">
                                        التفاصيل
                                    </a>
                                    <?php 
                                    $whatsappText = urlencode("السلام عليكم، أريد شراء طرزة: " . $row['name'] . " (التصنيف: " . $row['category'] . ") بسعر: " . number_format($row['price'], 2) . "$");
                                    $whatsappUrl = "https://wa.me/" . WHATSAPP_NUMBER . "?text=" . $whatsappText;
                                    ?>
                                    <a href="<?php echo $whatsappUrl; ?>" 
                                       target="_blank"
                                       class="btn btn-success btn-sm"
                                       style="background-color: #25d366; border-color: #25d366;">
                                        طلب واتساب
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">🎨</div>
                    <h3>لا توجد طرز متاحة</h3>
                    <p>
                        <?php if (!empty($search)): ?>
                            لم نجد نتائج لبحثك. جرب كلمات مختلفة.
                        <?php else: ?>
                            سيتم إضافة طرز جديدة قريباً
                        <?php endif; ?>
                    </p>
                    <?php if (!empty($search)): ?>
                        <a href="index.php" class="btn btn-primary">عرض جميع الطرز</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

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
</body>
</html>
