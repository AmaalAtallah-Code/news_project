<?php
session_start();
include 'db.php';

// جلب الأخبار التي حالتها 'deleted' فقط
$result = mysqli_query($conn, "SELECT news.*, categories.category_name FROM news 
                               JOIN categories ON news.category_id = categories.id 
                               WHERE status='deleted'");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>سلة المحذوفات</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        img { width: 60px; height: auto; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>🗑️ الأخبار المحذوفة (سلة المحذوفات)</h1>
    <a href="dashboard.php">⬅️ العودة للوحة التحكم</a>
    <hr>
    <table>
        <tr>
            <th>الصورة</th>
            <th>عنوان الخبر</th>
            <th>الفئة</th>
            <th>الحالة</th>
        </tr>
        <?php if(mysqli_num_rows($result) > 0) { 
            while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><img src="<?php echo $row['image_path']; ?>"></td>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['category_name']; ?></td>
                <td style="color: red;">محذوف</td>
            </tr>
            <?php } 
        } else { ?>
            <tr><td colspan="4">لا توجد أخبار محذوفة حالياً.</td></tr>
        <?php } ?>
    </table>
</body>
</html>