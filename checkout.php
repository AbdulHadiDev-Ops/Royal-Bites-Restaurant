
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Royal Bites</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/Restaurant_Website/assets/css/style.css">

    <style>
        body {
            background: #101010;
            color: white;
        }

        .checkout-box {
            max-width: 700px;
            margin: 60px auto;
            padding: 30px;
            background: #1c1c1c;
            border: 1px solid #d4af37;
            border-radius: 12px;
        }

        h1, h3 {
            color: #d4af37;
        }

        .form-control {
            background: #292929;
            color: white;
            border: 1px solid #555;
        }

        .form-control:focus {
            background: #292929;
            color: white;
            border-color: #d4af37;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #aaa;
        }

        .place-order {
            background: #d4af37;
            color: #111;
            border: none;
            padding: 12px 25px;
            font-weight: bold;
            border-radius: 6px;
            width: 100%;
        }

        .place-order:hover {
            background: #f0c94d;
        }

        .order-summary {
            border-top: 1px solid #555;
            margin-top: 25px;
            padding-top: 20px;
        }
    </style>
</head>

<body>

<?php include "includes/navbar.php"; ?>

<div class="container">

    <div class="checkout-box">

        <h1 class="text-center mb-4">Checkout</h1>

        <form action="place_order.php" method="POST" id="checkoutForm">

            <div class="mb-3">
                <label class="form-label">Customer Name</label>
                <input type="text" name="customer_name"
                       class="form-control" placeholder="Enter your name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Mobile Number</label>
                <input type="tel" name="phone"
                       class="form-control" placeholder="03XXXXXXXXX"
                       pattern="03[0-9]{9}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Delivery Address</label>
                <textarea name="address" class="form-control"
                          rows="3" placeholder="Enter your complete address"
                          required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-control" required>
                    <option value="Cash on Delivery">Cash on Delivery</option>
                </select>
            </div>

            <div class="order-summary">
                <h3>Your Order</h3>
                <div id="orderItems" class="my-3"></div>

                <h4 class="text-end">
                    Total: Rs. <span id="orderTotal">0</span>
                </h4>
            </div>

            <input type="hidden" name="cartData" id="cartData">

            <button type="submit" class="place-order mt-4">
                Place Order
            </button>

        </form>

    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const savedCart = sessionStorage.getItem("royalBitesCart");

    const orderItems = document.getElementById("orderItems");
    const orderTotal = document.getElementById("orderTotal");
    const cartData = document.getElementById("cartData");
    const checkoutForm = document.getElementById("checkoutForm");

    if (!savedCart) {
        orderItems.textContent = "Your cart is empty.";
        checkoutForm.querySelector("button[type='submit']").disabled = true;
        return;
    }

    let cart;

    try {
        cart = JSON.parse(savedCart);
    } catch (error) {
        orderItems.textContent = "Invalid cart data.";
        checkoutForm.querySelector("button[type='submit']").disabled = true;
        return;
    }

    if (!Array.isArray(cart) || cart.length === 0) {
        orderItems.textContent = "Your cart is empty.";
        checkoutForm.querySelector("button[type='submit']").disabled = true;
        return;
    }

    cartData.value = JSON.stringify(cart);

    let total = 0;

    cart.forEach(item => {
        const row = document.createElement("p");
        row.textContent = item.name + " x " + item.quantity +
            " = Rs. " + (item.price * item.quantity).toLocaleString("en-PK");

        orderItems.appendChild(row);

        total += item.price * item.quantity;
    });

    orderTotal.textContent = total.toLocaleString("en-PK");

});
</script>

</body>
</html>
