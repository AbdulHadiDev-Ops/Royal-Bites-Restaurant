
<?php

require_once __DIR__ . "/config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: checkout.php");
    exit;
}

$name = trim($_POST["customer_name"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$address = trim($_POST["address"] ?? "");
$payment = trim($_POST["payment_method"] ?? "");
$cartJson = $_POST["cartData"] ?? "";

$cart = json_decode($cartJson, true);

if (
    $name === "" ||
    $phone === "" ||
    $address === "" ||
    $payment !== "Cash on Delivery" ||
    !is_array($cart) ||
    empty($cart)
) {
    die("Please fill all details and add items to your cart.");
}

$total = 0;

foreach ($cart as $item) {

    $price = (float)($item["price"] ?? 0);
    $quantity = (int)($item["quantity"] ?? 0);

    if ($price < 0 || $quantity < 1) {
        die("Invalid cart item.");
    }

    $total += $price * $quantity;
}

$cartData = json_encode($cart);

$stmt = $conn->prepare(
    "INSERT INTO orders
    (customer_name, phone, address, payment_method, cart_data, total_amount)
    VALUES (?, ?, ?, ?, ?, ?)"
);

if (!$stmt) {
    die("Database query error: " . $conn->error);
}

$stmt->bind_param(
    "sssssd",
    $name,
    $phone,
    $address,
    $payment,
    $cartData,
    $total
);

if ($stmt->execute()) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Order Successful | Royal Bites</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            body {
                background: #111;
                color: white;
                text-align: center;
                padding: 100px 20px;
            }

            h1 {
                color: #d4af37;
                margin-bottom: 20px;
            }

            .btn {
                background: #d4af37;
                color: black;
                font-weight: bold;
                padding: 12px 25px;
            }
        </style>
    </head>

    <body>

        <h1>Order Placed Successfully!</h1>

        <p>Thank you, <?php echo htmlspecialchars($name); ?>.</p>

        <p>Your order total is Rs.
            <?php echo number_format($total, 2); ?>
        </p>

        <p>Payment Method: Cash on Delivery</p>

        <a href="menu.php" class="btn">Back to Menu</a>

        <script>
            sessionStorage.removeItem("royalBitesCart");
        </script>

    </body>
    </html>
    <?php

} else {
    echo "Order could not be saved: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();

?>
