<?php
require_once "config.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT p.product_id, p.name, p.description, p.price, p.stock, c.name AS category_name, s.supplier_name
    FROM products p
    JOIN categories c ON p.category_id = c.category_id
    JOIN suppliers s ON p.supplier_id = s.supplier_id
    WHERE p.product_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    die("Product not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $del = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $del->bind_param("i", $id);
    $del->execute();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Delete Product</h2>

<p>Are you sure you want to delete this product?</p>

<ul>
    <li><strong>Name:</strong> <?= htmlspecialchars($product['name']) ?></li>
    <li><strong>Description:</strong> <?= htmlspecialchars($product['description']) ?></li>
    <li><strong>Price:</strong> ₱<?= number_format((float)$product['price'], 2) ?></li>
    <li><strong>Stock:</strong> <?= (int)$product['stock'] ?></li>
    <li><strong>Category:</strong> <?= htmlspecialchars($product['category_name']) ?></li>
    <li><strong>Supplier:</strong> <?= htmlspecialchars($product['supplier_name']) ?></li>
</ul>

<form method="POST" style="display:inline;">
    <button type="submit">Yes, Delete</button>
</form>

<a href="index.php">Cancel</a>
</body>
</html>