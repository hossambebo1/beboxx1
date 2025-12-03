<?php
// إعدادات الاتصال بقاعدة البيانات
define('DB_SERVER', 'localhost'); // عنوان السيرفر المحلي
define('DB_USERNAME', 'root');    // اسم المستخدم الافتراضي لـ XAMPP
define('DB_PASSWORD', '');        // كلمة المرور الافتراضية لـ XAMPP (فارغة)
define('DB_NAME', 'portfolio_db'); // اسم قاعدة البيانات الذي اخترته

/* محاولة الاتصال بقاعدة البيانات */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// التحقق من الاتصال
if($link === false){
    die("خطأ في الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}
?>