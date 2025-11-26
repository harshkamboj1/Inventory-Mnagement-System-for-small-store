<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
}
include "db.php";
$products = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Inventory Dashboard</h1>
<a href="add_product.php" class="btn">Add Product</a>
<a href="logout.php" class="btn logout">Logout</a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $products->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['quantity'] ?></td>
        <td><?= $row['price'] ?></td>
        <td>
            <a href="edit_product.php?id=<?= $row['id'] ?>">Edit</a> |
            <a onclick="return confirm('Delete?')" href="delete_product.php?id=<?= $row['id'] ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
