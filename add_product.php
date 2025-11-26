<?php
include "db.php";

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];

    $conn->query("INSERT INTO products (name, quantity, price) 
                  VALUES ('$name', '$qty', '$price')");
    header("Location: dashboard.php");
}
?>

<html>
<head>
<title>Add Product</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Add New Product</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Product Name" required>
    <input type="number" name="qty" placeholder="Quantity" required>
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <button name="add">Save</button>
</form>
</body>
</html>
