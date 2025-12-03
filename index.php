<?php
// تضمين ملف الاتصال (يجب أن يكون موجوداً في نفس المجلد)
require_once "config.php";

// استعلام لجلب أول 8 مشاريع فقط (لتسريع الصفحة الرئيسية)
$sql = "SELECT id, title, description, thumb_url, main_url FROM projects ORDER BY id DESC LIMIT 8";
$result = mysqli_query($link, $sql);

// إغلاق الاتصال بعد جلب البيانات
mysqli_close($link);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بورتفوليو الدعاية والإعلان الخاص بك</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/simplelightbox/2.14.2/simple-lightbox.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="preloader">
        <div class="loader-content">
            <svg version="1.1" id="Layer_1_svg" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                 viewBox="0 0 595.3 841.9" style="enable-background:new 0 0 595.3 841.9;" xml:space="preserve">
                <style type="text/css">
                    /* تنسيق داخلي للشعار لضمان تطبيقه (هذه الأكواد تحرك الشعار) */
                    #logo-path-1, #logo-path-2, #logo-path-3 {
                        fill: none; 
                        stroke: var(--primary-color); 
                        stroke-width: 50; 
                        stroke-linecap: round;
                        stroke-linejoin: round;
                        stroke-dasharray: 4000; 
                        stroke-dashoffset: 4000; 
                        animation: draw 4s ease forwards; 
                    }
                    /* تأخير بسيط للمسار الثاني والثالث */
                    #logo-path-2 { animation-delay: 0.5s; }
                    #logo-path-3 { animation-delay: 1s; }
                </style>
                <g>
                    <path id="logo-path-1" d="M515.8-717.5c209.7-24.4,342.3-85.9,559.9-7.5c133.1,48,299.3,172.9,284.6,355c-17,209.8-275.8,431-423.1,543
                        C847.1,241.5,775,265.3,777,321.9c38.9,33.2,134.8,36.6,196.6,51c333.6,78,603.4,318.4,437.1,679.5
                        c-72.8,158-236.4,247.2-145.3,270.2c57,14.4,187.6-187.6,219.6-260.5c52.8-120.1,66.7-271.7,9.5-399.5
                        c-140.5-313.7-504.4-338.7-582-376.4c16.7-25.3,104.6-87.5,131.4-107.9c49.3-37.3,84.8-72.5,126.9-112.7
                        c166.2-158.4,347.9-391.8,206.6-641c-129.9-229.1-427.8-277.5-687-245c-279.2,35-253.9,41.9-228.7,201.3
                        c38.8,244.5-70.3,247.7,213.9,199.6c86.9-14.7,388-50.7,359.3,72.7c-17.9,77-171.4,201.6-229.3,249.9
                        C580.7,91.3,141.8,273.8,87.9,374.6c-35.7,66.8-12.1,134.2,31.5,169.6c74.3,60.3,316.9,8.7,433.3,10.5
                        c261.7,4,630.9,122.6,321.7,375.8c-79.1,64.8-282.2,164.3-240,213c43.4,27.7,73.8-7.7,102.4-27.5
                        c100.3-69.4,156.7-104.3,244.4-189.1c138.5-133.9,86.2-284.7-61-363.2c-318.1-169.7-686-7.6-761.7-77.1
                        C23.8,362.9,575.7,213.2,952.2-125.4c94.5-85,250.5-276.9,80.3-353.8c-149.2-67.4-344.9-3.4-498,17.7
                        C536.4-566.2,522.8-624.4,515.8-717.5L515.8-717.5z"/>
                    <path id="logo-path-2" d="M-861.9,1829.9c-89-287.8,328.1-1061.5,470.1-1345.3c78.1-156,128.4-257.3,152.9-454.4
                        c1.9-19.6-0.4-36.6,4-71.1c-4.6-80.9,12.1-133.4,54.4-184.7c23.5-28.5,91.1-104,159.7-87.2c56.7,13.9,76.6,107.4,66.2,183.6
                        C33.4-41.2-11-12.9-46.2,26.6c-22,21.8-125.5,176.1-162,254.7c-130,279.6-207.6,810.6-395.8,1180.2
                        C-650.2,1552.1-800.3,1812.4-861.9,1829.9L-861.9,1829.9z M-112.8-363.1c-33.8-36.2-17.6-134.7,0.6-180.8
                        c21.5-54.2,59.8-99,94.2-127.5c43.2-35.8,75-66.5,110.1-111.2c45.5-58.1,35-95.4,63.2-146.9c27.1,53.3,72.7,73.6,129.2,245.1
                        c13,92.9,7.3,190.9-30.8,266.1c-26.6,52.6-109.2,136.9-152.4,157.7C71.7-384.6-72.1-394.6-112.8-363.1L-112.8-363.1z M111.1-203.3
                        c128.5-55.7,232.5-166.9,248-349.2c16.2-191.5-87.4-318.3-169.1-429.9c-109.4-149.5-84.8-38.1-106.4,62
                        C38.3-710.4-285.7-665-168.6-330.4c-59.5,71.6-124.3,100.7-131.3,248.8c-6.9,146.7-6,205-57.6,333.6
                        c-155.4,387.3-325.5,592.7-482.3,1047.7c-220,638.3-46.1,878.2,312.9,156.1c83.4-167.7,142.7-372.1,198.6-566.7
                        c56.2-196,102.2-399.9,182.6-582C-23.4,30.1,118.2,60,111.1-203.3L111.1-203.3z"/>
                    <path id="logo-path-3" d="M600.7,1613.9c-12.8,33.9-38.4,66.7-61.4,87.6c-14.6,13.2-71.7,59.9-99,33.2
                        C400,1695.2,558.8,1623,600.7,1613.9L600.7,1613.9z M985.9,1430.4c32.1,65,41.5,96.5,114.8,132.9l55.3,31.8
                        c-26,53.3-118.8,185.2-195.2,98.9C909.6,1636.3,941,1469.9,985.9,1430.4L985.9,1430.4z M1054,1419.9
                        c-24.4-122,120.5-126.6,134.8,9.4c6.8,65.5,5.1,104.4-55.7,75.3C1098.9,1488.3,1061.6,1458.1,1054,1419.9L1054,1419.9z
                        M382.7,1315.2c12.1-105.9,62-262.3,96.8-355.5c17-45.5,120-302,166-258.9c72.1,67.6-153.5,481-229.3,582.2
                        c-2.9,3.9-11.1,13.6-13.9,16.5C385.1,1316.8,408.1,1299.5,382.7,1315.2L382.7,1315.2z M353.3,1509.2c1.2-62.8,13-64.4,42.7-98.4
                        c123-140.8,309.6-463.2,326.8-648.5c8.4-90.9-38.8-177.6-131.9-124.7c-47,26.7-88.3,102.8-116.3,160.8
                        c-156,323.4-141.7,516.4-189.5,658.4c-8.2,24.2-109.4,126.9-131.1,145.5c-50.7,43.4-95.6,82.3-170.1,115.6
                        c-374.7,167.9-255.6-310.1-91.9-360.8c115-35.6,129,110.4-97.5,235.6c-39,21.5-18.7,0.9-38.6,30.1c12.1,64.7,43.6,42.5,87.2,19.3
                        c89.7-47.8,212.2-140.8,196.6-268.4c-11.8-97-116.2-114.1-195.3-72c-203.5,108.4-287.5,550.8,44.6,515.5
                        c193.2-20.5,319.4-187.2,379.2-230.3c1,39.8-9.1,94.1-5,129.2c4.7,40.6,37.6,60.8,61.6,29.6c14.8-19.3,16.2-69.8,25.1-95.2
                        c10.9-31.1,22.5-51.7,39.4-80.2c41.3-69.7,152.1-251.2,249.3-219c42.2,43.5,24.4,119.2,5,170.1c-30.1,17.4-88.2,33.6-124.3,49.8
                        c-227.8,102.5-173.5,259-41,238.5c84.2-13,146.4-92.6,182.5-152.3c48.6-80.6,13.8-71,75.7-89.8c41.6-12.7,92-27.4,132.7-36.6
                        c-29.2,343.1,260.4,333,363.2,64.8c128.7,1.5,298.7-61.5,265.1-153.2c-82.8-26.9-57.3,88.3-245.2,87.3
                        c35.4-317.6-174.1-285.8-222.7-241.1c-63.6,58.3-76.6,57.4-122.5,135.4c-27.8,47.2-127,66.8-181.5,77.4c3-68.6,22.1-132.4-21.8-187
                        c-33.7-42-92.3-53.5-153-25.6C465.9,1328.3,405.9,1427.6,353.3,1509.2L353.3,1509.2z"/>
                </g>
            </svg>
            <h1>مرحباً بك في عالم الإبداع والتميز</h1>
            <p>جارٍ تجهيز اللمسات الفنية...</p>
        </div>
    </div>
    
    <header>
        <div class="logo">اسمك / شركتك</div>
        <nav>
            <ul>
                <li><a href="#home">الرئيسية</a></li>
                <li><a href="#about">فلسفتنا</a></li>
                <li><a href="#services">خدماتنا</a></li>
                <li><a href="#portfolio">أعمالنا</a></li>
                <li><a href="#contact">تواصل معنا</a></li>
                <li><a href="admin_panel.php">الإدارة</a></li>
            </ul>
        </nav>
    </header>

    <main id="home">
        <section class="hero">
            <h1 data-aos="fade-down" data-aos-delay="100">أفكار إعلانية تصنع الفرق</h1>
            <p data-aos="fade-down" data-aos-delay="300">خبير في استراتيجيات التسويق الرقمي وإطلاق حملات إبداعية تحقق نتائج.</p>
            <a href="#portfolio" class="cta-button" data-aos="zoom-in" data-aos-delay="500">شاهد أعمالنا</a>
        </section>
    </main>

    <section id="about" class="section">
        <h2 data-aos="fade-up">فلسفتنا في الإبداع والتنفيذ</h2>
        <div class="about-container" data-aos="fade-up" data-aos-delay="200">
            <div class="about-text">
                <h3>الجودة أولاً، الابتكار ثانياً.</h3>
                <p>نحن لا نكتفي بتقديم خدمة؛ نحن نقدم **تجربة متكاملة** تجمع بين دقة التصميم الرقمي وإتقان التنفيذ المادي. فلسفتنا تقوم على أن كل واجهة أو مطبوعة هي جزء من قصة علامتك التجارية. نضمن أن تكون اللمسات الفنية والتجهيزات الكهربائية ذات جودة عالية لضمان استمرارية تأثيرها.</p>
                <ul>
                    <li><i class="fas fa-drafting-compass"></i> **التكامل الهندسي:** دمج التصميم الجرافيكي مع التنفيذ الميداني.</li>
                    <li><i class="fas fa-hard-hat"></i> **جودة المواد:** استخدام مواد ذات متانة عالية في الواجهات والديكورات.</li>
                    <li><i class="fas fa-lightbulb"></i> **الإضاءة والنيون:** حلول إضاءة مبتكرة ولوحات نيون فنية.</li>
                    <li><i class="fas fa-calendar-check"></i> **دقة التسليم:** الالتزام بالمواعيد النهائية لجميع المراحل.</li>
                </ul>
            </div>
            <div class="about-image">
                <img src="images/about-us-placeholder.jpg" alt="صورة عن فلسفة العمل" style="max-width: 100%; height: auto; border-radius: 8px;">
            </div>
        </div>
    </section>
    
    <section id="services" class="section">
        <h2 data-aos="fade-up">خدماتنا الشاملة في عالم الدعاية</h2>
        
        <h3 class="category-title" data-aos="fade-up" data-aos-delay="100">الإبداع والتصميم الرقمي والمطبوع</h3>
        <div class="services-container">
            
            <div class="service-card" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-palette service-icon"></i> 
                <h3>الهوية البصرية والشعارات</h3>
                <p>تصميم متكامل للعلامات التجارية، يتضمن الشعارات، الألوان، وأنظمة الخطوط لتأسيس حضور قوي ومميز.</p>
            </div>
            
            <div class="service-card" data-aos="fade-up" data-aos-delay="300">
                <i class="fas fa-print service-icon"></i> 
                <h3>الطباعة العريضة (بنر وفينيل)</h3>
                <p>تنفيذ جميع أعمال الطباعة الخارجية والداخلية: البنرات، الفينيل، ستاندات العرض (Roll-up)، بجودة مقاومة للعوامل الجوية.</p>
            </div>
            
            <div class="service-card" data-aos="fade-up" data-aos-delay="400">
                <i class="fas fa-file-invoice service-icon"></i> 
                <h3>المطبوعات الورقية والبروشورات</h3>
                <p>تصميم وطباعة المطبوعات التجارية (فلايرات، بروشورات، بطاقات عمل، كتيبات) بلمسة احترافية وجودة ورق فاخرة.</p>
            </div>
        </div>

        <h3 class="category-title" data-aos="fade-up" data-aos-delay="500">التنفيذ المادي للواجهات والديكورات</h3>
        <div class="services-container">

            <div class="service-card" data-aos="fade-up" data-aos-delay="600">
                <i class="fas fa-store-alt service-icon"></i> 
                <h3>واجهات الكلادينج والحروف البارزة</h3>
                <p>تصميم وتنفيذ واجهات المحلات بتقنية الكلادينج والحروف الأكريلك البارزة المضيئة والمعدنية.</p>
            </div>
            
            <div class="service-card" data-aos="fade-up" data-aos-delay="700">
                <i class="fas fa-lightbulb service-icon"></i> 
                <h3>لوحات النيون والإضاءات الخاصة</h3>
                <p>تصميم وتنفيذ لوحات النيون الفنية المضيئة وأعمال الإضاءة والديكورات الضوئية للمحلات والمشاريع.</p>
            </div>
            
            <div class="service-card" data-aos="fade-up" data-aos-delay="800">
                <i class="fas fa-chair service-icon"></i> 
                <h3>ديكورات وتجهيز المحلات التجارية</h3>
                <p>تنفيذ الديكورات الداخلية للمطاعم والكافيهات والمحلات (تصميم ثلاثي الأبعاد، تنفيذ الأثاث، تجهيز الأرفف).</p>
            </div>
        </div>

        <h3 class="category-title" data-aos="fade-up" data-aos-delay="900">المنتجات الخاصة والدعم الفني</h3>
        <div class="services-container">
            
            <div class="service-card" data-aos="fade-up" data-aos-delay="1000">
                <i class="fas fa-mug-hot service-icon"></i> 
                <h3>الهدايا المطبوعة والشخصية</h3>
                <p>تجهيز الهدايا التذكارية للشركات والمدارس والأفراد (مج، ساعة، دروع، شهادات) وأي منتج خاص حسب الطلب.</p>
            </div>
            
            <div class="service-card" data-aos="fade-up" data-aos-delay="1100">
                <i class="fas fa-handshake service-icon"></i> 
                <h3>التعاون مع مكاتب الدعاية</h3>
                <p>الشريك التنفيذي لتنفيذ أعمال التركيب، التصميم، وتقديم الدعم الميداني لمكاتب الدعاية والإعلان.</p>
            </div>
            
            <div class="service-card" data-aos="fade-up" data-aos-delay="1200">
                <i class="fas fa-tools service-icon"></i> 
                <h3>الصيانة الفنية والكهربائية</h3>
                <p>صيانة كهرباء الإضاءات واللوحات الإعلانية وتجهيزات المحلات التجارية لضمان استمرارية التشغيل بكفاءة.</p>
            </div>
        </div>
    </section>

    <section id="portfolio" class="section">
        <h2 data-aos="fade-up">أحدث أعمالنا</h2>
        <div class="portfolio-grid gallery" id="image-gallery">
            
            <?php 
            // التأكد من وجود مشاريع ثم بدء حلقة التكرار
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
            
            <div class="portfolio-item" data-aos="zoom-in" data-aos-delay="100">
                <a href="<?php echo htmlspecialchars($row['main_url']); ?>" class="portfolio-link" title="<?php echo htmlspecialchars($row['title']); ?> - **<?php echo htmlspecialchars($row['description']); ?>**">
                    <img src="<?php echo htmlspecialchars($row['thumb_url']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                    <p><?php echo htmlspecialchars($row['title']); ?></p>
                </a>
            </div>
            
            <?php 
                } // نهاية حلقة while
            } else {
                // رسالة تظهر إذا لم يتم العثور على أي مشاريع
                echo "<p style='text-align:center; color:#fff; grid-column: 1 / -1;'>لم تتم إضافة أي مشاريع بعد! استخدم لوحة الإدارة لإضافة أعمالك.</p>";
            }
            ?>

        </div>
        <a href="portfolio-full.php" class="cta-button" style="margin-top: 40px;" data-aos="fade-up">شاهد جميع المشاريع</a>
    </section>

    <section id="contact" class="section">
        <h2 data-aos="fade-up">تواصل معنا لبدء مشروعك</h2>
        
        <div class="contact-main-btns" data-aos="fade-up" data-aos-delay="100">
             <a href="https://wa.me/XXXXXXXXXX" target="_blank" class="social-btn whatsapp-btn">
                <i class="fab fa-whatsapp"></i>
                <span>واتساب</span>
            </a>
            <a href="tel:+XXXXXXXXXX" class="social-btn phone-btn">
                <i class="fas fa-phone"></i>
                <span>اتصال</span>
            </a>
        </div>
        
        <p class="contact-subtitle" data-aos="fade-up" data-aos-delay="200">أو تابع آخر أعمالنا على منصات التواصل الاجتماعي:</p>

        <div class="social-contact-links" data-aos="fade-up" data-aos-delay="300">
            <a href="https://instagram.com/YourUsername" target="_blank" class="social-btn instagram-btn">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="https://facebook.com/YourPage" target="_blank" class="social-btn facebook-btn">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="https://tiktok.com/@YourUsername" target="_blank" class="social-btn tiktok-btn">
                <i class="fab fa-tiktok"></i>
            </a>
        </div>
        <p class="social-note">يرجى استبدال XXXXXXXX و YourUsername بروابطك الخاصة.</p>
    </section>

    <footer>
        <p>&copy; 2025. جميع الحقوق محفوظة لـ [اسمك/شركتك].</p>
        <div class="social-links">
            </div>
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