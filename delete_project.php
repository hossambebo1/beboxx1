<?php
require_once "security.php";
require_once "config.php";

// التأكد من وجود ID للمشروع المراد حذفه
if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
    $id = trim($_GET["id"]);

    // 1. جلب مسارات الصور أولاً لحذفها من مجلد الخادم
    $sql_fetch = "SELECT thumb_url, main_url FROM projects WHERE id = ?";
    if ($stmt_fetch = mysqli_prepare($link, $sql_fetch)) {
        mysqli_stmt_bind_param($stmt_fetch, "i", $id);
        if (mysqli_stmt_execute($stmt_fetch)) {
            $result = mysqli_stmt_get_result($stmt_fetch);
            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
                $thumb_path = $row['thumb_url'];
                $main_path = $row['main_url'];
                
                // حذف الملفات من مجلد uploads
                if (!empty($thumb_path) && file_exists($thumb_path)) {
                    unlink($thumb_path);
                }
                if (!empty($main_path) && file_exists($main_path)) {
                    unlink($main_path);
                }
            }
        }
        mysqli_stmt_close($stmt_fetch);
    }
    
    // 2. حذف المشروع من قاعدة البيانات
    $sql_delete = "DELETE FROM projects WHERE id = ?";
    if ($stmt_delete = mysqli_prepare($link, $sql_delete)) {
        mysqli_stmt_bind_param($stmt_delete, "i", $id);
        if (mysqli_stmt_execute($stmt_delete)) {
            // توجيه المستخدم لصفحة الإدارة مع رسالة نجاح
            header("location: admin_panel.php?msg=deleted");
            exit();
        } else {
            echo "خطأ! لم يتم الحذف من قاعدة البيانات.";
        }
        mysqli_stmt_close($stmt_delete);
    }
    mysqli_close($link);
} else {
    // إذا لم يتم تحديد ID، يتم طباعة رسالة الخطأ المبرمجة
    die("خطأ في تمرير البيانات: لم يتم تحديد رقم المشروع (ID)"); 
}
?>