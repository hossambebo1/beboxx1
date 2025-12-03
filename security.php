<?php
// تفعيل نظام الجلسات (Sessions)
session_start();

// تحديد كلمة مرور بسيطة (قم بتغييرها إلى كلمة مرور قوية)
define('ADMIN_PASSWORD', 'YourStrongPassword123'); 

// 1. معالجة الإدخال عند محاولة تسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['password'])) {
    if ($_POST['password'] === ADMIN_PASSWORD) {
        // إذا كانت كلمة المرور صحيحة، يتم تعيين متغير الجلسة
        $_SESSION['logged_in'] = true;
        // إعادة التوجيه لصفحة الإدارة
        header("location: admin_panel.php");
        exit;
    } else {
        $login_error = "كلمة المرور غير صحيحة.";
    }
}

// 2. التحقق من حالة تسجيل الدخول لكل ملف إداري
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // إذا لم يكن مسجلاً للدخول، نعرض نموذج الدخول
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #2c2c2c; color: #fff; direction: rtl; padding: 50px; text-align: center; }
        .login-box { max-width: 350px; margin: auto; background: #202020; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.5); }
        h2 { color: #f7931e; margin-bottom: 20px; }
        input[type="password"] { width: 100%; padding: 10px; border: 1px solid #444; border-radius: 4px; background: #333; color: #fff; box-sizing: border-box; margin-bottom: 15px; }
        .btn { background-color: #f7931e; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; }
        .error { color: #ff6b6b; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>تسجيل دخول الإدارة</h2>
        <?php if (isset($login_error)) echo "<div class='error'>".$login_error."</div>"; ?>
        <form method="post" action="">
            <input type="password" name="password" placeholder="كلمة المرور" required>
            <input type="submit" class="btn" value="دخول">
        </form>
    </div>
</body>
</html>
<?php
    // إيقاف تنفيذ أي كود آخر في الملفات الإدارية
    exit;
}
?>