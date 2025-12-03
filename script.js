// ------------------------------------
// 1. وظيفة إخفاء الشاشة الافتتاحية (Preloader)
// ------------------------------------
window.addEventListener('load', function() {
    const preloader = document.getElementById('preloader');
    if (preloader) {
        // تأخير الحركة لمدة 5 ثواني (5000 مللي ثانية) قبل إضافة كلاس الاختفاء
        setTimeout(() => {
            // إضافة الكلاس الذي يغير الشفافية والحالة في CSS
            preloader.classList.add('loaded');
            
            // إزالة العنصر تمامًا من DOM بعد انتهاء الحركة (0.5 ثانية)
            setTimeout(() => {
                preloader.style.display = 'none';
            }, 500); // 500 مللي ثانية هي مدة حركة الـ fade-out في CSS
            
        }, 5000); //  هذا هو التأخير الرئيسي: 5 ثوانٍ
    }
});


// ------------------------------------
// 2. وظيفة شريط التنقل الثابت (Sticky Header)
// ------------------------------------
function handleScroll() {
    const header = document.querySelector('header');
    
    // Check if the user has scrolled down more than 50 pixels
    if (window.scrollY > 50) {
        // Add a class 'scrolled' to change the header style (Defined in style.css)
        header.classList.add('scrolled');
    } else {
        // Remove the class when the user scrolls back to the top
        header.classList.remove('scrolled');
    }
}

// Attach the handleScroll function to the window's scroll event
window.addEventListener('scroll', handleScroll);


// ------------------------------------
// 3. تفعيل SimpleLightbox Gallery
// ------------------------------------
document.addEventListener('DOMContentLoaded', (event) => {
    // نطبق المكتبة على جميع الروابط داخل الـ portfolio-grid التي تحمل كلاس 'portfolio-link'
    let gallery = new SimpleLightbox('.portfolio-grid a.portfolio-link', {
        /* خيارات إضافية لتحسين تجربة المستخدم */
        captionDelay: 10,
        showCounter: false,
        navText: ['&larr;', '&rarr;'], 
        closeText: '&times;', // تبديل كلمة إغلاق بعلامة X
        animationSpeed: 300,
        enableTouchKeyboard: true,
        /* تفعيل خاصية التكبير والتصغير */
        enableZoom: true,
        /* تفعيل عرض الوصف من سمة title */
        captionsData: 'title', 
        captionType: 'attr',
        captionPosition: 'bottom', // ظهور الوصف في الأسفل
    });
});