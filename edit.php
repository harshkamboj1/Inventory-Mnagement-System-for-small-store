<?php
include "db.php";
$id = $_GET['id'];
$p = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];

    $conn->query("UPDATE products 
                  SET name='$name', quantity='$qty', price='$price' 
                  WHERE id=$id");
    header("Location: dashboard.php");
}
?>

<html>
<head><title>Edit</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Edit Product</h2>

<form method="POST">
    <input type="text" name="name" value="<?= $p['name'] ?>" required>
    <input type="number" name="qty" value="<?= $p['quantity'] ?>" required>
    <input type="number" step="0.01" name="price" value="<?= $p['price'] ?>" required>
    <button name="update">Update</button>
</form>
</body>
</html>
