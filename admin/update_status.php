
<?php

require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: orders.php");
    exit;
}

$orderId = (int)($_POST["order_id"] ?? 0);
$status = $_POST["order_status"] ?? "";

$allowedStatuses = [
    "Pending",
    "Processing",
    "Completed",
    "Cancelled"
];

if ($orderId <= 0 || !in_array($status, $allowedStatuses, true)) {
    die("Invalid order ID or status.");
}

$stmt = $conn->prepare(
    "UPDATE orders SET order_status = ? WHERE id = ?"
);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("si", $status, $orderId);

if ($stmt->execute()) {
    header("Location: orders.php?updated=1");
    exit;
} else {
    echo "Status update failed.";
}

$stmt->close();
$conn->close();

?>
