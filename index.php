<!-- index.php -->
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ตลาดออนไลน์</title>
<style>
body { font-family: Arial, sans-serif; max-width: 800px; margin: auto; padding: 20px; }
.product { border: 1px solid #ccc; padding: 10px; margin-bottom: 10px; }
</style>
</head>
<body>
<h1>ตลาดออนไลน์</h1>
<?php
$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($products as $p) {
echo "<div class='product'>";
echo "<h3>" . htmlspecialchars($p['name']) . "</h3>";
echo "<p>ราคา: " . htmlspecialchars($p['price']) . " บาท</p>";
echo "</div>";
}
?>
</body>
</html>