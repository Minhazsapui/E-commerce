<?php
session_start();
require 'db_config.php';

$login_error = "";

// ---- Admin Login ----
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['admin_login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Prepared Statement ব্যবহার
    $stmt = $conn->prepare("SELECT id FROM admins WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $_SESSION['admin'] = $username;
        echo "<script>window.location='admin_dashboard.php';</script>"; // safer redirect
        exit();
    } else {
        $login_error = "Invalid User ID or Password!";
    }
}

// ---- Product Fetch ----
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f5f5f5; }

        /* Header */
        header { background: #333; color: #fff; padding: 15px 20px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; }
        header h1 { margin: 0; font-size: 24px; }
        header .actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        header button, header input[type="text"] { border: none; border-radius: 5px; padding: 8px 12px; }
        header button { background: #007bff; color: #fff; cursor: pointer; }
        header button:hover { background: #0056b3; }
        header input[type="text"] { width: 200px; }

        /* Tagline */
        .tagline { background: linear-gradient(90deg, #4facfe, #00f2fe); color: #fff; padding: 10px; text-align: center; font-size: 16px; font-weight: bold; }
        .tagline span { display: block; font-size: 14px; margin-top: 4px; }

        /* Filter */
        .filter-box { text-align: center; margin: 20px; }
        .filter-box select { padding: 10px; font-size: 15px; border-radius: 5px; border: 1px solid #ccc; }

        /* Product Grid */
        .product-container { display: grid; grid-template-columns: repeat(6, 1fr); gap: 20px; padding: 20px; }
        .product-card { background: #fff; border: 1px solid #ddd; border-radius: 10px; padding: 15px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .product-card:hover { transform: translateY(-5px); }
        .product-card img { max-width: 100%; border-radius: 6px; height: 150px; object-fit: cover; }
        .product-card h3 { margin: 10px 0 6px; font-size: 16px; }
        .product-card p { margin: 5px 0; font-size: 14px; color: #444; }
        .product-card button { background: #28a745; color: #fff; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; }
        .product-card button:hover { background: #218838; }

        /* Responsive Grid */
        @media (max-width: 1200px) {
            .product-container { grid-template-columns: repeat(4, 1fr); }
        }
        @media (max-width: 768px) {
            .product-container { grid-template-columns: repeat(2, 1fr); }
            header input[type="text"] { width: 140px; }
        }

        /* Modal */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); }
        .modal-content { background: #fff; margin: 10% auto; padding: 20px; border-radius: 8px; width: 350px; text-align: center; position: relative; }
        .modal-content h2 { margin-top: 0; }
        .close { position: absolute; top: 10px; right: 15px; font-size: 20px; cursor: pointer; color: #333; }
        .login-input { width: 90%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 5px; }
        .login-btn { background: #007bff; color: #fff; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; width: 100%; }
        .login-btn:hover { background: #0056b3; }
        .error-msg { color: red; margin-top: 10px; font-size: 14px; }

        /* Footer */
        footer { background: #222; color: #fff; text-align: center; padding: 15px; margin-top: 20px; font-size: 14px; height:30px; }
    </style>
</head>
<body>
    <header>
        <h1>Online Store</h1>
        <div class="actions">
            <input type="text" id="searchInput" placeholder="Search products...">
            <button onclick="document.getElementById('loginModal').style.display='block'">Admin Login</button>
        </div>
    </header>

    <!-- Tagline -->
    <div class="tagline">
        Discover exclusive online deals just like Amazon, Flipkart & Meesho. Shop smart, save big, all in one trusted place. 
        <span>আমাজন, ফ্লিপকার্ট, মিশোর মত এক্সক্লুসিভ অনলাইন অফার। স্মার্ট শপিং করুন, বেশি সেভ করুন – সব এক জায়গায়।</span>
    </div>

    <!-- Category Filter -->
    <div class="filter-box">
        <select id="categoryFilter" onchange="filterProducts()">
            <option value="All">All Products</option>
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
    </div>

    <!-- Products -->
    <div class="product-container" id="productContainer">
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <div class="product-card" data-category="<?php echo $row['category']; ?>" data-name="<?php echo strtolower($row['name']); ?>">
                <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                <h3><?php echo $row['name']; ?></h3>
                <p>Price: ₹<?php echo $row['price']; ?></p>
                <p>Category: <?php echo $row['category']; ?></p>
                <a href="<?php echo $row['buy_link']; ?>" target="_blank">
                    <button>Buy Now</button>
                </a>
            </div>
        <?php } ?>
    </div>

    <!-- Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('loginModal').style.display='none'">&times;</span>
            <h2>Admin Login</h2>
            <form method="POST" action="">
                <input type="text" name="username" class="login-input" placeholder="Username" required>
                <input type="password" name="password" class="login-input" placeholder="Password" required>
                <button type="submit" name="admin_login" class="login-btn">Login</button>
            </form>
            <?php if(!empty($login_error)) { echo "<p class='error-msg'>$login_error</p>"; } ?>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        © <?php echo date("Y"); ?> This web application is designed and developed by Minhazuddin Sapui| Visit my website <b><a style="color:red" href="http://minhaz1.netlify.app/">Click Here</a></b>
    </footer>

    <script>
        // Close modal on outside click
        window.onclick = function(event) {
            var modal = document.getElementById('loginModal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }

        // Category filter
        function filterProducts() {
            var filter = document.getElementById("categoryFilter").value;
            var cards = document.querySelectorAll(".product-card");
            cards.forEach(function(card) {
                if (filter === "All" || card.dataset.category === filter) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        }

        // Search filter
        document.getElementById("searchInput").addEventListener("keyup", function() {
            var value = this.value.toLowerCase();
            var cards = document.querySelectorAll(".product-card");
            cards.forEach(function(card) {
                var name = card.dataset.name;
                if (name.includes(value)) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        });
    </script>
</body>
</html>
