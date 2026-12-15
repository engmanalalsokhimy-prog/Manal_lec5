<?php
session_start();
include "db.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $conn->query("DELETE FROM products WHERE id = $id");
    header("Location: products.php");
    exit;
}

$result = $conn->query("SELECT * FROM products");
$products = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>واجهة المنتجات</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #f4f6f9; padding: 20px; }
        .header { background: #3b5998; color: #fff; padding: 15px; text-align: center; border-radius: 8px; max-width: 800px; margin: 0 auto 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; max-width: 800px; margin: auto; }
        .card { background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 15px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .card img { width: 100%; height: 150px; object-fit: cover; border-radius: 6px; margin-bottom: 10px; }
        .info { background: #3b5998; color: #fff; padding: 6px; margin: 5px 0; border-radius: 4px; font-size: 14px; }
        .actions { display: flex; justify-content: space-between; margin-top: 12px; gap: 10px; }
        .btn-edit { flex: 1; background: #f0ad4e; color: #000; padding: 8px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        .btn-del { flex: 1; background: #d9534f; color: #fff; padding: 8px; text-decoration: none; border-radius: 4px; font-weight: bold; }
        .nav { text-align: center; margin-top: 25px; }
        .nav a { background: #1a1a1a; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 0 5px; }
    </style>
</head>
<body>
    <div class="header"><h2>واجهة المنتجات</h2></div>
    <div class="grid">
        <?php for ($i = 0; $i < count($products); $i++) { ?>
            <div class="card">
                <img src="<?php echo $products[$i]['image']; ?>">
                <div class="info">الاسم: <?php echo $products[$i]['name']; ?></div>
                <div class="info">السعر: <?php echo $products[$i]['price']; ?></div>
                <div class="info">الخصم: <?php echo $products[$i]['coupon']; ?></div>
                <div class="info">المتبقي: <?php echo $products[$i]['remaining']; ?></div>
                <div class="actions">
                    <a href="edit_product.php?id=<?php echo $products[$i]['id']; ?>" class="btn-edit">تعديل</a>
                    <a href="products.php?delete=<?php echo $products[$i]['id']; ?>" class="btn-del" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
                </div>
            </div>
        <?php } ?>
    </div>
    <div class="nav">
        <a href="add_product.php">إضافة منتج جديد</a>
        <a href="dashboard.php">لوحة التحكم</a>
    </div>
</body>
</html>
