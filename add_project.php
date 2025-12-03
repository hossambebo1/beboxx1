<?php
// تضمين ملف الاتصال (الذي يستخدم الآن إعدادات Localhost الصحيحة)
require_once "config.php";

// تعريف المتغيرات وإعدادها بقيم فارغة
$title = $description = "";
$error = "";
$title_err = $description_err = $thumb_err = $main_err = "";

// معالجة البيانات المرسلة عند إرسال النموذج
if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    // 1. التحقق من النصوص
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);

    if(empty($title)){ $title_err = "الرجاء إدخال عنوان المشروع."; }
    if(empty($description)){ $description_err = "الرجاء إدخال وصف المشروع."; }

    // 2. إعداد مجلد الرفع
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
    
    $thumb_url = $main_url = "";

    // 3. معالجة رفع الصورة المصغرة (Thumbnail)
    if(isset($_FILES["thumb_image"]) && $_FILES["thumb_image"]["error"] == 0){
        $unique_prefix = time() . "_thumb_"; 
        $thumb_filename = basename($_FILES["thumb_image"]["name"]);
        $thumb_url_path = $target_dir . $unique_prefix . $thumb_filename;
        
        if(move_uploaded_file($_FILES["thumb_image"]["tmp_name"], $thumb_url_path)){
            $thumb_url = $thumb_url_path; // حفظ المسار
        } else {
            $thumb_err = "فشل في رفع الصورة المصغرة إلى الخادم.";
        }
    } else {
        $thumb_err = "الرجاء اختيار صورة مصغرة.";
    }

    // 4. معالجة رفع الصورة الرئيسية (Main Image)
    if(isset($_FILES["main_image"]) && $_FILES["main_image"]["error"] == 0){
        $unique_prefix = time() . "_main_"; 
        $main_filename = basename($_FILES["main_image"]["name"]);
        $main_url_path = $target_dir . $unique_prefix . $main_filename;

        if(move_uploaded_file($_FILES["main_image"]["tmp_name"], $main_url_path)){
            $main_url = $main_url_path; // حفظ المسار
        } else {
            $main_err = "فشل في رفع الصورة الرئيسية إلى الخادم.";
        }
    } else {
        $main_err = "الرجاء اختيار صورة رئيسية.";
    }
    
    // 5. إدراج البيانات في قاعدة البيانات إذا لم تكن هناك أخطاء
    if(empty($title_err) && empty($description_err) && empty($thumb_err) && empty($main_err)){
        
        $sql = "INSERT INTO projects (title, description, thumb_url, main_url) VALUES (?, ?, ?, ?)";
         
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "ssss", $param_title, $param_description, $param_thumb_url, $param_main_url);
            
            $param_title = $title;
            $param_description = $description;
            $param_thumb_url = $thumb_url;
            $param_main_url = $main_url;
            
            if(mysqli_stmt_execute($stmt)){
                // تم الإدراج بنجاح، العودة إلى لوحة الإدارة
                header("location: admin_panel.php?msg=added");
                exit();
            } else{
                $error = "حدث خطأ في قاعدة البيانات أثناء الإدراج.";
            }

            mysqli_stmt_close($stmt);
        }
    }
    // ملاحظة: لا نغلق الاتصال هنا ليتمكن الكود من عرض النموذج أدناه

}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة مشروع جديد</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        /* التنسيقات الخاصة بنموذج إضافة المشروع */
        :root {
            --primary-color: #f7931e;
            --accent-color: #FFC107;
            --background-dark: #202020;
            --background-light: #2c2c2c;
            --text-light: #ffffff;
            --text-dark: #cccccc;
            --font-family: Tahoma, Arial, sans-serif;
        }
        
        body {
            background-color: var(--background-light) !important;
            font-family: var(--font-family); 
        }

        .wrapper {
            max-width: 600px;
            margin: 80px auto 40px auto; 
            padding: 30px;
            background-color: var(--background-dark); 
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
            text-align: right;
        }

        .wrapper h2 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: var(--text-light);
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #555; 
            border-radius: 4px;
            background-color: #333; 
            color: var(--text-light);
            font-family: var(--font-family); 
            transition: border-color 0.3s;
        }
        /* تنسيق خاص لحقل رفع الملفات ليكون واضحًا */
        input[type="file"] {
            padding: 10px;
            border: 1px solid #555;
            background-color: #333;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            outline: none;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .help-block {
            color: #f44336; 
            font-size: 0.9em;
            display: block;
            margin-top: 5px;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: #fff;
            padding: 12px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-size: 1.1em;
            font-family: var(--font-family);
        }

        .btn-primary:hover {
            background-color: var(--accent-color);
        }

        .btn-link {
            display: inline-block;
            margin-top: 10px;
            color: var(--text-dark);
            text-decoration: underline;
            font-family: var(--font-family);
            margin-right: 20px; 
        }

        .btn-link:hover {
            color: var(--primary-color);
        }
    </style>
</head>
<body style="background-color: var(--background-light);">
    <div class="wrapper">
        <h2>إضافة مشروع جديد (رفع الملفات)</h2>
        <?php if(!empty($error)) echo "<div class='help-block' style='color:#f7931e; text-align:center;'>".$error."</div>"; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
            
            <div class="form-group <?php echo (!empty($title_err)) ? 'has-error' : ''; ?>">
                <label for="title">عنوان المشروع:</label>
                <input type="text" name="title" id="title" class="form-control" value="<?php echo htmlspecialchars($title); ?>">
                <span class="help-block"><?php echo $title_err; ?></span>
            </div>
            
            <div class="form-group <?php echo (!empty($description_err)) ? 'has-error' : ''; ?>">
                <label for="description">وصف مختصر للمشروع:</label>
                <textarea name="description" id="description" class="form-control"><?php echo htmlspecialchars($description); ?></textarea>
                <span class="help-block"><?php echo $description_err; ?></span>
            </div>
            
            <div class="form-group <?php echo (!empty($thumb_err)) ? 'has-error' : ''; ?>">
                <label for="thumb_image">الصورة المصغرة (Thumbnail):</label>
                <input type="file" name="thumb_image" id="thumb_image" required>
                <span class="help-block"><?php echo $thumb_err; ?></span>
            </div>
            
            <div class="form-group <?php echo (!empty($main_err)) ? 'has-error' : ''; ?>">
                <label for="main_image">الصورة الرئيسية/الكبيرة (Main Image):</label>
                <input type="file" name="main_image" id="main_image" required>
                <span class="help-block"><?php echo $main_err; ?></span>
            </div>
            
            <div class="form-group" style="text-align: center;">
                <input type="submit" class="btn-primary" value="إضافة المشروع">
                <a href="admin_panel.php" class="btn-link">إلغاء والعودة</a>
            </div>
        </form>
    </div>
</body>
</html>