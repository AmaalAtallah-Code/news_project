<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'db.php';

// عملية الحذف المنطقي (تغيير الحالة فقط)
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "UPDATE news SET status='deleted' WHERE id=$id");
    header("Location: dashboard.php");
}

// جلب الأخبار النشطة فقط
$result = mysqli_query($conn, "SELECT news.*, categories.category_name FROM news 
                               JOIN categories ON news.category_id = categories.id 
                               WHERE status='active'");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        img { width: 50px; }
    </style>
</head>
<body>
    <h1>مرحباً، <?php echo $_SESSION['user_name']; ?></h1>
    <nav>
        <a href="add_news.php">➕ إضافة خبر جديد</a> | 
        <a href="dashboard.php">📰 عرض الأخبار</a> | 
        <a href="deleted_news.php">🗑️ سلة المحذوفات</a> |
        <a href="logout.php">🚪 خروج</a>
    </nav>
    <hr>
    <table>
        <tr>
            <th>الصورة</th>
            <th>العنوان</th>
            <th>الفئة</th>
            <th>العمليات</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><img src="<?php echo $row['image_path']; ?>"></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['category_name']; ?></td>
            <td>
                <a href="edit_news.php?id=<?php echo $row['id']; ?>">✏️ تعديل</a> | 
                <a href="dashboard.php?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('هل أنت متأكد؟')">❌ حذف</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>