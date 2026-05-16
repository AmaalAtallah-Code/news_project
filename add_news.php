<?php
session_start();
include 'db.php';

// التأكد من أن المستخدم سجل دخوله
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 1. جلب الفئات من قاعدة البيانات لعرضها في القائمة المنسدلة
$categories = mysqli_query($conn, "SELECT * FROM categories");

if (isset($_POST['submit_news'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category_id = $_POST['category_id'];
    $user_id = $_SESSION['user_id'];

    // 2. معالجة رفع الصورة
    $image_name = $_FILES['image']['name'];
    $target = "uploads/" . basename($image_name);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        // 3. إدخال البيانات في الجدول
        $sql = "INSERT INTO news (title, content, image_path, category_id, user_id, status) 
                VALUES ('$title', '$content', '$target', '$category_id', '$user_id', 'active')";
        
        if (mysqli_query($conn, $sql)) {
            echo "<p style='color:green;'>تم إضافة الخبر بنجاح!</p>";
        } else {
            echo "خطأ في الإضافة: " . mysqli_error($conn);
        }
    } else {
        echo "فشل رفع الصورة.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة خبر جديد</title>
</head>
<body>
    <h2>إضافة خبر جديد</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="عنوان الخبر" required><br><br>
        
        <textarea name="content" placeholder="تفاصيل الخبر" rows="5" required></textarea><br><br>
        
        <label>اختر فئة الخبر:</label>
        <select name="category_id" required>
            <?php while($row = mysqli_fetch_assoc($categories)) { ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['category_name']; ?></option>
            <?php } ?>
        </select><br><br>

        <label>صورة الخبر:</label>
        <input type="file" name="image" accept="image/*" required><br><br>

        <button type="submit" name="submit_news">نشر الخبر</button>
    </form>
    <br>
    <a href="dashboard.php">العودة للوحة التحكم</a>
</body>
</html>