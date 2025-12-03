<?php
require_once "security.php";
require_once "config.php";

$id = $title = $description = $thumb_url = $main_url = "";
$title_err = $description_err = $thumb_err = $main_err = "";

// 1. معالجة البيانات عند إرسال النموذج (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // يجب أن يكون الـ ID موجوداً في حقل مخفي (hidden field)
    $id = $_POST["id"];

    // أ. التحقق من صحة العنوان
    if (empty(trim($_POST["title"]))) {
        $title_err = "الرجاء إدخال عنوان المشروع.";
    } else {
        $title = trim($_POST["title"]);
    }

    // ب. التحقق من صحة الوصف
    if (empty(trim($_POST["description"]))) {
        $description_err = "الرجاء إدخال وصف المشروع.";
    } else {
        $description = trim($_POST["description"]);
    }
    
    // ج. جلب مسارات الصور القديمة من الحقول المخفية
    $old_thumb_url = $_POST["old_thumb_url"];
    $old_main_url = $_POST["old_main_url"];
    $new_thumb_url = $old_thumb_url; // نبدأ بمسار الصورة القديمة
    $new_main_url = $old_main_url;   // نبدأ بمسار الصورة القديمة

    // د. معالجة رفع الصور الجديدة (Thumbnail)
    if (isset($_FILES["thumb_img"]) && $_FILES["thumb_img"]["error"] == 0 && $_FILES["thumb_img"]["size"] > 0) {
        $target_dir = "uploads/";
        $thumb_filename = basename($_FILES["thumb_img"]["name"]);
        $target_thumb_file = $target_dir . time() . "_" . $thumb_filename; // اسم فريد
        
        if (move_uploaded_file($_FILES["thumb_img"]["tmp_name"], $target_thumb_file)) {
            $new_thumb_url = $target_thumb_file;
            // حذف الصورة المصغرة القديمة
            if (!empty($old_thumb_url) && file_exists($old_thumb_url)) {
                unlink($old_thumb_url);
            }
        } else {
            $thumb_err = "حدث خطأ أثناء رفع الصورة المصغرة.";
        }
    }

    // هـ. معالجة رفع الصور الجديدة (Main Image)
    if (isset($_FILES["main_img"]) && $_FILES["main_img"]["error"] == 0 && $_FILES["main_img"]["size"] > 0) {
        $target_dir = "uploads/";
        $main_filename = basename($_FILES["main_img"]["name"]);
        $target_main_file = $target_dir . time() . "_" . $main_filename; // اسم فريد

        if (move_uploaded_file($_FILES["main_img"]["tmp_name"], $target_main_file)) {
            $new_main_url = $target_main_file;
            // حذف الصورة الرئيسية القديمة
            if (!empty($old_main_url) && file_exists($old_main_url)) {
                unlink($old_main_url);
            }
        } else {
            $main_err = "حدث خطأ أثناء رفع الصورة الرئيسية.";
        }
    }
    
    // و. تحديث قاعدة البيانات إذا لم يكن هناك أخطاء
    if (empty($title_err) && empty($description_err) && empty($thumb_err) && empty($main_err)) {
        $sql = "UPDATE projects SET title=?, description=?, thumb_url=?, main_url=? WHERE id=?";
         
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssssi", $param_title, $param_description, $param_thumb, $param_main, $param_id);
            
            $param_title = $title;
            $param_description = $description;
            $param_thumb = $new_thumb_url;
            $param_main = $new_main_url;
            $param_id = $id;

            if (mysqli_stmt_execute($stmt)) {
                // تم التعديل بنجاح، قم بالتوجيه إلى لوحة الإدارة
                header("location: admin_panel.php?msg=updated");
                exit();
            } else {
                echo "حدث خطأ ما. يرجى المحاولة مرة أخرى لاحقاً. خطأ MySQL: " . mysqli_error($link);
            }
            mysqli_stmt_close($stmt);
        }
    }

} else {
    // 2. معالجة البيانات عند الدخول للصفحة لأول مرة (GET)
    if (isset($_GET["id"]) && !empty(trim($_GET["id"]))) {
        $id = trim($_GET["id"]);
        
        $sql = "SELECT title, description, thumb_url, main_url FROM projects WHERE id = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "i", $param_id);
            $param_id = $id;
            
            if (mysqli_stmt_execute($stmt)) {
                $result = mysqli_stmt_get_result($stmt);
    
                if (mysqli_num_rows($result) == 1) {
                    // جلب بيانات المشروع لملء النموذج
                    $row = mysqli_fetch_assoc($result);
                    $title = $row["title"];
                    $description = $row["description"];
                    $thumb_url = $row["thumb_url"];
                    $main_url = $row["main_url"];
                } else {
                    // لم يتم العثور على المشروع
                    header("location: admin_panel.php");
                    exit();
                }
            } else {
                echo "عفواً! حدث خطأ في الاستعلام.";
            }
            mysqli_stmt_close($stmt);
        }
        
    } else {
        // إذا لم يتم تمرير ID: توجيه لصفحة الإدارة
        header("location: admin_panel.php");
        exit();
    }
}
mysqli_close($link);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل مشروع</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #2c2c2c; color: #fff; direction: rtl; padding: 20px;}
        .container { max-width: 600px; margin: auto; background: #202020; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.5); }
        h2 { color: #f7931e; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #f7931e; }
        input[type="text"], textarea { width: 100%; padding: 10px; border: 1px solid #444; border-radius: 4px; box-sizing: border-box; background-color: #333; color: #fff; }
        .help-block { color: #e74c3c; font-size: 0.9em; margin-top: 5px; display: block; }
        .btn-submit { background-color: #f7931e; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; float: right; }
        .btn-cancel { background-color: #555; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; float: left; text-decoration: none; }
        .image-preview { margin-top: 10px; }
        .image-preview img { max-width: 100px; height: auto; border-radius: 4px; border: 1px solid #f7931e; }
    </style>
</head>
<body>
    <div class="container">
        <h2>تعديل مشروع (ID: <?php echo $id; ?>)</h2>
        <p>يرجى تعديل قيم الإدخال وتأكيد التغييرات لتحديث المشروع.</p>
        
        <form action="<?php echo htmlspecialchars(basename($_SERVER['REQUEST_URI'])); ?>" method="post" enctype="multipart/form-data">
            
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <input type="hidden" name="old_thumb_url" value="<?php echo htmlspecialchars($thumb_url); ?>">
            <input type="hidden" name="old_main_url" value="<?php echo htmlspecialchars($main_url); ?>">
            
            <div class="form-group <?php echo (!empty($title_err)) ? 'has-error' : ''; ?>">
                <label>عنوان المشروع</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>">
                <span class="help-block"><?php echo $title_err;?></span>
            </div>

            <div class="form-group <?php echo (!empty($description_err)) ? 'has-error' : ''; ?>">
                <label>وصف المشروع</label>
                <textarea name="description" rows="5"><?php echo htmlspecialchars($description); ?></textarea>
                <span class="help-block"><?php echo $description_err;?></span>
            </div>

            <hr style="border-color: #444;">

            <div class="form-group <?php echo (!empty($thumb_err)) ? 'has-error' : ''; ?>">
                <label>الصورة المصغرة (Thumbnail)</label>
                <input type="file" name="thumb_img">
                <span class="help-block"><?php echo $thumb_err;?></span>
                <div class="image-preview">
                    <p>الصورة الحالية:</p>
                    <img src="<?php echo htmlspecialchars($thumb_url); ?>" alt="Thumbnail">
                </div>
            </div>

            <div class="form-group <?php echo (!empty($main_err)) ? 'has-error' : ''; ?>">
                <label>الصورة الرئيسية</label>
                <input type="file" name="main_img">
                <span class="help-block"><?php echo $main_err;?></span>
                <div class="image-preview">
                    <p>الصورة الحالية:</p>
                    <img src="<?php echo htmlspecialchars($main_url); ?>" alt="Main Image">
                </div>
            </div>

            <div class="form-group" style="overflow: auto;">
                <input type="submit" class="btn-submit" value="حفظ التعديلات">
                <a href="admin_panel.php" class="btn-cancel">إلغاء</a>
            </div>
        </form>
    </div>
</body>
</html>