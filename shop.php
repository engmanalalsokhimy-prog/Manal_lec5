<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$result = $conn->query("SELECT * FROM products");
$products = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>واجهة عرض منتجات المحل</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 750px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { background: #3b5998; color: #fff; padding: 12px; text-align: center; border-radius: 6px; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; text-align: center; }
        th, td { border: 1px solid #d9534f; padding: 10px; }
        th { background: #fce4e4; color: #333; }
        td img { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; }
        .logout { display: inline-block; margin-top: 20px; background: #d9534f; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>واجهة عرض منتجات المحل</h2>
        <table>
            <tr>
                <th>اسم المنتج</th>
                <th>سعر المنتج</th>
                <th>كوبون الخصم</th>
                <th>المبلغ المتبقي</th>
                <th>صورة المنتج</th>
            </tr>
            <?php for ($i = 0; $i < count($products); $i++) { ?>
                <tr>
                    <td><?php echo $products[$i]['name']; ?></td>
                    <td><?php echo $products[$i]['price']; ?></td>
                    <td><?php echo $products[$i]['coupon']; ?></td>
                    <td><?php echo $products[$i]['remaining']; ?></td>
                    <td><img src="<?php echo $products[$i]['image']; ?>"></td>
                </tr>
            <?php } ?>
        </table>
        <a href="logout.php" class="logout">تسجيل خروج</a>
    </div>
</body>
</html>
