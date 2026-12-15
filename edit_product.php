<?php
session_start();
include "db.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"];
$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $price = $_POST["price"];
    $coupon = $_POST["coupon"];
    $remaining = $price - $coupon;

    if ($_FILES["image"]["name"] != "") {
        $image_name = time() . "_" . $_FILES["image"]["name"];
        $upload_path = "uploads/" . $image_name;
        move_uploaded_file($_FILES["image"]["tmp_name"], $upload_path);
    } else {
        $upload_path = $product["image"];
    }

    $sql = "UPDATE products SET name='$name', price=$price, coupon=$coupon, remaining=$remaining, image='$upload_path' WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: products.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>واجهة تعديل المنتجات</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: #fff; padding: 30px; border-radius: 10px; width: 400px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { background: #3b5998; color: #fff; padding: 12px; text-align: center; border-radius: 6px; margin-top: 0; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .update-btn { width: 100%; padding: 12px; background: #5cb85c; color: #fff; border: none; border-radius: 5px; font-size: 16px; margin-top: 20px; cursor: pointer; }
        .back-btn { display: block; text-align: center; margin-top: 15px; color: #3b5998; text-decoration: none; }
    </style>
    <script>
        function calcRemaining() {
            let price = parseFloat(document.getElementById("price").value) || 0;
            let coupon = parseFloat(document.getElementById("coupon").value) || 0;
            document.getElementById("remaining").value = price - coupon;
        }
    </script>
</head>
<body>
    <div class="box">
        <h2>واجهة تعديل المنتجات</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>اسم المنتج</label>
            <input type="text" name="name" value="<?php echo $product['name']; ?>" required>
            
            <label>سعر المنتج</label>
            <input type="number" step="0.01" id="price" name="price" value="<?php echo $product['price']; ?>" oninput="calcRemaining()" required>
            
            <label>كوبون الخصم</label>
            <input type="number" step="0.01" id="coupon" name="coupon" value="<?php echo $product['coupon']; ?>" oninput="calcRemaining()" required>
            
            <label>المبلغ المتبقي</label>
            <input type="number" step="0.01" id="remaining" name="remaining" value="<?php echo $product['remaining']; ?>" readonly required>
            
            <label>صورة المنتج (اختياري)</label>
            <input type="file" name="image" accept="image/*">
            
            <button type="submit" class="update-btn">تحديث</button>
        </form>
        <a href="products.php" class="back-btn">إلغاء والعودة</a>
    </div>
</body>
</html>
