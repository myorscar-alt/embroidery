# 🧵 معرض الطرز - Embroidery Designs Gallery

موقع احترافي لعرض وتحميل تصاميم التطريز بصيغة DST.

## ✨ المميزات

- 🎨 **معرض تصاميم** - عرض جميع الطرز بتصميم جذاب
- 🔍 **بحث متقدم** - بحث وتصفية حسب الفئة والسعر
- 💬 **طلب عبر واتساب** - نظام طلب مباشر للطرز عبر الواتساب
- 🔐 **لوحة تحكم** - إدارة كاملة للطرز
- 📱 **تصميم متجاوب** - يعمل على جميع الأجهزة
- 📊 **إحصائيات** - تتبع التحميلات والزيارات
- 🌐 **دعم اللغة العربية** - واجهة عربية كاملة

## 🚀 التثبيت

### المتطلبات

- XAMPP (Apache + MySQL + PHP)
- PHP 7.4 أو أحدث
- MySQL 5.7 أو أحدث

### خطوات التثبيت

1. **نسخ الملفات**
   ```bash
   # انسخ مجلد embroidery إلى htdocs
   C:\xampp\htdocs\embroidery
   ```

2. **إنشاء قاعدة البيانات**
   - افتح phpMyAdmin: http://localhost/phpmyadmin
   - أنشئ قاعدة بيانات جديدة باسم `embroidery_db`
   - استورد ملف `database.sql`

3. **تشغيل الموقع**
   - شغل Apache و MySQL من XAMPP Control Panel
   - افتح المتصفح: http://localhost/embroidery

## 🔑 بيانات الدخول

**الأدمن الافتراضي:**
- اسم المستخدم: `admin`
- كلمة المرور: `admin123`

> ⚠️ **مهم:** قم بتغيير كلمة المرور فوراً بعد أول دخول!

## 📂 هيكل المشروع

```
embroidery/
├── index.php              # الصفحة الرئيسية
├── design.php             # صفحة تفاصيل الطرزة
├── config.php             # إعدادات قاعدة البيانات
├── database.sql           # ملف قاعدة البيانات
├── README.md              # هذا الملف
│
├── admin/                 # لوحة التحكم
│   ├── login.php          # تسجيل الدخول
│   ├── dashboard.php      # لوحة التحكم الرئيسية
│   ├── add_design.php     # إضافة طرزة
│   ├── edit_design.php    # تعديل طرزة
│   └── logout.php         # تسجيل الخروج
│
├── assets/                # الملفات الثابتة
│   ├── css/
│   │   └── style.css      # ملف التنسيقات
│   └── js/
│       └── script.js      # ملف الجافاسكربت
│
└── uploads/               # مجلد الرفع
    ├── images/            # صور الطرز
    └── dst/               # ملفات DST
```

## 🗄️ قاعدة البيانات

### جدول `designs`
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | INT | معرف فريد |
| name | VARCHAR | اسم الطرزة |
| category | VARCHAR | التصنيف |
| image | VARCHAR | اسم ملف الصورة |
| dst_file | VARCHAR | اسم ملف DST |
| size | VARCHAR | المقاس |
| stitches | INT | عدد الغرز |
| colors | INT | عدد الألوان |
| fabric | VARCHAR | نوع القماش |
| price | DECIMAL | السعر |
| description | TEXT | الوصف |
| download_count | INT | عدد التحميلات |
| created_at | TIMESTAMP | تاريخ الإضافة |

### جدول `users`
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | INT | معرف فريد |
| username | VARCHAR | اسم المستخدم |
| password | VARCHAR | كلمة المرور (مشفرة) |
| email | VARCHAR | البريد الإلكتروني |
| full_name | VARCHAR | الاسم الكامل |
| is_admin | TINYINT | صلاحية الأدمن |

### جدول `download_logs`
| الحقل | النوع | الوصف |
|-------|-------|-------|
| id | INT | معرف فريد |
| design_id | INT | معرف الطرزة |
| ip_address | VARCHAR | عنوان IP |
| downloaded_at | TIMESTAMP | وقت التحميل |

## 🔧 الإعدادات

### تغيير إعدادات قاعدة البيانات

عدل ملف `config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');        // ضع كلمة المرور هنا
define('DB_NAME', 'embroidery_db');
```

### تغيير كلمة مرور الأدمن

1. سجل دخولك كأدمن
2. اذهب إلى phpMyAdmin
3. افتح جدول `users`
4. عدل حقل `password` باستخدام:
   ```php
   password_hash('كلمة_المرور_الجديدة', PASSWORD_DEFAULT)
   ```

## 🎨 التخصيص

### تغيير الألوان

عدل متغيرات CSS في `assets/css/style.css`:

```css
:root {
    --primary-color: #6B4EE6;    /* اللون الأساسي */
    --secondary-color: #FF6B9D;   /* اللون الثانوي */
    --accent-color: #00D9C0;      /* لون التمييز */
    --dark-bg: #1a1a2e;           /* خلفية داكنة */
    --card-bg: #16213e;           /* خلفية البطاقات */
}
```

### إضافة فئات جديدة

يمكن إضافة أي فئة عند إضافة طرزة جديدة من لوحة التحكم.

## 🔒 الأمان

- ✅ حماية من SQL Injection (Prepared Statements)
- ✅ تشفير كلمات المرور (bcrypt)
- ✅ التحقق من نوع الملفات المرفوعة
- ✅ تحديد حجم الملفات
- ✅ حماية مجلدات الملفات الحساسة

## 📱 التجاوب

الموقع متجاوب مع:
- 💻 أجهزة الكمبيوتر
- 📱 الهواتف المحمولة
- 📲 الأجهزة اللوحية

## 🐛 استكشاف الأخطاء

### مشكلة: لا يمكن الاتصال بقاعدة البيانات
**الحل:** تأكد من تشغيل MySQL في XAMPP

### مشكلة: خطأ في رفع الملفات
**الحل:** تأكد من صلاحيات الكتابة على مجلد `uploads/`

```bash
chmod 755 uploads/
chmod 755 uploads/images/
chmod 755 uploads/dst/
```

### مشكلة: الصور لا تظهر
**الحل:** تأكد من وجود الصور في `uploads/images/`

## 📞 الدعم

للاستفسارات أو الإبلاغ عن مشاكل:
- 📧 البريد: admin@embroidery.com

## 📄 الترخيص

هذا المشروع مفتوح المصدر ومتاح للاستخدام الشخصي والتجاري.

---

<div align="center">
  <p>صنع بـ ❤️ لعشاق التطريز</p>
  <p>© 2024 معرض الطرز</p>
</div>
