<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $buy_link = $_POST['buy_link'];

    $target_dir = "uploads/";
    $image_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // ✅ Prepared statement ব্যবহার করো
        $stmt = $conn->prepare("INSERT INTO products (name, price, category, image, buy_link) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsss", $name, $price, $category, $image_name, $buy_link);

        if ($stmt->execute()) {
            header("Location: admin_dashboard.php?msg=success");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Failed to upload image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {font-family: Arial, sans-serif; margin:0; background:#f4f6f9;}
        .container {
            max-width: 500px; margin: 50px auto; background: #fff;
            padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {text-align:center; color:#2c3e50;}
        input, select, button {
            width:100%; padding:12px; margin:8px 0; border:1px solid #ccc; border-radius:5px;
        }
        button {
            background:#3498db; color:#fff; border:none; font-size:16px; cursor:pointer;
        }
        button:hover {background:#2980b9;}
        a.back {display:block; text-align:center; margin-top:10px; color:#3498db; text-decoration:none;}
    </style>
</head>
<body>
    <div class="container">
        <h2>Add New Product</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Product Name" required>
            <input type="number" step="0.01" name="price" placeholder="Product Price" required>
            <select name="category" required>
                <option value="">-- Select Category --</option>
                <option value="Mens">Mens</option>
                <option value="Womens">Womens</option>
                <option value="Electronics">Electronics</option>
                <option value="Gadgets">Gadgets</option>
                <option value="Beauty">Beauty</option>
                <option value="Headphones">Headphones</option>
            </select>
            <input type="file" name="image" required>
            <input type="text" name="buy_link" placeholder="Buy Now Link" required>
            <button type="submit">Add Product</button>
        </form>
        <a href="admin_dashboard.php" class="back">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
