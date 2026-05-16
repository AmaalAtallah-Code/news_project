<?php
include 'db.php';
$id = $_GET['id'];
$news = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM news WHERE id=$id"));
$categories = mysqli_query($conn, "SELECT * FROM categories");

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    mysqli_query($conn, "UPDATE news SET title='$title', content='$content' WHERE id=$id");
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<body>
    <h2>تعديل الخبر</h2>
    <form method="POST">
        <input type="text" name="title" value="<?php echo $news['title']; ?>"><br><br>
        <textarea name="content"><?php echo $news['content']; ?></textarea><br><br>
        <button type="submit" name="update">حفظ التعديلات</button>
    </form>
</body>
</html>