<?php
require_once "config.php";

$overall = $conn->query("
    SELECT 
        COUNT(*) AS total_products,
        COALESCE(SUM(stock), 0) AS total_stock,
        COALESCE(SUM(price * stock), 0) AS total_value,
        COALESCE(SUM(CASE WHEN stock < 20 THEN 1 ELSE 0 END), 0) AS low_stock_items
    FROM products
")->fetch_assoc();

$categoryReport = $conn->query("
    SELECT 
        c.name AS category_name,
        COUNT(p.product_id) AS products,
        COALESCE(SUM(p.stock), 0) AS total_stock,
        COALESCE(SUM(p.price * p.stock), 0) AS total_value,
        COALESCE(AVG(p.price), 0) AS average_price
    FROM categories c
    LEFT JOIN products p ON c.category_id = p.category_id
    GROUP BY c.category_id, c.name
    ORDER BY total_value DESC
");

$supplierReport = $conn->query("
    SELECT 
        s.supplier_name,
        COUNT(p.product_id) AS products,
        COALESCE(SUM(p.stock), 0) AS total_stock
    FROM suppliers s
    LEFT JOIN products p ON s.supplier_id = p.supplier_id
    GROUP BY s.supplier_id, s.supplier_name
    ORDER BY total_stock DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inventory Reports</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0 30px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #f2f2f2; }
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin: 20px 0; }
        .card { border: 1px solid #ccc; padding: 15px; border-radius: 8px; background: #f9f9f9; }
    </style>
</head>
<body>

<h2>Inventory Reports</h2>
<p><a href="index.php">← Back to Product List</a></p>

<div class="cards">
    <div class="card"><strong>Total Products</strong><br><?= (int)$overall['total_products'] ?></div>
    <div class="card"><strong>Total Stock</strong><br><?= (int)$overall['total_stock'] ?></div>
    <div class="card"><strong>Total Value</strong><br>₱<?= number_format((float)$overall['total_value'], 2) ?></div>
    <div class="card"><strong>Low Stock Items</strong><br><?= (int)$overall['low_stock_items'] ?></div>
</div>

<h3>Per-Category Breakdown</h3>
<table>
    <tr>
        <th>Category</th>
        <th>Product Count</th>
        <th>Total Stock</th>
        <th>Total Value</th>
        <th>Average Price</th>
    </tr>
    <?php while ($row = $categoryReport->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['category_name']) ?></td>
            <td><?= (int)$row['products'] ?></td>
            <td><?= (int)$row['total_stock'] ?></td>
            <td>₱<?= number_format((float)$row['total_value'], 2) ?></td>
            <td>₱<?= number_format((float)$row['average_price'], 2) ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<h3>Per-Supplier Breakdown</h3>
<table>
    <tr>
        <th>Supplier</th>
        <th>Product Count</th>
        <th>Total Stock</th>
    </tr>
    <?php while ($row = $supplierReport->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['supplier_name']) ?></td>
            <td><?= (int)$row['products'] ?></td>
            <td><?= (int)$row['total_stock'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>