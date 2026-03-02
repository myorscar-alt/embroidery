-- قاعدة بيانات موقع عرض الطرز
-- Embroidery Designs Database

-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS embroidery_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE embroidery_db;

-- جدول الطرز
CREATE TABLE IF NOT EXISTS designs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    image VARCHAR(255),
    dst_file VARCHAR(255),
    size VARCHAR(50),
    stitches INT,
    colors INT,
    fabric VARCHAR(100),
    price DECIMAL(10,2),
    description TEXT,
    download_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول المستخدمين (للأدمن)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    full_name VARCHAR(100),
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول سجل التحميلات
CREATE TABLE IF NOT EXISTS download_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    design_id INT,
    ip_address VARCHAR(45),
    downloaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (design_id) REFERENCES designs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- إدخال مستخدم أدمن افتراضي (كلمة المرور: admin123)
-- Default admin user (password: admin123)
INSERT INTO users (username, password, email, full_name, is_admin) 
VALUES ('admin', '$2y$10$7UVdnfi.FuVvKI2vOZK6QeeknnKQHs.aaAaOlyAQ6V/drCCFvF/02', 'admin@embroidery.com', 'المسؤول', 1);

-- إدخال بيانات تجريبية
INSERT INTO designs (name, category, image, dst_file, size, stitches, colors, fabric, price, description) VALUES
('وردة حمراء', 'زهور', 'rose.jpg', 'rose.dst', '10x10 سم', 5000, 3, 'قطن', 25.00, 'طرزة وردة حمراء جميلة مناسبة للمخدات'),
('فراشة ملونة', 'حيوانات', 'butterfly.jpg', 'butterfly.dst', '8x8 سم', 3500, 5, 'حرير', 20.00, 'فراشة ملونة بألوان زاهية'),
('عقاب ذهبي', 'طيور', 'eagle.jpg', 'eagle.dst', '15x15 سم', 8000, 4, 'قطن', 45.00, 'عقاب بريش ذهبي مميز'),
('قلب حب', 'رموز', 'heart.jpg', 'heart.dst', '6x6 سم', 2000, 2, 'جينز', 15.00, 'قلب رومانسي للمناسبات الخاصة'),
('نجمة مزخرفة', 'زخارف', 'star.jpg', 'star.dst', '12x12 سم', 4500, 3, 'مخمل', 30.00, 'نجمة مزخرفة بتفاصيل رائعة');
