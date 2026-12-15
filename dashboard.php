<?php
session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .dashboard { background: #1a1a1a; color: #fff; padding: 30px; border-radius: 12px; width: 350px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
        h2 { margin-top: 0; margin-bottom: 25px; border-bottom: 1px solid #444; padding-bottom: 15px; }
        .btn { display: block; width: 100%; padding: 12px; margin: 12px 0; background: #3b5998; color: #fff; text-decoration: none; border-radius: 6px; font-size: 16px; box-sizing: border-box; }
        .btn:hover { background: #2d4373; }
        .logout { background: #d9534f; margin-top: 25px; }
        .logout:hover { background: #c9302c; }
    </style>
</head>
<body>
    <div class="dashboard">
        <h2>لوحة التحكم</h2>
        <a href="add_product.php" class="btn">انقر لإضافة منتج</a>
        <a href="manage_users.php" class="btn">انقر لإدارة المستخدمين</a>
        <a href="products.php" class="btn">انقر لعرض المنتجات</a>
        <a href="logout.php" class="btn logout">تسجيل خروج</a>
    </div>
</body>
</html>
