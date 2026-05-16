-- إنشاء جدول المستخدمين
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255)
);

-- إنشاء جدول الفئات
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(50)
);

-- إنشاء جدول الأخبار
CREATE TABLE news (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255),
    content TEXT,
    image_path VARCHAR(255),
    category_id INT,
    user_id INT,
    status ENUM('active', 'deleted') DEFAULT 'active',
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);
INSERT INTO categories (category_name) VALUES ('أخبار سياسية'), ('أخبار رياضية'), ('أخبار اقتصادية');