<?php
// تضمين ملف الاتصال
require_once "config.php";

// استعلام لجلب جميع المشاريع (بدون حد)
$sql = "SELECT id, title, description, thumb_url, main_url FROM projects ORDER BY id DESC";
$result = mysqli_query($link, $sql);

// إغلاق الاتصال بعد جلب البيانات
mysqli_close($link);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معرض الأعمال الكامل | [اسمك/شركتك]</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/simplelightbox/2.14.2/simple-lightbox.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* تنسيق خاص لهذه الصفحة لتبدو كنظير لـ index.php */
        #page-header {
            background: var(--background-dark);
            color: var(--text-light);
            padding: 100px 20px 50px;
            text-align: center;
        }
        #page-header h1 {
            color: var(--primary-color);
            font-size: 3em;
        }
        .page-content {
            padding: 40px 0;
            min-height: 500px;
        }
        /* لضمان أن زر العودة يبدو مختلفاً عن زر التواصل */
        .navigation-buttons a.cta-button {
             margin-top: 0;
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">اسمك / شركتك</div>
        <nav>
            <ul>
                <li><a href="index.php">الرئيسية</a></li>
                <li><a href="index.php#about">فلسفتنا</a></li>
                <li><a href="index.php#services">خدماتنا</a></li>
                <li><a href="#portfolio">أعمالنا</a></li>
                <li><a href="index.php#contact">تواصل معنا</a></li>
                <li><a href="admin_panel.php">الإدارة</a></li>
            </ul>
        </nav>
    </header>

    <section id="page-header">
        <h1>معرض أعمالنا بالكامل</h1>
        <p>اكتشف مجموعتنا الكاملة من الإبداعات والتنفيذات الميدانية.</p>
    </section>

    <section id="portfolio" class="section page-content">
        <div class="portfolio-grid gallery" id="image-gallery">
            
            <?php 
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
            
            <div class="portfolio-item">
                <a href="<?php echo htmlspecialchars($row['main_url']); ?>" class="portfolio-link" title="<?php echo htmlspecialchars($row['title']); ?> - **<?php echo htmlspecialchars($row['description']); ?>**">
                    <img src="<?php echo htmlspecialchars($row['thumb_url']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                    <p><?php echo htmlspecialchars($row['title']); ?></p>
                </a>
            </div>
            
            <?php 
                } // نهاية حلقة while
            } else {
                echo "<p style='text-align:center; color:#fff; grid-column: 1 / -1;'>لم تتم إضافة أي مشاريع بعد!</p>";
            }
            ?>

        </div>
        
        <div class="navigation-buttons" style="margin-top: 50px; display: flex; justify-content: center; gap: 30px;">
            
            <a href="index.php#home" class="cta-button" style="background-color: var(--background-dark); color: var(--text-light); border: 1px solid var(--primary-color);">
                <i class="fas fa-home" style="margin-left: 8px;"></i>
                العودة للصفحة الرئيسية
            </a>
            
            <a href="index.php#contact" class="cta-button">
                <i class="fas fa-envelope" style="margin-left: 8px;"></i>
                تواصل معنا
            </a>
            
        </div>
        
    </section>

    <footer>
        <p>&copy; 2025. جميع الحقوق محفوظة لـ [اسمك/شركتك].</p>
    </footer>
    
    <script src="script.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/simplelightbox/2.14.2/simple-lightbox.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1200, 
            once: true, 
        });
    </script>
</body>
</html>