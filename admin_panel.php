<?php
// تضمين ملف الاتصال
require_once "config.php";

// جلب جميع المشاريع من قاعدة البيانات
$sql = "SELECT id, title, thumb_url FROM projects ORDER BY id DESC";
$result = mysqli_query($link, $sql);

// رسالة لتأكيد الحذف أو التعديل
$message = "";
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'deleted') {
        $message = "<div style='color: #25D366; font-weight: bold;'>تم حذف المشروع بنجاح.</div>";
    } elseif ($_GET['msg'] == 'updated') {
        $message = "<div style='color: #25D366; font-weight: bold;'>تم تعديل المشروع بنجاح.</div>";
    } elseif ($_GET['msg'] == 'added') { // رسالة الإضافة الجديدة
        $message = "<div style='color: #25D366; font-weight: bold;'>تم إضافة المشروع بنجاح!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المشاريع - لوحة التحكم</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #2c2c2c; color: #fff; direction: rtl; padding: 20px;}
        .container { max-width: 1000px; margin: auto; background: #202020; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.5); }
        h2 { color: #f7931e; text-align: center; }
        .action-link { float: left; margin-bottom: 20px; background-color: #f7931e; color: white; padding: 8px 15px; border-radius: 4px; text-decoration: none; }
        .action-link:hover { background-color: #e6801a; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #444; padding: 12px; text-align: right; }
        th { background-color: #333; color: #f7931e; }
        td { background-color: #2a2a2a; }
        .btn-edit, .btn-delete { padding: 5px 10px; border-radius: 4px; text-decoration: none; margin-left: 5px; font-size: 0.9em; }
        .btn-edit { background-color: #3498db; color: white; }
        .btn-delete { background-color: #e74c3c; color: white; }
        .thumb-img { width: 80px; height: 60px; object-fit: cover; border-radius: 4px; }
    </style>
    <script>
        function confirmDelete(id) {
            if (confirm("هل أنت متأكد من حذف هذا المشروع؟ لا يمكن التراجع عن هذا الإجراء.")) {
                // توجيه لصفحة الحذف مع تمرير ID
                window.location.href = 'delete_project.php?id=' + id;
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>إدارة المشاريع</h2>
        <?php echo $message; ?>
        
        <a href="add_project.php" class="action-link">+ إضافة مشروع جديد</a>
        <a href="index.php" class="action-link" style="margin-left: 10px; background-color: #444;">عرض الموقع</a>

        <div style="clear: both;"></div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>الصورة</th>
                        <th>العنوان</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><img src="<?php echo htmlspecialchars($row['thumb_url']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="thumb-img"></td>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td>
                            <a href="edit_project.php?id=<?php echo $row['id']; ?>" class="btn-edit">تعديل</a>
                            <a href="javascript:void(0);" onclick="confirmDelete(<?php echo $row['id']; ?>)" class="btn-delete">حذف</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center;">لا توجد مشاريع حالياً. يرجى البدء بإضافة مشروع جديد.</p>
        <?php endif; ?>
    </div>
</body>
</html>