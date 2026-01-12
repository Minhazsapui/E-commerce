<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$success_message = "";

// ✅ Delete Product (Prepared Statement)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success_message = "Product deleted successfully!";
    }
    $stmt->close();
}

// ✅ Fetch Products
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
        }
        header {
            background: #2c3e50;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        header h2 {
            margin: 0;
            font-size: 20px;
        }
        header a {
            color: #fff;
            text-decoration: none;
            background: #e74c3c;
            padding: 8px 15px;
            border-radius: 5px;
            transition: 0.3s;
            font-size: 14px;
        }
        header a:hover {
            background: #c0392b;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 10px;
        }
        .success-message {
            background: #2ecc71;
            color: white;
            padding: 12px;
            margin: 10px 0;
            border-radius: 5px;
            text-align: center;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 15px;
        }
        .product-card {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0px 0px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        .product-card img {
            max-width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 6px;
        }
        .product-card h4 {
            margin: 10px 0 5px;
            font-size: 16px;
            color: #2c3e50;
        }
        .product-card p {
            margin: 5px 0;
            font-size: 14px;
            color: #555;
        }
        .delete-btn {
            display: inline-block;
            margin-top: 8px;
            padding: 6px 12px;
            background: #e74c3c;
            color: white;
            border-radius: 5px;
            font-size: 13px;
            text-decoration: none;
        }
        .delete-btn:hover {
            background: #c0392b;
        }

        /* ✅ Responsive Grid */
        @media (max-width: 1024px) {
            .product-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }
        @media (max-width: 768px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* ✅ Popup */
        .popup {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            display: none;
            justify-content: center;
            align-items: center;
        }
        .popup-content {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            width: 90%;
            max-width: 400px;
        }
        .popup-content h3 {
            margin-top: 0;
            text-align: center;
            color: #2c3e50;
        }
        .popup-content input, .popup-content select, .popup-content button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .popup-content button {
            background: #3498db;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }
        .popup-content button:hover {
            background: #2980b9;
        }
        .close-btn {
            float: right;
            cursor: pointer;
            font-size: 18px;
            color: #333;
        }
    </style>
</head>
<body>
    <header>
        <h2>Admin Dashboard</h2>
        <div>
            <a href="#" onclick="openPopup()">Add Product</a>
            <a href="logout.php">Logout</a>
        </div>
    </header>

    <div class="container">
        <?php if ($success_message) { ?>
            <div class="success-message"><?php echo $success_message; ?></div>
        <?php } ?>

        <div class="product-grid">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="product-card">
                    <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Product">
                    <h4><?php echo htmlspecialchars($row['name']); ?></h4>
                    <p>₹<?php echo htmlspecialchars($row['price']); ?></p>
                    <p><?php echo htmlspecialchars($row['category']); ?></p>
                    <a href="?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- ✅ Popup Form -->
    <div class="popup" id="popupForm">
        <div class="popup-content">
            <span class="close-btn" onclick="closePopup()">&times;</span>
            <h3>Add New Product</h3>
            <form action="add_product.php" method="POST" enctype="multipart/form-data">
                <input type="text" name="name" placeholder="Product Name" required>
                <input type="number" step="0.01" name="price" placeholder="Product Price" required>
                <select name="category" required>
                    <option value="">-- Select Category --</option>
                    <option value="Men's Fashion">Men's Fashion</option>
                    <option value="Women's Fashion">Women's Fashion</option>
                    <option value="Kids & Baby">Kids & Baby</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Home & Kitchen">Home & Kitchen</option>
                    <option value="Beauty & Personal Care">Beauty & Personal Care</option>
                    <option value="Appliances">Appliances</option>
                    <option value="Grocery & Food">Grocery & Food</option>
                    <option value="Books & Stationery">Books & Stationery</option>
                    <option value="Sports & Fitness">Sports & Fitness</option>
                    <option value="Automobile Accessories">Automobile Accessories</option>
                    <option value="Jewellery & Accessories">Jewellery & Accessories</option>
                    <option value="Pet Supplies">Pet Supplies</option>
                </select>
                <input type="file" name="image" required>
                <input type="text" name="buy_link" placeholder="Buy Now Link" required>
                <button type="submit">Add Product</button>
            </form>
        </div>
    </div>

    <script>
        function openPopup() {
            document.getElementById("popupForm").style.display = "flex";
        }
        function closePopup() {
            document.getElementById("popupForm").style.display = "none";
        }
    </script>
</body>
</html>
