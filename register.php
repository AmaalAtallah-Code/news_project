<?php
include 'db.php';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // تشفير كلمة المرور للأمان

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>تم إنشاء الحساب بنجاح! يمكنك الآن تسجيل الدخول.</p>";
    } else {
        echo "خطأ: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب جديد</title>
</head>
<body>
    <h2>إنشاء حساب مستخدم جديد</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="الاسم الكامل" required><br><br>
        <input type="email" name="email" placeholder="البريد الإلكتروني" required><br><br>
        <input type="password" name="password" placeholder="كلمة المرور" required><br><br>
        <button type="submit" name="register">تسجيل الحساب</button>
    </form>
    <p>لديك حساب بالفعل؟ <a href="login.php">سجل دخولك هنا</a></p>
</body>
</html>