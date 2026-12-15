<?php
session_start();
include "db.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $role = $_POST["role"];

    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    if ($conn->query($sql)) {
        header("Location: manage_users.php?success=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: #fff; padding: 30px; border-radius: 10px; width: 380px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { background: #3b5998; color: #fff; padding: 12px; text-align: center; border-radius: 6px; margin-top: 0; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .save-btn { width: 100%; padding: 12px; background: #5cb85c; color: #fff; border: none; border-radius: 5px; font-size: 16px; margin-top: 20px; cursor: pointer; }
        .back-btn { display: block; text-align: center; margin-top: 15px; color: #3b5998; text-decoration: none; }
        .msg { color: green; text-align: center; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h2>إدارة المستخدمين</h2>
        <?php if (isset($_GET["success"])) echo "<p class='msg'>تم حفظ المستخدم بنجاح!</p>"; ?>
        <form method="POST">
            <label>اسم المستخدم</label>
            <input type="text" name="username" required>
            
            <label>كلمة السر</label>
            <input type="password" name="password" required>
            
            <label>نوع الحساب</label>
            <select name="role" required>
                <option value="admin">admin</option>
                <option value="enduser">enduser</option>
            </select>
            
            <button type="submit" class="save-btn">حفظ</button>
        </form>
        <a href="dashboard.php" class="back-btn">العودة للوحة التحكم</a>
    </div>
</body>
</html>
