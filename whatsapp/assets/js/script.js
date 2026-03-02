/**
 * موقع عرض الطرز - Embroidery Designs Gallery
 * JavaScript Functions
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // تأثيرات البطاقات عند التمرير
    // Card scroll animations
    initScrollAnimations();
    
    // البحث الفوري
    // Live search
    initLiveSearch();
    
    // تأكيد الحذف
    // Delete confirmation
    initDeleteConfirmation();
    
    // معاينة الصور قبل الرفع
    // Image preview before upload
    initImagePreview();
    
    // عداد الأرقام المتحرك
    // Animated counters
    initAnimatedCounters();
    
    // قائمة الجوال
    // Mobile menu
    initMobileMenu();
    
    // نسخ الرابط
    // Copy link functionality
    initCopyLink();
});

/**
 * تأثيرات البطاقات عند التمرير
 * Card scroll animations
 */
function initScrollAnimations() {
    const cards = document.querySelectorAll('.design-card, .stat-card');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });
    
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(card);
    });
}

/**
 * البحث الفوري في الطرز
 * Live search in designs
 */
function initLiveSearch() {
    const searchInput = document.getElementById('searchInput');
    const designsGrid = document.getElementById('designsGrid');
    
    if (!searchInput || !designsGrid) return;
    
    let debounceTimer;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        
        debounceTimer = setTimeout(() => {
            const query = this.value.trim();
            
            if (query.length === 0) {
                // إعادة تحميل جميع الطرز
                location.reload();
                return;
            }
            
            // البحث باستخدام AJAX
            fetch(`api/search.php?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    updateDesignsGrid(data);
                })
                .catch(error => console.error('Error:', error));
        }, 300);
    });
}

/**
 * تحديث شبكة الطرز بالنتائج
 * Update designs grid with results
 */
function updateDesignsGrid(designs) {
    const grid = document.getElementById('designsGrid');
    
    if (designs.length === 0) {
        grid.innerHTML = `
            <div class="empty-state" style="grid-column: 1/-1;">
                <div class="empty-icon">🔍</div>
                <h3>لا توجد نتائج</h3>
                <p>جرب البحث بكلمات مختلفة</p>
            </div>
        `;
        return;
    }
    
    grid.innerHTML = designs.map(design => `
        <div class="design-card">
            <div class="design-card-image">
                <img src="uploads/images/${design.image}" alt="${design.name}" loading="lazy">
                <div class="design-card-overlay">
                    <a href="design.php?id=${design.id}" class="btn btn-primary">عرض التفاصيل</a>
                </div>
            </div>
            <div class="design-card-content">
                <span class="design-card-category">${design.category}</span>
                <h3 class="design-card-title">${design.name}</h3>
                <div class="design-card-meta">
                    <div class="design-card-meta-item">
                        <span>📐</span>
                        <span>${design.size}</span>
                    </div>
                    <div class="design-card-meta-item">
                        <span>🧵</span>
                        <span>${design.stitches} غرزة</span>
                    </div>
                </div>
                <div class="design-card-price">${design.price} $</div>
                <div class="design-card-actions">
                    <a href="design.php?id=${design.id}" class="btn btn-outline btn-sm">التفاصيل</a>
                    <a href="https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent('السلام عليكم، أريد شراء طرزة: ' + design.name + ' (التصنيف: ' + design.category + ') بسعر: ' + parseFloat(design.price).toFixed(2) + '$')}" 
                       target="_blank" 
                       class="btn btn-success btn-sm"
                       style="background-color: #25d366; border-color: #25d366;">
                        طلب واتساب
                    </a>
                </div>
            </div>
        </div>
    `).join('');
}

/**
 * تأكيد الحذف
 * Delete confirmation
 */
function initDeleteConfirmation() {
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const designName = this.dataset.name || 'هذه الطرزة';
            
            if (confirm(`هل أنت متأكد من حذف "${designName}"؟\nهذا الإجراء لا يمكن التراجع عنه.`)) {
                window.location.href = this.href;
            }
        });
    });
}

/**
 * معاينة الصور قبل الرفع
 * Image preview before upload
 */
function initImagePreview() {
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');
    
    if (!imageInput || !imagePreview) return;
    
    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        
        if (file) {
            // التحقق من نوع الملف
            if (!file.type.startsWith('image/')) {
                showAlert('الرجاء اختيار ملف صورة صالح', 'danger');
                this.value = '';
                return;
            }
            
            // التحقق من حجم الملف (5 ميجابايت كحد أقصى)
            if (file.size > 5 * 1024 * 1024) {
                showAlert('حجم الصورة كبير جداً. الحد الأقصى 5 ميجابايت', 'danger');
                this.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                imagePreview.classList.add('has-image');
            };
            reader.readAsDataURL(file);
        }
    });
}

/**
 * عداد الأرقام المتحرك
 * Animated counters
 */
function initAnimatedCounters() {
    const counters = document.querySelectorAll('.counter');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = parseInt(counter.dataset.target);
                const duration = 2000;
                const step = target / (duration / 16);
                let current = 0;
                
                const updateCounter = () => {
                    current += step;
                    if (current < target) {
                        counter.textContent = Math.floor(current).toLocaleString();
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target.toLocaleString();
                    }
                };
                
                updateCounter();
                observer.unobserve(counter);
            }
        });
    }, { threshold: 0.5 });
    
    counters.forEach(counter => observer.observe(counter));
}

/**
 * قائمة الجوال
 * Mobile menu
 */
function initMobileMenu() {
    const menuToggle = document.getElementById('menuToggle');
    const nav = document.getElementById('mainNav');
    
    if (!menuToggle || !nav) return;
    
    menuToggle.addEventListener('click', function() {
        nav.classList.toggle('active');
        this.classList.toggle('active');
    });
}

/**
 * نسخ الرابط
 * Copy link functionality
 */
function initCopyLink() {
    document.querySelectorAll('.btn-copy').forEach(btn => {
        btn.addEventListener('click', function() {
            const url = this.dataset.url || window.location.href;
            
            navigator.clipboard.writeText(url).then(() => {
                showAlert('تم نسخ الرابط!', 'success');
            }).catch(() => {
                // fallback للمتصفحات القديمة
                const textarea = document.createElement('textarea');
                textarea.value = url;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                showAlert('تم نسخ الرابط!', 'success');
            });
        });
    });
}

/**
 * عرض رسالة تنبيه
 * Show alert message
 */
function showAlert(message, type = 'info') {
    // إزالة التنبيهات السابقة
    document.querySelectorAll('.alert-float').forEach(alert => alert.remove());
    
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-float`;
    alert.innerHTML = `
        <span>${message}</span>
        <button onclick="this.parentElement.remove()">×</button>
    `;
    
    alert.style.cssText = `
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px 25px;
        border-radius: 12px;
        animation: slideDown 0.3s ease;
    `;
    
    document.body.appendChild(alert);
    
    // إخفاء تلقائي بعد 3 ثواني
    setTimeout(() => {
        alert.style.animation = 'slideUp 0.3s ease';
        setTimeout(() => alert.remove(), 300);
    }, 3000);
}

/**
 * تصفية الطرز حسب الفئة
 * Filter designs by category
 */
function filterByCategory(category) {
    const cards = document.querySelectorAll('.design-card');
    
    cards.forEach(card => {
        const cardCategory = card.dataset.category;
        
        if (category === 'all' || cardCategory === category) {
            card.style.display = 'block';
            card.style.animation = 'fadeIn 0.3s ease';
        } else {
            card.style.display = 'none';
        }
    });
    
    // تحديث الزر النشط
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.category === category);
    });
}

/**
 * ترتيب الطرز
 * Sort designs
 */
function sortDesigns(sortBy) {
    const grid = document.getElementById('designsGrid');
    const cards = Array.from(grid.querySelectorAll('.design-card'));
    
    cards.sort((a, b) => {
        switch(sortBy) {
            case 'newest':
                return parseInt(b.dataset.id) - parseInt(a.dataset.id);
            case 'price-low':
                return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
            case 'price-high':
                return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
            case 'popular':
                return parseInt(b.dataset.downloads) - parseInt(a.dataset.downloads);
            default:
                return 0;
        }
    });
    
    cards.forEach(card => grid.appendChild(card));
}

/**
 * تحميل المزيد من الطرز
 * Load more designs
 */
let currentPage = 1;
function loadMoreDesigns() {
    const btn = document.getElementById('loadMoreBtn');
    if (!btn) return;
    
    btn.innerHTML = '<span class="loading"></span> جاري التحميل...';
    btn.disabled = true;
    
    currentPage++;
    
    fetch(`api/load_more.php?page=${currentPage}`)
        .then(response => response.json())
        .then(data => {
            if (data.designs.length === 0) {
                btn.style.display = 'none';
                return;
            }
            
            const grid = document.getElementById('designsGrid');
            
            data.designs.forEach(design => {
                // إضافة البطاقة الجديدة
                const card = createDesignCard(design);
                grid.appendChild(card);
            });
            
            btn.innerHTML = 'تحميل المزيد';
            btn.disabled = false;
        })
        .catch(error => {
            console.error('Error:', error);
            btn.innerHTML = 'حدث خطأ، أعد المحاولة';
            btn.disabled = false;
        });
}

/**
 * إنشاء بطاقة طرزة
 * Create design card
 */
function createDesignCard(design) {
    const card = document.createElement('div');
    card.className = 'design-card';
    card.dataset.id = design.id;
    card.dataset.category = design.category;
    card.dataset.price = design.price;
    card.dataset.downloads = design.download_count;
    
    card.innerHTML = `
        <div class="design-card-image">
            <img src="uploads/images/${design.image}" alt="${design.name}" loading="lazy">
            <div class="design-card-overlay">
                <a href="design.php?id=${design.id}" class="btn btn-primary">عرض التفاصيل</a>
            </div>
        </div>
        <div class="design-card-content">
            <span class="design-card-category">${design.category}</span>
            <h3 class="design-card-title">${design.name}</h3>
            <div class="design-card-meta">
                <div class="design-card-meta-item">
                    <span>📐</span>
                    <span>${design.size}</span>
                </div>
                <div class="design-card-meta-item">
                    <span>🧵</span>
                    <span>${design.stitches} غرزة</span>
                </div>
            </div>
            <div class="design-card-price">${design.price} $</div>
            <div class="design-card-actions">
                <a href="design.php?id=${design.id}" class="btn btn-outline btn-sm">التفاصيل</a>
                <a href="https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent('السلام عليكم، أريد شراء طرزة: ' + design.name + ' (التصنيف: ' + design.category + ') بسعر: ' + parseFloat(design.price).toFixed(2) + '$')}" 
                   target="_blank" 
                   class="btn btn-success btn-sm"
                   style="background-color: #25d366; border-color: #25d366;">
                    طلب واتساب
                </a>
            </div>
        </div>
    `;
    
    return card;
}

/**
 * عد التحميلات
 * Count downloads
 */
function trackDownload(designId) {
    fetch(`api/track_download.php?id=${designId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // تحديث عداد التحميلات في الواجهة
                const counter = document.querySelector(`[data-download-count="${designId}"]`);
                if (counter) {
                    counter.textContent = data.newCount;
                }
            }
        })
        .catch(error => console.error('Error:', error));
}

// CSS Animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateX(-50%) translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
    }
    
    @keyframes slideUp {
        from {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
        to {
            opacity: 0;
            transform: translateX(-50%) translateY(-20px);
        }
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    .alert-float button {
        background: none;
        border: none;
        color: inherit;
        font-size: 1.2rem;
        cursor: pointer;
        opacity: 0.7;
    }
    
    .alert-float button:hover {
        opacity: 1;
    }
`;
document.head.appendChild(style);
