<?php
require_once "config.php";

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

$where = "WHERE 1=1";

if ($search !== '') {
    $searchEsc = $conn->real_escape_string($search);
    $where .= " AND p.name LIKE '%$searchEsc%'";
}

if ($category !== '') {
    $categoryEsc = $conn->real_escape_string($category);
    $where .= " AND c.name = '$categoryEsc'";
}

$sql = "
    SELECT 
        p.product_id,
        p.name AS product_name,
        p.price,
        p.stock,
        c.name AS category_name,
        s.supplier_name
    FROM products p
    JOIN categories c ON p.category_id = c.category_id
    JOIN suppliers s ON p.supplier_id = s.supplier_id
    $where
    ORDER BY p.product_id DESC
";

$result = $conn->query($sql);

$categories = $conn->query("SELECT DISTINCT name FROM categories ORDER BY name");

$statsSql = "
    SELECT 
        COUNT(*) AS total_products,
        COALESCE(SUM(p.stock), 0) AS total_stock,
        COALESCE(SUM(p.price * p.stock), 0) AS total_value,
        COALESCE(SUM(CASE WHEN p.stock < 20 THEN 1 ELSE 0 END), 0) AS low_stock_count
    FROM products p
    JOIN categories c ON p.category_id = c.category_id
    JOIN suppliers s ON p.supplier_id = s.supplier_id
    $where
";
$stats = $conn->query($statsSql)->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div>
    <h2>Inventory Products</h2>
    <div>
        <a href="add.php">+ Add Product</a> |
        <a href="register.php">Register User</a> |
        <a href="report.php">View Reports</a>
    </div>
</div>

<form method="GET">
    <input type="text" name="search" placeholder="Search product name"
           value="<?= htmlspecialchars($search) ?>">

    <select name="category">
        <option value="">All Categories</option>
        <?php while ($c = $categories->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($c['name']) ?>"
                <?= ($category === $c['name']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <button type="submit">Search</button>
    <a href="index.php">Reset</a>
</form>

<div>
    <p><strong>Total Products:</strong> <?= (int)$stats['total_products'] ?></p>
    <p><strong>Total Stock:</strong> <?= (int)$stats['total_stock'] ?></p>
    <p><strong>Total Inventory Value:</strong> ₱<?= number_format((float)$stats['total_value'], 2) ?></p>
    <p><strong>Low Stock Items:</strong> <?= (int)$stats['low_stock_count'] ?></p>
</div>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Product</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Category</th>
        <th>Supplier</th>
        <th>Actions</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= (int)$row['product_id'] ?></td>
                <td><?= htmlspecialchars($row['product_name']) ?></td>
                <td>₱<?= number_format((float)$row['price'], 2) ?></td>
                <td><?= (int)$row['stock'] ?></td>
                <td><?= htmlspecialchars($row['category_name']) ?></td>
                <td><?= htmlspecialchars($row['supplier_name']) ?></td>
                <td>
                    <a href="edit.php?id=<?= (int)$row['product_id'] ?>">Edit</a>
                    <a href="delete.php?id=<?= (int)$row['product_id'] ?>"
                       onclick="return confirm('Are you sure you want to delete this product?');">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="7">No products found.</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>