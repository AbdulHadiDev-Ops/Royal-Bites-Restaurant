
<?php
$categories = [
    "All", "Starters", "BBQ", "Burgers", "Pizza",
    "Pakistani", "Chinese", "Desserts", "Drinks"
];

// Category images used as reliable fallbacks
$categoryImages = [
    "Starters"  => "photo-1573080496219-bb080dd4f877",
    "BBQ"       => "photo-1544025162-d76694265947",
    "Burgers"   => "photo-1568901346375-23c9450c58cd",
    "Pizza"     => "photo-1513104890138-7c749659a591",
    "Pakistani" => "photo-1563379091339-03246963d96c",
    "Chinese"   => "photo-1585032226651-759b368d7246",
    "Desserts"  => "photo-1578985545062-69928b1d9587",
    "Drinks"    => "photo-1572490122747-3968b75cc699"
];

$foods = [
    ["Chicken Wings", "Starters", 899, "photo-1527477396000-e27163b481c2"],
    ["French Fries", "Starters", 499, "photo-1573080496219-bb080dd4f877"],
    ["Chicken Nuggets", "Starters", 699, "photo-1562967914-608f82629710"],
    ["Garlic Bread", "Starters", 549, "photo-1619531040576-f9416740661e"],
    ["Chicken Strips", "Starters", 799, "photo-1562967914-608f82629710"],

    ["Chicken Tikka", "BBQ", 899, "photo-1599487488170-d11ec9c172f0"],
    ["Chicken Malai Boti", "BBQ", 1199, "photo-1544025162-d76694265947"],
    ["Beef Seekh Kebab", "BBQ", 999, "photo-1529042410759-befb1204b468"],
    ["Chicken Reshmi Kebab", "BBQ", 1099, "photo-1555939594-58d7cb561ad1"],
    ["Royal BBQ Platter", "BBQ", 2499, "photo-1544025162-d76694265947"],

    ["Classic Beef Burger", "Burgers", 999, "photo-1568901346375-23c9450c58cd"],
    ["Zinger Burger", "Burgers", 899, "photo-1561758033-d89a9ad46330"],
    ["Chicken Cheese Burger", "Burgers", 999, "photo-1553979459-d2229ba7433a"],
    ["Double Patty Burger", "Burgers", 1499, "photo-1550547660-d9450f859349"],
    ["Royal Special Burger", "Burgers", 1599, "photo-1568901346375-23c9450c58cd"],

    ["Margherita Pizza", "Pizza", 1299, "photo-1579751626657-72bc17010498"],
    ["Chicken Fajita Pizza", "Pizza", 1699, "photo-1513104890138-7c749659a591"],
    ["Pepperoni Pizza", "Pizza", 1899, "photo-1628840042765-356cda07504e"],
    ["BBQ Chicken Pizza", "Pizza", 1799, "photo-1571407970349-bc81e7e96d47"],
    ["Royal Special Pizza", "Pizza", 2199, "photo-1513104890138-7c749659a591"],

    ["Chicken Biryani", "Pakistani", 499, "photo-1563379091339-03246963d96c"],
    ["Beef Biryani", "Pakistani", 599, "photo-1563379091339-03246963d96c"],
    ["Chicken Karahi", "Pakistani", 1799, "photo-1603894584373-5ac82b2ae398"],
    ["Mutton Karahi", "Pakistani", 2799, "photo-1547592180-85f173990554"],
    ["Chicken Handi", "Pakistani", 1899, "photo-1603894584373-5ac82b2ae398"],

    ["Chicken Chow Mein", "Chinese", 999, "photo-1585032226651-759b368d7246"],
    ["Chicken Manchurian", "Chinese", 1199, "photo-1512058564366-18510be2db19"],
    ["Chicken Fried Rice", "Chinese", 899, "photo-1603133872878-684f208fb84b"],
    ["Chicken Shashlik", "Chinese", 1199, "photo-1547592180-85f173990554"],
    ["Beef Chilli Dry", "Chinese", 1499, "photo-1512058564366-18510be2db19"],

    ["Chocolate Cake", "Desserts", 499, "photo-1578985545062-69928b1d9587"],
    ["Chocolate Brownie", "Desserts", 399, "photo-1606313564200-e75d5e30476c"],
    ["Cheesecake", "Desserts", 599, "photo-1533134242443-d4fd215305ad"],
    ["Gulab Jamun", "Desserts", 299, "photo-1666190094762-4bb9f5f7a8e7"],
    ["Ice Cream", "Desserts", 349, "photo-1501446529957-6226bd447c46"],

    ["Fresh Lime", "Drinks", 249, "photo-1513558161293-cbef765edc6d"],
    ["Mint Margarita", "Drinks", 349, "photo-1513558161293-cbef765edc6d"],
    ["Chocolate Milkshake", "Drinks", 499, "photo-1572490122747-3968b75cc699"],
    ["Strawberry Shake", "Drinks", 499, "photo-1572490122747-3968b75cc699"],
    ["Cold Coffee", "Drinks", 449, "photo-1461023058943-07fcbe16d735"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Menu | Royal Bites</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/Restaurant_Website/assets/css/style.css">

    <style>
        body {
            background: #101010;
            color: #fff;
            font-family: Arial, sans-serif;
        }

        .menu-header {
            text-align: center;
            padding: 65px 20px 35px;
        }

        .menu-header h1 {
            color: #d4af37;
            font-size: 42px;
            font-weight: bold;
        }

        .menu-header p {
            color: #aaa;
        }

        .category-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin: 25px 0 40px;
        }

        .category-btn {
            background: #202020;
            color: white;
            border: 1px solid #d4af37;
            border-radius: 25px;
            padding: 9px 20px;
            cursor: pointer;
            transition: .3s;
        }

        .category-btn:hover,
        .category-btn.active {
            background: #d4af37;
            color: #111;
        }

        .menu-card {
            background: #1c1c1c;
            border: 1px solid #333;
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
            transition: .3s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            border-color: #d4af37;
        }

        .menu-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
        }

        .menu-card-body {
            padding: 18px;
        }

        .menu-card h5 {
            color: #fff;
            font-weight: bold;
        }

        .food-category {
            color: #aaa;
            font-size: 13px;
        }

        .food-price {
            color: #d4af37;
            font-size: 19px;
            font-weight: bold;
        }

        .add-cart-btn {
            background: #d4af37;
            color: #111;
            border: none;
            border-radius: 6px;
            padding: 9px 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .add-cart-btn:hover {
            background: #f0c94d;
        }

        .cart-section {
            background: #1c1c1c;
            border: 1px solid #d4af37;
            border-radius: 12px;
            padding: 25px;
            margin: 55px auto;
            max-width: 850px;
        }

        .cart-section h2 {
            color: #d4af37;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #444;
            padding: 15px 0;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .quantity-controls button {
            background: #d4af37;
            color: #111;
            border: none;
            border-radius: 4px;
            padding: 4px 10px;
            font-weight: bold;
            cursor: pointer;
        }

        .quantity-controls .remove-btn {
            background: #dc3545;
            color: white;
        }

        .cart-total {
            color: #d4af37;
            font-size: 23px;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
        }

        .empty-cart {
            color: #aaa;
            padding: 15px 0;
        }

        @media (max-width: 576px) {
            .menu-header h1 {
                font-size: 32px;
            }

            .cart-item {
                align-items: flex-start;
                flex-direction: column;
            }

            .cart-total {
                text-align: left;
            }
        }
    </style>
</head>

<body>

<?php include "includes/navbar.php"; ?>

<section class="menu-header">
    <h1>Our Delicious Menu</h1>
    <p>Discover the taste of Royal Bites</p>
</section>

<div class="container">

    <!-- CATEGORY FILTER -->
    <div class="category-buttons">
        <?php foreach ($categories as $category): ?>
            <button
                type="button"
                class="category-btn <?= $category === 'All' ? 'active' : '' ?>"
                data-category="<?= htmlspecialchars($category) ?>">
                <?= htmlspecialchars($category) ?>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- FOOD ITEMS -->
    <div class="row g-4" id="menuContainer">

        <?php foreach ($foods as $food): ?>

            <?php
                $imageId = $food[3];
                $fallbackId = $categoryImages[$food[1]];
                $imageUrl = "https://images.unsplash.com/" . $imageId . "?auto=format&fit=crop&w=600&q=80";
                $fallbackUrl = "https://images.unsplash.com/" . $fallbackId . "?auto=format&fit=crop&w=600&q=80";
            ?>

            <div class="col-lg-3 col-md-4 col-sm-6 menu-item"
                 data-category="<?= htmlspecialchars($food[1]) ?>">

                <div class="menu-card">

                    <img
                        src="<?= htmlspecialchars($imageUrl) ?>"
                        data-fallback="<?= htmlspecialchars($fallbackUrl) ?>"
                        alt="<?= htmlspecialchars($food[0]) ?>"
                        loading="lazy"
                        onerror="this.onerror=null; this.src=this.dataset.fallback;">

                    <div class="menu-card-body">

                        <span class="food-category">
                            <?= htmlspecialchars($food[1]) ?>
                        </span>

                        <h5 class="mt-2">
                            <?= htmlspecialchars($food[0]) ?>
                        </h5>

                        <div class="d-flex justify-content-between align-items-center mt-3">

                            <span class="food-price">
                                Rs. <?= number_format($food[2]) ?>
                            </span>

                            <button
                                type="button"
                                class="add-cart-btn"
                                data-name="<?= htmlspecialchars($food[0], ENT_QUOTES) ?>"
                                data-price="<?= (int)$food[2] ?>">
                                + Add
                            </button>

                        </div>

                    </div>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <!-- SHOPPING CART -->
    <div class="cart-section" id="cart">

        <h2>Your Shopping Cart</h2>

        <div id="cartItems">
            <p class="empty-cart">
                Your cart is empty. Add some delicious food!
            </p>
        </div>

        <div class="cart-total">
            Total: Rs. <span id="cartTotal">0</span>
        </div>

        <div class="text-end mt-3">
            <button type="button" class="add-cart-btn" id="checkoutBtn">
                Proceed to Checkout
            </button>
        </div>

    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // CATEGORY FILTER
    const categoryButtons = document.querySelectorAll(".category-btn");
    const menuItems = document.querySelectorAll(".menu-item");

    categoryButtons.forEach(button => {
        button.addEventListener("click", function () {

            categoryButtons.forEach(btn => btn.classList.remove("active"));
            this.classList.add("active");

            const category = this.dataset.category;

            menuItems.forEach(item => {
                item.style.display =
                    category === "All" || item.dataset.category === category
                    ? ""
                    : "none";
            });
        });
    });

    // SHOPPING CART
    let cart = [];

    const cartItems = document.getElementById("cartItems");
    const cartTotal = document.getElementById("cartTotal");

    function renderCart() {

        cartItems.innerHTML = "";

        if (cart.length === 0) {
            cartItems.innerHTML =
                '<p class="empty-cart">Your cart is empty. Add some delicious food!</p>';
        }

        let total = 0;

        cart.forEach((item, index) => {

            total += item.price * item.quantity;

            const row = document.createElement("div");
            row.className = "cart-item";

            const details = document.createElement("div");

            const name = document.createElement("strong");
            name.textContent = item.name;

            const price = document.createElement("div");
            price.className = "text-secondary small";
            price.textContent = "Rs. " + item.price.toLocaleString("en-PK");

            details.append(name, price);

            const controls = document.createElement("div");
            controls.className = "quantity-controls";

            const minus = document.createElement("button");
            minus.type = "button";
            minus.textContent = "-";
            minus.addEventListener("click", () => changeQuantity(index, -1));

            const quantity = document.createElement("span");
            quantity.textContent = item.quantity;

            const plus = document.createElement("button");
            plus.type = "button";
            plus.textContent = "+";
            plus.addEventListener("click", () => changeQuantity(index, 1));

            const remove = document.createElement("button");
            remove.type = "button";
            remove.className = "remove-btn";
            remove.textContent = "Remove";

            remove.addEventListener("click", () => {
                cart.splice(index, 1);
                renderCart();
            });

            controls.append(minus, quantity, plus, remove);
            row.append(details, controls);
            cartItems.appendChild(row);
        });

        cartTotal.textContent = total.toLocaleString("en-PK");
    }

    // CHANGE QUANTITY
    function changeQuantity(index, change) {

        cart[index].quantity += change;

        if (cart[index].quantity <= 0) {
            cart.splice(index, 1);
        }

        renderCart();
    }

    // ADD TO CART
    document.querySelectorAll(".add-cart-btn[data-name]").forEach(button => {

        button.addEventListener("click", function () {

            const name = this.dataset.name;
            const price = Number(this.dataset.price);

            const existingItem = cart.find(item => item.name === name);

            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({
                    name: name,
                    price: price,
                    quantity: 1
                });
            }

            renderCart();

            document.getElementById("cart").scrollIntoView({
                behavior: "smooth",
                block: "nearest"
            });
        });

    });

    // CHECKOUT
    document.getElementById("checkoutBtn").addEventListener("click", function () {

        if (cart.length === 0) {
            alert("Please add food items to your cart first.");
            return;
        }

        sessionStorage.setItem("royalBitesCart", JSON.stringify(cart));
        window.location.href = "checkout.php";
    });

});
</script>

</body>
</html>
